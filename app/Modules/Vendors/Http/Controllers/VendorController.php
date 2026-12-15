<?php

namespace App\Modules\Vendors\Http\Controllers;

use App\Core\Http\Controllers\Controller;
use App\Modules\Vendors\Http\Requests\StoreVendorRequest;
use App\Modules\Vendors\Http\Requests\UpdateVendorRequest;
use App\Modules\Vendors\Models\Vendor;
use App\Modules\Vendors\Models\VendorCategory;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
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
        [$data, $category] = $this->prepareVendorData($request->validated());

        Vendor::create($data);

        session()->flash('success', $category !== null && $category->wasRecentlyCreated
            ? 'Vendor berhasil ditambahkan. Kategori baru “'.$category->name.'” ikut ditambahkan.'
            : 'Vendor berhasil ditambahkan.');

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
        [$data, $category] = $this->prepareVendorData($request->validated());

        $vendor->update($data);

        session()->flash('success', $category !== null && $category->wasRecentlyCreated
            ? 'Vendor berhasil diperbarui. Kategori baru “'.$category->name.'” ikut ditambahkan.'
            : 'Vendor berhasil diperbarui.');

        return redirect()->route('vendors.index');
    }

    /**
     * Ubah input form menjadi data vendor: opsi "__new__" pada kategori
     * diterjemahkan menjadi kategori baru (firstOrCreate berdasarkan slug).
     *
     * @param  array<string, mixed>  $validated
     * @return array{0: array<string, mixed>, 1: ?VendorCategory}
     */
    private function prepareVendorData(array $validated): array
    {
        $newCategoryName = $validated['new_category_name'] ?? null;
        unset($validated['new_category_name']);

        $category = null;

        if (is_string($newCategoryName) && trim($newCategoryName) !== '') {
            $category = $this->categoryFromNewName($newCategoryName);
            $validated['vendor_category_id'] = $category->id;
        }

        return [$validated, $category];
    }

    private function categoryFromNewName(string $name): VendorCategory
    {
        $name = trim($name);
        $slug = Str::slug($name);

        if ($slug === '') {
            $slug = 'kategori-'.substr(hash('sha256', $name), 0, 8);
        }

        return VendorCategory::firstOrCreate(
            ['slug' => $slug],
            [
                'name' => $name,
                'sort_order' => (int) (VendorCategory::query()->max('sort_order') ?? 0) + 1,
            ],
        );
    }

    public function destroy(Vendor $vendor): RedirectResponse
    {
        $this->authorize('vendors.manage');

        $vendor->delete();

        session()->flash('success', 'Vendor berhasil dihapus.');

        return redirect()->route('vendors.index');
    }
}
