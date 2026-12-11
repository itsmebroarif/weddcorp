@extends('layouts.app')

@section('title', 'Tambah Klien')

@section('content')
    <h1 class="h3 mb-3 text-gray-800">Tambah Klien</h1>

    <form action="{{ route('clients.store') }}" method="POST" class="card card-body">
        @csrf
        @include('clients.form', ['client' => null])

        <div class="mt-2">
            <button type="submit" class="btn btn-primary"><i class="fas fa-save mr-1"></i> Simpan Klien</button>
            <a href="{{ route('clients.index') }}" class="btn btn-outline-secondary">Batal</a>
        </div>
    </form>
@endsection
