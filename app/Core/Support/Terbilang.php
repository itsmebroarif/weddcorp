<?php

namespace App\Core\Support;

/**
 * Mengubah angka menjadi huruf bahasa Indonesia (prd.md M4-03).
 *
 * Terbilang::convert(1250000) === 'satu juta dua ratus lima puluh ribu rupiah'
 */
final class Terbilang
{
    /**
     * @var list<string>
     */
    private const ONES = [
        '', 'satu', 'dua', 'tiga', 'empat', 'lima', 'enam', 'tujuh', 'delapan', 'sembilan',
        'sepuluh', 'sebelas',
    ];

    public static function convert(int|float|string $amount): string
    {
        $value = (int) round((float) $amount);

        if ($value === 0) {
            return 'nol rupiah';
        }

        $negative = $value < 0;
        $text = self::chunk(abs($value)).' rupiah';

        return ($negative ? 'minus ' : '').$text;
    }

    private static function chunk(int $value): string
    {
        if ($value < 12) {
            return self::ONES[$value];
        }

        if ($value < 20) {
            return self::chunk($value - 10).' belas';
        }

        if ($value < 100) {
            $tens = self::ONES[(int) floor($value / 10)].' puluh';
            $rest = $value % 10;

            return trim($tens.($rest > 0 ? ' '.self::ONES[$rest] : ''));
        }

        if ($value < 200) {
            return 'seratus'.($value % 100 > 0 ? ' '.self::chunk($value % 100) : '');
        }

        if ($value < 1000) {
            $head = self::chunk((int) floor($value / 100)).' ratus';

            return trim($head.($value % 100 > 0 ? ' '.self::chunk($value % 100) : ''));
        }

        if ($value < 2000) {
            $rest = $value % 1000;

            return 'seribu'.($rest > 0 ? ' '.self::chunk($rest) : '');
        }

        foreach ([1_000_000_000_000 => 'triliun', 1_000_000_000 => 'miliar', 1_000_000 => 'juta', 1000 => 'ribu'] as $unit => $name) {
            if ($value >= $unit) {
                $head = self::chunk((int) floor($value / $unit)).' '.$name;
                $rest = $value % $unit;

                return trim($head.($rest > 0 ? ' '.self::chunk($rest) : ''));
            }
        }

        return '';
    }
}
