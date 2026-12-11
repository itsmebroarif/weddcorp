<?php

namespace App\Core\Enums;

/**
 * Status pengiriman/pembacaan satu baris notification_logs.
 */
enum NotificationStatus: string
{
    case Pending = 'pending';
    case Sent = 'sent';
    case Failed = 'failed';
    case Read = 'read';
    case Skipped = 'skipped';

    public function label(): string
    {
        return match ($this) {
            self::Pending => 'Menunggu',
            self::Sent => 'Terkirim',
            self::Failed => 'Gagal',
            self::Read => 'Dibaca',
            self::Skipped => 'Dilewati',
        };
    }

    public function isUnread(): bool
    {
        return in_array($this, [self::Pending, self::Sent, self::Failed], true);
    }
}
