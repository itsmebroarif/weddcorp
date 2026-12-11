@extends('layouts.app')

@section('title', 'Kategori Vendor')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-3">
        <div>
            <h1 class="h3 mb-1 text-gray-800">Kategori Vendor</h1>
            <a href="{{ route('vendors.index') }}" class="small"><i class="fas fa-arrow-left mr-1"></i>Kembali ke daftar vendor</a>
        </div>
        @can('vendors.manage')
            <a href="{{ route('vendor-categories.create') }}" class="btn btn-primary">
                <i class="fas fa-plus mr-1"></i> Tambah Kategori
            </a>
        @endcan
    </div>

    <div class="card">
        <div class="card-body p-0">
            <table class="table table-hover table-striped mb-0">
                <thead class="thead-light">
                <tr>
                    <th style="width: 60px;">Urutan</th>
                    <th>Nama</th>
                    <th>Slug</th>
                    <th>Deskripsi</th>
                    <th class="text-center">Jumlah Vendor</th>
                    <th class="text-center">Aksi</th>
                </tr>
                </thead>
                <tbody>
                @forelse ($categories ?? [] as $category)
                    <tr>
                        <td>{{ $category->sort_order }}</td>
                        <td class="font-weight-bold">{{ $category->name }}</td>
                        <td><code>{{ $category->slug }}</code></td>
                        <td class="text-muted">{{ $category->description ?? '—' }}</td>
                        <td class="text-center">
                            <span class="badge badge-info">{{ $category->vendors_count ?? $category->vendors()->count() }}</span>
                        </td>
                        <td class="text-center text-nowrap">
                            @can('vendors.manage')
                                <a href="{{ route('vendor-categories.edit', $category) }}" class="btn btn-sm btn-outline-secondary" title="Ubah">
                                    <i class="fas fa-pen"></i>
                                </a>
                                <form action="{{ route('vendor-categories.destroy', $category) }}" method="POST" class="d-inline"
                                      onsubmit="return confirm('Hapus kategori ini?')">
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
                    <tr><td colspan="6" class="text-center text-muted py-5">Belum ada kategori.</td></tr>
                @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection
