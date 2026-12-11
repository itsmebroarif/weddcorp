@extends('layouts.app')

@section('title', 'Service Item')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h1 class="h3 mb-0 text-gray-800">Service Item</h1>
        @can('packages.manage')
            <a href="{{ route('service-items.create') }}" class="btn btn-primary">
                <i class="fas fa-plus mr-1"></i> Tambah Item
            </a>
        @endcan
    </div>

    <form method="GET" action="{{ route('service-items.index') }}" class="card card-body mb-3">
        <div class="form-row align-items-end">
            <div class="form-group col-md-4">
                <label for="q">Pencarian</label>
                <input type="text" id="q" name="q" value="{{ $filters['q'] ?? '' }}" class="form-control" placeholder="Nama atau SKU">
            </div>
            <div class="form-group col-md-3">
                <label for="category">Kategori</label>
                <select id="category" name="category" class="form-control">
                    <option value="">Semua</option>
                    @foreach ($categories ?? [] as $category)
                        <option value="{{ $category }}" @selected(($filters['category'] ?? '') === $category)>{{ $category }}</option>
                    @endforeach
                </select>
            </div>
            <div class="form-group col-md-2">
                <label for="is_active">Status</label>
                <select id="is_active" name="is_active" class="form-control">
                    <option value="">Semua</option>
                    <option value="1" @selected(($filters['is_active'] ?? '') === '1')>Aktif</option>
                    <option value="0" @selected(($filters['is_active'] ?? '') === '0')>Nonaktif</option>
                </select>
            </div>
            <div class="form-group col-md-2">
                <button type="submit" class="btn btn-secondary btn-block"><i class="fas fa-filter mr-1"></i> Filter</button>
            </div>
            <div class="form-group col-md-1">
                <a href="{{ route('service-items.index') }}" class="btn btn-outline-secondary btn-block">Reset</a>
            </div>
        </div>
    </form>

    <div class="card">
        <div class="card-body p-0">
            <table class="table table-hover table-striped mb-0">
                <thead class="thead-light">
                <tr>
                    <th>SKU</th>
                    <th>Nama</th>
                    <th>Kategori</th>
                    <th>Satuan</th>
                    <th>Vendor Default</th>
                    <th class="text-right">HPP</th>
                    <th class="text-right">Harga Jual</th>
                    <th class="text-right">Margin</th>
                    <th>Status</th>
                    <th class="text-center">Aksi</th>
                </tr>
                </thead>
                <tbody>
                @forelse ($serviceItems ?? [] as $item)
                    <tr>
                        <td><code>{{ $item->sku }}</code></td>
                        <td class="font-weight-bold">{{ $item->name }}</td>
                        <td><span class="badge badge-light">{{ $item->category }}</span></td>
                        <td>{{ $item->unit?->label() }}</td>
                        <td>{{ $item->vendor?->name ?? '—' }}</td>
                        <td class="text-right text-muted">{{ \App\Core\Support\Rupiah::format($item->cost_price) }}</td>
                        <td class="text-right">{{ \App\Core\Support\Rupiah::format($item->selling_price) }}</td>
                        <td class="text-right text-success">{{ \App\Core\Support\Rupiah::format($item->margin()) }}</td>
                        <td>
                            <span class="badge badge-{{ $item->is_active ? 'success' : 'secondary' }}">
                                {{ $item->is_active ? 'Aktif' : 'Nonaktif' }}
                            </span>
                        </td>
                        <td class="text-center text-nowrap">
                            @can('packages.manage')
                                <a href="{{ route('service-items.edit', $item) }}" class="btn btn-sm btn-outline-secondary" title="Ubah">
                                    <i class="fas fa-pen"></i>
                                </a>
                                <form action="{{ route('service-items.destroy', $item) }}" method="POST" class="d-inline"
                                      onsubmit="return confirm('Hapus item ini?')">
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
                    <tr>
                        <td colspan="10" class="text-center text-muted py-5">Belum ada service item.</td>
                    </tr>
                @endforelse
                </tbody>
            </table>
        </div>
        @if (isset($serviceItems) && $serviceItems->hasPages())
            <div class="card-footer">{{ $serviceItems->links() }}</div>
        @endif
    </div>
@endsection
