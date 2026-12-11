<?php

namespace App\Modules\Vendors\Http\Controllers;

use App\Core\Http\Controllers\Controller;
use App\Modules\Vendors\Http\Requests\StoreVendorCategoryRequest;
use App\Modules\Vendors\Http\Requests\UpdateVendorCategoryRequest;
use App\Modules\Vendors\Models\VendorCategory;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\View\View;

/**
 * CRUD Kategori Vendor (prd.md M5-04).
 */
class VendorCategoryController extends Controller
{
    public function index(Request $request): View
    {
        $this->authorize('vendors.view');

        $categories = VendorCategory::query()
            ->withCount('vendors')
            ->when($request->filled('q'), function ($query) use ($request): void {
                $query->where('name', 'like', '%'.$request->query('q').'%');
            })
            ->orderBy('sort_order')
            ->orderBy('name')
            ->paginate(15)
            ->withQueryString();

        return view('vendor-categories.index', [
            'categories' => $categories,
            'filters' => $request->only(['q']),
        ]);
    }

    public function create(): View
    {
        $this->authorize('vendors.manage');

        return view('vendor-categories.create');
    }

    public function store(StoreVendorCategoryRequest $request): RedirectResponse
    {
        $data = $request->validated();
        $data['slug'] = $this->uniqueSlug($data['name']);

        VendorCategory::create($data);

        session()->flash('success', 'Kategori vendor berhasil ditambahkan.');

        return redirect()->route('vendor-categories.index');
    }

    public function edit(VendorCategory $vendorCategory): View
    {
        $this->authorize('vendors.manage');

        return view('vendor-categories.edit', [
            'category' => $vendorCategory,
        ]);
    }

    public function update(VendorCategory $vendorCategory, UpdateVendorCategoryRequest $request): RedirectResponse
    {
        $data = $request->validated();
        $data['slug'] = $this->uniqueSlug($data['name'], $vendorCategory);

        $vendorCategory->update($data);

        session()->flash('success', 'Kategori vendor berhasil diperbarui.');

        return redirect()->route('vendor-categories.index');
    }

    public function destroy(VendorCategory $vendorCategory): RedirectResponse
    {
        $this->authorize('vendors.manage');

        if ($vendorCategory->vendors()->exists()) {
            session()->flash('error', 'Kategori masih dipakai vendor');

            return redirect()->back();
        }

        $vendorCategory->delete();

        session()->flash('success', 'Kategori vendor berhasil dihapus.');

        return redirect()->route('vendor-categories.index');
    }

    private function uniqueSlug(string $name, ?VendorCategory $ignore = null): string
    {
        $base = Str::slug($name) ?: 'kategori';
        $slug = $base;
        $suffix = 1;

        while (
            VendorCategory::query()
                ->where('slug', $slug)
                ->when($ignore !== null, fn ($query) => $query->where('id', '!=', $ignore->getKey()))
                ->exists()
        ) {
            $suffix++;
            $slug = $base.'-'.$suffix;
        }

        return $slug;
    }
}
