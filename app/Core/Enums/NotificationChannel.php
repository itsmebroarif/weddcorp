<?php

namespace App\Core\Enums;

/**
 * Kanal notifikasi (notification_logs.channel).
 */
enum NotificationChannel: string
{
    case CrmInternal = 'crm_internal';
    case Whatsapp = 'whatsapp';
    case GoogleCalendar = 'google_calendar';
    case Email = 'email';

    public function label(): string
    {
        return match ($this) {
            self::CrmInternal => 'Notifikasi CRM',
            self::Whatsapp => 'WhatsApp',
            self::GoogleCalendar => 'Google Calendar',
            self::Email => 'Email',
        };
    }

    public function isInternal(): bool
    {
        return $this === self::CrmInternal;
    }
}
