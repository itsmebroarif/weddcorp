<?php

namespace App\Modules\Payments\Http\Controllers;

use App\Core\Enums\PaymentMethod;
use App\Core\Enums\PaymentStatus;
use App\Core\Exceptions\DomainException;
use App\Core\Http\Controllers\Controller;
use App\Modules\Clients\Models\Client;
use App\Modules\Payments\Http\Requests\StorePaymentRequest;
use App\Modules\Payments\Http\Requests\UpdatePaymentRequest;
use App\Modules\Payments\Models\Expense;
use App\Modules\Payments\Models\Payment;
use App\Modules\Payments\Models\PaymentTerm;
use App\Modules\Payments\Services\PaymentService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

/**
 * Payment tracker: daftar, catat, ubah, void (prd.md M5-06/M5-07).
 */
class PaymentController extends Controller
{
    public function __construct(private readonly PaymentService $payments) {}

    public function index(Request $request): View
    {
        $this->authorize('payments.view');

        $query = Payment::query()
            ->with(['client:id,groom_name,bride_name,uuid', 'paymentTerm:id,label,sequence'])
            ->when($request->filled('q'), function ($query) use ($request): void {
                $like = '%'.$request->query('q').'%';
                $query->where(function ($q) use ($like): void {
                    $q->where('invoice_number', 'like', $like)
                        ->orWhereHas('client', fn ($client) => $client
                            ->where('groom_name', 'like', $like)
                            ->orWhere('bride_name', 'like', $like));
                });
            })
            ->when($request->filled('status'), function ($query) use ($request): void {
                $query->where('status', $request->query('status'));
            })
            ->when($request->filled('date_from'), function ($query) use ($request): void {
                $query->whereDate('paid_at', '>=', $request->query('date_from'));
            })
            ->when($request->filled('date_to'), function ($query) use ($request): void {
                $query->whereDate('paid_at', '<=', $request->query('date_to'));
            });

        $payments = $query->latest('paid_at')->paginate(15)->withQueryString();

        $totalMasuk = (float) Payment::query()
            ->where('status', PaymentStatus::Paid)
            ->sum('amount');
        $totalKeluar = (float) Expense::query()->sum('amount');
        $piutang = max(0, (float) Client::query()->sum('total_budget') - $totalMasuk);

        return view('payments.index', [
            'payments' => $payments,
            'filters' => $request->only(['q', 'status', 'date_from', 'date_to']),
            'totalMasuk' => $totalMasuk,
            'totalKeluar' => $totalKeluar,
            'piutang' => $piutang,
            'statuses' => PaymentStatus::cases(),
            'methods' => PaymentMethod::cases(),
            'clients' => Client::query()->orderBy('groom_name')->get(['id', 'groom_name', 'bride_name']),
        ]);
    }

    public function store(StorePaymentRequest $request): RedirectResponse
    {
        try {
            $payment = $this->payments->record($request->validated(), $request->user());
        } catch (DomainException $exception) {
            session()->flash('error', $exception->getMessage());

            return redirect()->back()->withInput();
        }

        session()->flash('success', 'Pembayaran berhasil dicatat. Invoice: '.$payment->invoice_number);

        return redirect()->back();
    }

    public function update(Payment $payment, UpdatePaymentRequest $request): RedirectResponse
    {
        $oldTermId = $payment->payment_term_id;

        $payment->fill($request->validated());
        $payment->save();

        $newTermId = $payment->payment_term_id;

        if ($oldTermId !== $newTermId) {
            foreach (array_unique(array_filter([$oldTermId, $newTermId])) as $termId) {
                $term = PaymentTerm::query()->find($termId);

                if ($term !== null) {
                    $this->payments->recalculateTerm($term);
                }
            }
        }

        session()->flash('success', 'Pembayaran berhasil diperbarui.');

        return redirect()->back();
    }

    public function destroy(Payment $payment): RedirectResponse
    {
        $this->authorize('payments.manage');

        $termId = $payment->payment_term_id;

        $payment->delete();

        if ($termId !== null) {
            $term = PaymentTerm::query()->find($termId);

            if ($term !== null) {
                $this->payments->recalculateTerm($term);
            }
        }

        session()->flash('success', 'Pembayaran berhasil dihapus.');

        return redirect()->back();
    }

    public function voidPayment(Payment $payment): RedirectResponse
    {
        $this->authorize('payments.manage');

        $this->payments->void($payment, request()->user());

        session()->flash('success', 'Pembayaran berhasil dibatalkan (void).');

        return redirect()->back();
    }
}
