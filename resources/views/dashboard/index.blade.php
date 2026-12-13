@extends('layouts.app')

@section('title', 'Dashboard')

@php
    $rupiah = fn (int|float|string $value): string => \App\Core\Support\Rupiah::format($value);
    $greetingName = explode(' ', trim((string) auth()->user()?->name))[0] ?: 'Tim';
    $leadTotal = array_sum(array_column($leadSources, 'count'));
    $pipelineColors = [
        'inquiry' => 'info',
        'meeting' => '',
        'deal' => 'green',
        'preparation' => 'orange',
        'completed' => '',
        'cancelled' => 'red',
    ];

    $conversion = max(0, min(100, (float) $summary['conversion']));
    $ringRadius = 52;
    $ringCircumference = 2 * M_PI * $ringRadius;
    $ringOffset = $ringCircumference * (1 - $conversion / 100);
@endphp

@section('content')
    <x-m-page-header
        title="Dashboard"
        subtitle="Ringkasan bisnis {{ now()->translatedFormat('F Y') }} — data diperbarui {{ now()->isoFormat('HH:mm') }}"
    >
        <x-slot:actions>
            <a href="{{ route('dashboard.presentation') }}" class="btn btn-light">
                <i class="fas fa-chalkboard-teacher"></i>
                <span class="d-none d-sm-inline">Presentasi Bisnis</span>
                <span class="d-sm-none">Presentasi</span>
            </a>
            <button type="button" class="btn btn-primary" data-toggle="modal" data-target="#printModal">
                <i class="fas fa-print"></i> Cetak Laporan
            </button>
        </x-slot:actions>
    </x-m-page-header>

    <div class="row">
        {{-- Sapaan & konversi --}}
        <div class="col-12 col-lg-8 mb-3">
            <section class="md-hero md-animate h-100">
                <div style="min-width:0;">
                    <span class="md-hero__eyebrow">Wedding Organizer Operating System</span>
                    <h2 class="md-hero__title">Halo, {{ $greetingName }} 👋</h2>
                    <p class="md-hero__text">
                        Ada {{ $summary['active_clients'] }} klien aktif, {{ $summary['leads'] }} lead baru, dan
                        {{ $upcomingWeddings->count() }} acara dalam 30 hari ke depan. Cek pipeline dan arus kas di bawah.
                    </p>
                    <div class="md-hero__actions">
                        @can('clients.view')
                            <a href="{{ route('clients.index') }}" class="btn btn-sm btn-hero">
                                <i class="fas fa-user-friends"></i> Kelola klien
                            </a>
                        @endcan
                        <a href="{{ route('dashboard.presentation') }}" class="btn btn-sm btn-hero-ghost">
                            <i class="fas fa-play"></i> Mulai presentasi
                        </a>
                    </div>
                </div>
                <div class="md-ring" role="img" aria-label="Konversi lead ke deal {{ number_format($conversion, 1, ',', '.') }} persen">
                    <svg viewBox="0 0 120 120" aria-hidden="true">
                        <circle class="md-ring__track" cx="60" cy="60" r="{{ $ringRadius }}"></circle>
                        <circle class="md-ring__value" cx="60" cy="60" r="{{ $ringRadius }}"
                                style="stroke-dasharray: {{ round($ringCircumference, 2) }}; stroke-dashoffset: {{ round($ringOffset, 2) }};"></circle>
                    </svg>
                    <div class="md-ring__label">
                        <strong>{{ number_format($summary['conversion'], 1, ',', '.') }}%</strong>
                        <span>Konversi</span>
                    </div>
                </div>
            </section>
        </div>

        {{-- Sorotan omzet --}}
        <div class="col-12 col-lg-4 mb-3 md-animate">
            <section class="md-card md-spotlight h-100">
                <div class="md-card__body" style="padding:1.15rem 1.2rem;">
                    <div class="d-flex justify-content-between align-items-start flex-wrap" style="gap:.5rem;">
                        <span class="md-eyebrow">Omzet bulan ini</span>
                        @if ($revenueGrowth !== null)
                            <span class="md-chip {{ $revenueGrowth >= 0 ? 'md-chip--up' : 'md-chip--down' }}">
                                <i class="fas fa-arrow-{{ $revenueGrowth >= 0 ? 'up' : 'down' }}"></i>
                                {{ number_format(abs($revenueGrowth), 1, ',', '.') }}%
                            </span>
                        @endif
                    </div>
                    <div class="md-money mt-2">{{ $rupiah($summary['revenue']) }}</div>
                    <div class="md-section-note mt-1">
                        {{ $summary['deals'] }} deal baru · rata-rata {{ $rupiah($summary['avg_deal']) }}
                    </div>

                    <div class="md-spotlight__sub">
                        <div>
                            <span>Laba bersih</span>
                            <strong class="{{ $summary['profit'] >= 0 ? 'text-success' : 'text-danger' }}">
                                {{ $rupiah($summary['profit']) }}
                            </strong>
                        </div>
                        <div>
                            <span>Pengeluaran</span>
                            <strong>{{ $rupiah($summary['expenses']) }}</strong>
                        </div>
                    </div>
                </div>
            </section>
        </div>
    </div>

    {{-- KPI ringkas --}}
    <div class="row">
        <div class="col-12 col-sm-6 col-xl-3 mb-3 md-animate">
            <x-m-stat
                label="Lead Baru"
                :value="$summary['leads']"
                icon="fas fa-user-plus"
                tone="primary"
                :trend="$leadsGrowth"
                hint="vs bulan lalu"
            />
        </div>
        <div class="col-12 col-sm-6 col-xl-3 mb-3 md-animate">
            <x-m-stat
                label="Deal Baru"
                :value="$summary['deals']"
                icon="fas fa-handshake"
                tone="success"
                :hint="'Konversi '.number_format($summary['conversion'], 1, ',', '.').'%'"
            />
        </div>
        <div class="col-12 col-sm-6 col-xl-3 mb-3 md-animate">
            <x-m-stat
                label="Piutang"
                :value="$rupiah($summary['piutang'])"
                icon="fas fa-file-invoice-dollar"
                tone="warning"
                hint="Sisa tagihan klien"
            />
        </div>
        <div class="col-12 col-sm-6 col-xl-3 mb-3 md-animate">
            <x-m-stat
                label="Klien Aktif"
                :value="$summary['active_clients']"
                icon="fas fa-users"
                tone="info"
                :hint="$summary['total_clients'].' klien terdaftar'"
            />
        </div>
    </div>

    {{-- Grafik & pipeline --}}
    <div class="row">
        <div class="col-12 col-lg-8 mb-3 md-animate">
            <x-m-card
                class="h-100"
                title="Tren Omzet, Biaya & Lead"
                subtitle="Enam bulan terakhir"
                icon="fas fa-chart-bar"
            >
                <x-slot:actions>
                    <span class="md-legend d-none d-sm-flex">
                        <span><i style="background:var(--crm-accent);"></i> Omzet</span>
                        <span><i style="background:#cbd5e1;"></i> Biaya</span>
                        <span><i style="background:#16a34a;"></i> Lead</span>
                    </span>
                </x-slot:actions>
                <div class="chart-box">
                    <canvas id="revenue-chart" aria-label="Grafik omzet, biaya, dan lead" role="img"></canvas>
                </div>
            </x-m-card>
        </div>

        <div class="col-12 col-lg-4 mb-3 md-animate">
            <x-m-card
                class="h-100"
                title="Pipeline Klien"
                subtitle="Distribusi status saat ini"
                icon="fas fa-filter"
            >
                <x-slot:actions>
                    @can('clients.view')
                        <a href="{{ route('clients.index') }}" class="btn btn-sm btn-light">Lihat</a>
                    @endcan
                </x-slot:actions>

                <div class="d-flex flex-column" style="gap:.7rem;">
                    @foreach ($pipeline as $stage)
                        <div>
                            <div class="d-flex justify-content-between align-items-center mb-1">
                                <span style="font-size:.8rem;font-weight:600;">{{ $stage['label'] }}</span>
                                <span class="md-section-note">{{ $stage['count'] }} · {{ number_format($stage['percent'], 1, ',', '.') }}%</span>
                            </div>
                            <div class="md-progress">
                                <div class="md-progress__bar {{ $pipelineColors[$stage['status']] ? 'md-progress__bar--'.$pipelineColors[$stage['status']] : '' }}"
                                     style="width: {{ max(2, $stage['bar']) }}%"></div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </x-m-card>
        </div>
    </div>

    {{-- Sumber lead / paket / agenda --}}
    <div class="row">
        <div class="col-12 col-md-6 col-xl-4 mb-3 md-animate">
            <x-m-card
                class="h-100"
                title="Sumber Lead"
                subtitle="Bulan berjalan"
                icon="fas fa-bullseye"
            >
                @if ($leadTotal === 0)
                    <x-m-empty icon="fas fa-bullseye" text="Belum ada lead bulan ini." />
                @else
                    @foreach ($leadSources as $source)
                        <div class="md-source-row">
                            <span class="md-source-row__name">{{ $source['label'] }}</span>
                            <span class="md-source-row__track">
                                <span class="md-progress d-block">
                                    <span class="md-progress__bar" style="width: {{ max(2, $source['percent']) }}%;"></span>
                                </span>
                            </span>
                            <span class="md-source-row__count">{{ $source['count'] }} · {{ number_format($source['percent'], 0, ',', '.') }}%</span>
                        </div>
                    @endforeach
                @endif
            </x-m-card>
        </div>

        <div class="col-12 col-md-6 col-xl-4 mb-3 md-animate">
            <x-m-card
                class="h-100"
                title="Paket Terlaris"
                subtitle="Berdasarkan jumlah klien"
                icon="fas fa-box-open"
            >
                @if ($topPackages->isEmpty())
                    <x-m-empty icon="fas fa-box-open" text="Belum ada paket." />
                @else
                    <div class="md-list">
                        @foreach ($topPackages as $package)
                            <div class="md-list__item">
                                <span class="md-avatar" style="border-radius:11px;">
                                    {{ mb_strtoupper(mb_substr($package->name, 0, 1)) }}
                                </span>
                                <span class="md-list__main">
                                    <a href="{{ route('packages.show', $package) }}" class="md-list__title">{{ $package->name }}</a>
                                    <span class="md-list__meta">{{ $package->clients_count }} klien · {{ $rupiah($package->selling_price) }}</span>
                                </span>
                                <span class="md-list__value">
                                    {{ $rupiah($package->clients_revenue ?? 0) }}
                                    <small>nilai klien</small>
                                </span>
                            </div>
                        @endforeach
                    </div>
                @endif
            </x-m-card>
        </div>

        <div class="col-12 col-md-6 col-xl-4 mb-3 md-animate">
            <x-m-card
                class="h-100"
                title="Agenda 30 Hari"
                subtitle="Pernikahan terdekat"
                icon="fas fa-calendar-day"
            >
                @if ($upcomingWeddings->isEmpty())
                    <x-m-empty icon="far fa-calendar-check" text="Tidak ada acara dalam 30 hari." />
                @else
                    <div class="md-list">
                        @foreach ($upcomingWeddings as $client)
                            @php
                                $daysLeft = (int) now()->startOfDay()->diffInDays($client->wedding_date->copy()->startOfDay(), false);
                            @endphp
                            <div class="md-list__item">
                                <span class="md-chip {{ $daysLeft <= 7 ? 'md-chip--down' : 'md-chip--primary' }}" style="min-width:52px;justify-content:center;">
                                    {{ $daysLeft <= 0 ? 'Hari ini' : $daysLeft.' hr' }}
                                </span>
                                <span class="md-list__main">
                                    <a href="{{ route('clients.show', $client) }}" class="md-list__title">{{ $client->fullName() }}</a>
                                    <span class="md-list__meta">{{ $client->wedding_date?->isoFormat('D MMM Y') }} · {{ $client->venue_name ?: 'Venue belum diisi' }}</span>
                                </span>
                            </div>
                        @endforeach
                    </div>
                @endif
            </x-m-card>
        </div>
    </div>

    {{-- Pembayaran & pengeluaran --}}
    <div class="row">
        <div class="col-12 col-lg-8 mb-3 md-animate">
            <x-m-card
                class="h-100"
                title="Pembayaran Terbaru"
                subtitle="Transaksi terakhir yang tercatat"
                icon="fas fa-wallet"
                flush
            >
                <x-slot:actions>
                    @can('payments.view')
                        <a href="{{ route('payments.index') }}" class="btn btn-sm btn-light">Rekap kas</a>
                    @endcan
                </x-slot:actions>

                @if ($latestPayments->isEmpty())
                    <div style="padding:1.1rem 1.15rem;">
                        <x-m-empty icon="fas fa-wallet" text="Belum ada pembayaran." />
                    </div>
                @else
                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead>
                            <tr>
                                <th>Invoice</th>
                                <th>Klien</th>
                                <th>Tanggal</th>
                                <th>Status</th>
                                <th class="text-right">Nominal</th>
                            </tr>
                            </thead>
                            <tbody>
                            @foreach ($latestPayments as $payment)
                                <tr>
                                    <td style="font-weight:600;">{{ $payment->invoice_number }}</td>
                                    <td>
                                        @if ($payment->client)
                                            <a href="{{ route('clients.show', $payment->client) }}">{{ $payment->client->fullName() }}</a>
                                        @else
                                            —
                                        @endif
                                    </td>
                                    <td class="text-muted">{{ $payment->paid_at?->isoFormat('D MMM Y') }}</td>
                                    <td>
                                        <span class="badge badge-{{ $payment->status === \App\Core\Enums\PaymentStatus::Paid ? 'success' : ($payment->status === \App\Core\Enums\PaymentStatus::Pending ? 'warning' : 'secondary') }}">
                                            {{ $payment->status?->label() }}
                                        </span>
                                    </td>
                                    <td class="text-right" style="font-weight:700;">{{ $rupiah($payment->amount) }}</td>
                                </tr>
                            @endforeach
                            </tbody>
                        </table>
                    </div>
                @endif
            </x-m-card>
        </div>

        <div class="col-12 col-lg-4 mb-3 md-animate">
            <x-m-card
                class="h-100"
                title="Pengeluaran"
                subtitle="Per kategori bulan ini"
                icon="fas fa-receipt"
            >
                <x-slot:actions>
                    @can('payments.view')
                        <a href="{{ route('expenses.index') }}" class="btn btn-sm btn-light">Detail</a>
                    @endcan
                </x-slot:actions>

                @if ($expenseBreakdown === [])
                    <x-m-empty icon="fas fa-receipt" text="Belum ada pengeluaran bulan ini." />
                @else
                    <div class="d-flex flex-column" style="gap:.75rem;">
                        @foreach ($expenseBreakdown as $expense)
                            <div>
                                <div class="d-flex justify-content-between align-items-center mb-1">
                                    <span style="font-size:.8rem;font-weight:600;">{{ $expense['label'] }}</span>
                                    <span class="md-section-note">{{ $rupiah($expense['total']) }}</span>
                                </div>
                                <div class="md-progress">
                                    <div class="md-progress__bar md-progress__bar--orange" style="width: {{ max(2, $expense['percent']) }}%"></div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @endif
            </x-m-card>
        </div>
    </div>

    {{-- Klien terbaru --}}
    <div class="row">
        <div class="col-12 mb-3 md-animate">
            <x-m-card
                title="Klien Terbaru"
                subtitle="Lima klien yang paling baru ditambahkan"
                icon="fas fa-user-friends"
                flush
            >
                <x-slot:actions>
                    @can('clients.view')
                        <a href="{{ route('clients.index') }}" class="btn btn-sm btn-light">Lihat semua</a>
                    @endcan
                </x-slot:actions>

                @if ($latestClients->isEmpty())
                    <div style="padding:1.1rem 1.15rem;">
                        <x-m-empty icon="fas fa-user-friends" text="Belum ada klien." />
                    </div>
                @else
                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead>
                            <tr>
                                <th>Klien</th>
                                <th>Sumber Lead</th>
                                <th>Tanggal Nikah</th>
                                <th>Status</th>
                                <th>PIC</th>
                                <th class="text-right">Anggaran</th>
                            </tr>
                            </thead>
                            <tbody>
                            @foreach ($latestClients as $client)
                                <tr>
                                    <td>
                                        <a href="{{ route('clients.show', $client) }}">{{ $client->fullName() }}</a>
                                        <small class="d-block text-muted">{{ $client->package?->name ?? 'Tanpa paket' }}</small>
                                    </td>
                                    <td class="text-muted">{{ $client->lead_source?->label() ?? '—' }}</td>
                                    <td>{{ $client->wedding_date?->isoFormat('D MMM Y') ?? '—' }}</td>
                                    <td><span class="badge badge-info">{{ $client->status?->label() }}</span></td>
                                    <td class="text-muted">{{ $client->assignedTo?->name ?? '—' }}</td>
                                    <td class="text-right" style="font-weight:700;">{{ $rupiah($client->total_budget ?? 0) }}</td>
                                </tr>
                            @endforeach
                            </tbody>
                        </table>
                    </div>
                @endif
            </x-m-card>
        </div>
    </div>

    {{-- Modal pilih bagian laporan --}}
    <div class="modal fade" id="printModal" tabindex="-1" role="dialog" aria-labelledby="printModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg modal-dialog-centered" role="document">
            <form class="modal-content" method="GET" action="{{ route('dashboard.report') }}">
                <div class="modal-header">
                    <div>
                        <h5 class="modal-title" id="printModalLabel">Cetak Laporan Bisnis</h5>
                        <p class="mb-0 text-muted" style="font-size:.8rem;">Pilih informasi yang ingin dicetak, lalu simpan sebagai PDF bila perlu.</p>
                    </div>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Tutup">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <div class="form-group mb-3">
                        <label for="report-months">Rentang tren</label>
                        <select name="bulan" id="report-months" class="form-control">
                            <option value="3">3 bulan terakhir</option>
                            <option value="6" selected>6 bulan terakhir</option>
                            <option value="12">12 bulan terakhir</option>
                        </select>
                    </div>

                    <span class="md-eyebrow d-block mb-2">Bagian laporan</span>
                    <div class="row">
                        @foreach ($reportSections as $key => $label)
                            <div class="col-md-6">
                                <div class="custom-control custom-checkbox mb-2">
                                    <input type="checkbox" class="custom-control-input" id="section-{{ $key }}"
                                           name="sections[]" value="{{ $key }}" checked>
                                    <label class="custom-control-label" for="section-{{ $key }}">{{ $label }}</label>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-light" data-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-file-alt"></i> Buka laporan
                    </button>
                </div>
            </form>
        </div>
    </div>
