<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Portal Klien — {{ $client['full_name'] ?? '' }}</title>
    <link rel="stylesheet" href="{{ asset('template/plugins/fontawesome-free/css/all.min.css') }}">
    <link rel="stylesheet" href="{{ asset('template/plugins/bootstrap/css/bootstrap.min.css') }}">
    <link rel="stylesheet" href="{{ asset('template/dist/css/adminlte.min.css') }}">
    <style>
        body { background: #f4f6f9; font-family: "Segoe UI", Arial, sans-serif; }
        .portal-hero { background: linear-gradient(135deg, #1f2a44, #2f4058); color: #fff; border-radius: 12px; padding: 2rem; }
        .card { border: 0; border-radius: 10px; box-shadow: 0 4px 14px rgba(0,0,0,.06); }
        .table thead th { font-size: .85rem; text-transform: uppercase; letter-spacing: .3px; }
    </style>
</head>
<body>
<div class="container py-5" style="max-width: 960px;">

    <div class="portal-hero mb-4">
        <div class="d-flex justify-content-between align-items-start flex-wrap">
            <div>
                <h1 class="h3 mb-1">{{ $client['full_name'] ?? '' }}</h1>
                <p class="mb-1">
                    <i class="fas fa-calendar-alt mr-1"></i>
                    {{ $client['wedding_date_label'] ?? '-' }}
                    @if (! empty($client['venue_name']))
                        &middot; <i class="fas fa-map-marker-alt mr-1"></i>{{ $client['venue_name'] }}
                    @endif
                </p>
                <span class="badge badge-light">{{ $client['status_label'] ?? '-' }}</span>
                @if (! empty($client['package_name']))
                    <span class="badge badge-info">Paket {{ $client['package_name'] }}</span>
                @endif
            </div>
            <div class="text-right">
                <small class="text-uppercase opacity-75">Jumlah Tamu</small>
                <div class="h2 mb-0 font-weight-bold">{{ $client['guest_count'] ?? 0 }}</div>
            </div>
        </div>
    </div>

    <div class="row">
        {{-- Ringkasan Biaya --}}
        <div class="col-md-6 mb-4">
            <div class="card h-100">
                <div class="card-header bg-white"><strong><i class="fas fa-file-invoice-dollar mr-1"></i> Ringkasan Biaya</strong></div>
                <div class="card-body p-0">
                    <table class="table mb-0">
                        <tbody>
                        <tr>
                            <td>Total Paket</td>
                            <td class="text-right font-weight-bold">{{ \App\Core\Support\Rupiah::format($client['total_budget'] ?? 0) }}</td>
                        </tr>
                        <tr>
                            <td>Sudah Dibayar</td>
                            <td class="text-right text-success font-weight-bold">{{ \App\Core\Support\Rupiah::format($client['total_paid'] ?? 0) }}</td>
                        </tr>
                        <tr>
                            <td>Sisa Tagihan</td>
                            <td class="text-right text-danger font-weight-bold">{{ \App\Core\Support\Rupiah::format($client['outstanding'] ?? 0) }}</td>
                        </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        {{-- Item Paket --}}
        <div class="col-md-6 mb-4">
            <div class="card h-100">
                <div class="card-header bg-white"><strong><i class="fas fa-box-open mr-1"></i> Rincian Paket</strong></div>
                <div class="card-body p-0">
                    <table class="table table-sm mb-0">
                        <thead class="thead-light"><tr><th>Item</th><th class="text-right">Qty</th><th class="text-right">Harga</th></tr></thead>
                        <tbody>
                        @forelse ($packageItems ?? [] as $item)
                            <tr>
                                <td>{{ $item['name'] }}</td>
                                <td class="text-right">{{ rtrim(rtrim(number_format((float) $item['qty'], 2, ',', '.'), '0'), ',') }}</td>
                                <td class="text-right">{{ \App\Core\Support\Rupiah::format($item['total_price'] ?? 0) }}</td>
                            </tr>
                        @empty
                            <tr><td colspan="3" class="text-center text-muted py-3">Belum ada rincian.</td></tr>
                        @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        {{-- Termin --}}
        <div class="col-12 mb-4">
            <div class="card">
                <div class="card-header bg-white"><strong><i class="fas fa-calendar-check mr-1"></i> Jadwal Pembayaran</strong></div>
                <div class="card-body p-0">
                    <table class="table table-hover mb-0">
                        <thead class="thead-light">
                        <tr><th>Termin</th><th>Jatuh Tempo</th><th class="text-right">Nominal</th><th class="text-right">Terbayar</th><th>Status</th></tr>
                        </thead>
                        <tbody>
                        @forelse ($paymentTerms ?? [] as $term)
                            <tr>
                                <td>{{ $term['label'] }}</td>
                                <td>{{ $term['due_date'] ? \Illuminate\Support\Carbon::parse($term['due_date'])->isoFormat('D MMM Y') : '—' }}</td>
                                <td class="text-right">{{ \App\Core\Support\Rupiah::format($term['amount'] ?? 0) }}</td>
                                <td class="text-right">{{ \App\Core\Support\Rupiah::format($term['paid_amount'] ?? 0) }}</td>
                                <td>
                                    <span class="badge badge-{{ ($term['status'] ?? '') === 'paid' ? 'success' : ((($term['status'] ?? '') === 'partial') ? 'warning' : 'secondary') }}">
                                        {{ $term['status_label'] ?? '-' }}
                                    </span>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="5" class="text-center text-muted py-3">Belum ada jadwal pembayaran.</td></tr>
                        @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        {{-- Rundown --}}
        <div class="col-12 mb-4">
            <div class="card">
                <div class="card-header bg-white"><strong><i class="fas fa-list-ol mr-1"></i> Rundown Acara</strong></div>
                <div class="card-body p-0">
                    <table class="table table-hover mb-0">
                        <thead class="thead-light"><tr><th>Waktu</th><th>Aktivitas</th><th>Lokasi</th></tr></thead>
                        <tbody>
                        @forelse ($rundown ?? [] as $item)
                            <tr>
                                <td class="text-nowrap">
                                    @if (! empty($item['start_time']))
                                        {{ \Illuminate\Support\Carbon::parse($item['start_time'])->format('H:i') }}
                                        @if (! empty($item['end_time'])) – {{ \Illuminate\Support\Carbon::parse($item['end_time'])->format('H:i') }} @endif
                                    @else
                                        —
                                    @endif
                                </td>
                                <td>{{ $item['title'] }}</td>
                                <td>{{ $item['location'] ?? '—' }}</td>
                            </tr>
                        @empty
                            <tr><td colspan="3" class="text-center text-muted py-3">Rundown akan segera dipublikasikan.</td></tr>
                        @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <p class="text-center text-muted small mb-0">
        {{ now()->year }} &copy; {{ config('app.name', 'WedFlow CRM') }} — halaman ini bersifat privat untuk klien terdaftar.
    </p>
</div>
</body>
</html>
