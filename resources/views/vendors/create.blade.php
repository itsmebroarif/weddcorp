@extends('layouts.app')

@section('title', 'Tambah Vendor')

@section('content')
    <h1 class="h3 mb-3 text-gray-800">Tambah Vendor</h1>

    <form action="{{ route('vendors.store') }}" method="POST" class="card card-body">
        @csrf
        @include('vendors.form', ['vendor' => null])

        <div class="mt-2">
            <button type="submit" class="btn btn-primary"><i class="fas fa-save mr-1"></i> Simpan Vendor</button>
            <a href="{{ route('vendors.index') }}" class="btn btn-outline-secondary">Batal</a>
        </div>
    </form>
@endsection
