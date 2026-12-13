<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Laporan Bisnis — {{ config('app.name', 'WedFlow CRM') }}</title>

    <link rel="stylesheet" href="{{ asset('template/plugins/fontawesome-free/css/all.min.css') }}">

    @include('partials.theme')

    <style>
        body.report-body { background: #eef1f7; padding: 76px 16px 40px; }
        .report-toolbar {
            position: fixed; top: 0; left: 0; right: 0; height: 58px;
            display: flex; align-items: center; gap: .75rem;
            padding: 0 18px;
            background: rgba(255, 255, 255, .94);
            backdrop-filter: blur(12px);
            border-bottom: 1px solid var(--md-outline);
            z-index: 20;
        }
        .report-back { display: inline-flex; align-items: center; gap: .45rem; font-size: .8rem; font-weight: 700; color: var(--md-on-surface); }
        .report-back:hover { color: var(--crm-accent); text-decoration: none; }
        .report-toolbar__title { font-size: .84rem; font-weight: 700; color: var(--md-on-surface-variant); border-left: 1px solid var(--md-outline); padding-left: .8rem; }
        .report-toolbar__actions { margin-left: auto; display: flex; gap: .45rem; }

        .report-sheet {
            width: 210mm;
            max-width: 100%;
            min-height: 297mm;
            margin: 0 auto;
            background: #fff;
            border-radius: 18px;
            box-shadow: 0 18px 50px rgba(15, 23, 42, .12);
            padding: 18mm 16mm;
        }
        .report-brand { display: flex; align-items: center; justify-content: space-between; gap: 1rem; padding-bottom: 1rem; border-bottom: 2px solid #111827; }
        .report-brand__left { display: flex; align-items: center; gap: .65rem; }
        .report-brand__text strong { display: block; font-size: 1rem; font-weight: 800; letter-spacing: -.01em; }
        .report-brand__text span { font-size: .68rem; color: var(--md-on-surface-variant); text-transform: uppercase; letter-spacing: .08em; font-weight: 600; }
        .report-brand__meta { text-align: right; font-size: .7rem; color: var(--md-on-surface-variant); line-height: 1.5; }
        .report-brand__meta strong { color: var(--md-on-surface); font-size: .74rem; }

        .report-title { margin: 1.2rem 0 .3rem; font-size: 1.55rem; font-weight: 800; letter-spacing: -.025em; }
        .report-subtitle { font-size: .8rem; color: var(--md-on-surface-variant); margin-bottom: 1.3rem; }

        .report-section { margin-bottom: 1.35rem; break-inside: avoid; }
        .report-section h2 {
            font-size: .92rem; font-weight: 800; letter-spacing: -.01em;
            margin: 0 0 .6rem; padding-bottom: .4rem;
            border-bottom: 1px solid var(--md-outline);
            display: flex; align-items: center; gap: .5rem;
        }
        .report-section h2 i { color: var(--crm-accent); font-size: .8rem; }

        .report-metrics { display: grid; grid-template-columns: repeat(4, minmax(0, 1fr)); gap: .5rem; margin-bottom: .7rem; }
        .report-metric { border: 1px solid var(--md-outline); border-radius: 10px; padding: .55rem .65rem; background: #fafbfd; }
        .report-metric span { display: block; font-size: .58rem; text-transform: uppercase; letter-spacing: .06em; color: var(--md-on-surface-variant); font-weight: 700; }
        .report-metric strong { display: block; font-size: .92rem; font-weight: 800; margin-top: .15rem; }
        .report-note { font-size: .75rem; color: var(--md-on-surface-variant); line-height: 1.6; margin: 0; }

        .report-sheet .table { font-size: .72rem; }
        .report-sheet .table thead th { padding: .4rem .5rem; font-size: .58rem; background: #f4f6fa; }
        .report-sheet .table td { padding: .42rem .5rem; }
        .report-sheet tfoot td { font-weight: 800; border-top: 1.5px solid #111827; }

        .report-bar-row { display: grid; grid-template-columns: 120px 1fr 82px; gap: .6rem; align-items: center; margin-bottom: .4rem; }
        .report-bar-row__label { font-size: .72rem; font-weight: 600; }
        .report-bar-row__value { font-size: .65rem; color: var(--md-on-surface-variant); text-align: right; font-variant-numeric: tabular-nums; }
        .report-sheet .md-progress { height: 6px; }

        .report-footer {
            margin-top: 1.6rem; padding-top: .6rem; border-top: 1px solid var(--md-outline);
            display: flex; justify-content: space-between; gap: 1rem;
            font-size: .62rem; color: #8b95a5;
        }

        @media (max-width: 720px) {
            .report-sheet { padding: 22px 18px; }
            .report-metrics { grid-template-columns: repeat(2, minmax(0, 1fr)); }
            .report-toolbar__title { display: none; }
        }

        @page { size: A4; margin: 12mm; }
        @media print {
            body.report-body { background: #fff !important; padding: 0 !important; }
            .report-toolbar { display: none !important; }
            .report-sheet { width: auto; max-width: none; min-height: 0; margin: 0; padding: 0; border-radius: 0; box-shadow: none; }
            .report-section { break-inside: avoid; }
            .report-sheet .table { font-size: 9pt; }
            .report-sheet thead { display: table-header-group; }
            .report-brand { border-color: #111; }
            .md-progress { -webkit-print-color-adjust: exact; print-color-adjust: exact; }
        }
    </style>
</head>
<body class="report-body">
@php
    $rupiah = fn (int|float|string $value): string => \App\Core\Support\Rupiah::format($value);
    $totalExpenses = array_sum($series['expenses']);
    $totalRevenue = array_sum($series['revenue']);
    $totalLeads = array_sum($series['leads']);
    $leadTotal = array_sum(array_column($leadSources, 'count'));
@endphp

<div class="report-toolbar no-print">
    <a href="{{ route('dashboard.index') }}" class="report-back">
        <i class="fas fa-arrow-left"></i> <span>Dashboard</span>
    </a>
    <span class="report-toolbar__title">Pratinjau laporan · {{ count($sections) }} bagian</span>
    <div class="report-toolbar__actions">
        <a href="{{ route('dashboard.presentation', ['bulan' => $months]) }}" class="btn btn-sm btn-light">
            <i class="fas fa-chalkboard-teacher"></i> Presentasi
        </a>
        <button type="button" class="btn btn-sm btn-primary" onclick="window.print()">
            <i class="fas fa-print"></i> Cetak / Simpan PDF
        </button>
    </div>
</div>

<main class="report-sheet">
    <header class="report-brand">
        <div class="report-brand__left">
            <span class="md-logo">W</span>
            <span class="report-brand__text">
                <strong>WedFlow CRM</strong>
                <span>Wedding Organizer Operating System</span>
            </span>
        </div>
        <div class="report-brand__meta">
            <strong>Laporan Perkembangan Bisnis</strong><br>
            Dicetak {{ $generatedAt->isoFormat('D MMMM Y, HH:mm') }}<br>
            Oleh {{ auth()->user()?->name }} · {{ auth()->user()?->roleLabel() }}
        </div>
    </header>

    <h1 class="report-title">Laporan Perkembangan Bisnis</h1>
    <p class="report-subtitle">
        Periode tren {{ $months }} bulan terakhir
        ({{ $series['labels'][0] ?? '—' }} – {{ $series['labels'][count($series['labels']) - 1] ?? '—' }})
        · Ringkasan operasional bulan {{ now()->translatedFormat('F Y') }}
    </p>

    @if (in_array('ringkasan', $sections, true))
        <section class="report-section" data-section="ringkasan">
            <h2><i class="fas fa-tachometer-alt"></i> Ringkasan Kinerja</h2>
            <div class="report-metrics">
                <div class="report-metric">
                    <span>Omzet bulan ini</span>
                    <strong>{{ $rupiah($summary['revenue']) }}</strong>
                </div>
                <div class="report-metric">
                    <span>Pengeluaran</span>
                    <strong>{{ $rupiah($summary['expenses']) }}</strong>
                </div>
                <div class="report-metric">
                    <span>Laba bersih</span>
                    <strong>{{ $rupiah($summary['profit']) }}</strong>
                </div>
                <div class="report-metric">
                    <span>Piutang</span>
                    <strong>{{ $rupiah($summary['piutang']) }}</strong>
                </div>
                <div class="report-metric">
                    <span>Lead baru</span>
                    <strong>{{ $summary['leads'] }}</strong>
                </div>
                <div class="report-metric">
                    <span>Deal baru</span>
                    <strong>{{ $summary['deals'] }}</strong>
                </div>
                <div class="report-metric">
                    <span>Konversi</span>
                    <strong>{{ number_format($summary['conversion'], 1, ',', '.') }}%</strong>
                </div>
                <div class="report-metric">
                    <span>Klien aktif</span>
                    <strong>{{ $summary['active_clients'] }}</strong>
                </div>
            </div>
            <p class="report-note">
                Rata-rata nilai deal {{ $rupiah($summary['avg_deal']) }} dengan total
                {{ $summary['total_clients'] }} klien terdaftar. Piutang dihitung dari sisa anggaran
                klien yang belum dibayar (di luar klien batal).
            </p>
        </section>
    @endif

    @if (in_array('keuangan', $sections, true))
        <section class="report-section" data-section="keuangan">
            <h2><i class="fas fa-chart-bar"></i> Keuangan &amp; Arus Kas</h2>
            <table class="table table-sm">
                <thead>
                <tr>
                    <th>Bulan</th>
                    <th class="text-right">Omzet</th>
                    <th class="text-right">Pengeluaran</th>
                    <th class="text-right">Laba</th>
                    <th class="text-right">Lead</th>
                </tr>
                </thead>
                <tbody>
                @foreach ($series['labels'] as $index => $label)
                    <tr>
                        <td>{{ $label }}</td>
                        <td class="text-right">{{ $rupiah($series['revenue'][$index] ?? 0) }}</td>
                        <td class="text-right">{{ $rupiah($series['expenses'][$index] ?? 0) }}</td>
                        <td class="text-right">{{ $rupiah(($series['revenue'][$index] ?? 0) - ($series['expenses'][$index] ?? 0)) }}</td>
                        <td class="text-right">{{ $series['leads'][$index] ?? 0 }}</td>
                    </tr>
                @endforeach
                </tbody>
                <tfoot>
                <tr>
                    <td>Total</td>
                    <td class="text-right">{{ $rupiah($totalRevenue) }}</td>
                    <td class="text-right">{{ $rupiah($totalExpenses) }}</td>
                    <td class="text-right">{{ $rupiah($totalRevenue - $totalExpenses) }}</td>
                    <td class="text-right">{{ $totalLeads }}</td>
                </tr>
                </tfoot>
            </table>
        </section>
    @endif

    @if (in_array('pipeline', $sections, true))
        <section class="report-section" data-section="pipeline">
            <h2><i class="fas fa-filter"></i> Pipeline Klien</h2>
            <table class="table table-sm">
                <thead>
                <tr>
                    <th>Tahap</th>
                    <th class="text-right">Jumlah</th>
                    <th class="text-right">Porsi</th>
                    <th style="width:45%;">Distribusi</th>
                </tr>
                </thead>
                <tbody>
                @foreach ($pipeline as $stage)
                    <tr>
                        <td>{{ $stage['label'] }}</td>
                        <td class="text-right">{{ $stage['count'] }}</td>
                        <td class="text-right">{{ number_format($stage['percent'], 1, ',', '.') }}%</td>
                        <td>
                            <div class="md-progress"><div class="md-progress__bar" style="width: {{ max(2, $stage['bar']) }}%"></div></div>
                        </td>
                    </tr>
                @endforeach
                </tbody>
            </table>
        </section>
    @endif

    @if (in_array('sumber-lead', $sections, true))
        <section class="report-section" data-section="sumber-lead">
            <h2><i class="fas fa-bullseye"></i> Sumber Lead</h2>
            @if ($leadTotal === 0)
                <p class="report-note">Belum ada lead bulan ini.</p>
            @else
                @foreach ($leadSources as $source)
                    <div class="report-bar-row">
                        <span class="report-bar-row__label">{{ $source['label'] }}</span>
                        <span class="md-progress d-block"><span class="md-progress__bar" style="width: {{ max(2, $source['percent']) }}%;"></span></span>
                        <span class="report-bar-row__value">{{ $source['count'] }} · {{ number_format($source['percent'], 0, ',', '.') }}%</span>
                    </div>
                @endforeach
            @endif
        </section>
    @endif

    @if (in_array('paket', $sections, true))
        <section class="report-section" data-section="paket">
            <h2><i class="fas fa-box-open"></i> Paket Terlaris</h2>
            @if ($topPackages->isEmpty())
                <p class="report-note">Belum ada paket terdaftar.</p>
            @else
                <table class="table table-sm">
                    <thead>
                    <tr>
                        <th>Paket</th>
                        <th class="text-right">Klien</th>
                        <th class="text-right">Harga</th>
                        <th class="text-right">Nilai Klien</th>
                        <th class="text-right">Margin</th>
                    </tr>
                    </thead>
                    <tbody>
                    @foreach ($topPackages as $package)
                        <tr>
                            <td>{{ $package->name }}</td>
                            <td class="text-right">{{ $package->clients_count }}</td>
                            <td class="text-right">{{ $rupiah($package->selling_price) }}</td>
                            <td class="text-right">{{ $rupiah($package->clients_revenue ?? 0) }}</td>
                            <td class="text-right">{{ number_format($package->marginPercent(), 1, ',', '.') }}%</td>
                        </tr>
                    @endforeach
                    </tbody>
                </table>
            @endif
        </section>
    @endif

    @if (in_array('agenda', $sections, true))
        <section class="report-section" data-section="agenda">
            <h2><i class="fas fa-calendar-day"></i> Agenda 30 Hari</h2>
            @if ($upcomingWeddings->isEmpty())
                <p class="report-note">Tidak ada pernikahan dalam 30 hari ke depan.</p>
            @else
                <table class="table table-sm">
                    <thead>
                    <tr>
                        <th>Tanggal</th>
                        <th>Klien</th>
                        <th>Venue</th>
                        <th class="text-right">Tamu</th>
                        <th class="text-right">Status</th>
                    </tr>
                    </thead>
                    <tbody>
                    @foreach ($upcomingWeddings as $client)
                        <tr>
                            <td>{{ $client->wedding_date?->isoFormat('D MMM Y') }}</td>
                            <td>{{ $client->fullName() }}</td>
                            <td>{{ $client->venue_name ?: '—' }}</td>
                            <td class="text-right">{{ $client->guest_count ?? 0 }}</td>
                            <td class="text-right">{{ $client->status?->label() }}</td>
                        </tr>
                    @endforeach
                    </tbody>
                </table>
            @endif
        </section>
    @endif

    @if (in_array('pembayaran', $sections, true))
        <section class="report-section" data-section="pembayaran">
            <h2><i class="fas fa-wallet"></i> Pembayaran Terbaru</h2>
            @if ($latestPayments->isEmpty())
                <p class="report-note">Belum ada pembayaran.</p>
            @else
                <table class="table table-sm">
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
                            <td>{{ $payment->invoice_number }}</td>
                            <td>{{ $payment->client?->fullName() ?? '—' }}</td>
                            <td>{{ $payment->paid_at?->isoFormat('D MMM Y') }}</td>
                            <td>{{ $payment->status?->label() }}</td>
                            <td class="text-right">{{ $rupiah($payment->amount) }}</td>
                        </tr>
                    @endforeach
                    </tbody>
                </table>
            @endif
        </section>
    @endif

    @if (in_array('pengeluaran', $sections, true))
        <section class="report-section" data-section="pengeluaran">
            <h2><i class="fas fa-receipt"></i> Pengeluaran per Kategori</h2>
            @if ($expenseBreakdown === [])
                <p class="report-note">Belum ada pengeluaran bulan ini.</p>
            @else
                <table class="table table-sm">
                    <thead>
                    <tr>
                        <th>Kategori</th>
                        <th class="text-right">Nominal</th>
                        <th class="text-right">Porsi</th>
                    </tr>
                    </thead>
                    <tbody>
                    @foreach ($expenseBreakdown as $expense)
                        <tr>
                            <td>{{ $expense['label'] }}</td>
                            <td class="text-right">{{ $rupiah($expense['total']) }}</td>
                            <td class="text-right">{{ number_format($expense['percent'], 1, ',', '.') }}%</td>
                        </tr>
                    @endforeach
                    </tbody>
                </table>
            @endif
        </section>
    @endif

    @if (in_array('klien', $sections, true))
        <section class="report-section" data-section="klien">
            <h2><i class="fas fa-user-friends"></i> Klien Terbaru</h2>
            @if ($latestClients->isEmpty())
                <p class="report-note">Belum ada klien.</p>
            @else
                <table class="table table-sm">
                    <thead>
                    <tr>
                        <th>Klien</th>
                        <th>Tanggal Nikah</th>
                        <th>Status</th>
                        <th>PIC</th>
                        <th class="text-right">Anggaran</th>
                    </tr>
                    </thead>
                    <tbody>
                    @foreach ($latestClients as $client)
                        <tr>
                            <td>{{ $client->fullName() }}</td>
                            <td>{{ $client->wedding_date?->isoFormat('D MMM Y') ?? '—' }}</td>
                            <td>{{ $client->status?->label() }}</td>
                            <td>{{ $client->assignedTo?->name ?? '—' }}</td>
                            <td class="text-right">{{ $rupiah($client->total_budget ?? 0) }}</td>
                        </tr>
                    @endforeach
                    </tbody>
                </table>
            @endif
        </section>
    @endif

    <footer class="report-footer">
        <span>WedFlow CRM · Laporan dibuat otomatis dari data operasional.</span>
        <span>Halaman 1 · {{ count($sections) }} bagian dipilih</span>
    </footer>
</main>
</body>
</html>
