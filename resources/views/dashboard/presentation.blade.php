<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Presentasi Bisnis — {{ config('app.name', 'WedFlow CRM') }}</title>

    <link rel="stylesheet" href="{{ asset('template/plugins/fontawesome-free/css/all.min.css') }}">
    <link rel="stylesheet" href="{{ asset('template/plugins/bootstrap/css/bootstrap.min.css') }}">

    @include('partials.theme')

    <style>
        html, body { height: 100%; }
        body.deck-body {
            margin: 0;
            min-height: 100vh;
            background: var(--md-surface-container);
            display: flex;
            flex-direction: column;
            align-items: center;
            padding: 76px 16px 70px;
            overflow-x: hidden;
        }

        .deck-toolbar {
            position: fixed; top: 0; left: 0; right: 0; height: 58px;
            display: flex; align-items: center; gap: .6rem;
            padding: 0 18px;
            background: rgba(255, 255, 255, .92);
            backdrop-filter: blur(14px);
            border-bottom: 1px solid var(--md-outline);
            z-index: 50;
        }
        .deck-back { display: inline-flex; align-items: center; gap: .45rem; font-size: .8rem; font-weight: 700; color: var(--md-on-surface); }
        .deck-back:hover { color: var(--crm-accent); text-decoration: none; }
        .deck-toolbar__title { font-size: .84rem; font-weight: 700; color: var(--md-on-surface-variant); border-left: 1px solid var(--md-outline); padding-left: .8rem; margin-left: .2rem; }
        .deck-toolbar__right { margin-left: auto; display: flex; align-items: center; gap: .4rem; }
        .deck-counter { font-size: .76rem; font-weight: 700; color: var(--md-on-surface-variant); font-variant-numeric: tabular-nums; padding: 0 .3rem; }
        .deck-control { width: 38px; height: 38px; border-radius: 50%; border: 1px solid var(--md-outline); background: #fff; color: #4b5567; display: inline-flex; align-items: center; justify-content: center; }
        .deck-control:hover { background: var(--md-surface-2); color: var(--crm-accent); }
        .deck-period { border-radius: 999px; border: 1px solid var(--md-outline); background: #fff; font-size: .76rem; font-weight: 600; padding: .35rem .7rem; color: var(--md-on-surface); }
        @media (max-width: 767px) {
            .deck-toolbar__title, .deck-back span { display: none; }
            .deck-toolbar { padding: 0 10px; }
        }

        .deck-stage { position: relative; width: min(1200px, 96vw); height: min(675px, calc(100vh - 160px)); min-height: 440px; }
        .slide {
            position: absolute; inset: 0;
            display: flex;
            flex-direction: column;
            padding: clamp(22px, 3.4vw, 46px);
            background: #fff;
            border-radius: 26px;
            box-shadow: 0 30px 80px rgba(15, 23, 42, .16);
            overflow: hidden;
            visibility: hidden;
            opacity: 0;
            pointer-events: none;
            animation: deckIn .35s ease-out both;
        }
        .slide.is-active { visibility: visible; opacity: 1; pointer-events: auto; }
        @keyframes deckIn { from { opacity: 0; transform: translateY(10px) scale(.995); } to { opacity: 1; transform: none; } }

        .slide-head { margin-bottom: clamp(14px, 2.2vw, 24px); }
        .slide-kicker { display: inline-block; font-size: .68rem; font-weight: 800; letter-spacing: .13em; text-transform: uppercase; color: var(--crm-accent); margin-bottom: .4rem; }
        .slide-head h2 { font-size: clamp(1.25rem, 2.2vw, 1.9rem); font-weight: 800; letter-spacing: -.025em; margin: 0 0 .25rem; }
        .slide-head p { margin: 0; color: var(--md-on-surface-variant); font-size: clamp(.78rem, 1.05vw, .9rem); }

        .slide--cover {
            justify-content: center;
            background: var(--crm-accent);
            color: #fff;
        }
        .slide--cover::after {
            content: ""; position: absolute; width: 460px; height: 460px; right: -160px; bottom: -230px;
            border-radius: 50%; border: 70px solid rgba(255, 255, 255, .05);
        }
        .deck-brand { display: inline-flex; align-items: center; gap: .6rem; font-weight: 800; letter-spacing: -.01em; margin-bottom: clamp(24px, 5vw, 52px); font-size: .95rem; }
        .deck-cover-logo { width: 34px; height: 34px; border-radius: 9px; object-fit: contain; background: #fff; padding: 3px; }
        .deck-progress { position: fixed; top: 58px; left: 0; right: 0; height: 3px; background: transparent; z-index: 49; }
        .deck-progress span { display: block; height: 100%; width: 12.5%; background: var(--crm-accent); transition: width .25s ease; }
        .deck-print-footer { display: none; }
        .slide--cover .md-logo { background: #ffffff; color: var(--crm-accent); }
        .cover-eyebrow { font-size: .7rem; font-weight: 800; letter-spacing: .16em; text-transform: uppercase; color: rgba(255, 255, 255, .62); }
        .slide--cover h1 { font-size: clamp(2rem, 4.6vw, 3.9rem); font-weight: 800; letter-spacing: -.04em; line-height: 1.02; margin: .55rem 0 .9rem; max-width: 16ch; color: #fff; }
        .cover-sub { color: rgba(255, 255, 255, .72); font-size: clamp(.82rem, 1.2vw, .98rem); max-width: 58ch; margin-bottom: clamp(18px, 3.2vw, 36px); }
        .cover-meta { display: flex; gap: clamp(18px, 3.5vw, 44px); flex-wrap: wrap; padding-top: clamp(14px, 2.4vw, 24px); border-top: 1px solid rgba(255, 255, 255, .14); }
        .cover-meta span { display: block; font-size: .66rem; text-transform: uppercase; letter-spacing: .1em; color: rgba(255, 255, 255, .5); font-weight: 700; margin-bottom: .2rem; }
        .cover-meta strong { font-size: clamp(.86rem, 1.3vw, 1.05rem); font-weight: 700; }
        .cover-badge { position: absolute; top: clamp(20px, 3vw, 38px); right: clamp(20px, 3vw, 38px); font-size: .66rem; font-weight: 700; letter-spacing: .08em; text-transform: uppercase; color: rgba(255,255,255,.65); border: 1px solid rgba(255,255,255,.2); border-radius: 999px; padding: .35rem .7rem; }

        .metric-grid { display: grid; grid-template-columns: repeat(4, minmax(0, 1fr)); gap: clamp(8px, 1.2vw, 14px); }
        .metric-card { background: var(--md-surface-2); border: 1px solid var(--md-outline); border-radius: 16px; padding: clamp(10px, 1.5vw, 18px); }
        .metric-card span { display: block; font-size: .68rem; font-weight: 700; letter-spacing: .06em; text-transform: uppercase; color: var(--md-on-surface-variant); }
        .metric-card strong { display: block; font-size: clamp(1.05rem, 1.9vw, 1.55rem); font-weight: 800; letter-spacing: -.02em; margin: .25rem 0 .1rem; line-height: 1.15; }
        .metric-card small { font-size: .7rem; color: var(--md-on-surface-variant); }

        .exec-grid { display: grid; grid-template-columns: 1.35fr 1fr; gap: clamp(10px, 1.6vw, 18px); flex: 1; min-height: 0; }
        .exec-side { display: flex; flex-direction: column; gap: clamp(8px, 1.2vw, 12px); }
        .exec-card { background: #fff; border: 1px solid var(--md-outline); border-radius: 16px; padding: clamp(11px, 1.5vw, 17px); }
        .exec-card .md-eyebrow { font-size: .62rem; }
        .exec-card strong { display: block; font-size: clamp(.95rem, 1.5vw, 1.2rem); font-weight: 800; margin-top: .2rem; }
        .exec-card p { margin: .3rem 0 0; font-size: .74rem; color: var(--md-on-surface-variant); line-height: 1.5; }
        .exec-highlight { background: var(--md-primary-container); border-color: color-mix(in srgb, var(--crm-accent) 18%, #fff); }

        .chart-grid { display: grid; grid-template-columns: 1.6fr 1fr; gap: clamp(10px, 1.6vw, 18px); flex: 1; min-height: 0; }
        .deck-chart { position: relative; min-height: 200px; height: 100%; }
        .deck-chart canvas { max-height: 100%; }
        .chart-side { display: flex; flex-direction: column; gap: clamp(7px, 1.1vw, 11px); }
        .chart-side .exec-card { flex: 1; display: flex; flex-direction: column; justify-content: center; }

        .stage-bars { display: flex; flex-direction: column; gap: clamp(7px, 1.2vw, 12px); flex: 1; justify-content: center; }
        .stage-row { display: grid; grid-template-columns: minmax(80px, 130px) 1fr 70px; align-items: center; gap: .7rem; }
        .stage-row__label { font-size: .78rem; font-weight: 700; }
        .stage-row__count { font-size: .74rem; color: var(--md-on-surface-variant); text-align: right; font-variant-numeric: tabular-nums; }
        .md-progress { height: 12px; }

        .source-grid { display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); gap: clamp(8px, 1.3vw, 14px); flex: 1; align-content: center; }
        .source-card { border: 1px solid var(--md-outline); border-radius: 16px; padding: clamp(11px, 1.6vw, 18px); background: #fff; }
        .source-card__top { display: flex; align-items: baseline; justify-content: space-between; gap: .5rem; }
        .source-card__top strong { font-size: clamp(1rem, 1.7vw, 1.35rem); font-weight: 800; }
        .source-card__top span { font-size: .7rem; color: var(--md-on-surface-variant); font-weight: 600; }
        .source-card p { margin: .35rem 0 .55rem; font-size: .74rem; color: var(--md-on-surface-variant); }

        .package-grid { display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); gap: clamp(8px, 1.3vw, 14px); flex: 1; align-content: center; }
        .package-card { border: 1px solid var(--md-outline); border-radius: 16px; padding: clamp(11px, 1.6vw, 18px); background: var(--md-surface-2); }
        .package-card strong { display: block; font-size: clamp(.9rem, 1.4vw, 1.05rem); font-weight: 800; margin-bottom: .3rem; }
        .package-card .package-meta { display: flex; gap: 1rem; margin-top: .55rem; }
        .package-card .package-meta div span { display: block; font-size: .62rem; text-transform: uppercase; letter-spacing: .06em; color: var(--md-on-surface-variant); font-weight: 700; }
        .package-card .package-meta div b { font-size: .82rem; }

        .agenda-list { display: flex; flex-direction: column; gap: clamp(6px, 1vw, 10px); flex: 1; justify-content: center; }
        .agenda-row { display: flex; align-items: center; gap: .8rem; padding: .55rem .75rem; border: 1px solid var(--md-outline); border-radius: 12px; background: #fff; }
        .agenda-date { flex: 0 0 auto; width: 58px; height: 50px; border-radius: 11px; background: var(--md-primary-soft); color: color-mix(in srgb, var(--crm-accent) 82%, #000); display: flex; flex-direction: column; align-items: center; justify-content: center; line-height: 1.05; }
        .agenda-date b { font-size: 1rem; font-weight: 800; }
        .agenda-date span { font-size: .58rem; text-transform: uppercase; font-weight: 700; letter-spacing: .05em; }
        .agenda-main { min-width: 0; flex: 1; }
        .agenda-main strong { display: block; font-size: .84rem; font-weight: 700; }
        .agenda-main span { font-size: .72rem; color: var(--md-on-surface-variant); }

        .closing-grid { display: grid; grid-template-columns: 1.2fr 1fr; gap: clamp(12px, 2vw, 24px); flex: 1; align-content: center; }
        .closing-points { display: flex; flex-direction: column; gap: .7rem; }
        .closing-point { display: flex; gap: .7rem; align-items: flex-start; padding: .7rem .85rem; border-radius: 13px; background: var(--md-surface-2); border: 1px solid var(--md-outline); }
        .closing-point i { color: var(--crm-accent); margin-top: .15rem; }
        .closing-point strong { display: block; font-size: .84rem; }
        .closing-point span { font-size: .74rem; color: var(--md-on-surface-variant); line-height: 1.5; }
        .closing-stat { background: #111827; border-radius: 20px; color: #fff; padding: clamp(16px, 2.4vw, 28px); display: flex; flex-direction: column; justify-content: center; }
        .closing-stat span { font-size: .66rem; letter-spacing: .12em; text-transform: uppercase; color: rgba(255,255,255,.55); font-weight: 700; }
        .closing-stat strong { font-size: clamp(1.5rem, 3.2vw, 2.6rem); font-weight: 800; letter-spacing: -.03em; margin: .3rem 0 .7rem; }
        .closing-stat p { margin: 0; font-size: .76rem; color: rgba(255,255,255,.65); line-height: 1.6; }

        .deck-dots { position: fixed; bottom: 18px; left: 50%; transform: translateX(-50%); display: flex; gap: .4rem; padding: .45rem .65rem; border-radius: 999px; background: rgba(255,255,255,.9); border: 1px solid var(--md-outline); backdrop-filter: blur(10px); z-index: 40; }
        .deck-dot { width: 8px; height: 8px; border-radius: 50%; border: 0; background: #c8d0dd; padding: 0; transition: width .2s ease, background-color .2s ease; }
        .deck-dot.is-active { width: 22px; border-radius: 999px; background: var(--crm-accent); }
        .deck-hint { position: fixed; right: 18px; bottom: 20px; font-size: .68rem; font-weight: 600; color: #98a2b3; z-index: 40; }

        @media (max-width: 900px) {
            .deck-progress { top: 58px; }
            .metric-grid { grid-template-columns: repeat(2, minmax(0, 1fr)); }
            .exec-grid, .chart-grid, .closing-grid { grid-template-columns: 1fr; }
            .exec-side { display: none; }
            .stage-row { grid-template-columns: 92px 1fr 60px; }
            .deck-hint { display: none; }
        }
        @media (max-width: 600px) {
            body.deck-body { padding: 76px 8px 74px; }
            .deck-stage { height: calc(100dvh - 160px); min-height: 460px; }
            .slide { border-radius: 18px; overflow-y: auto; }
            .deck-toolbar { height: auto; min-height: 58px; flex-wrap: wrap; padding: 6px 10px; row-gap: 4px; }
            .deck-progress { top: auto; bottom: 64px; }
            .deck-control { width: 42px; height: 42px; }
            .cover-meta { gap: 14px; }
            .metric-card small { display: none; }
            .source-grid, .package-grid { grid-template-columns: 1fr; }
            .agenda-row:nth-child(n+4) { display: none; }
        }

        @page { size: A4 landscape; margin: 8mm; }
        @media print {
            body.deck-body { padding: 0 !important; background: #fff !important; display: block; }
            .deck-toolbar, .deck-dots, .deck-hint, .deck-progress { display: none !important; }
            .deck-stage { width: 100%; height: auto !important; min-height: 0 !important; }
            .slide {
                display: flex !important;
                position: relative;
                inset: auto;
                width: 100%;
                height: 188mm;
                border-radius: 0;
                box-shadow: none;
                page-break-after: always;
                break-after: page;
                overflow: hidden !important;
                animation: none;
                visibility: visible !important;
                opacity: 1 !important;
                pointer-events: auto !important;
                -webkit-print-color-adjust: exact;
                print-color-adjust: exact;
            }
            .slide:last-child { page-break-after: auto; break-after: auto; }
            .deck-print-footer {
                display: flex; justify-content: space-between; gap: 1rem;
                position: fixed; left: 8mm; right: 8mm; bottom: 2mm;
                font-size: 8pt; color: #6b7280;
            }
        }
        @media (prefers-reduced-motion: reduce) {
            .slide { animation: none; }
        }
    </style>
</head>
<body class="deck-body">
@php
    $rupiah = fn (int|float|string $value): string => \App\Core\Support\Rupiah::format($value);
    $slideCount = 8;
    $leadTotal = array_sum(array_column($leadSources, 'count'));
@endphp

<div class="deck-toolbar no-print">
    <a href="{{ route('dashboard.index') }}" class="deck-back">
        <i class="fas fa-arrow-left"></i> <span>Dashboard</span>
    </a>
    <span class="deck-toolbar__title">Presentasi Perkembangan Bisnis</span>

    <div class="deck-toolbar__right">
        <form method="GET" action="{{ route('dashboard.presentation') }}" class="m-0">
            <select name="bulan" class="deck-period" onchange="this.form.submit()" aria-label="Rentang presentasi">
                <option value="3" @selected($months === 3)>3 bulan</option>
                <option value="6" @selected($months === 6)>6 bulan</option>
                <option value="12" @selected($months === 12)>12 bulan</option>
            </select>
        </form>
        <span class="deck-counter" id="deck-counter">1 / {{ $slideCount }}</span>
        <button type="button" class="deck-control" data-deck-prev aria-label="Slide sebelumnya"><i class="fas fa-chevron-left"></i></button>
        <button type="button" class="deck-control" data-deck-next aria-label="Slide berikutnya"><i class="fas fa-chevron-right"></i></button>
        <button type="button" class="deck-control d-none d-md-inline-flex" data-deck-fullscreen aria-label="Layar penuh"><i class="fas fa-expand"></i></button>
        <button type="button" class="btn btn-sm btn-outline-primary d-none d-md-inline-flex" data-print aria-label="Unduh PDF">
            <i class="fas fa-file-pdf mr-1"></i> Unduh PDF
        </button>
        <button type="button" class="deck-control d-md-none" data-print aria-label="Unduh PDF"><i class="fas fa-file-pdf"></i></button>
    </div>
</div>

<div class="deck-progress no-print" aria-hidden="true"><span id="deck-progress-bar"></span></div>

<main class="deck-stage" id="deck-stage">
    {{-- 01 · Cover --}}
    <section class="slide slide--cover is-active" data-slide>
        <span class="cover-badge">Internal · {{ $generatedAt->isoFormat('MMMM Y') }}</span>
        <div class="deck-brand">
            @if ($companyLogo !== '')
                <img src="{{ $companyLogo }}" alt="" class="deck-cover-logo">
            @else
                <span class="md-logo">W</span>
            @endif
            {{ $companyName }}
        </div>
        <span class="cover-eyebrow">Presentasi Perkembangan Bisnis</span>
        <h1>Perjalanan bisnis wedding organizer Anda.</h1>
        <p class="cover-sub">
            Ringkasan {{ $months }} bulan: omzet, arus kas, pipeline klien, sumber lead, dan agenda terdekat —
            disusun otomatis dari data operasional.
        </p>
        <div class="cover-meta">
            <div>
                <span>Periode</span>
                <strong>{{ $range['from']->isoFormat('MMM Y') }} – {{ $range['to']->isoFormat('MMM Y') }}</strong>
            </div>
            <div>
                <span>Total omzet</span>
                <strong>{{ $rupiah($range['revenue']) }}</strong>
            </div>
            <div>
                <span>Disiapkan oleh</span>
                <strong>{{ auth()->user()?->name }}</strong>
            </div>
            @if ($companyPhone !== '')
                <div>
                    <span>Kontak</span>
                    <strong>{{ $companyPhone }}</strong>
                </div>
            @endif
        </div>
    </section>

    {{-- 02 · Ringkasan eksekutif --}}
    <section class="slide" data-slide>
        <header class="slide-head">
            <span class="slide-kicker">01 · Ringkasan Eksekutif</span>
            <h2>Angka utama yang perlu diketahui</h2>
            <p>Kinerja bulan {{ now()->translatedFormat('F Y') }} dan akumulasi {{ $months }} bulan terakhir.</p>
        </header>

        <div class="metric-grid" style="margin-bottom:14px;">
            <div class="metric-card">
                <span>Omzet bulan ini</span>
                <strong>{{ $rupiah($summary['revenue']) }}</strong>
                <small>{{ $summary['deals'] }} deal baru</small>
            </div>
            <div class="metric-card">
                <span>Omzet periode</span>
                <strong>{{ $rupiah($range['revenue']) }}</strong>
                <small>{{ $months }} bulan terakhir</small>
            </div>
            <div class="metric-card">
                <span>Laba periode</span>
                <strong class="{{ $range['profit'] >= 0 ? '' : 'text-danger' }}">{{ $rupiah($range['profit']) }}</strong>
                <small>Omzet − pengeluaran</small>
            </div>
            <div class="metric-card">
                <span>Lead periode</span>
                <strong>{{ $range['leads'] }}</strong>
                <small>Konversi {{ number_format($range['conversion'], 1, ',', '.') }}%</small>
            </div>
        </div>

        <div class="exec-grid">
            <div class="exec-card exec-highlight d-flex flex-column justify-content-center">
                <span class="md-eyebrow">Performa terbaik</span>
                <strong style="font-size:clamp(1.05rem,1.9vw,1.5rem);">{{ $bestMonth['label'] }}</strong>
                <p>
                    Menjadi bulan dengan omzet tertinggi sebesar <b>{{ $rupiah($bestMonth['revenue']) }}</b>.
                    @if ($revenueGrowth !== null)
                        Omzet bulan terakhir {{ $revenueGrowth >= 0 ? 'naik' : 'turun' }}
                        {{ number_format(abs($revenueGrowth), 1, ',', '.') }}% dibanding bulan sebelumnya.
                    @endif
                </p>
            </div>
            <div class="exec-side">
                <div class="exec-card">
                    <span class="md-eyebrow">Piutang berjalan</span>
                    <strong>{{ $rupiah($summary['piutang']) }}</strong>
                    <p>Sisa anggaran klien yang belum dibayar.</p>
                </div>
                <div class="exec-card">
                    <span class="md-eyebrow">Rata-rata nilai deal</span>
                    <strong>{{ $rupiah($range['avg_deal']) }}</strong>
                    <p>Dihitung dari {{ $range['deals'] }} deal pada periode ini.</p>
                </div>
            </div>
        </div>
    </section>

    {{-- 03 · Kinerja keuangan --}}
    <section class="slide" data-slide>
        <header class="slide-head">
            <span class="slide-kicker">02 · Kinerja Keuangan</span>
            <h2>Tren omzet, biaya, dan lead</h2>
            <p>{{ $months }} bulan terakhir — omzet dari pembayaran lunas, biaya dari pengeluaran tercatat.</p>
        </header>

        <div class="chart-grid">
            <div class="deck-chart">
                <canvas id="deck-chart" aria-label="Grafik keuangan presentasi" role="img"></canvas>
            </div>
            <div class="chart-side">
                <div class="exec-card">
                    <span class="md-eyebrow">Total pengeluaran</span>
                    <strong>{{ $rupiah($range['expenses']) }}</strong>
                    <p>Margin bersih {{ $range['revenue'] > 0 ? number_format($range['profit'] / $range['revenue'] * 100, 1, ',', '.') : '0' }}%.</p>
                </div>
                <div class="exec-card">
                    <span class="md-eyebrow">Lead masuk</span>
                    <strong>{{ $range['leads'] }} lead</strong>
                    <p>{{ $range['deals'] }} berubah menjadi deal.</p>
                </div>
                <div class="exec-card">
                    <span class="md-eyebrow">Bulan terbaik</span>
                    <strong>{{ $bestMonth['label'] }}</strong>
                    <p>{{ $rupiah($bestMonth['revenue']) }} omzet.</p>
                </div>
            </div>
        </div>
    </section>

    {{-- 04 · Pipeline --}}
    <section class="slide" data-slide>
        <header class="slide-head">
            <span class="slide-kicker">03 · Pipeline Klien</span>
            <h2>Di mana klien berada sekarang</h2>
            <p>Distribusi {{ $summary['total_clients'] }} klien pada setiap tahap proses.</p>
        </header>

        <div class="stage-bars">
            @foreach ($pipeline as $stage)
                <div class="stage-row">
                    <span class="stage-row__label">{{ $stage['label'] }}</span>
                    <span class="md-progress d-block">
                        <span class="md-progress__bar {{ in_array($stage['status'], ['deal', 'completed'], true) ? 'md-progress__bar--green' : ($stage['status'] === 'preparation' ? 'md-progress__bar--orange' : ($stage['status'] === 'cancelled' ? 'md-progress__bar--red' : '')) }}"
                              style="width: {{ max(2, $stage['bar']) }}%;"></span>
                    </span>
                    <span class="stage-row__count">{{ $stage['count'] }} · {{ number_format($stage['percent'], 1, ',', '.') }}%</span>
                </div>
            @endforeach
        </div>
    </section>

    {{-- 05 · Sumber lead --}}
    <section class="slide" data-slide>
        <header class="slide-head">
            <span class="slide-kicker">04 · Sumber Lead</span>
            <h2>Dari mana calon klien datang</h2>
            <p>Lead baru pada {{ $months }} bulan terakhir.</p>
        </header>

        @if ($leadTotal === 0)
            <div class="md-empty" style="flex:1;display:flex;flex-direction:column;justify-content:center;">
                <i class="fas fa-bullseye"></i> Belum ada lead pada periode ini.
            </div>
        @else
            <div class="source-grid">
                @foreach ($leadSources as $source)
                    <div class="source-card">
                        <div class="source-card__top">
                            <strong>{{ $source['label'] }}</strong>
                            <span>{{ $source['count'] }} lead · {{ number_format($source['percent'], 0, ',', '.') }}%</span>
                        </div>
                        <p>Kontribusi terhadap total lead periode.</p>
                        <div class="md-progress">
                            <div class="md-progress__bar" style="width: {{ max(2, $source['percent']) }}%"></div>
                        </div>
                    </div>
                @endforeach
            </div>
        @endif
    </section>

    {{-- 06 · Paket --}}
    <section class="slide" data-slide>
        <header class="slide-head">
            <span class="slide-kicker">05 · Produk</span>
            <h2>Paket yang paling diminati</h2>
            <p>Diurutkan berdasarkan jumlah klien dan nilai anggaran.</p>
        </header>

        @if ($topPackages->isEmpty())
            <div class="md-empty" style="flex:1;display:flex;flex-direction:column;justify-content:center;">
                <i class="fas fa-box-open"></i> Belum ada paket terdaftar.
            </div>
        @else
            <div class="package-grid">
                @foreach ($topPackages as $index => $package)
                    <div class="package-card">
                        <span class="md-chip md-chip--primary">#{{ $index + 1 }}</span>
                        <strong class="mt-2">{{ $package->name }}</strong>
                        <p class="mb-0" style="font-size:.74rem;color:var(--md-on-surface-variant);">
                            {{ $package->clients_count }} klien · harga {{ $rupiah($package->selling_price) }}
                        </p>
                        <div class="package-meta">
                            <div>
                                <span>Nilai klien</span>
                                <b>{{ $rupiah($package->clients_revenue ?? 0) }}</b>
                            </div>
                            <div>
                                <span>Margin</span>
                                <b>{{ number_format($package->marginPercent(), 1, ',', '.') }}%</b>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        @endif
    </section>

    {{-- 07 · Agenda --}}
    <section class="slide" data-slide>
        <header class="slide-head">
            <span class="slide-kicker">06 · Operasional</span>
            <h2>Agenda 30 hari ke depan</h2>
            <p>Persiapan yang perlu segera dieksekusi tim.</p>
        </header>

        @if ($upcomingWeddings->isEmpty())
            <div class="md-empty" style="flex:1;display:flex;flex-direction:column;justify-content:center;">
                <i class="far fa-calendar-check"></i> Tidak ada pernikahan dalam 30 hari.
            </div>
        @else
            <div class="agenda-list">
                @foreach ($upcomingWeddings as $client)
                    <div class="agenda-row">
                        <span class="agenda-date">
                            <b>{{ $client->wedding_date?->isoFormat('D') }}</b>
                            <span>{{ $client->wedding_date?->isoFormat('MMM') }}</span>
                        </span>
                        <span class="agenda-main">
                            <strong>{{ $client->fullName() }}</strong>
                            <span>{{ $client->venue_name ?: 'Venue belum diisi' }} · {{ $client->guest_count ?? 0 }} tamu</span>
                        </span>
                        <span class="md-chip md-chip--primary">{{ $client->status?->label() }}</span>
                    </div>
                @endforeach
            </div>
        @endif
    </section>

    {{-- 08 · Penutup --}}
    <section class="slide" data-slide>
        <header class="slide-head">
            <span class="slide-kicker">07 · Kesimpulan</span>
            <h2>Fokus periode berikutnya</h2>
            <p>Tiga hal yang paling berdampak berdasarkan data saat ini.</p>
        </header>

        <div class="closing-grid">
            <div class="closing-points">
                <div class="closing-point">
                    <i class="fas fa-bullseye"></i>
                    <div>
                        <strong>Jaga kualitas sumber lead</strong>
                        <span>
                            @if ($leadTotal > 0 && ($leadSources[0]['count'] ?? 0) > 0)
                                {{ $leadSources[0]['label'] }} menyumbang {{ number_format($leadSources[0]['percent'], 0, ',', '.') }}% lead.
                                Perkuat kanal ini sambil menguji kanal lain.
                            @else
                                Belum ada lead pada periode ini — aktifkan kanal landing page, WhatsApp, dan Instagram.
                            @endif
                        </span>
                    </div>
                </div>
                <div class="closing-point">
                    <i class="fas fa-money-bill-wave"></i>
                    <div>
                        <strong>Tagih piutang secara terjadwal</strong>
                        <span>Nilai piutang berjalan {{ $rupiah($summary['piutang']) }}. Susun pengingat termin agar arus kas tetap sehat.</span>
                    </div>
                </div>
                <div class="closing-point">
                    <i class="fas fa-sync-alt"></i>
                    <div>
                        <strong>Dorong konversi pipeline</strong>
                        <span>{{ $summary['active_clients'] }} klien masih aktif. Konversi saat ini {{ number_format($summary['conversion'], 1, ',', '.') }}% — targetkan peningkatan pada tahap meeting ke deal.</span>
                    </div>
                </div>
            </div>

            <div class="closing-stat">
                <span>Total omzet {{ $months }} bulan</span>
                <strong>{{ $rupiah($range['revenue']) }}</strong>
                <p>
                    {{ $range['leads'] }} lead · {{ $range['deals'] }} deal · laba {{ $rupiah($range['profit']) }}.
                    Data dihasilkan otomatis oleh WedFlow CRM pada {{ $generatedAt->isoFormat('D MMM Y HH:mm') }}.
                </p>
            </div>
        </div>
    </section>
</main>

<div class="deck-print-footer">
    <span>{{ $companyName }}@if ($companyPhone !== '') · {{ $companyPhone }}@endif</span>
    <span>Dicetak {{ $generatedAt->isoFormat('D MMM Y HH:mm') }} — WedFlow CRM</span>
</div>

<nav class="deck-dots no-print" aria-label="Navigasi slide">
    @for ($i = 0; $i < $slideCount; $i++)
        <button type="button" class="deck-dot {{ $i === 0 ? 'is-active' : '' }}" data-deck-goto="{{ $i }}" aria-label="Slide {{ $i + 1 }}"></button>
    @endfor
</nav>
<span class="deck-hint no-print">← → untuk navigasi</span>

<script src="{{ asset('template/plugins/chartjs/chart.umd.min.js') }}"></script>
<script>
    (function () {
        'use strict';

        var slides = Array.prototype.slice.call(document.querySelectorAll('[data-slide]'));
        var dots = Array.prototype.slice.call(document.querySelectorAll('[data-deck-goto]'));
        var counter = document.getElementById('deck-counter');
        var progressBar = document.getElementById('deck-progress-bar');
        var current = 0;
        var chart = null;

        var chartData = @json($series);
        var currency = new Intl.NumberFormat('id-ID', { style: 'currency', currency: 'IDR', maximumFractionDigits: 0 });

        function show(index) {
            current = Math.max(0, Math.min(slides.length - 1, index));

            slides.forEach(function (slide, i) {
                slide.classList.toggle('is-active', i === current);
            });
            dots.forEach(function (dot, i) {
                dot.classList.toggle('is-active', i === current);
            });

            if (counter) {
                counter.textContent = (current + 1) + ' / ' + slides.length;
            }
            if (progressBar) {
                progressBar.style.width = ((current + 1) / slides.length * 100) + '%';
            }

            if (current === 2) {
                window.setTimeout(buildChart, 60);
            }
        }

        function buildChart() {
            var canvas = document.getElementById('deck-chart');
            if (!canvas || typeof window.Chart === 'undefined') return;

            if (chart === null) {
                var accent = getComputedStyle(document.documentElement).getPropertyValue('--crm-accent').trim() || '#2563eb';

                chart = new window.Chart(canvas.getContext('2d'), {
                    type: 'bar',
                    data: {
                        labels: chartData.labels,
                        datasets: [
                            {
                                label: 'Omzet',
                                data: chartData.revenue,
                                backgroundColor: accent + 'cc',
                                borderColor: accent,
                                borderWidth: 1,
                                borderRadius: 6,
                                maxBarThickness: 34
                            },
                            {
                                label: 'Biaya',
                                data: chartData.expenses,
                                backgroundColor: '#dfe4ec',
                                borderColor: '#cbd5e1',
                                borderWidth: 1,
                                borderRadius: 6,
                                maxBarThickness: 34
                            }
                        ]
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        animation: { duration: 500 },
                        plugins: {
                            legend: { position: 'bottom', labels: { boxWidth: 10, boxHeight: 10, usePointStyle: true, font: { size: 11 } } },
                            tooltip: {
                                callbacks: {
                                    label: function (context) {
                                        return ' ' + context.dataset.label + ': ' + currency.format(context.parsed.y);
                                    }
                                }
                            }
                        },
                        scales: {
                            x: { grid: { display: false }, ticks: { font: { size: 10 }, color: '#6b7280' } },
                            y: {
                                beginAtZero: true,
                                grid: { color: '#eef1f6' },
                                border: { display: false },
                                ticks: {
                                    font: { size: 10 },
                                    color: '#6b7280',
                                    callback: function (value) {
                                        return value >= 1000000 ? (value / 1000000).toFixed(0) + ' jt' : value;
                                    }
                                }
                            }
                        }
                    }
                });
            } else {
                chart.resize();
            }
        }

        document.addEventListener('click', function (event) {
            if (event.target.closest('[data-deck-next]')) { show(current + 1); }
            if (event.target.closest('[data-deck-prev]')) { show(current - 1); }

            var goto = event.target.closest('[data-deck-goto]');
            if (goto) { show(parseInt(goto.getAttribute('data-deck-goto'), 10)); }

            if (event.target.closest('[data-deck-fullscreen]')) {
                if (document.fullscreenElement) {
                    document.exitFullscreen();
                } else if (document.documentElement.requestFullscreen) {
                    document.documentElement.requestFullscreen();
                }
            }
        });

        document.addEventListener('keydown', function (event) {
            if (event.key === 'ArrowRight' || event.key === 'PageDown' || event.key === ' ') {
                event.preventDefault();
                show(current + 1);
            } else if (event.key === 'ArrowLeft' || event.key === 'PageUp') {
                event.preventDefault();
                show(current - 1);
            } else if (event.key === 'Home') {
                show(0);
            } else if (event.key === 'End') {
                show(slides.length - 1);
            }
        });

        window.addEventListener('beforeprint', buildChart);

        show(0);
        buildChart();
    })();
</script>
</body>
</html>
