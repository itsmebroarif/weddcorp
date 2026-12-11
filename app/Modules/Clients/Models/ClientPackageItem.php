<?php

namespace App\Modules\Clients\Models;

use App\Core\Enums\ClientPackageItemType;
use App\Modules\Packages\Models\PackageItem;
use App\Modules\Packages\Models\ServiceItem;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * SNAPSHOT item paket per klien (prd.md M2-05 — aturan emas).
 *
 * Harga & nama disalin saat item ditambahkan; perubahan master paket /
 * service item TIDAK mengubah baris ini. total_price = (selling_price × qty)
 * − discount; total_cost = cost_price × qty.
 */
class ClientPackageItem extends Model
{
    use HasFactory;

    protected $table = 'client_package_items';

    /**
     * @var list<string>
     */
    protected $fillable = [
        'client_id',
        'service_item_id',
        'package_item_id',
        'name',
        'category',
        'unit',
        'type',
        'qty',
        'cost_price',
        'selling_price',
        'discount',
        'total_price',
        'total_cost',
        'sort_order',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'type' => ClientPackageItemType::class,
            'qty' => 'decimal:2',
            'sort_order' => 'integer',
        ];
    }

    /** @return BelongsTo<Client, $this> */
    public function client(): BelongsTo
    {
        return $this->belongsTo(Client::class);
    }

    /** @return BelongsTo<ServiceItem, $this> */
    public function serviceItem(): BelongsTo
    {
        return $this->belongsTo(ServiceItem::class);
    }

    /** @return BelongsTo<PackageItem, $this> */
    public function packageItem(): BelongsTo
    {
        return $this->belongsTo(PackageItem::class);
    }

    /**
     * Hitung ulang total baris dari komponen harga (dipanggil service).
     */
    public function recalculateTotals(): void
    {
        $qty = (float) $this->qty;
        $discount = (float) $this->discount;

        $this->total_price = round(((float) $this->selling_price * $qty) - $discount, 2);
        $this->total_cost = round((float) $this->cost_price * $qty, 2);
    }
}
