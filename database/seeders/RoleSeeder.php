<?php

namespace Database\Seeders;

use App\Core\Support\Permissions;
use App\Modules\Auth\Models\Role;
use App\Modules\Auth\Support\RoleDefaults;
use Illuminate\Database\Seeder;

/**
 * Mengembalikan tbl_role ke nilai bawaan (1 = aktif, 0 = tidak aktif).
 */
class RoleSeeder extends Seeder
{
    public function run(): void
    {
        foreach (RoleDefaults::all() as $name => $definition) {
            $attributes = ['label' => $definition['label']];

            foreach ($definition['permissions'] as $permission => $allowed) {
                $attributes[Permissions::column($permission)] = $allowed ? 1 : 0;
            }

            Role::updateOrCreate(['name' => $name], $attributes);
        }
    }
}
