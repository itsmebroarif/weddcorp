<?php

namespace App\Core\Support;

/**
 * Format nilai rupiah untuk tampilan (prd.md C4 — merge tag & UI).
 *
 * Rupiah::format(25000000) === 'Rp 25.000.000'
 */
final class Rupiah
{
    public static function format(int|float|string $amount): string
    {
        return 'Rp '.self::plain($amount);
    }

    /**
     * Tanpa awalan "Rp" — untuk tabel/kolom nominal.
     */
    public static function plain(int|float|string $amount): string
    {
        return number_format((float) $amount, 0, ',', '.');
    }

    /**
     * Parse string "Rp 25.000.000" / "25.000.000" → float.
     */
    public static function parse(string $amount): float
    {
        $normalized = preg_replace('/[^0-9,\-.]/', '', $amount) ?? '';
        $normalized = str_replace('.', '', $normalized);
        $normalized = str_replace(',', '.', $normalized);

        return (float) $normalized;
    }
}
