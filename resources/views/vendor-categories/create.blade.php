@extends('layouts.app')

@section('title', 'Tambah Kategori Vendor')

@section('content')
    <h1 class="h3 mb-3 text-gray-800">Tambah Kategori Vendor</h1>

    <form action="{{ route('vendor-categories.store') }}" method="POST" class="card card-body">
        @csrf
        @include('vendor-categories.form', ['category' => null])

        <div class="mt-2">
            <button type="submit" class="btn btn-primary"><i class="fas fa-save mr-1"></i> Simpan Kategori</button>
            <a href="{{ route('vendor-categories.index') }}" class="btn btn-outline-secondary">Batal</a>
        </div>
    </form>
@endsection
