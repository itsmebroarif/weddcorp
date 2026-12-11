<?php

namespace App\Core\Enums;

/**
 * Tipe data nilai settings (menentukan cara simpan/baca).
 *
 * Encrypted dienkripsi dengan Crypt saat disimpan dan didekripsi saat dibaca
 * melalui SettingService::secret() (prd.md N3).
 */
enum SettingType: string
{
    case String = 'string';
    case Number = 'number';
    case Boolean = 'boolean';
    case Json = 'json';
    case Encrypted = 'encrypted';
    case ImageBase64 = 'image_base64';

    public function isSecret(): bool
    {
        return $this === self::Encrypted;
    }
}
