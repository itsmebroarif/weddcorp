@extends('layouts.app')

@section('title', 'Tambah Akun')

@section('content')
    <h1 class="h3 mb-3 text-gray-800">Tambah Akun PIC / Koordinator</h1>

    @include('settings.partials.tabs', ['active' => 'accounts'])

    <form action="{{ route('settings.accounts.store') }}" method="POST" class="card card-body mt-3">
        @csrf
        @include('settings.accounts.form', ['account' => null])

        <div class="mt-2">
            <button type="submit" class="btn btn-primary"><i class="fas fa-save mr-1"></i> Simpan Akun</button>
            <a href="{{ route('settings.accounts.index') }}" class="btn btn-outline-secondary">Batal</a>
        </div>
    </form>
@endsection
