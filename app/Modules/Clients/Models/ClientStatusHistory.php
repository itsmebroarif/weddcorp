<?php

namespace App\Modules\Clients\Models;

use App\Core\Enums\ClientStatus;
use App\Modules\Auth\Models\User;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * Riwayat perubahan pipeline klien (prd.md M5-03, tabel client_status_histories).
 */
class ClientStatusHistory extends Model
{
    use HasFactory;

    /** Tabel riwayat hanya memiliki created_at. */
    public const UPDATED_AT = null;

    protected $table = 'client_status_histories';

    /**
     * @var list<string>
     */
    protected $fillable = [
        'client_id',
        'from_status',
        'to_status',
        'changed_by',
        'notes',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'from_status' => ClientStatus::class,
            'to_status' => ClientStatus::class,
        ];
    }

    /** @return BelongsTo<Client, $this> */
    public function client(): BelongsTo
    {
        return $this->belongsTo(Client::class);
    }

    /** @return BelongsTo<User, $this> */
    public function changedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'changed_by');
    }
}
