<?php

namespace App\Core\Support;

/**
 * Normalisasi nomor telepon ke format internasional Indonesia `62…`
 * (prd.md M1-08 — syarat validasi webhook).
 *
 * PhoneNormalizer::normalize('0812-3456-7890') === '6281234567890'
 * PhoneNormalizer::normalize('+62 812 3456 7890') === '6281234567890'
 */
final class PhoneNormalizer
{
    public static function normalize(string $phone): ?string
    {
        $digits = preg_replace('/\D+/', '', $phone) ?? '';

        if ($digits === '') {
            return null;
        }

        // Awalan 0 → 62 (format lokal).
        if (str_starts_with($digits, '0')) {
            $digits = '62'.substr($digits, 1);
        }

        // Awalan 8 (tanpa kode negara) → 628.
        if (str_starts_with($digits, '8')) {
            $digits = '62'.$digits;
        }

        // Buang kode negara ganda bila input sudah 62 62…
        if (str_starts_with($digits, '6262')) {
            $digits = substr($digits, 2);
        }

        // Validasi: 62 + 9..13 digit (total 11–15 digit) sesuai PRD (10–15 digit).
        if (! str_starts_with($digits, '62')) {
            return null;
        }

        $localLength = strlen($digits) - 2;

        if ($localLength < 8 || $localLength > 13) {
            return null;
        }

        return $digits;
    }

    public static function isValid(string $phone): bool
    {
        return self::normalize($phone) !== null;
    }
}
