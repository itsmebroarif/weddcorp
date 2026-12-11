<?php

namespace App\Core\Contracts;

/**
 * Akses konfigurasi gateway WhatsApp dari Settings (tanpa import modul).
 *
 * Implementasi: App\Modules\Settings\Support\WhatsappGatewayConfig —
 * membaca SettingService secara lazy agar Core tetap bebas dependensi modul.
 */
interface WhatsappGatewayConfig
{
    public function enabled(): bool;

    public function url(): string;

    public function token(): string;

    public function adminNumber(): string;
}
