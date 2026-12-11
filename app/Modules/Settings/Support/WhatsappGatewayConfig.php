<?php

namespace App\Modules\Settings\Support;

use App\Core\Contracts\WhatsappGatewayConfig as WhatsappGatewayConfigContract;
use App\Modules\Settings\Services\SettingService;

/**
 * Implementasi kontrak konfigurasi gateway WhatsApp dari Settings
 * (prd.md M6-02 — token tersimpan terenkripsi).
 *
 * Diikat ke kontrak di App\Modules\Settings\Routes\web.php (composition root
 * modul) sehingga Core tidak pernah mengimpor class modul.
 */
class WhatsappGatewayConfig implements WhatsappGatewayConfigContract
{
    public function __construct(private readonly SettingService $settings) {}

    public function enabled(): bool
    {
        $value = $this->settings->get('wa_enabled', false);

        return $value === true || $value === 1 || $value === '1';
    }

    public function url(): string
    {
        return (string) ($this->settings->get('wa_api_url') ?? '');
    }

    public function token(): string
    {
        return (string) ($this->settings->secret('wa_api_token') ?? '');
    }

    public function adminNumber(): string
    {
        return (string) ($this->settings->get('wa_admin_number') ?? '');
    }
}
