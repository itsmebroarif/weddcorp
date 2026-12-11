<?php

namespace App\Modules\Spreadsheets\Models;

use App\Core\Enums\SpreadsheetType;
use App\Core\Traits\Auditable;
use App\Modules\Auth\Models\User;
use App\Modules\Clients\Models\Client;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * Spreadsheet/grid data (RAB, Rekap Kas, Daftar Tamu, ...) — prd.md M3.
 *
 * grid_data = JSON grid (cast array); version = optimistic lock
 * (SpreadsheetService::saveGrid melempar VersionConflictException bila usang).
 */
class Spreadsheet extends Model
{
    use Auditable;
    use HasFactory;

    /**
     * @var list<string>
     */
    protected $fillable = [
        'client_id',
        'type',
        'name',
        'grid_data',
        'version',
        'created_by',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'type' => SpreadsheetType::class,
            'grid_data' => 'array',
            'version' => 'integer',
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

    /** @return HasMany<SpreadsheetRevision, $this> */
    public function revisions(): HasMany
    {
        return $this->hasMany(SpreadsheetRevision::class)->orderByDesc('version');
    }
}
