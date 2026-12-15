@extends('layouts.app')

@section('title', 'Pengeluaran')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-3">
        <div>
            <h1 class="h3 mb-1 text-gray-800">Pengeluaran</h1>
            <a href="{{ route('payments.index') }}" class="small"><i class="fas fa-arrow-left mr-1"></i>Kembali ke pembayaran</a>
        </div>
        @can('payments.manage')
            <a href="{{ route('expenses.create') }}" class="btn btn-primary">
                <i class="fas fa-plus mr-1"></i> Tambah Pengeluaran
            </a>
        @endcan
    </div>

    <div class="row mb-3">
        <div class="col-md-4">
            <div class="card kpi-card kpi-orange">
                <div class="card-body py-2">
                    <div class="text-muted text-uppercase small">Total Pengeluaran (filter aktif)</div>
                    <div class="font-weight-bold">{{ \App\Core\Support\Rupiah::format($totalAmount ?? 0) }}</div>
                </div>
            </div>
        </div>
    </div>

    <form method="GET" action="{{ route('expenses.index') }}" class="card card-body mb-3">
        <div class="form-row align-items-end">
            <div class="form-group col-md-3">
                <label for="category">Kategori</label>
                <select id="category" name="category" class="form-control">
                    <option value="">Semua</option>
                    @foreach ($categories ?? [] as $category)
                        <option value="{{ $category }}" @selected(($filters['category'] ?? '') === $category)>{{ $category }}</option>
                    @endforeach
                </select>
            </div>
            <div class="form-group col-md-3">
                <label for="date_from">Dari Tanggal</label>
                <input type="date" id="date_from" name="date_from" class="form-control" value="{{ $filters['date_from'] ?? '' }}" placeholder="Dari tanggal">
            </div>
            <div class="form-group col-md-3">
                <label for="date_to">Sampai</label>
                <input type="date" id="date_to" name="date_to" class="form-control" value="{{ $filters['date_to'] ?? '' }}" placeholder="Sampai tanggal">
            </div>
            <div class="form-group col-md-2">
                <button type="submit" class="btn btn-secondary btn-block"><i class="fas fa-filter mr-1"></i> Filter</button>
            </div>
            <div class="form-group col-md-1">
                <a href="{{ route('expenses.index') }}" class="btn btn-outline-secondary btn-block">Reset</a>
            </div>
        </div>
    </form>

    <div class="card">
        <div class="card-body p-0">
            <table class="table table-hover table-striped mb-0">
                <thead class="thead-light">
                <tr>
                    <th>Tanggal</th>
                    <th>Kategori</th>
                    <th>Deskripsi</th>
                    <th>Klien</th>
                    <th>Vendor</th>
                    <th class="text-right">Nominal</th>
                    <th>Pencatat</th>
                    <th class="text-center">Aksi</th>
                </tr>
                </thead>
                <tbody>
                @forelse ($expenses ?? [] as $expense)
                    <tr>
                        <td>{{ $expense->incurred_at?->isoFormat('D MMM Y') ?? '—' }}</td>
                        <td><span class="badge badge-light">{{ $expense->category }}</span></td>
                        <td>{{ $expense->description }}</td>
                        <td>
                            @if ($expense->client)
                                <a href="{{ route('clients.show', $expense->client) }}">{{ $expense->client->fullName() }}</a>
                            @else
                                <span class="text-muted">Global</span>
                            @endif
                        </td>
                        <td>{{ $expense->vendor?->name ?? '—' }}</td>
                        <td class="text-right font-weight-bold">{{ \App\Core\Support\Rupiah::format($expense->amount) }}</td>
                        <td>{{ $expense->recordedBy?->name ?? '—' }}</td>
                        <td class="text-center text-nowrap">
                            @can('payments.manage')
                                <a href="{{ route('expenses.edit', $expense) }}" class="btn btn-sm btn-outline-secondary" title="Ubah">
                                    <i class="fas fa-pen"></i>
                                </a>
                                <form action="{{ route('expenses.destroy', $expense) }}" method="POST" class="d-inline"
                                      data-confirm="Hapus pengeluaran ini?">
                                    @csrf
                                    @method('DELETE')
                                    <button class="btn btn-sm btn-outline-danger" title="Hapus"><i class="fas fa-trash"></i></button>
                                </form>
                            @else
                                <span class="text-muted">—</span>
                            @endcan
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="8" class="text-center text-muted py-5">Belum ada pengeluaran.</td></tr>
                @endforelse
                </tbody>
            </table>
        </div>
        @if (isset($expenses) && $expenses->hasPages())
            <div class="card-footer">{{ $expenses->links() }}</div>
        @endif
    </div>
@endsection
