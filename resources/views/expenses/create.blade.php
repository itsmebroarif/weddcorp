@extends('layouts.app')

@section('title', 'Tambah Pengeluaran')

@section('content')
    <h1 class="h3 mb-3 text-gray-800">Tambah Pengeluaran</h1>

    <form action="{{ route('expenses.store') }}" method="POST" class="card card-body">
        @csrf
        @include('expenses.form', ['expense' => null])

        <div class="mt-2">
            <button type="submit" class="btn btn-primary"><i class="fas fa-save mr-1"></i> Simpan</button>
            <a href="{{ route('expenses.index') }}" class="btn btn-outline-secondary">Batal</a>
        </div>
    </form>
@endsection
