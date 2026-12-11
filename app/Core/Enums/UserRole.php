<?php

namespace App\Core\Enums;

/**
 * Role pengguna internal (matriks hak akses: prd.md A2).
 */
enum UserRole: string
{
    case Admin = 'admin';
    case Coordinator = 'coordinator';
    case Finance = 'finance';

    public function label(): string
    {
        return match ($this) {
            self::Admin => 'Administrator',
            self::Coordinator => 'Koordinator',
            self::Finance => 'Keuangan',
        };
    }
}
