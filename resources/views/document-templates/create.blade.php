@extends('layouts.app')

@section('title', 'Tambah Template Dokumen')

@section('content')
    <h1 class="h3 mb-3 text-gray-800">Tambah Template Dokumen</h1>

    <form action="{{ route('document-templates.store') }}" method="POST" class="card card-body">
        @csrf
        @include('document-templates.form', ['template' => null])

        <div class="mt-2">
            <button type="submit" class="btn btn-primary"><i class="fas fa-save mr-1"></i> Simpan Template</button>
            <a href="{{ route('document-templates.index') }}" class="btn btn-outline-secondary">Batal</a>
        </div>
    </form>
@endsection
