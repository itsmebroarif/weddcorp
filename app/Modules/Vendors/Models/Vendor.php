<?php

namespace App\Modules\Vendors\Models;

use App\Core\Traits\Auditable;
use App\Modules\Clients\Models\ClientVendor;
use App\Modules\Packages\Models\ServiceItem;
use App\Modules\Payments\Models\Expense;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

/**
 * Vendor rekanan (tabel vendors) — prd.md M5-04.
 */
class Vendor extends Model
{
    use Auditable;
    use HasFactory;
    use SoftDeletes;

    /**
     * @var list<string>
     */
    protected $fillable = [
        'vendor_category_id',
        'name',
        'contact_person',
        'phone',
        'email',
        'address',
        'city',
        'bank_name',
        'bank_account',
        'bank_holder',
        'website',
        'rating',
        'notes',
        'is_active',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'rating' => 'integer',
            'is_active' => 'boolean',
        ];
    }

    protected array $auditableAttributes = ['name', 'vendor_category_id', 'is_active'];

    /** @return BelongsTo<VendorCategory, $this> */
    public function category(): BelongsTo
    {
        return $this->belongsTo(VendorCategory::class, 'vendor_category_id');
    }

    /** @return HasMany<ServiceItem, $this> */
    public function serviceItems(): HasMany
    {
        return $this->hasMany(ServiceItem::class);
    }

    /** @return HasMany<ClientVendor, $this> */
    public function clientAssignments(): HasMany
    {
        return $this->hasMany(ClientVendor::class);
    }

    /** @return HasMany<Expense, $this> */
    public function expenses(): HasMany
    {
        return $this->hasMany(Expense::class);
    }
}
