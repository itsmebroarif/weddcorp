<?php

namespace App\Modules\Payments\Listeners;

use App\Core\Enums\NotificationChannel;
use App\Core\Support\Rupiah;
use App\Modules\Notifications\Services\NotificationService;
use App\Modules\Payments\Events\PaymentRecorded;

/**
 * Mencatat notifikasi internal saat pembayaran dicatat (prd.md M5-08).
 *
 * Pendaftaran listener dilakukan di EventServiceProvider (di luar scope
 * modul) — class ini sengaja tidak mendaftarkan dirinya sendiri.
 */
class NotifyPaymentRecorded
{
    public function __construct(private readonly NotificationService $notifications) {}

    public function handle(PaymentRecorded $event): void
    {
        $payment = $event->payment;
        $client = $payment->client;

        $this->notifications->log([
            'channel' => NotificationChannel::CrmInternal,
            'event' => 'payment.recorded',
            'client_id' => $payment->client_id,
            'recipient' => 'admin',
            'subject' => 'Pembayaran diterima: '.($client?->fullName() ?? '-'),
            'body' => 'Invoice '.$payment->invoice_number.' senilai '.Rupiah::format($payment->amount).' telah dicatat.',
            'payload' => [
                'payment_id' => $payment->id,
                'invoice_number' => $payment->invoice_number,
                'amount' => (float) $payment->amount,
            ],
        ]);
    }
}
