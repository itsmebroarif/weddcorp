@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-3">
        <div>
            <h1 class="h3 mb-0 text-gray-800">Dashboard</h1>
            <small class="text-muted">Ringkasan operasional hari ini</small>
        </div>
        <span class="text-muted">{{ now()->translatedFormat('l, d F Y') }}</span>
    </div>

    {{-- KPI --}}
    <div class="row">
        <div class="col-md-3 col-sm-6 mb-3">
            <div class="card kpi-card">
                <div class="card-body">
                    <div class="text-muted text-uppercase small">Lead Bulan Ini</div>
                    <div class="h3 font-weight-bold">{{ $leadsBulanIni ?? 0 }}</div>
                </div>
            </div>
        </div>
        <div class="col-md-3 col-sm-6 mb-3">
            <div class="card kpi-card kpi-green">
                <div class="card-body">
                    <div class="text-muted text-uppercase small">Deal / Persiapan</div>
                    <div class="h3 font-weight-bold">{{ $dealBulanIni ?? 0 }}</div>
                </div>
            </div>
        </div>
        <div class="col-md-3 col-sm-6 mb-3">
            <div class="card kpi-card kpi-orange">
                <div class="card-body">
                    <div class="text-muted text-uppercase small">Omzet Bulan Ini</div>
                    <div class="h3 font-weight-bold">{{ \App\Core\Support\Rupiah::format($omzetBulanIni ?? 0) }}</div>
                </div>
            </div>
        </div>
        <div class="col-md-3 col-sm-6 mb-3">
            <div class="card kpi-card kpi-red">
                <div class="card-body">
                    <div class="text-muted text-uppercase small">Piutang</div>
                    <div class="h3 font-weight-bold">{{ \App\Core\Support\Rupiah::format($piutang ?? 0) }}</div>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        {{-- Klien terbaru --}}
        <div class="col-lg-7 mb-3">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <strong>Klien Terbaru</strong>
                    <a href="{{ route('clients.index') }}" class="btn btn-sm btn-outline-primary">Lihat semua</a>
                </div>
                <div class="card-body p-0">
                    <table class="table table-hover mb-0">
                        <thead class="thead-light">
                        <tr>
                            <th>Klien</th>
                            <th>Tgl Nikah</th>
                            <th>Status</th>
                            <th class="text-right">Nilai</th>
                        </tr>
                        </thead>
                        <tbody>
                        @forelse ($latestClients ?? [] as $client)
                            <tr>
                                <td>
                                    <a href="{{ route('clients.show', $client) }}">{{ $client->fullName() }}</a>
                                    <br><small class="text-muted">{{ $client->lead_source?->label() }}</small>
                                </td>
                                <td>{{ $client->wedding_date?->isoFormat('D MMM Y') }}</td>
                                <td><span class="badge badge-info badge-status">{{ $client->status?->label() }}</span></td>
                                <td class="text-right">{{ \App\Core\Support\Rupiah::format($client->total_budget) }}</td>
                            </tr>
                        @empty
                            <tr><td colspan="4" class="text-center text-muted py-4">Belum ada klien.</td></tr>
                        @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        {{-- Pembayaran terbaru + acara mendatang --}}
        <div class="col-lg-5 mb-3">
            <div class="card mb-3">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <strong>Pembayaran Terbaru</strong>
                    @can('payments.manage')
                        <a href="{{ route('payments.index') }}" class="btn btn-sm btn-outline-primary">Rekap kas</a>
                    @endcan
                </div>
                <div class="card-body p-0">
                    <table class="table table-hover mb-0">
                        <thead class="thead-light">
                        <tr><th>Invoice</th><th>Klien</th><th class="text-right">Nominal</th></tr>
                        </thead>
                        <tbody>
                        @forelse ($latestPayments ?? [] as $payment)
                            <tr>
                                <td>{{ $payment->invoice_number }}</td>
                                <td>{{ $payment->client?->fullName() }}</td>
                                <td class="text-right">{{ \App\Core\Support\Rupiah::format($payment->amount) }}</td>
                            </tr>
                        @empty
                            <tr><td colspan="3" class="text-center text-muted py-4">Belum ada pembayaran.</td></tr>
                        @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

            <div class="card">
                <div class="card-header"><strong>Pernikahan Mendatang (30 Hari)</strong></div>
                <ul class="list-group list-group-flush">
                    @forelse ($upcomingWeddings ?? [] as $client)
                        <li class="list-group-item d-flex justify-content-between align-items-center">
                            <a href="{{ route('clients.show', $client) }}">{{ $client->fullName() }}</a>
                            <span class="badge badge-primary">{{ $client->wedding_date?->isoFormat('D MMM Y') }}</span>
                        </li>
                    @empty
                        <li class="list-group-item text-center text-muted py-4">Tidak ada acara dalam 30 hari.</li>
                    @endforelse
                </ul>
            </div>
        </div>
    </div>
@endsection
