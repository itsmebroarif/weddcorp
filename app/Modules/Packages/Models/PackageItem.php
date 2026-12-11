<?php

namespace App\Modules\Packages\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * Komposisi baris dalam paket (tabel package_items).
 *
 * custom_price NULL → memakai service_items.selling_price saat kalkulasi.
 * Baris ini relasional (ikut berubah saat builder paket disimpan);
 * snapshot beku ada di client_package_items.
 */
class PackageItem extends Model
{
    use HasFactory;

    protected $table = 'package_items';

    /**
     * @var list<string>
     */
    protected $fillable = [
        'package_id',
        'service_item_id',
        'qty',
        'custom_price',
        'sort_order',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'qty' => 'decimal:2',
            'sort_order' => 'integer',
        ];
    }

    /** @return BelongsTo<Package, $this> */
    public function package(): BelongsTo
    {
        return $this->belongsTo(Package::class);
    }

    /** @return BelongsTo<ServiceItem, $this> */
    public function serviceItem(): BelongsTo
    {
        return $this->belongsTo(ServiceItem::class);
    }

    /**
     * Harga jual efektif baris (custom_price bila diisi).
     */
    public function effectiveSellingPrice(): float
    {
        if ($this->custom_price !== null) {
            return (float) $this->custom_price;
        }

        return (float) ($this->serviceItem?->selling_price ?? 0);
    }

    public function effectiveCostPrice(): float
    {
        return (float) ($this->serviceItem?->cost_price ?? 0);
    }

    public function lineTotal(): float
    {
        return round($this->effectiveSellingPrice() * (float) $this->qty, 2);
    }
}
