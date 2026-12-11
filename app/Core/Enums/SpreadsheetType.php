<?php

namespace App\Core\Enums;

/**
 * Jenis spreadsheet (spreadsheets.type).
 */
enum SpreadsheetType: string
{
    case Rab = 'rab';
    case Cashflow = 'cashflow';
    case GuestList = 'guest_list';
    case Seating = 'seating';
    case Custom = 'custom';

    public function label(): string
    {
        return match ($this) {
            self::Rab => 'RAB & Margin',
            self::Cashflow => 'Rekap Kas',
            self::GuestList => 'Daftar Tamu',
            self::Seating => 'Seating Chart',
            self::Custom => 'Kustom',
        };
    }
}
