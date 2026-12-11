<?php

namespace App\Modules\Clients\Models;

use App\Core\Enums\VendorAssignmentStatus;
use App\Modules\Auth\Models\User;
use App\Modules\Packages\Models\ServiceItem;
use App\Modules\Vendors\Models\Vendor;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * Penugasan vendor ke klien (prd.md M5-05, tabel client_vendors).
 *
 * agreed_price = harga sepakat; paid_amount = yang sudah dibayarkan ke vendor;
 * sisa utang vendor = agreed_price − paid_amount.
 */
class ClientVendor extends Model
{
    use HasFactory;

    protected $table = 'client_vendors';

    /**
     * @var list<string>
     */
    protected $fillable = [
        'client_id',
        'vendor_id',
        'service_item_id',
        'title',
        'agreed_price',
        'paid_amount',
        'status',
        'due_date',
        'assigned_by',
        'notes',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'status' => VendorAssignmentStatus::class,
            'due_date' => 'date',
        ];
    }

    /** @return BelongsTo<Client, $this> */
    public function client(): BelongsTo
    {
        return $this->belongsTo(Client::class);
    }

    /** @return BelongsTo<Vendor, $this> */
    public function vendor(): BelongsTo
    {
        return $this->belongsTo(Vendor::class);
    }

    /** @return BelongsTo<ServiceItem, $this> */
    public function serviceItem(): BelongsTo
    {
        return $this->belongsTo(ServiceItem::class);
    }

    /** @return BelongsTo<User, $this> */
    public function assignedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'assigned_by');
    }

    public function remainingPayable(): float
    {
        return max(0, (float) $this->agreed_price - (float) $this->paid_amount);
    }
}
