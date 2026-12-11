<?php

namespace App\Core\Exceptions;

use RuntimeException;

/**
 * Optimistic lock spreadsheet: versi yang dikirim klien sudah usang
 * (prd.md M3-10 / R11). Dilempar SpreadsheetService::saveGrid().
 */
class VersionConflictException extends RuntimeException
{
    public function __construct(
        public readonly int $expectedVersion,
        public readonly int $currentVersion,
    ) {
        parent::__construct(
            "Konflik versi spreadsheet: data Anda memakai versi {$expectedVersion}, ".
            "namun data terbaru sudah versi {$currentVersion}. Muat ulang sebelum menyimpan."
        );
    }
}
