<?php

use App\Core\Enums\UserRole;
use App\Core\Support\Permissions;
use App\Modules\Auth\Models\Role;
use App\Modules\Auth\Models\User;
use App\Modules\Auth\Services\RolePermissionService;

test('super admin dapat membuka pengelolaan akun', function () {
    $this->actingAs(User::factory()->superAdmin()->create())
        ->get(route('settings.accounts.index'))
        ->assertOk()
        ->assertSee('Pengelolaan Akun');
});

test('koordinator tidak dapat membuka pengelolaan akun', function () {
    $this->actingAs(User::factory()->coordinator()->create())
        ->get(route('settings.accounts.index'))
        ->assertForbidden();
});

test('super admin dapat membuat akun PIC', function () {
    $superAdmin = User::factory()->superAdmin()->create();

    $this->actingAs($superAdmin)
        ->post(route('settings.accounts.store'), [
            'name' => 'PIC Baru',
            'email' => 'pic.baru@wedflow.test',
            'phone' => '6281234567890',
            'role' => UserRole::Pic->value,
            'password' => 'rahasia123',
            'password_confirmation' => 'rahasia123',
        ])
        ->assertRedirect(route('settings.accounts.index'));

    $this->assertDatabaseHas('users', [
        'email' => 'pic.baru@wedflow.test',
        'role' => UserRole::Pic->value,
        'is_active' => 1,
    ]);
});

test('role selain PIC dan koordinator ditolak saat membuat akun', function () {
    $this->actingAs(User::factory()->superAdmin()->create())
        ->from(route('settings.accounts.create'))
        ->post(route('settings.accounts.store'), [
            'name' => 'Admin Baru',
            'email' => 'admin.baru@wedflow.test',
            'role' => UserRole::Admin->value,
            'password' => 'rahasia123',
            'password_confirmation' => 'rahasia123',
        ])
        ->assertRedirect(route('settings.accounts.create'))
        ->assertSessionHasErrors('role');
});

test('super admin dapat mengubah akun koordinator', function () {
    $account = User::factory()->coordinator()->create(['name' => 'Lama']);

    $this->actingAs(User::factory()->superAdmin()->create())
        ->put(route('settings.accounts.update', $account), [
            'name' => 'Koordinator Baru',
            'email' => $account->email,
            'phone' => '6289999999999',
            'role' => UserRole::Coordinator->value,
        ])
        ->assertRedirect(route('settings.accounts.index'));

    expect($account->fresh()->name)->toBe('Koordinator Baru');
});

test('super admin dapat mereset password akun', function () {
    $account = User::factory()->pic()->create();

    $this->actingAs(User::factory()->superAdmin()->create())
        ->post(route('settings.accounts.reset-password', $account), [
            'password' => 'passwordbaru',
            'password_confirmation' => 'passwordbaru',
        ])
        ->assertRedirect(route('settings.accounts.index'));

    expect(password_verify('passwordbaru', $account->fresh()->password))->toBeTrue();
});

test('super admin dapat menonaktifkan akun dan akun tidak bisa login', function () {
    $account = User::factory()->pic()->create(['email' => 'nonaktif@wedflow.test']);

    $this->actingAs(User::factory()->superAdmin()->create())
        ->post(route('settings.accounts.toggle-active', $account))
        ->assertRedirect();

    expect($account->fresh()->is_active)->toBeFalse();

    $this->post(route('logout'));

    $this->post(route('login.store'), [
        'email' => 'nonaktif@wedflow.test',
        'password' => 'password',
    ])->assertSessionHasErrors('email');
});

test('hak akses disimpan sebagai nilai 1 dan 0 di tbl_role', function () {
    $superAdmin = User::factory()->superAdmin()->create();
    $coordinator = Role::query()->where('name', UserRole::Coordinator->value)->firstOrFail();

    $permissions = [];

    foreach (Permissions::columns() as $column) {
        $permissions[$column] = $column === 'clients_manage' ? 0 : ($coordinator->{$column} ? 1 : 0);
    }

    $this->actingAs($superAdmin)
        ->put(route('settings.roles.permissions', $coordinator), ['permissions' => $permissions])
        ->assertRedirect(route('settings.accounts.index'));

    expect((bool) $coordinator->fresh()->clients_manage)->toBeFalse()
        ->and((bool) $coordinator->fresh()->clients_view)->toBeTrue();
});

test('perubahan tbl_role langsung memengaruhi gate', function () {
    $role = Role::query()->where('name', UserRole::Coordinator->value)->firstOrFail();
    $role->update(['clients_manage' => false]);
    app(RolePermissionService::class)->forget(UserRole::Coordinator->value);

    $this->actingAs(User::factory()->coordinator()->create())
        ->get(route('clients.create'))
        ->assertForbidden();
});

test('super admin tidak dapat mengubah hak aksesnya sendiri', function () {
    $role = Role::query()->where('name', UserRole::SuperAdmin->value)->firstOrFail();

    $this->actingAs(User::factory()->superAdmin()->create())
        ->put(route('settings.roles.permissions', $role), ['permissions' => []])
        ->assertForbidden();
});
