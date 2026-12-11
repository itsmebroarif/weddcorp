@extends('layouts.app')

@section('title', 'Tambah Paket')

@section('content')
    <h1 class="h3 mb-3 text-gray-800">Tambah Paket</h1>

    <form action="{{ route('packages.store') }}" method="POST" class="card card-body">
        @csrf
        @include('packages.form', ['package' => null])

        <div class="mt-2">
            <button type="submit" class="btn btn-primary"><i class="fas fa-save mr-1"></i> Simpan Paket</button>
            <a href="{{ route('packages.index') }}" class="btn btn-outline-secondary">Batal</a>
        </div>
    </form>
@endsection
