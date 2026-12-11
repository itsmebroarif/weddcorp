<?php

namespace App\Modules\Payments\Http\Controllers;

use App\Core\Http\Controllers\Controller;
use App\Modules\Clients\Models\Client;
use App\Modules\Payments\Http\Requests\StoreExpenseRequest;
use App\Modules\Payments\Http\Requests\UpdateExpenseRequest;
use App\Modules\Payments\Models\Expense;
use App\Modules\Vendors\Models\Vendor;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

/**
 * Pengeluaran/biaya operasional (prd.md M3-06 — Rekap Kas).
 */
class ExpenseController extends Controller
{
    public function index(Request $request): View
    {
        $this->authorize('payments.view');

        $expenses = Expense::query()
            ->with(['client:id,groom_name,bride_name', 'vendor:id,name'])
            ->when($request->filled('category'), function ($query) use ($request): void {
                $query->where('category', $request->query('category'));
            })
            ->when($request->filled('date_from'), function ($query) use ($request): void {
                $query->whereDate('incurred_at', '>=', $request->query('date_from'));
            })
            ->when($request->filled('date_to'), function ($query) use ($request): void {
                $query->whereDate('incurred_at', '<=', $request->query('date_to'));
            })
            ->latest('incurred_at')
            ->paginate(15)
            ->withQueryString();

        return view('expenses.index', [
            'expenses' => $expenses,
            'filters' => $request->only(['category', 'date_from', 'date_to']),
            'categories' => $this->categories(),
            'clients' => Client::query()->orderBy('groom_name')->get(['id', 'groom_name', 'bride_name']),
            'vendors' => Vendor::query()->where('is_active', true)->orderBy('name')->get(['id', 'name']),
        ]);
    }

    public function create(): View
    {
        $this->authorize('payments.manage');

        return view('expenses.create', [
            'categories' => $this->categories(),
            'clients' => Client::query()->orderBy('groom_name')->get(['id', 'groom_name', 'bride_name']),
            'vendors' => Vendor::query()->where('is_active', true)->orderBy('name')->get(['id', 'name']),
        ]);
    }

    public function store(StoreExpenseRequest $request): RedirectResponse
    {
        $data = $request->validated();
        $data['recorded_by'] = $request->user()?->id;

        Expense::create($data);

        session()->flash('success', 'Biaya berhasil ditambahkan.');

        return redirect()->route('expenses.index');
    }

    public function edit(Expense $expense): View
    {
        $this->authorize('payments.manage');

        return view('expenses.edit', [
            'expense' => $expense,
            'categories' => $this->categories(),
            'clients' => Client::query()->orderBy('groom_name')->get(['id', 'groom_name', 'bride_name']),
            'vendors' => Vendor::query()->where('is_active', true)->orderBy('name')->get(['id', 'name']),
        ]);
    }

    public function update(Expense $expense, UpdateExpenseRequest $request): RedirectResponse
    {
        $expense->update($request->validated());

        session()->flash('success', 'Biaya berhasil diperbarui.');

        return redirect()->route('expenses.index');
    }

    public function destroy(Expense $expense): RedirectResponse
    {
        $this->authorize('payments.manage');

        $expense->delete();

        session()->flash('success', 'Biaya berhasil dihapus.');

        return redirect()->route('expenses.index');
    }

    /**
     * @return list<string>
     */
    private function categories(): array
    {
        return ['Sewa', 'Catering', 'Transportasi', 'Gaji Tim', 'Marketing', 'Lainnya'];
    }
}
