@extends('layouts.app')

@section('title', 'Klien')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h1 class="h3 mb-0 text-gray-800">Klien</h1>
        @can('clients.manage')
            <a href="{{ route('clients.create') }}" class="btn btn-primary">
                <i class="fas fa-plus mr-1"></i> Tambah Klien
            </a>
        @endcan
    </div>

    {{-- Filter --}}
    <form method="GET" action="{{ route('clients.index') }}" class="card card-body mb-3">
        <div class="form-row align-items-end">
            <div class="form-group col-md-4">
                <label for="q">Pencarian</label>
                <input type="text" id="q" name="q" value="{{ $filters['q'] ?? '' }}" class="form-control"
                       placeholder="Nama, telepon, email, atau UUID">
            </div>
            <div class="form-group col-md-2">
                <label for="status">Status</label>
                <select id="status" name="status" class="form-control">
                    <option value="">Semua</option>
                    @foreach (\App\Core\Enums\ClientStatus::cases() as $status)
                        <option value="{{ $status->value }}" @selected(($filters['status'] ?? '') === $status->value)>
                            {{ $status->label() }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="form-group col-md-2">
                <label for="lead_source">Sumber</label>
                <select id="lead_source" name="lead_source" class="form-control">
                    <option value="">Semua</option>
                    @foreach (\App\Core\Enums\LeadSource::cases() as $source)
                        <option value="{{ $source->value }}" @selected(($filters['lead_source'] ?? '') === $source->value)>
                            {{ $source->label() }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="form-group col-md-2">
                <button type="submit" class="btn btn-secondary btn-block"><i class="fas fa-filter mr-1"></i> Filter</button>
            </div>
            <div class="form-group col-md-2">
                <a href="{{ route('clients.index') }}" class="btn btn-outline-secondary btn-block">Reset</a>
            </div>
        </div>
    </form>

    <div class="card">
        <div class="card-body p-0">
            <table class="table table-hover table-striped mb-0">
                <thead class="thead-light">
                <tr>
                    <th>Klien</th>
                    <th>Telepon</th>
                    <th>Tgl Nikah</th>
                    <th>Status</th>
                    <th>Sumber</th>
                    <th class="text-right">Nilai Kontrak</th>
                    <th>PIC</th>
                    <th class="text-center">Aksi</th>
                </tr>
                </thead>
                <tbody>
                @forelse ($clients ?? [] as $client)
                    <tr>
                        <td>
                            <a href="{{ route('clients.show', $client) }}" class="font-weight-bold">
                                {{ $client->fullName() }}
                            </a>
                            <br><small class="text-muted">{{ $client->guest_count }} tamu</small>
                        </td>
                        <td>{{ $client->phone }}</td>
                        <td>{{ $client->wedding_date?->isoFormat('D MMM Y') }}</td>
                        <td><span class="badge badge-info badge-status">{{ $client->status?->label() }}</span></td>
                        <td>{{ $client->lead_source?->label() }}</td>
                        <td class="text-right">{{ \App\Core\Support\Rupiah::format($client->total_budget) }}</td>
                        <td>{{ $client->assignedTo?->name ?? '—' }}</td>
                        <td class="text-center">
                            <a href="{{ route('clients.show', $client) }}" class="btn btn-sm btn-outline-primary" title="Detail">
                                <i class="fas fa-eye"></i>
                            </a>
                            @can('clients.manage')
                                <a href="{{ route('clients.edit', $client) }}" class="btn btn-sm btn-outline-secondary" title="Ubah">
                                    <i class="fas fa-pen"></i>
                                </a>
                            @endcan
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="8" class="text-center text-muted py-5">
                            Tidak ada klien. Tambahkan klien pertama Anda.
                        </td>
                    </tr>
                @endforelse
                </tbody>
            </table>
        </div>
        @if (isset($clients) && $clients->hasPages())
            <div class="card-footer">{{ $clients->links() }}</div>
        @endif
    </div>
@endsection
