<?php

namespace App\Modules\Auth\Models;

use App\Core\Enums\UserRole;
use App\Core\Traits\Auditable;
use App\Modules\Auth\Models\Role;
use App\Modules\Clients\Models\Client;
use App\Modules\Payments\Models\Payment;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

/**
 * Pengguna internal (admin/coordinator/finance) — modul Auth.
 */
class User extends Authenticatable
{
    use Auditable;
    use HasFactory;
    use Notifiable;

    /**
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'email',
        'phone',
        'password',
        'role',
        'avatar',
        'last_login_at',
    ];

    /**
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'last_login_at' => 'datetime',
            'role' => UserRole::class,
            'is_active' => 'boolean',
        ];
    }

    protected array $auditableAttributes = ['name', 'email', 'role', 'is_active'];

    public function isSuperAdmin(): bool
    {
        return $this->role === UserRole::SuperAdmin;
    }

    public function isAdmin(): bool
    {
        return $this->role === UserRole::Admin;
    }

    public function isPic(): bool
    {
        return $this->role === UserRole::Pic;
    }

    public function isCoordinator(): bool
    {
        return $this->role === UserRole::Coordinator;
    }

    public function isFinance(): bool
    {
        return $this->role === UserRole::Finance;
    }

    public function roleLabel(): string
    {
        return $this->role?->label() ?? '-';
    }

    /** @return BelongsTo<Role, $this> */
    public function roleRecord(): BelongsTo
    {
        return $this->belongsTo(Role::class, 'role', 'name');
    }

    /** @return HasMany<Client, $this> */
    public function assignedClients(): HasMany
    {
        return $this->hasMany(Client::class, 'assigned_to');
    }

    /** @return HasMany<Payment, $this> */
    public function receivedPayments(): HasMany
    {
        return $this->hasMany(Payment::class, 'received_by');
    }
}
