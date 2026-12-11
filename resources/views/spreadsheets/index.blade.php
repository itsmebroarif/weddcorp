@extends('layouts.app')

@section('title', 'Spreadsheet & RAB')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-3">
        <div>
            <h1 class="h3 mb-1 text-gray-800">Spreadsheet & RAB</h1>
            <small class="text-muted">Anggaran, rekap kas, dan data grid terkelola per klien</small>
        </div>
        @can('spreadsheets.manage')
            <a href="{{ route('spreadsheets.create') }}" class="btn btn-primary">
                <i class="fas fa-plus mr-1"></i> Tambah Spreadsheet
            </a>
        @endcan
    </div>

    <form method="GET" action="{{ route('spreadsheets.index') }}" class="card card-body mb-3">
        <div class="form-row align-items-end">
            <div class="form-group col-md-3">
                <label for="type">Jenis</label>
                <select id="type" name="type" class="form-control">
                    <option value="">Semua</option>
                    @foreach (\App\Core\Enums\SpreadsheetType::cases() as $type)
                        <option value="{{ $type->value }}" @selected(($filters['type'] ?? '') === $type->value)>{{ $type->label() }}</option>
                    @endforeach
                </select>
            </div>
            <div class="form-group col-md-4">
                <label for="q">Nama / Klien</label>
                <input type="text" id="q" name="q" value="{{ $filters['q'] ?? '' }}" class="form-control" placeholder="Cari spreadsheet…">
            </div>
            <div class="form-group col-md-2">
                <button type="submit" class="btn btn-secondary btn-block"><i class="fas fa-filter mr-1"></i> Filter</button>
            </div>
            <div class="form-group col-md-2">
                <a href="{{ route('spreadsheets.index') }}" class="btn btn-outline-secondary btn-block">Reset</a>
            </div>
        </div>
    </form>

    <div class="card">
        <div class="card-body p-0">
            <table class="table table-hover table-striped mb-0">
                <thead class="thead-light">
                <tr>
                    <th>Nama</th>
                    <th>Jenis</th>
                    <th>Klien</th>
                    <th>Versi</th>
                    <th>Diperbarui</th>
                    <th class="text-center">Aksi</th>
                </tr>
                </thead>
                <tbody>
                @forelse ($spreadsheets ?? [] as $sheet)
                    <tr>
                        <td class="font-weight-bold">{{ $sheet->name }}</td>
                        <td><span class="badge badge-info">{{ $sheet->type?->label() }}</span></td>
                        <td>
                            @if ($sheet->client)
                                <a href="{{ route('clients.show', $sheet->client) }}">{{ $sheet->client->fullName() }}</a>
                            @else
                                <span class="text-muted">Global</span>
                            @endif
                        </td>
                        <td><span class="badge badge-secondary">v{{ $sheet->version }}</span></td>
                        <td>{{ $sheet->updated_at?->diffForHumans() ?? '—' }}</td>
                        <td class="text-center text-nowrap">
                            <a href="{{ route('spreadsheets.show', $sheet) }}" class="btn btn-sm btn-outline-primary" title="Buka">
                                <i class="fas fa-table"></i> Buka
                            </a>
                            @can('spreadsheets.manage')
                                <form action="{{ route('spreadsheets.destroy', $sheet) }}" method="POST" class="d-inline"
                                      onsubmit="return confirm('Hapus spreadsheet ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button class="btn btn-sm btn-outline-danger" title="Hapus"><i class="fas fa-trash"></i></button>
                                </form>
                            @endcan
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="6" class="text-center text-muted py-5">Belum ada spreadsheet.</td></tr>
                @endforelse
                </tbody>
            </table>
        </div>
        @if (isset($spreadsheets) && $spreadsheets->hasPages())
            <div class="card-footer">{{ $spreadsheets->links() }}</div>
        @endif
    </div>
@endsection
