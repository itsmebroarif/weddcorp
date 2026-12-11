@extends('layouts.app')

@section('title', 'Ubah Pengeluaran')

@section('content')
    <h1 class="h3 mb-3 text-gray-800">Ubah Pengeluaran</h1>

    <form action="{{ route('expenses.update', $expense) }}" method="POST" class="card card-body">
        @csrf
        @method('PUT')
        @include('expenses.form', ['expense' => $expense])

        <div class="mt-2">
            <button type="submit" class="btn btn-primary"><i class="fas fa-save mr-1"></i> Simpan Perubahan</button>
            <a href="{{ route('expenses.index') }}" class="btn btn-outline-secondary">Batal</a>
        </div>
    </form>
@endsection
