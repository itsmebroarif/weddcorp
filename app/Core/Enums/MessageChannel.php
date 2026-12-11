<?php

namespace App\Core\Enums;

/**
 * Kanal template pesan (message_templates.channel).
 */
enum MessageChannel: string
{
    case Whatsapp = 'whatsapp';
    case Email = 'email';
    case Sms = 'sms';

    public function label(): string
    {
        return match ($this) {
            self::Whatsapp => 'WhatsApp',
            self::Email => 'Email',
            self::Sms => 'SMS',
        };
    }
}
