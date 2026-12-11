<?php

namespace App\Core\Exceptions;

use RuntimeException;

/**
 * Dilempar saat transisi pipeline klien tidak diizinkan (prd.md M5-03).
 * Controller mengubahnya menjadi response 422.
 */
class InvalidStatusTransition extends RuntimeException
{
    public static function make(string $from, string $to, array $allowed): self
    {
        $allowedText = $allowed === [] ? 'tidak ada (status akhir)' : implode(', ', $allowed);

        return new self(
            "Transisi status '{$from}' → '{$to}' tidak diizinkan. Yang boleh: {$allowedText}."
        );
    }
}
