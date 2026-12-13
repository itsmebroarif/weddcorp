<?php

namespace App\Modules\Auth\Models;

use App\Core\Support\Permissions;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * Role dan matriks hak akses (tabel tbl_role).
 *
 * Setiap kolom izin bernilai 1 (aktif) atau 0 (tidak aktif). Gate Laravel
 * membaca tabel ini sehingga perubahan hak akses tidak perlu deploy ulang.
 */
class Role extends Model
{
    protected $table = 'tbl_role';

    /**
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'label',
        'clients_view',
        'clients_manage',
        'packages_view',
        'packages_manage',
        'vendors_view',
        'vendors_manage',
        'payments_view',
        'payments_manage',
        'spreadsheets_view',
        'spreadsheets_manage',
        'rundowns_view',
        'rundowns_manage',
        'documents_manage',
        'settings_manage',
        'webhook_tester',
        'accounts_manage',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        $casts = [];

        foreach (Permissions::ALL as $permission) {
            $casts[Permissions::column($permission)] = 'boolean';
        }

        return $casts;
    }

    /** @return HasMany<User, $this> */
    public function users(): HasMany
    {
        return $this->hasMany(User::class, 'role', 'name');
    }

    public function hasPermission(string $permission): bool
    {
        if (! in_array($permission, Permissions::ALL, true)) {
            return false;
        }

        return $this->{Permissions::column($permission)} === true;
    }
}
