<?php

namespace App\Modules\Packages\Http\Controllers;

use App\Core\Enums\ServiceUnit;
use App\Core\Http\Controllers\Controller;
use App\Modules\Packages\Http\Requests\StoreServiceItemRequest;
use App\Modules\Packages\Http\Requests\UpdateServiceItemRequest;
use App\Modules\Packages\Models\ServiceItem;
use App\Modules\Vendors\Models\Vendor;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

/**
 * CRUD Service Item (prd.md M2-01).
 */
class ServiceItemController extends Controller
{
    public function index(Request $request): View
    {
        $this->authorize('packages.view');

        $serviceItems = ServiceItem::query()
            ->with('vendor:id,name')
            ->when($request->filled('q'), function ($query) use ($request): void {
                $like = '%'.$request->query('q').'%';
                $query->where(fn ($q) => $q->where('name', 'like', $like)->orWhere('sku', 'like', $like));
            })
            ->when($request->filled('category'), function ($query) use ($request): void {
                $query->where('category', $request->query('category'));
            })
            ->when($request->filled('is_active'), function ($query) use ($request): void {
                $query->where('is_active', $request->boolean('is_active'));
            })
            ->orderBy('name')
            ->paginate(15)
            ->withQueryString();

        return view('service-items.index', [
            'serviceItems' => $serviceItems,
            'filters' => $request->only(['q', 'category', 'is_active']),
            'categories' => $this->categories(),
            'vendors' => Vendor::query()->where('is_active', true)->orderBy('name')->get(),
        ]);
    }

    public function create(): View
    {
        $this->authorize('packages.manage');

        return view('service-items.create', [
            'vendors' => Vendor::query()->where('is_active', true)->orderBy('name')->get(),
            'categories' => $this->categories(),
            'units' => ServiceUnit::cases(),
        ]);
    }

    public function store(StoreServiceItemRequest $request): RedirectResponse
    {
        ServiceItem::create($request->validated());

        session()->flash('success', 'Service item berhasil ditambahkan.');

        return redirect()->route('service-items.index');
    }

    public function edit(ServiceItem $serviceItem): View
    {
        $this->authorize('packages.manage');

        return view('service-items.edit', [
            'serviceItem' => $serviceItem,
            'vendors' => Vendor::query()->where('is_active', true)->orderBy('name')->get(),
            'categories' => $this->categories(),
            'units' => ServiceUnit::cases(),
        ]);
    }

    public function update(ServiceItem $serviceItem, UpdateServiceItemRequest $request): RedirectResponse
    {
        $serviceItem->update($request->validated());

        session()->flash('success', 'Service item berhasil diperbarui.');

        return redirect()->route('service-items.index');
    }

    public function destroy(ServiceItem $serviceItem): RedirectResponse
    {
        $this->authorize('packages.manage');

        $serviceItem->delete();

        session()->flash('success', 'Service item berhasil dihapus.');

        return redirect()->route('service-items.index');
    }

    /**
     * @return list<string>
     */
    private function categories(): array
    {
        return ['Venue', 'Catering', 'Decoration', 'Dokumentasi', 'MC', 'Entertainment', 'Transportasi', 'Attire', 'Souvenir', 'Lainnya'];
    }
}
