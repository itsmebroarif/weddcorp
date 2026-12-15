@extends('layouts.app')

@section('title', 'Pengelolaan Akun')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-3">
        <div>
            <h1 class="h3 mb-1 text-gray-800">Pengelolaan Akun</h1>
            <small class="text-muted">Kelola akun PIC &amp; Koordinator dan hak akses per role</small>
        </div>
        <a href="{{ route('settings.accounts.create') }}" class="btn btn-primary">
            <i class="fas fa-plus mr-1"></i> Tambah Akun
        </a>
    </div>

    @include('settings.partials.tabs', ['active' => 'accounts'])

    <div class="card mb-3">
        <div class="card-header"><strong><i class="fas fa-users mr-1"></i> Daftar Akun PIC &amp; Koordinator</strong></div>
        <div class="card-body p-0">
            <table class="table table-hover table-striped mb-0">
                <thead class="thead-light">
                <tr>
                    <th>Nama</th>
                    <th>Email</th>
                    <th>Role</th>
                    <th>Telepon</th>
                    <th>Status</th>
                    <th>Masuk Terakhir</th>
                    <th class="text-center">Aksi</th>
                </tr>
                </thead>
                <tbody>
                @forelse ($accounts as $account)
                    <tr>
                        <td class="font-weight-bold">{{ $account->name }}</td>
                        <td>{{ $account->email }}</td>
                        <td><span class="badge badge-info">{{ $account->roleLabel() }}</span></td>
                        <td>{{ $account->phone ?? '—' }}</td>
                        <td>
                            <span class="badge badge-{{ $account->is_active ? 'success' : 'secondary' }}">
                                {{ $account->is_active ? 'Aktif' : 'Nonaktif' }}
                            </span>
                        </td>
                        <td>{{ $account->last_login_at?->format('d M Y H:i') ?? '—' }}</td>
                        <td class="text-center text-nowrap">
                            <a href="{{ route('settings.accounts.edit', $account) }}" class="btn btn-sm btn-outline-primary">
                                <i class="fas fa-edit mr-1"></i> Ubah
                            </a>
                            <form action="{{ route('settings.accounts.toggle-active', $account) }}" method="POST" class="d-inline"
                                  data-confirm="{{ $account->is_active ? 'Nonaktifkan akun '.$account->name.'?' : 'Aktifkan kembali akun '.$account->name.'?' }}">
                                @csrf
                                <button type="submit" class="btn btn-sm btn-outline-{{ $account->is_active ? 'danger' : 'success' }}">
                                    <i class="fas fa-{{ $account->is_active ? 'ban' : 'check' }} mr-1"></i>
                                    {{ $account->is_active ? 'Nonaktifkan' : 'Aktifkan' }}
                                </button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="text-center text-muted py-4">
                            Belum ada akun PIC atau Koordinator.
                        </td>
                    </tr>
                @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="card card-body">
        <h5 class="mb-1"><i class="fas fa-key mr-1"></i> Hak Akses per Role</h5>
        <small class="text-muted d-block mb-3">
            Centang = <strong>1 (aktif)</strong>, kosong = <strong>0 (tidak aktif)</strong>.
            Perubahan langsung dipakai oleh gate aplikasi.
        </small>
        <div class="row">
            @foreach ($roles as $role)
                <div class="col-lg-6 mb-3">
                    <div class="border rounded p-3 h-100">
                        <div class="d-flex justify-content-between align-items-center">
                            <strong>{{ $role->label }}</strong>
                            <code class="small">{{ $role->name }}</code>
                        </div>
                        @if ($role->name === \App\Core\Enums\UserRole::SuperAdmin->value)
                            <p class="text-muted small mt-2 mb-0">
                                <i class="fas fa-lock mr-1"></i> Akses penuh — tidak dapat diubah.
                            </p>
                        @else
                            <form action="{{ route('settings.roles.permissions', $role) }}" method="POST" class="mt-2">
                                @csrf
                                @method('PUT')
                                <div class="row">
                                    @foreach ($permissions as $permission => $label)
                                        @php($column = \App\Core\Support\Permissions::column($permission))
                                        <div class="col-md-6">
                                            <label class="small mb-1 d-flex align-items-center">
                                                <input type="hidden" name="permissions[{{ $column }}]" value="0">
                                                <input type="checkbox" name="permissions[{{ $column }}]" value="1"
                                                       class="mr-1" @checked($role->{$column})>
                                                {{ $label }}
                                            </label>
                                        </div>
                                    @endforeach
                                </div>
                                <button type="submit" class="btn btn-sm btn-primary mt-3">
                                    <i class="fas fa-save mr-1"></i> Simpan Hak Akses
                                </button>
                            </form>
                        @endif
                    </div>
                </div>
            @endforeach
        </div>
    </div>
@endsection
