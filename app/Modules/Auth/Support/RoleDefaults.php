<?php

namespace App\Modules\Auth\Support;

use App\Core\Support\Permissions;

/**
 * Nilai awal tbl_role. Dipakai migrasi (bootstrap) dan RoleSeeder (restore).
 * 1 = izin aktif, 0 = izin tidak aktif.
 */
final class RoleDefaults
{
    /**
     * @return array<string, array{label: string, permissions: array<string, bool>}>
     */
    public static function all(): array
    {
        $full = array_fill_keys(Permissions::ALL, true);

        $operation = self::only([
            Permissions::CLIENTS_VIEW,
            Permissions::CLIENTS_MANAGE,
            Permissions::PACKAGES_VIEW,
            Permissions::VENDORS_VIEW,
            Permissions::VENDORS_MANAGE,
            Permissions::PAYMENTS_VIEW,
            Permissions::SPREADSHEETS_VIEW,
            Permissions::RUNDOWNS_VIEW,
            Permissions::RUNDOWNS_MANAGE,
            Permissions::DOCUMENTS_MANAGE,
        ]);

        $finance = self::only([
            Permissions::CLIENTS_VIEW,
            Permissions::PACKAGES_VIEW,
            Permissions::VENDORS_VIEW,
            Permissions::PAYMENTS_VIEW,
            Permissions::PAYMENTS_MANAGE,
            Permissions::SPREADSHEETS_VIEW,
            Permissions::SPREADSHEETS_MANAGE,
            Permissions::RUNDOWNS_VIEW,
            Permissions::DOCUMENTS_MANAGE,
        ]);

        return [
            'super_admin' => ['label' => 'Super Admin', 'permissions' => $full],
            'admin' => ['label' => 'Administrator', 'permissions' => $full],
            'pic' => ['label' => 'PIC', 'permissions' => $operation],
            'coordinator' => ['label' => 'Koordinator', 'permissions' => $operation],
            'finance' => ['label' => 'Keuangan', 'permissions' => $finance],
        ];
    }

    /**
     * @param  list<string>  $allowed
     * @return array<string, bool>
     */
    private static function only(array $allowed): array
    {
        $permissions = array_fill_keys(Permissions::ALL, false);

        foreach ($allowed as $permission) {
            $permissions[$permission] = true;
        }

        return $permissions;
    }
}
