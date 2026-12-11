<?php

namespace App\Core\Enums;

/**
 * Metode pembayaran yang diterima.
 */
enum PaymentMethod: string
{
    case Transfer = 'transfer';
    case Cash = 'cash';
    case Qris = 'qris';
    case Edc = 'edc';
    case Other = 'other';

    public function label(): string
    {
        return match ($this) {
            self::Transfer => 'Transfer Bank',
            self::Cash => 'Tunai',
            self::Qris => 'QRIS',
            self::Edc => 'EDC',
            self::Other => 'Lainnya',
        };
    }
}
