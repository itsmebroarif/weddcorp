<?php

namespace App\Core\Enums;

/**
 * Status dokumen hasil generate (generated_documents.status).
 *
 * Draft bisa diedit; Final terkunci dan siap cetak.
 */
enum DocumentStatus: string
{
    case Draft = 'draft';
    case Final = 'final';
    case Void = 'void';

    public function label(): string
    {
        return match ($this) {
            self::Draft => 'Draft',
            self::Final => 'Final',
            self::Void => 'Dibatalkan',
        };
    }

    public function isEditable(): bool
    {
        return $this === self::Draft;
    }
}
