@extends('layouts.app')

@section('title', 'Vendor')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h1 class="h3 mb-0 text-gray-800">Vendor</h1>
        <div>
            @can('vendors.manage')
                <a href="{{ route('vendor-categories.index') }}" class="btn btn-outline-secondary">
                    <i class="fas fa-tags mr-1"></i> Kategori
                </a>
                <a href="{{ route('vendors.create') }}" class="btn btn-primary">
                    <i class="fas fa-plus mr-1"></i> Tambah Vendor
                </a>
            @endcan
        </div>
    </div>

    <form method="GET" action="{{ route('vendors.index') }}" class="card card-body mb-3">
        <div class="form-row align-items-end">
            <div class="form-group col-md-4">
                <label for="q">Pencarian</label>
                <input type="text" id="q" name="q" value="{{ $filters['q'] ?? '' }}" class="form-control" placeholder="Nama, kontak, atau kota">
            </div>
            <div class="form-group col-md-3">
                <label for="vendor_category_id">Kategori</label>
                <select id="vendor_category_id" name="vendor_category_id" class="form-control">
                    <option value="">Semua</option>
                    @foreach ($categories ?? [] as $category)
                        <option value="{{ $category->id }}" @selected((string) ($filters['vendor_category_id'] ?? '') === (string) $category->id)>
                            {{ $category->name }}
                        </option>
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
                <a href="{{ route('vendors.index') }}" class="btn btn-outline-secondary btn-block">Reset</a>
            </div>
        </div>
    </form>

    <div class="card">
        <div class="card-body p-0">
            <table class="table table-hover table-striped mb-0">
                <thead class="thead-light">
                <tr>
                    <th>Nama</th>
                    <th>Kategori</th>
                    <th>Kontak Person</th>
                    <th>Telepon</th>
                    <th>Kota</th>
                    <th>Rating</th>
                    <th>Status</th>
                    <th class="text-center">Aksi</th>
                </tr>
                </thead>
                <tbody>
                @forelse ($vendors ?? [] as $vendor)
                    <tr>
                        <td class="font-weight-bold">
                            {{ $vendor->name }}
                            @if ($vendor->email)<br><small class="text-muted">{{ $vendor->email }}</small>@endif
                        </td>
                        <td><span class="badge badge-light">{{ $vendor->category?->name ?? '—' }}</span></td>
                        <td>{{ $vendor->contact_person ?? '—' }}</td>
                        <td>{{ $vendor->phone ?? '—' }}</td>
                        <td>{{ $vendor->city ?? '—' }}</td>
                        <td>
                            @for ($i = 1; $i <= 5; $i++)
                                <i class="fas fa-star {{ $i <= $vendor->rating ? 'text-warning' : 'text-muted' }} small"></i>
                            @endfor
                        </td>
                        <td>
                            <span class="badge badge-{{ $vendor->is_active ? 'success' : 'secondary' }}">
                                {{ $vendor->is_active ? 'Aktif' : 'Nonaktif' }}
                            </span>
                        </td>
                        <td class="text-center text-nowrap">
                            @can('vendors.manage')
                                <a href="{{ route('vendors.edit', $vendor) }}" class="btn btn-sm btn-outline-secondary" title="Ubah">
                                    <i class="fas fa-pen"></i>
                                </a>
                                <form action="{{ route('vendors.destroy', $vendor) }}" method="POST" class="d-inline"
                                      onsubmit="return confirm('Hapus vendor ini?')">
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
                    <tr><td colspan="8" class="text-center text-muted py-5">Belum ada vendor.</td></tr>
                @endforelse
                </tbody>
            </table>
        </div>
        @if (isset($vendors) && $vendors->hasPages())
            <div class="card-footer">{{ $vendors->links() }}</div>
        @endif
    </div>
@endsection
