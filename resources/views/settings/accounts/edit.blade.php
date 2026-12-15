@extends('layouts.app')

@section('title', 'Ubah Akun')

@section('content')
    <h1 class="h3 mb-3 text-gray-800">Ubah Akun: {{ $account->name }}</h1>

    @include('settings.partials.tabs', ['active' => 'accounts'])

    <div class="row mt-3">
        <div class="col-lg-7">
            <form action="{{ route('settings.accounts.update', $account) }}" method="POST" class="card card-body">
                @csrf
                @method('PUT')
                @include('settings.accounts.form', ['account' => $account])

                <div class="mt-2">
                    <button type="submit" class="btn btn-primary"><i class="fas fa-save mr-1"></i> Simpan Perubahan</button>
                    <a href="{{ route('settings.accounts.index') }}" class="btn btn-outline-secondary">Batal</a>
                </div>
            </form>
        </div>
        <div class="col-lg-5">
            <div class="card card-body">
                <h6 class="text-muted border-bottom pb-1 mb-3"><i class="fas fa-lock mr-1"></i> Reset Password</h6>
                <form action="{{ route('settings.accounts.reset-password', $account) }}" method="POST"
                      data-confirm="Reset password {{ $account->name }}? Sesi aktinya akan keluar.">
                    @csrf
                    <div class="form-group">
                        <label for="new_password">Password Baru *</label>
                        <input type="password" id="new_password" name="password" class="form-control" required minlength="8" autocomplete="new-password" placeholder="Kata sandi baru (minimal 8 karakter)">
                    </div>
                    <div class="form-group">
                        <label for="new_password_confirmation">Ulangi Password Baru *</label>
                        <input type="password" id="new_password_confirmation" name="password_confirmation" class="form-control" required minlength="8" autocomplete="new-password" placeholder="Ulangi kata sandi baru">
                    </div>
                    <button type="submit" class="btn btn-warning">
                        <i class="fas fa-sync-alt mr-1"></i> Reset Password
                    </button>
                </form>
            </div>
        </div>
    </div>
@endsection
