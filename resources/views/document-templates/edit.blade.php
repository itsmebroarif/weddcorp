@extends('layouts.app')

@section('title', 'Ubah Template Dokumen')

@section('content')
    <h1 class="h3 mb-3 text-gray-800">Ubah Template Dokumen</h1>

    <form action="{{ route('document-templates.update', $template) }}" method="POST" class="card card-body">
        @csrf
        @method('PUT')
        @include('document-templates.form', ['template' => $template])

        <div class="mt-2">
            <button type="submit" class="btn btn-primary"><i class="fas fa-save mr-1"></i> Simpan Perubahan</button>
            <a href="{{ route('document-templates.index') }}" class="btn btn-outline-secondary">Batal</a>
        </div>
    </form>
@endsection
