<?php

namespace App\Modules\Packages\Http\Controllers;

use App\Core\Exceptions\DomainException;
use App\Core\Http\Controllers\Controller;
use App\Modules\Clients\Models\Client;
use App\Modules\Packages\Http\Requests\ApplyPackageRequest;
use App\Modules\Packages\Http\Requests\SavePackageItemsRequest;
use App\Modules\Packages\Http\Requests\StorePackageRequest;
use App\Modules\Packages\Http\Requests\UpdatePackageRequest;
use App\Modules\Packages\Models\Package;
use App\Modules\Packages\Models\ServiceItem;
use App\Modules\Packages\Services\PackageService;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Collection as EloquentCollection;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\View\View;

/**
 * CRUD Paket + package builder + penerapan ke klien (prd.md M2).
 */
class PackageController extends Controller
{
    public function __construct(private readonly PackageService $packages) {}

    public function index(Request $request): View
    {
        $this->authorize('packages.view');

        $packages = Package::query()
            ->withCount('items')
            ->when($request->filled('q'), function ($query) use ($request): void {
                $query->where('name', 'like', '%'.$request->query('q').'%');
            })
            ->when($request->filled('is_active'), function ($query) use ($request): void {
                $query->where('is_active', $request->boolean('is_active'));
            })
            ->latest('id')
            ->paginate(15)
            ->withQueryString();

        return view('packages.index', [
            'packages' => $packages,
            'filters' => $request->only(['q', 'is_active']),
        ]);
    }

    public function create(): View
    {
        $this->authorize('packages.manage');

        return view('packages.create', [
            'serviceItems' => $this->activeServiceItems(),
        ]);
    }

    public function store(StorePackageRequest $request): RedirectResponse
    {
        $data = $request->validated();
        $data['slug'] = $this->uniqueSlug($data['name']);
        $data['is_active'] = $request->boolean('is_active');
        $data['created_by'] = $request->user()?->id;

        $package = Package::create($data);

        session()->flash('success', 'Paket berhasil ditambahkan.');

        return redirect()->route('packages.edit', $package);
    }

    public function show(Package $package): View
    {
        $this->authorize('packages.view');

        $package->load(['items.serviceItem', 'createdBy']);

        return view('packages.show', [
            'package' => $package,
        ]);
    }

    public function edit(Package $package): View
    {
        $this->authorize('packages.manage');

        $package->load('items.serviceItem');

        return view('packages.edit', [
            'package' => $package,
            'serviceItems' => $this->activeServiceItems(),
        ]);
    }

    public function update(Package $package, UpdatePackageRequest $request): RedirectResponse
    {
        $data = $request->validated();
        $data['slug'] = $this->uniqueSlug($data['name'], $package);
        $data['is_active'] = $request->boolean('is_active');

        $package->update($data);

        session()->flash('success', 'Paket berhasil diperbarui.');

        return redirect()->route('packages.edit', $package);
    }

    public function destroy(Package $package): RedirectResponse
    {
        $this->authorize('packages.manage');

        $package->delete();

        session()->flash('success', 'Paket berhasil dihapus.');

        return redirect()->route('packages.index');
    }

    /**
     * Simpan isi package builder (replace + hitung ulang).
     */
    public function saveItems(Package $package, SavePackageItemsRequest $request): RedirectResponse
    {
        $this->packages->saveItems($package, $request->validated('rows'));

        session()->flash('success', 'Item paket berhasil disimpan.');

        return redirect()->back();
    }

    /**
     * Terapkan paket ke klien (snapshot).
     */
    public function applyToClient(Client $client, ApplyPackageRequest $request): RedirectResponse
    {
        /** @var Package $package */
        $package = Package::query()->findOrFail($request->validated('package_id'));

        try {
            $this->packages->applyToClient($package, $client, $request->user());
        } catch (DomainException $exception) {
            session()->flash('error', $exception->getMessage());

            return redirect()->route('clients.show', $client);
        }

        session()->flash('success', 'Paket berhasil diterapkan ke klien.');

        return redirect()->route('clients.show', $client);
    }

    /**
     * @return Collection<int, ServiceItem>
     */
    private function activeServiceItems(): EloquentCollection
    {
        return ServiceItem::query()
            ->where('is_active', true)
            ->orderBy('category')
            ->orderBy('name')
            ->get();
    }

    private function uniqueSlug(string $name, ?Package $ignore = null): string
    {
        $base = Str::slug($name) ?: 'paket';
        $slug = $base;
        $suffix = 1;

        while (
            Package::query()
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
