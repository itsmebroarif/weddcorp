<?php

namespace App\Modules\Settings\Http\Controllers;

use App\Core\Contracts\WhatsappSender;
use App\Core\Enums\SettingType;
use App\Core\Http\Controllers\Controller;
use App\Modules\Settings\Http\Requests\UpdateSettingsRequest;
use App\Modules\Settings\Services\DataResetService;
use App\Modules\Settings\Services\SettingService;
use App\Modules\Settings\Support\Appearance;
use App\Modules\Settings\Support\WhatsappGatewayConfig;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Str;
use Illuminate\View\View;

/**
 * Halaman Settings: identitas WO, API Connect (WA + webhook), Google Calendar, tampilan.
 */
class SettingController extends Controller
{
    public function __construct(
        private readonly SettingService $settings,
        private readonly DataResetService $dataReset,
    ) {}

    public function index(): View
    {
        Gate::authorize('settings.manage');

        $groups = [];

        foreach (['company', 'whatsapp', 'google_calendar', 'webhook', 'appearance'] as $group) {
            $rows = $this->settings->group($group);

            foreach ($rows as $key => $row) {
                $isSecret = ($row['type'] ?? '') === SettingType::Encrypted->value;
                $hasValue = $row['value'] !== null && $row['value'] !== '';

                $rows[$key]['has_value'] = $hasValue;
                $rows[$key]['value'] = $isSecret && $hasValue ? '••••••' : $row['value'];
            }

            $groups[$group] = $rows;
        }

        $apiKey = $this->settings->webhookApiKey();

        return view('settings.index', [
            'settings' => $groups,
            'groups' => $groups,
            'skins' => Appearance::skins(),
            'accents' => Appearance::accents(),
            'apiKeyHint' => $apiKey === '' ? null : Str::substr($apiKey, -4),
            'hasApiKey' => $apiKey !== '',
        ]);
    }

    public function update(UpdateSettingsRequest $request): RedirectResponse
    {
        $types = [
            'company' => [
                'company_name' => SettingType::String,
                'company_address' => SettingType::String,
                'company_phone' => SettingType::String,
                'company_email' => SettingType::String,
                'company_bank_name' => SettingType::String,
                'company_bank_account' => SettingType::String,
                'company_bank_holder' => SettingType::String,
                'company_logo' => SettingType::ImageBase64,
            ],
            'whatsapp' => [
                'wa_enabled' => SettingType::Boolean,
                'wa_api_url' => SettingType::String,
                'wa_api_token' => SettingType::Encrypted,
                'wa_admin_number' => SettingType::String,
            ],
            'google_calendar' => [
                'gcal_calendar_id' => SettingType::String,
                'gcal_service_account_json' => SettingType::Encrypted,
            ],
            'appearance' => [
                'sidebar_skin' => SettingType::String,
                'accent_color' => SettingType::String,
            ],
        ];

        foreach ($types as $group => $keys) {
            foreach ($keys as $key => $type) {
                $inputKey = $group.'.'.$key;
                if (! $request->has($inputKey)) {
                    continue;
                }
                $value = $request->input($inputKey);

                // Secret hanya ditimpa bila pengguna mengisi nilai baru.
                if ($type === SettingType::Encrypted && ($value === null || $value === '')) {
                    continue;
                }
                if ($type === SettingType::Boolean) {
                    $value = $request->boolean($inputKey);
                }
                $this->settings->set($key, $value, $type, $group);
            }
        }
        session()->flash('success', 'Pengaturan berhasil disimpan.');

        return redirect()->back();
    }

    public function rotateApiKey(): RedirectResponse
    {
        Gate::authorize('settings.manage');
        $key = $this->settings->rotateApiKey();
        session()->flash('success', 'API key baru berhasil dibuat (hanya tampil sekali): '.$key);

        return redirect()->back();
    }

    /**
     * Mengosongkan data transaksi/demo. Khusus Super Admin.
     */
    public function resetData(Request $request): RedirectResponse
    {
        abort_unless($request->user()?->isSuperAdmin(), 403, 'Hanya Super Admin yang dapat mereset data.');

        $removed = $this->dataReset->reset();
        $total = array_sum($removed);
        $clients = $removed['clients'] ?? 0;

        session()->flash('success', sprintf(
            'Reset data selesai: %d data transaksi dihapus (termasuk %d klien). Akun, hak akses, pengaturan, dan template tetap tersimpan.',
            $total,
            $clients,
        ));

        return redirect()->route('settings.index');
    }

    public function testWhatsapp(Request $request): RedirectResponse|JsonResponse
    {
        Gate::authorize('settings.manage');

        /** @var WhatsappGatewayConfig $config */
        $config = app(WhatsappGatewayConfig::class);
        $adminNumber = $config->adminNumber();
        if ($adminNumber === '') {
            $message = 'Nomor admin WhatsApp belum dikonfigurasi di Settings.';
            session()->flash('error', $message);

            return $request->expectsJson()
                ? response()->json(['success' => false, 'message' => $message], 422)
                : redirect()->back();
        }

        /** @var WhatsappSender $sender */
        $sender = app(WhatsappSender::class);
        $result = $sender->send($adminNumber, 'Tes koneksi WedFlow CRM');

        if ($result->success) {
            $message = 'Tes koneksi WhatsApp berhasil dikirim ke '.$adminNumber.'.';
            session()->flash('success', $message);
        } else {
            $message = 'Tes koneksi WhatsApp gagal: '.($result->error ?? 'tidak diketahui');
            session()->flash('error', $message);
        }

        return $request->expectsJson()
            ? response()->json(['success' => $result->success, 'message' => $message])
            : redirect()->back();
    }
}
