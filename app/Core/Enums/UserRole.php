<?php

namespace App\Core\Enums;

/**
 * Role pengguna internal (matriks hak akses: prd.md A2).
 */
enum UserRole: string
{
    case SuperAdmin = 'super_admin';
    case Admin = 'admin';
    case Pic = 'pic';
    case Coordinator = 'coordinator';
    case Finance = 'finance';

    public function label(): string
    {
        return match ($this) {
            self::SuperAdmin => 'Super Admin',
            self::Admin => 'Administrator',
            self::Pic => 'PIC',
            self::Coordinator => 'Koordinator',
            self::Finance => 'Keuangan',
        };
    }

    /**
     * Role yang dikelola lewat tab Pengelolaan Akun.
     *
     * @return list<UserRole>
     */
    public static function manageable(): array
    {
        return [self::Pic, self::Coordinator];
    }

    /**
     * @param  list<UserRole>  $roles
     * @return list<string>
     */
    public static function values(array $roles): array
    {
        return array_map(static fn (UserRole $role): string => $role->value, $roles);
    }
}
