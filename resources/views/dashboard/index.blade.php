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

    {{-- Grafik omzet & lead (Chart.js lokal, prd.md M0-02) --}}
    <div class="row">
        <div class="col-12 mb-3">
            <div class="card card-animate">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <strong>Omzet &amp; Lead — 6 Bulan Terakhir</strong>
                    <span class="small text-muted">Omzet dari pembayaran berstatus lunas</span>
                </div>
                <div class="card-body">
                    <div class="chart-box" style="height: 280px;">
                        <canvas id="revenue-chart" aria-label="Grafik omzet dan lead" role="img"></canvas>
                    </div>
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

@push('scripts')
    <script>
        (function () {
            'use strict';

            var canvas = document.getElementById('revenue-chart');
            if (!canvas || typeof window.Chart === 'undefined') return;

            var chart = @json($chartData ?? ['labels' => [], 'revenue' => [], 'leads' => []]);
            var accent = getComputedStyle(document.documentElement).getPropertyValue('--crm-accent').trim() || '#007bff';

            new window.Chart(canvas.getContext('2d'), {
                type: 'bar',
                data: {
                    labels: chart.labels,
                    datasets: [
                        {
                            label: 'Omzet (Rp)',
                            data: chart.revenue,
                            backgroundColor: accent + '99',
                            borderColor: accent,
                            borderWidth: 1,
                            borderRadius: 6,
                            maxBarThickness: 46,
                            yAxisID: 'y'
                        },
                        {
                            type: 'line',
                            label: 'Lead Baru',
                            data: chart.leads,
                            borderColor: '#28a745',
                            backgroundColor: '#28a745',
                            borderWidth: 2,
                            tension: 0.35,
                            pointRadius: 3,
                            pointHoverRadius: 5,
                            yAxisID: 'y1'
                        }
                    ]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    interaction: { mode: 'index', intersect: false },
                    plugins: {
                        legend: { position: 'bottom' },
                        tooltip: {
                            callbacks: {
                                label: function (context) {
                                    if (context.dataset.yAxisID === 'y') {
                                        return ' Omzet: ' + new Intl.NumberFormat('id-ID', {
                                            style: 'currency', currency: 'IDR', maximumFractionDigits: 0
                                        }).format(context.parsed.y);
                                    }
                                    return ' Lead: ' + context.parsed.y;
                                }
                            }
                        }
                    },
                    scales: {
                        y: {
                            beginAtZero: true,
                            ticks: {
                                callback: function (value) {
                                    return value >= 1000000
                                        ? 'Rp ' + (value / 1000000).toFixed(0) + ' jt'
                                        : 'Rp ' + value;
                                }
                            }
                        },
                        y1: {
                            beginAtZero: true,
                            position: 'right',
                            grid: { drawOnChartArea: false },
                            ticks: { precision: 0 }
                        }
                    }
                }
            });
        })();
    </script>
@endpush
