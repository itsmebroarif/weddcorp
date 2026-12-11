<?php

namespace App\Modules\Clients\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * Tamu undangan per klien — dasar daftar tamu & seating (prd.md M3-07).
 */
class ClientGuest extends Model
{
    use HasFactory;

    protected $table = 'client_guests';

    /**
     * @var list<string>
     */
    protected $fillable = [
        'client_id',
        'name',
        'category',
        'phone',
        'table_number',
        'group_name',
        'notes',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [];
    }

    /** @return BelongsTo<Client, $this> */
    public function client(): BelongsTo
    {
        return $this->belongsTo(Client::class);
    }
}
