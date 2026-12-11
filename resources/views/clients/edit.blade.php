@extends('layouts.app')

@section('title', 'Ubah Klien')

@section('content')
    <h1 class="h3 mb-3 text-gray-800">Ubah Klien</h1>

    <form action="{{ route('clients.update', $client) }}" method="POST" class="card card-body">
        @csrf
        @method('PUT')
        @include('clients.form', ['client' => $client])

        <div class="mt-2">
            <button type="submit" class="btn btn-primary"><i class="fas fa-save mr-1"></i> Simpan Perubahan</button>
            <a href="{{ route('clients.show', $client) }}" class="btn btn-outline-secondary">Batal</a>
        </div>
    </form>
@endsection
