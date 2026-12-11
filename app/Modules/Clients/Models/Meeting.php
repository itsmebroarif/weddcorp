<?php

namespace App\Modules\Clients\Models;

use App\Core\Enums\MeetingType;
use App\Modules\Auth\Models\User;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * Pertemuan/jadwal konsultasi dengan klien (tabel meetings).
 */
class Meeting extends Model
{
    use HasFactory;

    protected $table = 'meetings';

    /**
     * @var list<string>
     */
    protected $fillable = [
        'client_id',
        'type',
        'meeting_date',
        'duration_minutes',
        'location',
        'agenda',
        'result',
        'notes',
        'created_by',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'type' => MeetingType::class,
            'meeting_date' => 'datetime',
            'duration_minutes' => 'integer',
        ];
    }

    /** @return BelongsTo<Client, $this> */
    public function client(): BelongsTo
    {
        return $this->belongsTo(Client::class);
    }

    /** @return BelongsTo<User, $this> */
    public function createdBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }
}
