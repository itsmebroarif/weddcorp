<?php

namespace App\Modules\Payments\Events;

use App\Modules\Payments\Models\Payment;

/**
 * Dipakakan setelah pembayaran berhasil dicatat (prd.md M5-08) —
 * listener Rekap Kas / notifikasi menyimak peristiwa ini.
 */
readonly class PaymentRecorded
{
    public function __construct(
        public Payment $payment,
    ) {}
}
