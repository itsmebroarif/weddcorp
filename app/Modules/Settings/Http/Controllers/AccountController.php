<?php

namespace App\Modules\Settings\Http\Controllers;

use App\Core\Enums\UserRole;
use App\Core\Http\Controllers\Controller;
use App\Core\Support\Permissions;
use App\Modules\Auth\Models\Role;
use App\Modules\Auth\Models\User;
use App\Modules\Auth\Services\RolePermissionService;
use App\Modules\Settings\Http\Requests\ResetPasswordRequest;
use App\Modules\Settings\Http\Requests\StoreAccountRequest;
use App\Modules\Settings\Http\Requests\UpdateAccountRequest;
use App\Modules\Settings\Http\Requests\UpdateRolePermissionsRequest;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Hash;
use Illuminate\View\View;

/**
 * Tab Pengelolaan Akun: super admin mengelola akun PIC & Koordinator dan
 * mengatur hak akses (1/0) per role di tabel tbl_role.
 */
class AccountController extends Controller
{
    public function index(): View
    {
        Gate::authorize('accounts.manage');

        return view('settings.accounts.index', [
            'accounts' => $this->managedAccounts(),
            'roles' => Role::query()->orderBy('id')->get(),
            'permissions' => Permissions::LABELS,
            'roleOptions' => UserRole::manageable(),
        ]);
    }

    public function create(): View
    {
        Gate::authorize('accounts.manage');

        return view('settings.accounts.create', [
            'account' => null,
            'roleOptions' => UserRole::manageable(),
        ]);
    }

    public function store(StoreAccountRequest $request): RedirectResponse
    {
        $data = $request->validated();
        $data['password'] = Hash::make($data['password']);
        $data['role'] = UserRole::from($data['role']);

        User::create($data);

        session()->flash('success', 'Akun berhasil dibuat.');

        return redirect()->route('settings.accounts.index');
    }

    public function edit(User $account): View
    {
        Gate::authorize('accounts.manage');
        $this->ensureManaged($account);

        return view('settings.accounts.edit', [
            'account' => $account,
            'roleOptions' => UserRole::manageable(),
        ]);
    }

    public function update(UpdateAccountRequest $request, User $account): RedirectResponse
    {
        Gate::authorize('accounts.manage');
        $this->ensureManaged($account);

        $data = $request->validated();
        $data['role'] = UserRole::from($data['role']);

        $account->update($data);

        session()->flash('success', 'Akun berhasil diperbarui.');

        return redirect()->route('settings.accounts.index');
    }

    public function resetPassword(ResetPasswordRequest $request, User $account): RedirectResponse
    {
        Gate::authorize('accounts.manage');
        $this->ensureManaged($account);

        $account->update(['password' => Hash::make($request->validated('password'))]);
        DB::table('sessions')->where('user_id', $account->id)->delete();

        session()->flash('success', 'Password akun berhasil direset. Pengguna perlu login ulang.');

        return redirect()->route('settings.accounts.index');
    }

    public function toggleActive(User $account): RedirectResponse
    {
        Gate::authorize('accounts.manage');
        $this->ensureManaged($account);

        if ($account->is(auth()->user())) {
            session()->flash('error', 'Tidak dapat menonaktifkan akun sendiri.');

            return redirect()->back();
        }

        $account->update(['is_active' => ! $account->is_active]);

        session()->flash('success', $account->is_active ? 'Akun diaktifkan.' : 'Akun dinonaktifkan.');

        return redirect()->back();
    }

    public function updatePermissions(UpdateRolePermissionsRequest $request, Role $role): RedirectResponse
    {
        Gate::authorize('accounts.manage');

        // Super admin selalu memiliki akses penuh agar tidak terkunci.
        if ($role->name === UserRole::SuperAdmin->value) {
            abort(403, 'Hak akses Super Admin tidak dapat diubah.');
        }

        $permissions = $request->validated()['permissions'] ?? [];
        $values = [];

        foreach (Permissions::columns() as $column) {
            $values[$column] = filter_var($permissions[$column] ?? false, FILTER_VALIDATE_BOOLEAN);
        }

        $role->update($values);
        app(RolePermissionService::class)->forget($role->name);

        session()->flash('success', 'Hak akses role '.$role->label.' berhasil disimpan.');

        return redirect()->route('settings.accounts.index');
    }

    /**
     * @return Collection<int, User>
     */
    private function managedAccounts()
    {
        return User::query()
            ->whereIn('role', UserRole::values(UserRole::manageable()))
            ->orderBy('name')
            ->get();
    }

    private function ensureManaged(User $account): void
    {
        if (! in_array($account->role, UserRole::manageable(), true)) {
            abort(404, 'Akun tidak ditemukan di Pengelolaan Akun.');
        }
    }
}
