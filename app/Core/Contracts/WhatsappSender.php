<?php

namespace App\Core\Contracts;

/**
 * Kontrak pengirim pesan WhatsApp (prd.md B2, risiko R2).
 *
 * Implementasi default: App\Core\Integrations\HttpWhatsappSender.
 * Gateway lain (Fonnte/Wablas/dll) cukup mengimplementasi interface ini
 * lalu diikat di AppServiceProvider — tanpa mengubah pemanggil.
 */
interface WhatsappSender
{
    public function send(string $phone, string $message): WhatsappSendResult;
}
