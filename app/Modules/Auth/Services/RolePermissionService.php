<?php

namespace App\Modules\Auth\Services;

use App\Core\Support\Permissions;
use App\Modules\Auth\Models\Role;
use App\Modules\Auth\Models\User;

/**
 * Pembaca hak akses dari tbl_role dengan cache per request.
 */
class RolePermissionService
{
    /**
     * @var array<string, Role|null>
     */
    private array $roles = [];

    public function allows(User $user, string $permission): bool
    {
        $roleName = $user->role?->value;

        if ($roleName === null || ! in_array($permission, Permissions::ALL, true)) {
            return false;
        }

        return $this->role($roleName)?->hasPermission($permission) ?? false;
    }

    public function forget(?string $roleName = null): void
    {
        if ($roleName === null) {
            $this->roles = [];

            return;
        }

        unset($this->roles[$roleName]);
    }

    private function role(string $name): ?Role
    {
        if (! array_key_exists($name, $this->roles)) {
            $this->roles[$name] = Role::query()->where('name', $name)->first();
        }

        return $this->roles[$name];
    }
}
