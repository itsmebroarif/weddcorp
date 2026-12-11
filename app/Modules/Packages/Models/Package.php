<?php

namespace App\Modules\Packages\Models;

use App\Core\Traits\Auditable;
use App\Modules\Auth\Models\User;
use App\Modules\Clients\Models\Client;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

/**
 * Paket layanan wedding organizer (tabel packages) — prd.md M2-02.
 *
 * cost_price & selling_price adalah agregat dari items (PackageService::recalculate).
 * Paket nonaktif tidak muncul di pilihan klien.
 */
class Package extends Model
{
    use Auditable;
    use HasFactory;
    use SoftDeletes;

    /**
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'slug',
        'description',
        'cost_price',
        'selling_price',
        'thumbnail',
        'is_active',
        'created_by',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'is_active' => 'boolean',
        ];
    }

    protected array $auditableAttributes = ['name', 'selling_price', 'is_active'];

    /** @return HasMany<PackageItem, $this> */
    public function items(): HasMany
    {
        return $this->hasMany(PackageItem::class)->orderBy('sort_order')->orderBy('id');
    }

    /** @return BelongsTo<User, $this> */
    public function createdBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    /** @return HasMany<Client, $this> */
    public function clients(): HasMany
    {
        return $this->hasMany(Client::class);
    }

    public function margin(): float
    {
        return (float) $this->selling_price - (float) $this->cost_price;
    }

    public function marginPercent(): float
    {
        $selling = (float) $this->selling_price;

        return $selling > 0 ? round($this->margin() / $selling * 100, 2) : 0.0;
    }
}