@endsection

@push('scripts')
    <script>
        (function () {
            'use strict';

            var canvas = document.getElementById('revenue-chart');
            if (!canvas || typeof window.Chart === 'undefined') return;

            var chart = {!! json_encode($chartData) !!};
            var accent = getComputedStyle(document.documentElement).getPropertyValue('--crm-accent').trim() || '#2563eb';
            var currency = new Intl.NumberFormat('id-ID', {
                style: 'currency', currency: 'IDR', maximumFractionDigits: 0
            });

            new window.Chart(canvas.getContext('2d'), {
                type: 'bar',
                data: {
                    labels: chart.labels,
                    datasets: [
                        {
                            label: 'Omzet',
                            data: chart.revenue,
                            backgroundColor: accent,
                            borderColor: accent,
                            borderWidth: 1,
                            borderRadius: 6,
                            maxBarThickness: 30,
                            yAxisID: 'y'
                        },
                        {
                            label: 'Biaya',
                            data: chart.expenses,
                            backgroundColor: '#cbd5e1',
                            borderColor: '#b6c2d2',
                            borderWidth: 1,
                            borderRadius: 6,
                            maxBarThickness: 30,
                            yAxisID: 'y'
                        },
                        {
                            type: 'line',
                            label: 'Lead Baru',
                            data: chart.leads,
                            borderColor: '#16a34a',
                            backgroundColor: '#16a34a',
                            borderWidth: 2.5,
                            tension: 0.35,
                            pointRadius: 3,
                            pointHoverRadius: 5,
                            pointBackgroundColor: '#fff',
                            pointBorderWidth: 2,
                            yAxisID: 'y1'
                        }
                    ]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    interaction: { mode: 'index', intersect: false },
                    plugins: {
                        legend: { display: false },
                        tooltip: {
                            padding: 10,
                            cornerRadius: 10,
                            callbacks: {
                                label: function (context) {
                                    if (context.dataset.yAxisID === 'y') {
                                        return ' ' + context.dataset.label + ': ' + currency.format(context.parsed.y);
                                    }
                                    return ' Lead: ' + context.parsed.y;
                                }
                            }
                        }
                    },
                    scales: {
                        x: {
                            grid: { display: false },
                            ticks: { color: '#6b7280', font: { size: 11 } }
                        },
                        y: {
                            beginAtZero: true,
                            grid: { color: '#eef1f6' },
                            border: { display: false },
                            ticks: {
                                color: '#6b7280',
                                font: { size: 11 },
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
                            border: { display: false },
                            ticks: { precision: 0, color: '#16a34a', font: { size: 11 } }
                        }
                    }
                }
            });
        })();
    </script>
@endpush
