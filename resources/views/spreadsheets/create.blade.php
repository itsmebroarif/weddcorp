@extends('layouts.app')

@section('title', 'Tambah Spreadsheet')

@section('content')
    <h1 class="h3 mb-3 text-gray-800">Tambah Spreadsheet</h1>

    <form action="{{ route('spreadsheets.store') }}" method="POST" class="card card-body">
        @csrf
        <div class="form-row">
            <div class="form-group col-md-5">
                <label for="name">Nama *</label>
                <input type="text" id="name" name="name" class="form-control" required maxlength="150"
                       value="{{ old('name') }}" placeholder="Mis. RAB & Margin — Rizky & Nadia">
            </div>
            <div class="form-group col-md-3">
                <label for="type">Jenis *</label>
                <select id="type" name="type" class="form-control" required>
                    <option value="" @selected(old('type') === null)>— Pilih jenis spreadsheet —</option>
                    @foreach (\App\Core\Enums\SpreadsheetType::cases() as $type)
                        <option value="{{ $type->value }}" @selected(old('type') === $type->value)>{{ $type->label() }}</option>
                    @endforeach
                </select>
            </div>
            <div class="form-group col-md-4">
                <label for="client_id">Klien Terkait</label>
                <select id="client_id" name="client_id" class="form-control">
                    <option value="">— Global (tanpa klien) —</option>
                    @foreach ($clients ?? [] as $client)
                        <option value="{{ $client->id }}" @selected((string) old('client_id') === (string) $client->id)>
                            {{ $client->fullName() }}
                        </option>
                    @endforeach
                </select>
            </div>
        </div>

        <div class="form-group">
            <label for="template_type">Mulai Dari</label>
            <select id="template_type" name="template_type" class="form-control">
                <option value="empty">Kosong</option>
                <option value="rab" @selected(old('template_type') === 'rab')>Template RAB (terisi dari paket klien)</option>
                <option value="cashflow" @selected(old('template_type') === 'cashflow')>Template Rekap Kas</option>
                <option value="guest_list" @selected(old('template_type') === 'guest_list')>Template Daftar Tamu</option>
            </select>
            <small class="text-muted">Template akan diisi otomatis bila klien dipilih.</small>
        </div>

        <div class="mt-2">
            <button type="submit" class="btn btn-primary"><i class="fas fa-save mr-1"></i> Buat Spreadsheet</button>
            <a href="{{ route('spreadsheets.index') }}" class="btn btn-outline-secondary">Batal</a>
        </div>
    </form>
@endsection
