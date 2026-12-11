<?php

namespace App\Core\Enums;

/**
 * Status termin pembayaran klien (payment_terms.status).
 */
enum PaymentTermStatus: string
{
    case Unpaid = 'unpaid';
    case Partial = 'partial';
    case Paid = 'paid';

    public function label(): string
    {
        return match ($this) {
            self::Unpaid => 'Belum Bayar',
            self::Partial => 'Sebagian',
            self::Paid => 'Lunas',
        };
    }

    /**
     * Status turunan dari nominal terbayar vs target termin.
     */
    public static function fromAmounts(float $amount, float $paid): self
    {
        if ($paid <= 0) {
            return self::Unpaid;
        }

        if ($paid + 0.009 >= $amount) {
            return self::Paid;
        }

        return self::Partial;
    }
}
