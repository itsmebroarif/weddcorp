@extends('layouts.app')

@section('title', 'Paket')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h1 class="h3 mb-0 text-gray-800">Paket Layanan</h1>
        @can('packages.manage')
            <a href="{{ route('packages.create') }}" class="btn btn-primary">
                <i class="fas fa-plus mr-1"></i> Tambah Paket
            </a>
        @endcan
    </div>

    <form method="GET" action="{{ route('packages.index') }}" class="card card-body mb-3">
        <div class="form-row align-items-end">
            <div class="form-group col-md-5">
                <label for="q">Pencarian</label>
                <input type="text" id="q" name="q" value="{{ $filters['q'] ?? '' }}" class="form-control" placeholder="Nama paket">
            </div>
            <div class="form-group col-md-3">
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
            <div class="form-group col-md-2">
                <a href="{{ route('packages.index') }}" class="btn btn-outline-secondary btn-block">Reset</a>
            </div>
        </div>
    </form>

    <div class="row">
        @forelse ($packages ?? [] as $package)
            <div class="col-lg-4 col-md-6 mb-4">
                <div class="card h-100">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-start mb-2">
                            <h5 class="mb-0">
                                <a href="{{ route('packages.show', $package) }}">{{ $package->name }}</a>
                            </h5>
                            <span class="badge badge-{{ $package->is_active ? 'success' : 'secondary' }}">
                                {{ $package->is_active ? 'Aktif' : 'Nonaktif' }}
                            </span>
                        </div>
                        <p class="text-muted small">{{ \Illuminate\Support\Str::limit($package->description ?? '', 90) }}</p>
                        <div class="d-flex justify-content-between border-top pt-2">
                            <div>
                                <small class="text-muted d-block">Harga Jual</small>
                                <strong class="text-primary">{{ \App\Core\Support\Rupiah::format($package->selling_price) }}</strong>
                            </div>
                            <div class="text-right">
                                <small class="text-muted d-block">Margin</small>
                                <strong class="text-success">
                                    {{ \App\Core\Support\Rupiah::format($package->margin()) }}
                                    <small>({{ $package->marginPercent() }}%)</small>
                                </strong>
                            </div>
                        </div>
                        <div class="mt-2">
                            <small class="text-muted">
                                <i class="fas fa-list mr-1"></i>{{ $package->items_count ?? $package->items()->count() }} item
                            </small>
                        </div>
                    </div>
                    <div class="card-footer bg-white d-flex justify-content-between">
                        <a href="{{ route('packages.show', $package) }}" class="btn btn-sm btn-outline-primary">
                            <i class="fas fa-eye mr-1"></i> Detail
                        </a>
                        @can('packages.manage')
                            <a href="{{ route('packages.edit', $package) }}" class="btn btn-sm btn-outline-secondary">
                                <i class="fas fa-pen mr-1"></i> Ubah
                            </a>
                        @endcan
                    </div>
                </div>
            </div>
        @empty
            <div class="col-12">
                <div class="alert alert-light border text-center py-5">
                    Belum ada paket. Buat paket pertama Anda.
                </div>
            </div>
        @endforelse
    </div>

    @if (isset($packages) && $packages->hasPages())
        <div class="d-flex justify-content-center">{{ $packages->links() }}</div>
    @endif
@endsection
