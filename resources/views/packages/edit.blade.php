@extends('layouts.app')

@section('title', 'Ubah Paket')

@section('content')
    <h1 class="h3 mb-3 text-gray-800">Ubah Paket</h1>

    <form action="{{ route('packages.update', $package) }}" method="POST" class="card card-body">
        @csrf
        @method('PUT')
        @include('packages.form', ['package' => $package])

        <div class="mt-2">
            <button type="submit" class="btn btn-primary"><i class="fas fa-save mr-1"></i> Simpan Perubahan</button>
            <a href="{{ route('packages.show', $package) }}" class="btn btn-outline-secondary">Batal</a>
        </div>
    </form>
@endsection
