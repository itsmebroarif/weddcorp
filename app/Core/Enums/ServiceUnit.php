<?php

namespace App\Core\Enums;

/**
 * Satuan service item (service_items.unit) — daftar terbatas sesuai PRD.
 */
enum ServiceUnit: string
{
    case Pax = 'pax';
    case Paket = 'paket';
    case Hari = 'hari';
    case Unit = 'unit';
    case Jam = 'jam';

    public function label(): string
    {
        return match ($this) {
            self::Pax => 'Pax',
            self::Paket => 'Paket',
            self::Hari => 'Hari',
            self::Unit => 'Unit',
            self::Jam => 'Jam',
        };
    }
}
