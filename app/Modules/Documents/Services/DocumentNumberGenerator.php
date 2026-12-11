<?php

namespace App\Modules\Documents\Services;

use App\Core\Support\RomanMonth;
use App\Modules\Documents\Models\DocumentSequence;
use Carbon\Carbon;
use Carbon\CarbonInterface;
use Illuminate\Support\Facades\DB;

/**
 * Penomoran surat unik `NNN/PREFIX/BULAN-ROMAWI/TAHUN` (prd.md M4-04).
 *
 * Kenaikan counter dilakukan dalam transaksi + lockForUpdate sehingga
 * aman dari race saat dua dokumen dibuat bersamaan (prd.md R10).
 */
class DocumentNumberGenerator
{
    public static function next(string $prefix, ?CarbonInterface $date = null): string
    {
        $date = $date !== null ? Carbon::instance(\DateTime::createFromInterface($date)) : Carbon::now();
        $period = $date->format('Y');
        $prefix = strtoupper(trim($prefix));

        return DB::transaction(function () use ($prefix, $period, $date): string {
            $sequence = DocumentSequence::query()
                ->where('prefix', $prefix)
                ->where('period', $period)
                ->lockForUpdate()
                ->first();

            if ($sequence === null) {
                try {
                    $sequence = DocumentSequence::create([
                        'prefix' => $prefix,
                        'period' => $period,
                        'current_number' => 0,
                    ]);
                } catch (\Throwable) {
                    // Transaksi lain membuat baris lebih dulu — ambil dengan lock.
                    $sequence = DocumentSequence::query()
                        ->where('prefix', $prefix)
                        ->where('period', $period)
                        ->lockForUpdate()
                        ->firstOrFail();
                }
            }

            $sequence->current_number++;
            $sequence->save();

            return sprintf(
                '%03d/%s/%s/%s',
                $sequence->current_number,
                $prefix,
                RomanMonth::from((int) $date->format('n')),
                $date->format('Y'),
            );
        });
    }
}
