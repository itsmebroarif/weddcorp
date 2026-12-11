@extends('layouts.app')

@section('title', 'Ubah Service Item')

@section('content')
    <h1 class="h3 mb-3 text-gray-800">Ubah Service Item</h1>

    <form action="{{ route('service-items.update', $serviceItem) }}" method="POST" class="card card-body">
        @csrf
        @method('PUT')
        @include('service-items.form', ['item' => $serviceItem])

        <div class="mt-2">
            <button type="submit" class="btn btn-primary"><i class="fas fa-save mr-1"></i> Simpan Perubahan</button>
            <a href="{{ route('service-items.index') }}" class="btn btn-outline-secondary">Batal</a>
        </div>
    </form>
@endsection
