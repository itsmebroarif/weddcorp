<?php

namespace App\Core\Enums;

/**
 * Pekerjaan/aksi pada rundown hari-H (rundowns.status).
 */
enum RundownStatus: string
{
    case Pending = 'pending';
    case Done = 'done';
    case Cancelled = 'cancelled';

    public function label(): string
    {
        return match ($this) {
            self::Pending => 'Belum',
            self::Done => 'Selesai',
            self::Cancelled => 'Dibatalkan',
        };
    }
}
