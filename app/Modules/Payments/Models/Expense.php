<?php

namespace App\Modules\Payments\Models;

use App\Modules\Auth\Models\User;
use App\Modules\Clients\Models\Client;
use App\Modules\Vendors\Models\Vendor;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * Pengeluaran/biaya operasional (tabel expenses) — dasar Rekap Kas (M3-06).
 *
 * client_id NULL = biaya global (bukan milik satu klien).
 */
class Expense extends Model
{
    use HasFactory;

    protected $table = 'expenses';

    /**
     * @var list<string>
     */
    protected $fillable = [
        'client_id',
        'vendor_id',
        'category',
        'description',
        'amount',
        'incurred_at',
        'recorded_by',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'incurred_at' => 'date',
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

    /** @return BelongsTo<User, $this> */
    public function recordedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'recorded_by');
    }
}
