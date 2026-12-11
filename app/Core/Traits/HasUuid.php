<?php

namespace App\Core\Traits;

use Illuminate\Support\Str;

/**
 * Memberi UUID v4 otomatis pada kolom `uuid` saat record dibuat.
 *
 * Dipakai: clients (portal key) dan model lain yang butuh public identifier.
 */
trait HasUuid
{
    protected static function bootHasUuid(): void
    {
        static::creating(function ($model): void {
            $attribute = $model->getUuidAttribute();

            if ($attribute === null || $attribute === '') {
                $model->uuid = (string) Str::uuid();
            }
        });
    }

    /**
     * Nilai kolom uuid saat ini (override bila kolomnya bukan `uuid`).
     */
    protected function getUuidAttribute(): ?string
    {
        return $this->attributes['uuid'] ?? null;
    }
}
