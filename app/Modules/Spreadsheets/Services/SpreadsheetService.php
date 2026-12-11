<?php

namespace App\Modules\Spreadsheets\Services;

use App\Core\Exceptions\VersionConflictException;
use App\Modules\Auth\Models\User;
use App\Modules\Spreadsheets\Models\Spreadsheet;
use App\Modules\Spreadsheets\Models\SpreadsheetRevision;
use Illuminate\Support\Facades\DB;

/**
 * Penyimpanan grid dengan optimistic lock (prd.md M3-01/M3-10, kontrak B2).
 *
 * Versi yang dikirim klien tidak cocok → VersionConflictException
 * (controller mengubahnya menjadi 409, bukan menimpa diam-diam).
 */
class SpreadsheetService
{
    /**
     * @param  array<int|string, mixed>  $grid
     */
    public function saveGrid(Spreadsheet $sheet, array $grid, int $expectedVersion, User $actor, ?string $changeSummary = null): Spreadsheet
    {
        if ($sheet->version !== $expectedVersion) {
            throw new VersionConflictException($expectedVersion, $sheet->version);
        }

        return DB::transaction(function () use ($sheet, $grid, $expectedVersion, $actor, $changeSummary): Spreadsheet {
            $fresh = Spreadsheet::query()->whereKey($sheet->getKey())->lockForUpdate()->first();

            if ($fresh === null || $fresh->version !== $expectedVersion) {
                throw new VersionConflictException($expectedVersion, $fresh?->version ?? $sheet->version);
            }

            $newVersion = $expectedVersion + 1;

            $sheet->grid_data = $grid;
            $sheet->version = $newVersion;
            $sheet->save();

            SpreadsheetRevision::create([
                'spreadsheet_id' => $sheet->id,
                'version' => $newVersion,
                'grid_data' => $grid,
                'changed_by' => $actor->id,
                'change_summary' => $changeSummary,
            ]);

            return $sheet;
        });
    }
}
