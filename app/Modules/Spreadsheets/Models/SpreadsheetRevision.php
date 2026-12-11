<?php

namespace App\Modules\Spreadsheets\Models;

use App\Modules\Auth\Models\User;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * Snapshot revisi grid per versi (tabel spreadsheet_revisions) — prd.md M3-10.
 *
 * Unique (spreadsheet_id, version) menjamin tidak ada dua revisi dengan
 * versi sama; dipakai untuk peringatan konflik edit antar-tab.
 */
class SpreadsheetRevision extends Model
{
    use HasFactory;

    protected $table = 'spreadsheet_revisions';

    /** Revisi hanya mencatat waktu pembuatan. */
    public const UPDATED_AT = null;

    /**
     * @var list<string>
     */
    protected $fillable = [
        'spreadsheet_id',
        'version',
        'grid_data',
        'changed_by',
        'change_summary',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'grid_data' => 'array',
            'version' => 'integer',
        ];
    }

    /** @return BelongsTo<Spreadsheet, $this> */
    public function spreadsheet(): BelongsTo
    {
        return $this->belongsTo(Spreadsheet::class);
    }

    /** @return BelongsTo<User, $this> */
    public function changedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'changed_by');
    }
}
