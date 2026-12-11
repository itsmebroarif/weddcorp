@extends('layouts.app')

@section('title', 'Ubah Kategori Vendor')

@section('content')
    <h1 class="h3 mb-3 text-gray-800">Ubah Kategori Vendor</h1>

    <form action="{{ route('vendor-categories.update', $category) }}" method="POST" class="card card-body">
        @csrf
        @method('PUT')
        @include('vendor-categories.form', ['category' => $category])

        <div class="mt-2">
            <button type="submit" class="btn btn-primary"><i class="fas fa-save mr-1"></i> Simpan Perubahan</button>
            <a href="{{ route('vendor-categories.index') }}" class="btn btn-outline-secondary">Batal</a>
        </div>
    </form>
@endsection
