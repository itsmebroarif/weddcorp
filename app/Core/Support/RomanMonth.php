<?php

namespace App\Core\Support;

/**
 * Bulan → angka Romawi untuk penomoran surat (prd.md M4-04).
 *
 * RomanMonth::from(12) === 'XII'
 */
final class RomanMonth
{
    /**
     * @var array<int, string>
     */
    private const MAP = [
        1 => 'I', 2 => 'II', 3 => 'III', 4 => 'IV', 5 => 'V', 6 => 'VI',
        7 => 'VII', 8 => 'VIII', 9 => 'IX', 10 => 'X', 11 => 'XI', 12 => 'XII',
    ];

    public static function from(int $month): string
    {
        if ($month < 1 || $month > 12) {
            throw new \InvalidArgumentException("Bulan tidak valid: {$month}");
        }

        return self::MAP[$month];
    }
}
