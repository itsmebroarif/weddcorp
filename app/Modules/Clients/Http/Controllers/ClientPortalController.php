<?php

namespace App\Modules\Clients\Http\Controllers;

use App\Core\Enums\PaymentStatus;
use App\Core\Http\Controllers\Controller;
use App\Core\Support\Rupiah;
use App\Modules\Clients\Models\Client;
use App\Modules\Payments\Models\Payment;
use Illuminate\View\View;

/**
 * Portal klien publik via UUID v4 (prd.md M5-11).
 *
 * HANYA data aman: tanpa HPP/margin/total_cost/cost_price.
 * UUID salah → 404.
 */
class ClientPortalController extends Controller
{
    public function show(string $uuid): View
    {
        /** @var Client $client */
        $client = Client::query()->where('uuid', $uuid)->firstOrFail();

        $client->load([
            'package:id,name,selling_price',
            'paymentTerms',
            'rundowns:id,client_id,title,start_time,end_time,location',
            'packageItems:id,client_id,name,qty,selling_price,discount,total_price,type,sort_order',
            'payments' => fn ($query) => $query
                ->where('status', '!=', PaymentStatus::Void->value)
                ->orderBy('paid_at'),
        ]);

        $totalPaid = (float) Payment::query()
            ->where('client_id', $client->id)
            ->where('status', PaymentStatus::Paid)
            ->sum('amount');

        $totalBudget = (float) $client->total_budget;

        $payload = [
            'client' => [
                'uuid' => $client->uuid,
                'groom_name' => $client->groom_name,
                'bride_name' => $client->bride_name,
                'full_name' => $client->fullName(),
                'wedding_date' => $client->wedding_date?->toDateString(),
                'wedding_date_label' => $client->wedding_date?->locale('id')->isoFormat('D MMMM YYYY'),
                'venue_name' => $client->venue_name,
                'guest_count' => $client->guest_count,
                'status' => $client->status?->value,
                'status_label' => $client->status?->label(),
                'package_name' => $client->package?->name,
                'package_price' => (float) ($client->package?->selling_price ?? 0),
                'total_budget' => $totalBudget,
                'total_paid' => $totalPaid,
                'outstanding' => max(0, $totalBudget - $totalPaid),
            ],
            'paymentTerms' => $client->paymentTerms->map(fn ($term): array => [
                'label' => $term->label,
                'sequence' => $term->sequence,
                'amount' => (float) $term->amount,
                'amount_label' => Rupiah::format($term->amount),
                'paid_amount' => (float) $term->paid_amount,
                'paid_amount_label' => Rupiah::format($term->paid_amount),
                'status' => $term->status?->value,
                'status_label' => $term->status?->label(),
                'due_date' => $term->due_date?->toDateString(),
            ])->values(),
            'payments' => $client->payments->map(fn ($payment): array => [
                'invoice_number' => $payment->invoice_number,
                'amount' => (float) $payment->amount,
                'amount_label' => Rupiah::format($payment->amount),
                'paid_at' => $payment->paid_at?->toDateTimeString(),
            ])->values(),
            'rundown' => $client->rundowns->map(fn ($item): array => [
                'title' => $item->title,
                'start_time' => $item->start_time?->toDateTimeString(),
                'end_time' => $item->end_time?->toDateTimeString(),
                'location' => $item->location,
            ])->values(),
            'packageItems' => $client->packageItems->map(fn ($item): array => [
                'name' => $item->name,
                'qty' => (float) $item->qty,
                'selling_price' => (float) $item->selling_price,
                'selling_price_label' => Rupiah::format($item->selling_price),
                'total_price' => (float) $item->total_price,
                'total_price_label' => Rupiah::format($item->total_price),
            ])->values(),
        ];

        return view('clients.portal', $payload);
    }
}
