@extends('layouts.app')

@section('title', 'Dokumen')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-3">
        <div>
            <h1 class="h3 mb-1 text-gray-800">Surat Menyurat</h1>
            <small class="text-muted">Dokumen hasil generate dari template</small>
        </div>
        <a href="{{ route('document-templates.index') }}" class="btn btn-outline-secondary">
            <i class="fas fa-layer-group mr-1"></i> Template
        </a>
    </div>

    <form method="GET" action="{{ route('documents.index') }}" class="card card-body mb-3">
        <div class="form-row align-items-end">
            <div class="form-group col-md-3">
                <label for="type">Tipe</label>
                <select id="type" name="type" class="form-control">
                    <option value="">Semua</option>
                    @foreach (\App\Core\Enums\DocumentType::cases() as $type)
                        <option value="{{ $type->value }}" @selected(($filters['type'] ?? '') === $type->value)>{{ $type->label() }}</option>
                    @endforeach
                </select>
            </div>
            <div class="form-group col-md-3">
                <label for="status">Status</label>
                <select id="status" name="status" class="form-control">
                    <option value="">Semua</option>
                    @foreach (\App\Core\Enums\DocumentStatus::cases() as $status)
                        <option value="{{ $status->value }}" @selected(($filters['status'] ?? '') === $status->value)>{{ $status->label() }}</option>
                    @endforeach
                </select>
            </div>
            <div class="form-group col-md-4">
                <label for="q">Klien / Nomor / Judul</label>
                <input type="text" id="q" name="q" value="{{ $filters['q'] ?? '' }}" class="form-control" placeholder="Cari dokumen…">
            </div>
            <div class="form-group col-md-1">
                <button type="submit" class="btn btn-secondary btn-block"><i class="fas fa-filter"></i></button>
            </div>
            <div class="form-group col-md-1">
                <a href="{{ route('documents.index') }}" class="btn btn-outline-secondary btn-block">Reset</a>
            </div>
        </div>
    </form>

    <div class="card">
        <div class="card-body p-0">
            <table class="table table-hover table-striped mb-0">
                <thead class="thead-light">
                <tr>
                    <th>Nomor</th>
                    <th>Judul</th>
                    <th>Klien</th>
                    <th>Tipe</th>
                    <th>Status</th>
                    <th>Dibuat</th>
                    <th class="text-center">Aksi</th>
                </tr>
                </thead>
                <tbody>
                @forelse ($documents ?? [] as $document)
                    <tr>
                        <td><code>{{ $document->document_number }}</code></td>
                        <td class="font-weight-bold">{{ $document->title }}</td>
                        <td>
                            @if ($document->client)
                                <a href="{{ route('clients.show', $document->client) }}">{{ $document->client->fullName() }}</a>
                            @else
                                <span class="text-muted">—</span>
                            @endif
                        </td>
                        <td><span class="badge badge-info">{{ $document->type?->label() }}</span></td>
                        <td>
                            <span class="badge badge-{{ $document->status?->value === 'final' ? 'success' : ($document->status?->value === 'void' ? 'danger' : 'secondary') }}">
                                {{ $document->status?->label() }}
                            </span>
                        </td>
                        <td>{{ $document->created_at?->isoFormat('D MMM Y') }}</td>
                        <td class="text-center text-nowrap">
                            <a href="{{ route('documents.show', $document) }}" class="btn btn-sm btn-outline-primary" title="Lihat">
                                <i class="fas fa-eye"></i>
                            </a>
                            <a href="{{ route('documents.print', $document) }}" target="_blank" class="btn btn-sm btn-outline-secondary" title="Cetak / PDF">
                                <i class="fas fa-print"></i>
                            </a>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="7" class="text-center text-muted py-5">Belum ada dokumen. Buat dari tab Surat di workspace klien.</td></tr>
                @endforelse
                </tbody>
            </table>
        </div>
        @if (isset($documents) && $documents->hasPages())
            <div class="card-footer">{{ $documents->links() }}</div>
        @endif
    </div>
@endsection
