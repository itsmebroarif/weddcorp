@extends('layouts.app')

@section('title', 'Tambah Service Item')

@section('content')
    <h1 class="h3 mb-3 text-gray-800">Tambah Service Item</h1>

    <form action="{{ route('service-items.store') }}" method="POST" class="card card-body">
        @csrf
        @include('service-items.form', ['item' => null])

        <div class="mt-2">
            <button type="submit" class="btn btn-primary"><i class="fas fa-save mr-1"></i> Simpan Item</button>
            <a href="{{ route('service-items.index') }}" class="btn btn-outline-secondary">Batal</a>
        </div>
    </form>
@endsection
