@extends('layouts.app')

@section('title', 'Ubah Vendor')

@section('content')
    <h1 class="h3 mb-3 text-gray-800">Ubah Vendor</h1>

    <form action="{{ route('vendors.update', $vendor) }}" method="POST" class="card card-body">
        @csrf
        @method('PUT')
        @include('vendors.form', ['vendor' => $vendor])

        <div class="mt-2">
            <button type="submit" class="btn btn-primary"><i class="fas fa-save mr-1"></i> Simpan Perubahan</button>
            <a href="{{ route('vendors.index') }}" class="btn btn-outline-secondary">Batal</a>
        </div>
    </form>
@endsection
