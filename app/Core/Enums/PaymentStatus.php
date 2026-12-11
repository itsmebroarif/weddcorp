<?php

namespace App\Core\Enums;

/**
 * Status pembayaran (snapshot pada saat dicatat).
 */
enum PaymentStatus: string
{
    case Paid = 'paid';
    case Pending = 'pending';
    case Void = 'void';

    public function label(): string
    {
        return match ($this) {
            self::Paid => 'Lunas',
            self::Pending => 'Menunggu',
            self::Void => 'Dibatalkan',
        };
    }
}
