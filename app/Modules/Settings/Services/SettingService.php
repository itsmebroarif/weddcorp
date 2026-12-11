<?php

namespace App\Modules\Settings\Services;

use App\Core\Enums\SettingType;
use App\Modules\Settings\Models\Setting;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Str;

/**
 * Akses pengaturan aplikasi (key/value) — kontrak prd.md B2.
 *
 * - Nilai `encrypted` disimpan dengan Crypt dan dibaca terdekripsi.
 * - Cache per-request (array properti) agar satu request tidak query berulang.
 * - `group()` mengembalikan seluruh baris dalam satu grup untuk halaman Settings.
 */
class SettingService
{
    /**
     * Cache nilai per-request: key => value (null = belum ada / kosong).
     *
     * @var array<string, mixed>
     */
    private array $cache = [];

    public function get(string $key, mixed $default = null): mixed
    {
        if (! array_key_exists($key, $this->cache)) {
            $setting = Setting::query()->where('key', $key)->first();

            $this->cache[$key] = $setting === null
                ? null
                : $this->decode($setting->value, $setting->type);
        }

        return $this->cache[$key] ?? $default;
    }

    public function set(string $key, mixed $value, SettingType $type = SettingType::String, ?string $group = null): void
    {
        $group ??= $this->defaultGroup($key);
        $stored = $this->encode($value, $type);

        $setting = Setting::query()->where('key', $key)->first();

        if ($setting === null) {
            Setting::create([
                'group' => $group,
                'key' => $key,
                'value' => $stored,
                'type' => $type->value,
                'updated_by' => auth()->id(),
            ]);
        } else {
            $setting->update([
                'group' => $group,
                'value' => $stored,
                'type' => $type->value,
                'updated_by' => auth()->id(),
            ]);
        }

        unset($this->cache[$key]);
    }

    /**
     * Seluruh baris dalam satu grup.
     *
     * @return array<string, array{value: mixed, type: string}>
     */
    public function group(string $group): array
    {
        $rows = Setting::query()->where('group', $group)->orderBy('key')->get();

        $result = [];

        foreach ($rows as $row) {
            $result[$row->key] = [
                'value' => $this->decode($row->value, $row->type),
                'type' => $row->type?->value ?? SettingType::String->value,
            ];
        }

        return $result;
    }

    /**
     * Baca nilai terenkripsi (secret) — null bila belum diatur/gagal dekripsi.
     */
    public function secret(string $key): ?string
    {
        $value = $this->get($key);

        return $value === null ? null : (string) $value;
    }

    public function webhookApiKey(): string
    {
        return (string) ($this->get('webhook_api_key') ?? '');
    }

    /**
     * Buat API key baru, simpan terenkripsi, dan kembalikan plaintext (sekali).
     */
    public function rotateApiKey(): string
    {
        $key = 'wf_live_'.Str::random(32);

        $this->set('webhook_api_key', $key, SettingType::Encrypted, 'webhook');

        return $key;
    }

    private function decode(?string $value, ?SettingType $type): mixed
    {
        if ($value === null) {
            return null;
        }

        return match ($type) {
            SettingType::Json => json_decode($value, true),
            SettingType::Boolean => filter_var($value, FILTER_VALIDATE_BOOLEAN),
            SettingType::Number => is_numeric($value) ? $value + 0 : $value,
            SettingType::Encrypted => $this->decryptSafely($value),
            default => $value,
        };
    }

    private function encode(mixed $value, SettingType $type): ?string
    {
        if ($value === null) {
            return null;
        }

        return match ($type) {
            SettingType::Json => json_encode($value),
            SettingType::Encrypted => Crypt::encryptString((string) $value),
            SettingType::Boolean => filter_var($value, FILTER_VALIDATE_BOOLEAN) ? '1' : '0',
            SettingType::Number => (string) (is_numeric($value) ? $value + 0 : $value),
            default => (string) $value,
        };
    }

    private function decryptSafely(string $value): ?string
    {
        try {
            return Crypt::decryptString($value);
        } catch (\Throwable) {
            return null;
        }
    }

    /**
     * Grup default berdasarkan nama key (prd.md C2 #2 — group terindeks).
     */
    private function defaultGroup(string $key): string
    {
        return match (true) {
            $key === 'webhook_api_key' => 'webhook',
            str_starts_with($key, 'wa_') => 'whatsapp',
            str_starts_with($key, 'gcal_') => 'google_calendar',
            str_starts_with($key, 'company_') => 'company',
            default => 'general',
        };
    }
}
