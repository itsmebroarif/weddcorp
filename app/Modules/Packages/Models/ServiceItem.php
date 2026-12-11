<?php

namespace App\Modules\Packages\Models;

use App\Core\Enums\ServiceUnit;
use App\Core\Traits\Auditable;
use App\Modules\Clients\Models\ClientPackageItem;
use App\Modules\Vendors\Models\Vendor;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

/**
 * Katalog jasa/layanan (tabel service_items) — prd.md M2-01.
 *
 * cost_price = HPP, selling_price = harga jual. Menjadi sumber data
 * package_items dan snapshot client_package_items.
 */
class ServiceItem extends Model
{
    use Auditable;
    use HasFactory;
    use SoftDeletes;

    /**
     * @var list<string>
     */
    protected $fillable = [
        'vendor_id',
        'name',
        'sku',
        'category',
        'unit',
        'cost_price',
        'selling_price',
        'description',
        'is_active',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'unit' => ServiceUnit::class,
            'is_active' => 'boolean',
        ];
    }

    protected array $auditableAttributes = ['name', 'cost_price', 'selling_price', 'is_active'];

    /** @return BelongsTo<Vendor, $this> */
    public function vendor(): BelongsTo
    {
        return $this->belongsTo(Vendor::class);
    }

    /** @return HasMany<PackageItem, $this> */
    public function packageItems(): HasMany
    {
        return $this->hasMany(PackageItem::class);
    }

    /** @return HasMany<ClientPackageItem, $this> */
    public function clientPackageItems(): HasMany
    {
        return $this->hasMany(ClientPackageItem::class);
    }

    public function margin(): float
    {
        return (float) $this->selling_price - (float) $this->cost_price;
    }
}
