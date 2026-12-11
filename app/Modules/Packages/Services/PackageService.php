<?php

namespace App\Modules\Packages\Services;

use App\Core\Enums\ClientPackageItemType;
use App\Core\Enums\ServiceUnit;
use App\Core\Exceptions\DomainException;
use App\Modules\Auth\Models\User;
use App\Modules\Clients\Models\Client;
use App\Modules\Clients\Models\ClientPackageItem;
use App\Modules\Clients\Services\ClientService;
use App\Modules\Packages\Events\ClientPackageChanged;
use App\Modules\Packages\Models\Package;
use Illuminate\Support\Facades\DB;

/**
 * Logika paket: builder item, kalkulasi agregat, snapshot ke klien
 * (kontrak prd.md B2 — signature wajib dipatuhi).
 */
class PackageService
{
    public function __construct(private readonly ClientService $clientService) {}

    /**
     * Replace seluruh baris item paket lalu hitung ulang agregat.
     *
     * @param  array<int, array{service_item_id: int|int-string, qty?: int|float|string, custom_price?: int|float|string|null, sort_order?: int}>  $rows
     */
    public function saveItems(Package $package, array $rows): Package
    {
        return DB::transaction(function () use ($package, $rows): Package {
            $package->items()->delete();

            foreach (array_values($rows) as $index => $row) {
                $package->items()->create([
                    'service_item_id' => $row['service_item_id'],
                    'qty' => $row['qty'] ?? 1,
                    'custom_price' => $row['custom_price'] ?? null,
                    'sort_order' => $row['sort_order'] ?? $index,
                ]);
            }

            $package->load('items.serviceItem');

            return $this->recalculate($package);
        });
    }

    /**
     * Hitung ulang cost_price & selling_price agregat dari baris item.
     */
    public function recalculate(Package $package): Package
    {
        $package->loadMissing('items.serviceItem');

        $cost = 0.0;
        $selling = 0.0;

        foreach ($package->items as $item) {
            $cost += $item->effectiveCostPrice() * (float) $item->qty;
            $selling += $item->effectiveSellingPrice() * (float) $item->qty;
        }

        $package->update([
            'cost_price' => round($cost, 2),
            'selling_price' => round($selling, 2),
        ]);

        return $package;
    }

    /**
     * Terapkan paket ke klien: salin item sebagai SNAPSHOT beku
     * (prd.md M2-05 — ubah master tidak mengubah klien lama).
     */
    public function applyToClient(Package $package, Client $client, User $actor): Client
    {
        if (! $package->is_active) {
            throw DomainException::because('Paket tidak aktif dan tidak bisa diterapkan ke klien.');
        }

        DB::transaction(function () use ($package, $client): void {
            // Paket lama (bila ada) diganti agar penerapan ulang tidak menumpuk.
            $client->packageItems()
                ->where('type', ClientPackageItemType::Package)
                ->delete();

            $rows = $package->items()->with('serviceItem')->get();

            foreach ($rows as $index => $row) {
                $serviceItem = $row->serviceItem;

                if ($serviceItem === null) {
                    continue;
                }

                $unit = $serviceItem->unit instanceof ServiceUnit
                    ? $serviceItem->unit->value
                    : $serviceItem->unit;

                $item = new ClientPackageItem([
                    'client_id' => $client->id,
                    'service_item_id' => $serviceItem->id,
                    'package_item_id' => $row->id,
                    'name' => $serviceItem->name,
                    'category' => $serviceItem->category,
                    'unit' => $unit,
                    'type' => ClientPackageItemType::Package,
                    'qty' => $row->qty,
                    'cost_price' => $serviceItem->cost_price,
                    'selling_price' => $row->effectiveSellingPrice(),
                    'discount' => 0,
                    'sort_order' => $row->sort_order ?? $index,
                ]);

                $item->recalculateTotals();
                $item->save();
            }

            $this->clientService->recalculateTotals($client);
        });

        $client->refresh();

        event(new ClientPackageChanged($client, $package));

        return $client;
    }

    /**
     * Tambah baris add-on / diskon per klien (prd.md M2-06).
     *
     * @param  array<string, mixed>  $data
     */
    public function addClientItem(Client $client, array $data): ClientPackageItem
    {
        $type = isset($data['type']) && $data['type'] instanceof ClientPackageItemType
            ? $data['type']
            : ClientPackageItemType::from($data['type'] ?? ClientPackageItemType::AddOn->value);

        if ($type === ClientPackageItemType::Package) {
            throw DomainException::because('Baris paket dibuat lewat penerapan paket, bukan tambahan manual.');
        }

        $item = new ClientPackageItem([
            'client_id' => $client->id,
            'service_item_id' => $data['service_item_id'] ?? null,
            'name' => $data['name'],
            'category' => $data['category'] ?? null,
            'unit' => $data['unit'] ?? null,
            'type' => $type,
            'qty' => $data['qty'] ?? 1,
            'sort_order' => $data['sort_order'] ?? 0,
        ]);

        if ($type === ClientPackageItemType::Discount) {
            $item->selling_price = 0;
            $item->cost_price = 0;
            $item->discount = (float) ($data['discount'] ?? $data['amount'] ?? 0);
        } else {
            $item->selling_price = (float) ($data['selling_price'] ?? 0);
            $item->cost_price = (float) ($data['cost_price'] ?? 0);
            $item->discount = 0;
        }

        $item->recalculateTotals();
        $item->save();

        $this->clientService->recalculateTotals($client);

        return $item;
    }

    public function removeClientItem(Client $client, ClientPackageItem $item): void
    {
        $item->delete();

        $this->clientService->recalculateTotals($client);
    }
}
