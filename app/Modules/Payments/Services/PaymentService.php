<?php

namespace App\Modules\Payments\Services;

use App\Core\Enums\PaymentMethod;
use App\Core\Enums\PaymentStatus;
use App\Core\Enums\PaymentTermStatus;
use App\Core\Exceptions\DomainException;
use App\Modules\Auth\Models\User;
use App\Modules\Documents\Models\DocumentSequence;
use App\Modules\Payments\Events\PaymentRecorded;
use App\Modules\Payments\Models\Payment;
use App\Modules\Payments\Models\PaymentTerm;
use Illuminate\Support\Facades\DB;

/**
 * Logika pembayaran: nomor invoice unik, rekalkulasi termin, void
 * (kontrak prd.md B2 — signature wajib dipatuhi).
 */
class PaymentService
{
    /**
     * Catat pembayaran (status Paid) + sinkron termin + fire PaymentRecorded.
     *
     * @param  array<string, mixed>  $data
     */
    public function record(array $data, User $actor): Payment
    {
        $amount = (float) ($data['amount'] ?? 0);

        if ($amount <= 0) {
            throw DomainException::because('Nominal pembayaran harus lebih besar dari nol.');
        }

        $payment = DB::transaction(function () use ($data, $actor, $amount): Payment {
            $payment = Payment::create([
                'client_id' => $data['client_id'],
                'payment_term_id' => $data['payment_term_id'] ?? null,
                'invoice_number' => $this->nextInvoiceNumber(),
                'amount' => $amount,
                'method' => $data['method'] ?? PaymentMethod::Transfer,
                'bank_account' => $data['bank_account'] ?? null,
                'paid_at' => $data['paid_at'] ?? now(),
                'received_by' => $actor->id,
                'status' => PaymentStatus::Paid,
                'notes' => $data['notes'] ?? null,
            ]);

            if ($payment->payment_term_id !== null) {
                $term = PaymentTerm::query()
                    ->whereKey($payment->payment_term_id)
                    ->lockForUpdate()
                    ->first();

                if ($term !== null) {
                    $this->recalculateTerm($term);
                }
            }

            return $payment;
        });

        event(new PaymentRecorded($payment));

        return $payment;
    }

    /**
     * Batalkan pembayaran (status Void) + sinkron termin.
     */
    public function void(Payment $payment, User $actor): Payment
    {
        return DB::transaction(function () use ($payment): Payment {
            $payment->status = PaymentStatus::Void;
            $payment->save();

            if ($payment->payment_term_id !== null) {
                $term = PaymentTerm::query()
                    ->whereKey($payment->payment_term_id)
                    ->lockForUpdate()
                    ->first();

                if ($term !== null) {
                    $this->recalculateTerm($term);
                }
            }

            return $payment;
        });
    }

    /**
     * Sinkronkan paid_amount & status termin dari pembayaran Paid aktif.
     */
    public function recalculateTerm(PaymentTerm $term): PaymentTerm
    {
        $paid = (float) $term->payments()
            ->where('status', PaymentStatus::Paid)
            ->sum('amount');

        $term->paid_amount = round($paid, 2);
        $term->status = PaymentTermStatus::fromAmounts((float) $term->amount, $paid);
        $term->save();

        return $term;
    }

    /**
     * Nomor invoice unik `INV/{YYYYMM}/{NNNN}` — aman race via
     * document_sequences + transaksi + lock (prd.md R10).
     */
    private function nextInvoiceNumber(): string
    {
        $period = now()->format('Ym');

        $sequence = DocumentSequence::query()
            ->where('prefix', 'INV')
            ->where('period', $period)
            ->lockForUpdate()
            ->first();

        if ($sequence === null) {
            try {
                $sequence = DocumentSequence::create([
                    'prefix' => 'INV',
                    'period' => $period,
                    'current_number' => 0,
                ]);
            } catch (\Throwable) {
                // Transaksi lain membuat baris lebih dulu — ambil dengan lock.
                $sequence = DocumentSequence::query()
                    ->where('prefix', 'INV')
                    ->where('period', $period)
                    ->lockForUpdate()
                    ->firstOrFail();
            }
        }

        $sequence->current_number++;
        $sequence->save();

        return sprintf('INV/%s/%04d', $period, $sequence->current_number);
    }
}
