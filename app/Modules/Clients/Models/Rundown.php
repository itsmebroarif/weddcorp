<?php

namespace App\Modules\Clients\Models;

use App\Core\Enums\RundownStatus;
use App\Modules\Vendors\Models\Vendor;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * Rundown hari-H (prd.md M5-10). Urut berdasarkan start_time —
 * index komposit (client_id, start_time).
 */
class Rundown extends Model
{
    use HasFactory;

    protected $table = 'rundowns';

    /**
     * @var list<string>
     */
    protected $fillable = [
        'client_id',
        'vendor_id',
        'title',
        'description',
        'start_time',
        'end_time',
        'location',
        'responsible_person',
        'sort_order',
        'status',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'start_time' => 'datetime',
            'end_time' => 'datetime',
            'status' => RundownStatus::class,
            'sort_order' => 'integer',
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
}
