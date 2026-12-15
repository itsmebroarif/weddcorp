@extends('layouts.app')

@section('title', ($item ? 'Ubah' : 'Tambah').' Agenda — '.($client->fullName() ?? ''))

@section('content')
    <h1 class="h4 mb-3">{{ $item ? 'Ubah' : 'Tambah' }} Agenda</h1>

    <form action="{{ $item ? route('clients.agenda.update', [$client, $item]) : route('clients.agenda.store', $client) }}"
          method="POST" class="card card-body">
        @csrf
        @if ($item)
            @method('PUT')
        @endif

        <div class="form-group">
            <label for="title">Judul Agenda *</label>
            <input type="text" id="title" name="title" class="form-control" required maxlength="160"
                   value="{{ old('title', $item?->title) }}" placeholder="Mis. Akad Nikah & Resepsi">
        </div>

        <div class="form-group">
            <label for="description">Keterangan</label>
            <textarea id="description" name="description" rows="3" class="form-control" maxlength="2000" placeholder="Tulis keterangan singkat di sini …">{{ old('description', $item?->description) }}</textarea>
        </div>

        <div class="form-row">
            <div class="form-group col-md-6">
                <label for="scheduled_at">Jadwal</label>
                <input type="datetime-local" id="scheduled_at" name="scheduled_at" class="form-control"
                       value="{{ old('scheduled_at', $item?->scheduled_at?->format('Y-m-d\TH:i')) }}" placeholder="cth. tanggal & jam agenda">
                <small class="text-muted">Diatur agar agenda mudah dipantau di papan Kanban.</small>
            </div>
            <div class="form-group col-md-6">
                <label for="location">Lokasi</label>
                <input type="text" id="location" name="location" class="form-control" maxlength="160"
                       value="{{ old('location', $item?->location) }}" placeholder="cth. Gedung Sasana Kriya, TMII">
            </div>
        </div>

        <div class="form-row">
            <div class="form-group col-md-4">
                <label for="assigned_to">Penanggung Jawab</label>
                <select id="assigned_to" name="assigned_to" class="form-control">
                    <option value="">— Belum ditentukan —</option>
                    @foreach ($assignees as $id => $name)
                        <option value="{{ $id }}" @selected((string) old('assigned_to', $item?->assigned_to) === (string) $id)>
                            {{ $name }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="form-group col-md-4">
                <label for="status">Kolom Kanban</label>
                <select id="status" name="status" class="form-control">
                    @foreach (\App\Core\Enums\AgendaStatus::ordered() as $status)
                        <option value="{{ $status->value }}"
                            @selected(old('status', $item?->status?->value ?? \App\Core\Enums\AgendaStatus::Registered->value) === $status->value)>
                            {{ $status->label() }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="form-group col-md-4">
                <label for="sort_order">Urutan</label>
                <input type="number" id="sort_order" name="sort_order" class="form-control" min="0" max="9999"
                       value="{{ old('sort_order', $item?->sort_order ?? 0) }}" placeholder="cth. 1">
            </div>
        </div>

        <div class="mt-2">
            <button type="submit" class="btn btn-primary"><i class="fas fa-save mr-1"></i> Simpan Agenda</button>
            <a href="{{ route('clients.agenda.index', $client) }}" class="btn btn-outline-secondary">Batal</a>
        </div>
    </form>
@endsection
