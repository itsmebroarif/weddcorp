<?php

namespace App\Modules\Payments\Http\Controllers;

use App\Core\Http\Controllers\Controller;
use App\Modules\Clients\Models\Client;
use App\Modules\Payments\Http\Requests\StorePaymentTermRequest;
use App\Modules\Payments\Http\Requests\UpdatePaymentTermRequest;
use App\Modules\Payments\Models\PaymentTerm;
use App\Modules\Payments\Services\PaymentService;
use Illuminate\Http\RedirectResponse;

/**
 * Termin pembayaran per klien (prd.md M5-06).
 */
class PaymentTermController extends Controller
{
    public function __construct(private readonly PaymentService $payments) {}

    public function store(Client $client, StorePaymentTermRequest $request): RedirectResponse
    {
        $client->paymentTerms()->create($request->validated());

        session()->flash('success', 'Termin pembayaran berhasil ditambahkan.');

        return redirect()->back();
    }

    public function update(PaymentTerm $paymentTerm, UpdatePaymentTermRequest $request): RedirectResponse
    {
        $paymentTerm->fill($request->validated());
        $paymentTerm->save();

        // Nominal termin berubah → status diturunkan ulang dari pembayaran.
        $this->payments->recalculateTerm($paymentTerm);

        session()->flash('success', 'Termin pembayaran berhasil diperbarui.');

        return redirect()->back();
    }

    public function destroy(PaymentTerm $paymentTerm): RedirectResponse
    {
        $this->authorize('payments.manage');

        // Pembayaran terkait tetap ada (FK nullOnDelete).
        $paymentTerm->delete();

        session()->flash('success', 'Termin pembayaran berhasil dihapus.');

        return redirect()->back();
    }
}
