<?php

namespace App\Modules\Vendors\Http\Controllers;

use App\Core\Http\Controllers\Controller;
use App\Modules\Vendors\Http\Requests\StoreVendorRequest;
use App\Modules\Vendors\Http\Requests\UpdateVendorRequest;
use App\Modules\Vendors\Models\Vendor;
use App\Modules\Vendors\Models\VendorCategory;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

/**
 * CRUD Vendor (prd.md M5-04).
 */
class VendorController extends Controller
{
    public function index(Request $request): View
    {
        $this->authorize('vendors.view');

        $vendors = Vendor::query()
            ->with('category:id,name')
            ->when($request->filled('q'), function ($query) use ($request): void {
                $like = '%'.$request->query('q').'%';
                $query->where(fn ($q) => $q->where('name', 'like', $like)->orWhere('contact_person', 'like', $like));
            })
            ->when($request->filled('category'), function ($query) use ($request): void {
                $query->where('vendor_category_id', $request->query('category'));
            })
            ->when($request->filled('is_active'), function ($query) use ($request): void {
                $query->where('is_active', $request->boolean('is_active'));
            })
            ->orderBy('name')
            ->paginate(15)
            ->withQueryString();

        return view('vendors.index', [
            'vendors' => $vendors,
            'filters' => $request->only(['q', 'category', 'is_active']),
            'categories' => VendorCategory::query()->orderBy('sort_order')->orderBy('name')->get(),
        ]);
    }

    public function create(): View
    {
        $this->authorize('vendors.manage');

        return view('vendors.create', [
            'categories' => VendorCategory::query()->orderBy('sort_order')->orderBy('name')->get(),
        ]);
    }

    public function store(StoreVendorRequest $request): RedirectResponse
    {
        Vendor::create($request->validated());

        session()->flash('success', 'Vendor berhasil ditambahkan.');

        return redirect()->route('vendors.index');
    }

    public function edit(Vendor $vendor): View
    {
        $this->authorize('vendors.manage');

        return view('vendors.edit', [
            'vendor' => $vendor,
            'categories' => VendorCategory::query()->orderBy('sort_order')->orderBy('name')->get(),
        ]);
    }

    public function update(Vendor $vendor, UpdateVendorRequest $request): RedirectResponse
    {
        $vendor->update($request->validated());

        session()->flash('success', 'Vendor berhasil diperbarui.');

        return redirect()->route('vendors.index');
    }

    public function destroy(Vendor $vendor): RedirectResponse
    {
        $this->authorize('vendors.manage');

        $vendor->delete();

        session()->flash('success', 'Vendor berhasil dihapus.');

        return redirect()->route('vendors.index');
    }
}
