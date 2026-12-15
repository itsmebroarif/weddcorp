@extends('layouts.app')

@section('title', 'Workspace — '.($client->fullName() ?? ''))

@section('content')
    <div class="d-flex justify-content-between align-items-start mb-3">
        <div>
            <h1 class="h3 mb-1">{{ $client->fullName() }}</h1>
            <span class="badge badge-info badge-status">{{ $client->status?->label() }}</span>
            <span class="badge badge-secondary badge-status">{{ $client->lead_source?->label() }}</span>
            <small class="text-muted ml-2">UUID: {{ $client->uuid }}</small>
        </div>
        <div>
            <a href="{{ route('clients.agenda.index', $client) }}" class="btn btn-outline-info">
                <i class="fas fa-columns mr-1"></i> Agenda Kanban
            </a>
            <a href="{{ $client->portalUrl() }}" target="_blank" class="btn btn-outline-primary">
                <i class="fas fa-external-link-alt mr-1"></i> Portal Klien
            </a>
            @can('clients.manage')
                <a href="{{ route('clients.edit', $client) }}" class="btn btn-secondary">
                    <i class="fas fa-pen mr-1"></i> Ubah
                </a>
            @endcan
        </div>
    </div>

    <ul class="nav nav-tabs" role="tablist">
        @foreach (['overview' => 'Overview', 'paket' => 'Paket', 'vendor' => 'Vendor', 'bayar' => 'Pembayaran',
                   'rundown' => 'Rundown', 'tamu' => 'Tamu', 'meeting' => 'Meeting', 'surat' => 'Surat',
                   'sheet' => 'Spreadsheet'] as $tab => $label)
            <li class="nav-item">
                <a class="nav-link {{ $loop->first ? 'active' : '' }}" data-toggle="tab" href="#tab-{{ $tab }}">
                    {{ $label }}
                </a>
            </li>
        @endforeach
    </ul>

    <div class="tab-content pt-3">
        {{-- OVERVIEW --}}
        <div class="tab-pane fade show active" id="tab-overview">
            <div class="row">
                <div class="col-lg-7">
                    <div class="card mb-3">
                        <div class="card-header"><strong>Data Utama</strong></div>
                        <div class="card-body">
                            <div class="row mb-2"><div class="col-4 text-muted">Telepon</div><div class="col-8">{{ $client->phone }}</div></div>
                            <div class="row mb-2"><div class="col-4 text-muted">Email</div><div class="col-8">{{ $client->email ?? '—' }}</div></div>
                            <div class="row mb-2"><div class="col-4 text-muted">Tanggal Nikah</div><div class="col-8">{{ $client->wedding_date?->isoFormat('D MMMM Y') }}</div></div>
                            <div class="row mb-2"><div class="col-4 text-muted">Venue</div><div class="col-8">{{ $client->venue_name ?? '—' }}</div></div>
                            <div class="row mb-2"><div class="col-4 text-muted">Jumlah Tamu</div><div class="col-8">{{ $client->guest_count }}</div></div>
                            <div class="row mb-2"><div class="col-4 text-muted">Paket</div><div class="col-8">{{ $client->package?->name ?? '—' }}</div></div>
                            <div class="row mb-2"><div class="col-4 text-muted">PIC</div><div class="col-8">{{ $client->assignedTo?->name ?? '—' }}</div></div>
                            <div class="row mb-2"><div class="col-4 text-muted">Nilai Kontrak</div><div class="col-8 font-weight-bold">{{ \App\Core\Support\Rupiah::format($client->total_budget) }}</div></div>
                            <div class="row mb-2"><div class="col-4 text-muted">Estimasi HPP</div><div class="col-8">{{ \App\Core\Support\Rupiah::format($client->total_cost) }}</div></div>
                            <div class="row mb-2"><div class="col-4 text-muted">Margin</div>
                                <div class="col-8 font-weight-bold text-success">
                                    {{ \App\Core\Support\Rupiah::format($client->total_budget - $client->total_cost) }}
                                    ({{ $client->total_budget > 0 ? round(($client->total_budget - $client->total_cost) / $client->total_budget * 100, 1) : 0 }}%)
                                </div>
                            </div>
                            <div class="row"><div class="col-4 text-muted">Catatan</div><div class="col-8">{{ $client->notes ?? '—' }}</div></div>
                        </div>
                    </div>

                    @can('clients.manage')
                        <div class="card">
                            <div class="card-header"><strong>Transisi Pipeline</strong></div>
                            <div class="card-body">
                                @if (count($client->status?->allowedTransitions() ?? []) > 0)
                                    <form action="{{ route('clients.status', $client) }}" method="POST" class="form-inline">
                                        @csrf
                                        <select name="status" class="form-control mr-2" required>
                                            @foreach ($client->status->allowedTransitions() as $next)
                                                <option value="{{ $next }}">{{ \App\Core\Enums\ClientStatus::from($next)->label() }}</option>
                                            @endforeach
                                        </select>
                                        <input type="text" name="notes" class="form-control mr-2" placeholder="Catatan (opsional)">
                                        <button type="submit" class="btn btn-primary">Ubah Status</button>
                                    </form>
                                @else
                                    <span class="text-muted">Status akhir — tidak ada transisi lanjutan.</span>
                                @endif
                            </div>
                        </div>
                    @endcan
                </div>

                <div class="col-lg-5">
                    <div class="card">
                        <div class="card-header"><strong>Riwayat Pipeline</strong></div>
                        <ul class="list-group list-group-flush">
                            @forelse ($client->statusHistories ?? [] as $history)
                                <li class="list-group-item d-flex justify-content-between">
                                    <div>
                                        <span class="badge badge-light">{{ $history->from_status?->label() ?? 'Awal' }}</span>
                                        <i class="fas fa-arrow-right mx-1 text-muted"></i>
                                        <span class="badge badge-info">{{ $history->to_status?->label() }}</span>
                                        @if ($history->notes)<br><small class="text-muted">{{ $history->notes }}</small>@endif
                                    </div>
                                    <small class="text-muted">{{ $history->created_at?->diffForHumans() }}</small>
                                </li>
                            @empty
                                <li class="list-group-item text-muted text-center">Belum ada riwayat.</li>
                            @endforelse
                        </ul>
                    </div>
                </div>
            </div>
        </div>

        {{-- PAKET --}}
        <div class="tab-pane fade" id="tab-paket">
            <div class="card mb-3">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <strong>Item Paket (Snapshot)</strong>
                    @can('clients.manage')
                        <form action="{{ route('packages.apply-to-client', $client) }}" method="POST" class="form-inline">
                            @csrf
                            <select name="package_id" class="form-control form-control-sm mr-2" required>
                                <option value="">Pilih paket…</option>
                                @foreach ($packages ?? [] as $package)
                                    <option value="{{ $package->id }}">{{ $package->name }} — {{ \App\Core\Support\Rupiah::format($package->selling_price) }}</option>
                                @endforeach
                            </select>
                            <button type="submit" class="btn btn-sm btn-primary">Terapkan Paket</button>
                        </form>
                    @endcan
                </div>
                <div class="card-body p-0">
                    <table class="table table-sm mb-0">
                        <thead class="thead-light">
                        <tr>
                            <th>Item</th><th class="text-right">Qty</th><th>Harga Jual</th>
                            <th class="text-right">Total</th><th class="text-right">Margin</th><th></th>
                        </tr>
                        </thead>
                        <tbody>
                        @forelse ($client->packageItems ?? [] as $item)
                            <tr>
                                <td>{{ $item->name }} <span class="badge badge-{{ $item->type?->value === 'add_on' ? 'success' : ($item->type?->value === 'discount' ? 'warning' : 'light') }}">{{ $item->type?->label() }}</span></td>
                                <td class="text-right">{{ rtrim(rtrim(number_format((float) $item->qty, 2, ',', '.'), '0'), ',') }}</td>
                                <td>{{ \App\Core\Support\Rupiah::format($item->selling_price) }}</td>
                                <td class="text-right">{{ \App\Core\Support\Rupiah::format($item->total_price) }}</td>
                                <td class="text-right text-success">{{ \App\Core\Support\Rupiah::format($item->total_price - $item->total_cost) }}</td>
                                <td class="text-center">
                                    @can('clients.manage')
                                        <form action="{{ route('packages.client-items.destroy', [$client, $item]) }}" method="POST" data-confirm="Hapus item ini?">
                                            @csrf
                                            @method('DELETE')
                                            <button class="btn btn-sm btn-outline-danger" title="Hapus"><i class="fas fa-trash"></i></button>
                                        </form>
                                    @endcan
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="6" class="text-center text-muted py-4">Belum ada item. Terapkan paket terlebih dahulu.</td></tr>
                        @endforelse
                        </tbody>
                        <tfoot>
                        <tr class="table-light font-weight-bold">
                            <td colspan="3" class="text-right">Total</td>
                            <td class="text-right">{{ \App\Core\Support\Rupiah::format($client->total_budget) }}</td>
                            <td class="text-right text-success">{{ \App\Core\Support\Rupiah::format($client->total_budget - $client->total_cost) }}</td>
                            <td></td>
                        </tr>
                        </tfoot>
                    </table>
                </div>
            </div>

            @can('clients.manage')
                <div class="card">
                    <div class="card-header"><strong>Tambah Add-on / Diskon</strong></div>
                    <div class="card-body">
                        <form action="{{ route('packages.client-items.update', [$client, 0]) }}" method="POST" class="form-row align-items-end"
                              onsubmit="event.preventDefault(); this.action = this.dataset.createUrl; this.submit();"
                              data-create-url="{{ route('packages.apply-to-client', $client) }}">
                            @csrf
                            <div class="form-group col-md-4">
                                <label>Nama Item *</label>
                                <input type="text" name="name" class="form-control" required maxlength="150" placeholder="Mis. Dekorasi Tambahan">
                            </div>
                            <div class="form-group col-md-2">
                                <label>Tipe</label>
                                <select name="type" class="form-control">
                                    <option value="add_on">Add-on</option>
                                    <option value="discount">Diskon</option>
                                </select>
                            </div>
                            <div class="form-group col-md-1">
                                <label>Qty</label>
                                <input type="number" name="qty" class="form-control" value="1" min="0" step="0.5" placeholder="cth. 1">
                            </div>
                            <div class="form-group col-md-2">
                                <label>Harga Jual</label>
                                <input type="number" name="selling_price" class="form-control" value="0" min="0" placeholder="cth. Harga jual">
                            </div>
                            <div class="form-group col-md-2">
                                <label>Diskon</label>
                                <input type="number" name="discount" class="form-control" value="0" min="0" placeholder="cth. 0">
                            </div>
                            <div class="form-group col-md-1">
                                <button type="submit" class="btn btn-success btn-block"><i class="fas fa-plus"></i></button>
                            </div>
                        </form>
                    </div>
                </div>
            @endcan
        </div>

        {{-- VENDOR --}}
        <div class="tab-pane fade" id="tab-vendor">
            <div class="card mb-3">
                <div class="card-header"><strong>Penugasan Vendor</strong></div>
                <div class="card-body p-0">
                    <table class="table table-sm mb-0">
                        <thead class="thead-light">
                        <tr>
                            <th>Vendor</th><th>Pekerjaan</th><th class="text-right">Harga Sepakat</th>
                            <th class="text-right">Terbayar</th><th class="text-right">Sisa</th><th>Status</th><th>Jatuh Tempo</th>
                        </tr>
                        </thead>
                        <tbody>
                        @forelse ($client->vendorAssignments ?? [] as $assignment)
                            <tr>
                                <td>{{ $assignment->vendor?->name ?? '—' }}</td>
                                <td>{{ $assignment->title ?? '—' }}</td>
                                <td class="text-right">{{ \App\Core\Support\Rupiah::format($assignment->agreed_price) }}</td>
                                <td class="text-right">{{ \App\Core\Support\Rupiah::format($assignment->paid_amount) }}</td>
                                <td class="text-right text-danger">{{ \App\Core\Support\Rupiah::format($assignment->remainingPayable()) }}</td>
                                <td><span class="badge badge-secondary">{{ $assignment->status?->label() }}</span></td>
                                <td>{{ $assignment->due_date?->isoFormat('D MMM Y') ?? '—' }}</td>
                            </tr>
                        @empty
                            <tr><td colspan="7" class="text-center text-muted py-4">Belum ada vendor ditugaskan.</td></tr>
                        @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

            @can('vendors.manage')
                <div class="card">
                    <div class="card-header"><strong>Tugaskan Vendor</strong></div>
                    <div class="card-body">
                        <form action="{{ route('clients.vendors.store', $client) }}" method="POST" class="form-row align-items-end">
                            @csrf
                            <div class="form-group col-md-4">
                                <label>Vendor *</label>
                                <select name="vendor_id" class="form-control" required>
                                    <option value="">Pilih vendor…</option>
                                    @foreach ($vendors ?? [] as $vendor)
                                        <option value="{{ $vendor->id }}">{{ $vendor->name }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="form-group col-md-3">
                                <label>Pekerjaan</label>
                                <input type="text" name="title" class="form-control" maxlength="180" placeholder="Mis. Foto & Video">
                            </div>
                            <div class="form-group col-md-2">
                                <label>Harga Sepakat</label>
                                <input type="number" name="agreed_price" class="form-control" value="0" min="0" placeholder="cth. 5000000">
                            </div>
                            <div class="form-group col-md-2">
                                <label>Jatuh Tempo</label>
                                <input type="date" name="due_date" class="form-control" placeholder="cth. tanggal jatuh tempo">
                            </div>
                            <div class="form-group col-md-1">
                                <button type="submit" class="btn btn-success btn-block"><i class="fas fa-plus"></i></button>
                            </div>
                        </form>
                    </div>
                </div>
            @endcan
        </div>

        {{-- PEMBAYARAN --}}
        <div class="tab-pane fade" id="tab-bayar">
            <div class="row">
                <div class="col-lg-6">
                    <div class="card mb-3">
                        <div class="card-header"><strong>Termin Pembayaran</strong></div>
                        <div class="card-body p-0">
                            <table class="table table-sm mb-0">
                                <thead class="thead-light">
                                <tr><th>#</th><th>Termin</th><th>Jatuh Tempo</th><th class="text-right">Target</th><th class="text-right">Terbayar</th><th>Status</th></tr>
                                </thead>
                                <tbody>
                                @forelse ($client->paymentTerms ?? [] as $term)
                                    <tr>
                                        <td>{{ $term->sequence }}</td>
                                        <td>{{ $term->label }}</td>
                                        <td>{{ $term->due_date?->isoFormat('D MMM Y') ?? '—' }}</td>
                                        <td class="text-right">{{ \App\Core\Support\Rupiah::format($term->amount) }}</td>
                                        <td class="text-right">{{ \App\Core\Support\Rupiah::format($term->paid_amount) }}</td>
                                        <td>
                                            <span class="badge badge-{{ $term->status?->value === 'paid' ? 'success' : ($term->status?->value === 'partial' ? 'warning' : 'secondary') }}">
                                                {{ $term->status?->label() }}
                                            </span>
                                        </td>
                                    </tr>
                                @empty
                                    <tr><td colspan="6" class="text-center text-muted py-4">Belum ada termin.</td></tr>
                                @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>

                    @can('payments.manage')
                        <div class="card">
                            <div class="card-header"><strong>Tambah Termin</strong></div>
                            <div class="card-body">
                                <form action="{{ route('payment-terms.store', $client) }}" method="POST" class="form-row align-items-end">
                                    @csrf
                                    <input type="hidden" name="client_id" value="{{ $client->id }}">
                                    <div class="form-group col-md-4">
                                        <label>Label *</label>
                                        <input type="text" name="label" class="form-control" required maxlength="80" placeholder="Termin 3">
                                    </div>
                                    <div class="form-group col-md-2">
                                        <label>Urutan</label>
                                        <input type="number" name="sequence" class="form-control" min="1" value="{{ ($client->paymentTerms->count() ?? 0) + 1 }}" placeholder="cth. 1">
                                    </div>
                                    <div class="form-group col-md-3">
                                        <label>Nominal</label>
                                        <input type="number" name="amount" class="form-control" min="0" value="0" placeholder="cth. 5000000">
                                    </div>
                                    <div class="form-group col-md-2">
                                        <label>Jatuh Tempo</label>
                                        <input type="date" name="due_date" class="form-control" placeholder="cth. tanggal jatuh tempo">
                                    </div>
                                    <div class="form-group col-md-1">
                                        <button type="submit" class="btn btn-success btn-block"><i class="fas fa-plus"></i></button>
                                    </div>
                                </form>
                            </div>
                        </div>
                    @endcan
                </div>

                <div class="col-lg-6">
                    <div class="card mb-3">
                        <div class="card-header d-flex justify-content-between align-items-center">
                            <strong>Riwayat Pembayaran</strong>
                            <span class="badge badge-primary">Sisa: {{ \App\Core\Support\Rupiah::format($client->outstandingBalance()) }}</span>
                        </div>
                        <div class="card-body p-0">
                            <table class="table table-sm mb-0">
                                <thead class="thead-light">
                                <tr><th>Invoice</th><th>Tanggal</th><th>Metode</th><th class="text-right">Nominal</th><th>Status</th></tr>
                                </thead>
                                <tbody>
                                @forelse ($client->payments ?? [] as $payment)
                                    <tr>
                                        <td>{{ $payment->invoice_number }}</td>
                                        <td>{{ $payment->paid_at?->isoFormat('D MMM Y') }}</td>
                                        <td>{{ $payment->method?->label() }}</td>
                                        <td class="text-right">{{ \App\Core\Support\Rupiah::format($payment->amount) }}</td>
                                        <td>
                                            <span class="badge badge-{{ $payment->status?->value === 'paid' ? 'success' : ($payment->status?->value === 'void' ? 'danger' : 'warning') }}">
                                                {{ $payment->status?->label() }}
                                            </span>
                                        </td>
                                    </tr>
                                @empty
                                    <tr><td colspan="5" class="text-center text-muted py-4">Belum ada pembayaran.</td></tr>
                                @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>

                    @can('payments.manage')
                        <div class="card">
                            <div class="card-header"><strong>Catat Pembayaran</strong></div>
                            <div class="card-body">
                                <form action="{{ route('payments.store') }}" method="POST" class="form-row align-items-end">
                                    @csrf
                                    <input type="hidden" name="client_id" value="{{ $client->id }}">
                                    <div class="form-group col-md-4">
                                        <label>Termin</label>
                                        <select name="payment_term_id" class="form-control">
                                            <option value="">— Tanpa termin —</option>
                                            @foreach ($client->paymentTerms ?? [] as $term)
                                                <option value="{{ $term->id }}">{{ $term->sequence }}. {{ $term->label }} ({{ \App\Core\Support\Rupiah::format($term->remainingAmount()) }})</option>
                                            @endforeach
                                        </select>
                                    </div>
                                    <div class="form-group col-md-3">
                                        <label>Nominal *</label>
                                        <input type="number" name="amount" class="form-control" required min="1" value="0" placeholder="cth. 5000000">
                                    </div>
                                    <div class="form-group col-md-3">
                                        <label>Metode</label>
                                        <select name="method" class="form-control">
                                            @foreach (\App\Core\Enums\PaymentMethod::cases() as $method)
                                                <option value="{{ $method->value }}">{{ $method->label() }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                    <div class="form-group col-md-2">
                                        <label>Tanggal</label>
                                        <input type="date" name="paid_at" class="form-control" value="{{ now()->toDateString() }}" placeholder="cth. tanggal pembayaran">
                                    </div>
                                    <div class="form-group col-md-12">
                                        <button type="submit" class="btn btn-primary"><i class="fas fa-save mr-1"></i> Catat</button>
                                    </div>
                                </form>
                            </div>
                        </div>
                    @endcan
                </div>
            </div>
        </div>

        {{-- RUNDOWN --}}
        <div class="tab-pane fade" id="tab-rundown">
            <div class="card mb-3">
                <div class="card-header"><strong>Rundown Hari-H</strong></div>
                <div class="card-body p-0">
                    <table class="table table-sm mb-0">
                        <thead class="thead-light">
                        <tr><th>Waktu</th><th>Aktivitas</th><th>Lokasi</th><th>Penanggung Jawab</th><th>Status</th></tr>
                        </thead>
                        <tbody>
                        @forelse ($client->rundowns ?? [] as $rundown)
                            <tr>
                                <td class="text-nowrap">
                                    {{ $rundown->start_time?->format('H:i') }}
                                    @if ($rundown->end_time) – {{ $rundown->end_time->format('H:i') }} @endif
                                </td>
                                <td>{{ $rundown->title }}@if ($rundown->description)<br><small class="text-muted">{{ $rundown->description }}</small>@endif</td>
                                <td>{{ $rundown->location ?? '—' }}</td>
                                <td>{{ $rundown->responsible_person ?? '—' }}</td>
                                <td><span class="badge badge-secondary">{{ $rundown->status?->label() }}</span></td>
                            </tr>
                        @empty
                            <tr><td colspan="5" class="text-center text-muted py-4">Belum ada rundown.</td></tr>
                        @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

            @can('rundowns.manage')
                <div class="card">
                    <div class="card-header"><strong>Tambah Rundown</strong></div>
                    <div class="card-body">
                        <form action="{{ route('clients.rundowns.store', $client) }}" method="POST" class="form-row align-items-end">
                            @csrf
                            <div class="form-group col-md-3">
                                <label>Aktivitas *</label>
                                <input type="text" name="title" class="form-control" required maxlength="150" placeholder="cth. Judul item / kegiatan">
                            </div>
                            <div class="form-group col-md-2">
                                <label>Mulai *</label>
                                <input type="datetime-local" name="start_time" class="form-control" required placeholder="cth. jam mulai">
                            </div>
                            <div class="form-group col-md-2">
                                <label>Selesai</label>
                                <input type="datetime-local" name="end_time" class="form-control" placeholder="cth. jam selesai">
                            </div>
                            <div class="form-group col-md-2">
                                <label>Lokasi</label>
                                <input type="text" name="location" class="form-control" maxlength="180" placeholder="cth. Tempat kegiatan">
                            </div>
                            <div class="form-group col-md-2">
                                <label>Penanggung Jawab</label>
                                <input type="text" name="responsible_person" class="form-control" maxlength="120" placeholder="cth. Nama PIC / penanggung jawab">
                            </div>
                            <div class="form-group col-md-1">
                                <button type="submit" class="btn btn-success btn-block"><i class="fas fa-plus"></i></button>
                            </div>
                        </form>
                    </div>
                </div>
            @endcan
        </div>

        {{-- TAMU --}}
        <div class="tab-pane fade" id="tab-tamu">
            <div class="card mb-3">
                <div class="card-header"><strong>Daftar Tamu ({{ $client->guests->count() ?? 0 }} terdaftar)</strong></div>
                <div class="card-body p-0">
                    <table class="table table-sm mb-0">
                        <thead class="thead-light">
                        <tr><th>Nama</th><th>Kategori</th><th>Grup</th><th>Meja</th><th>Telepon</th></tr>
                        </thead>
                        <tbody>
                        @forelse ($client->guests ?? [] as $guest)
                            <tr>
                                <td>{{ $guest->name }}</td>
                                <td>{{ $guest->category }}</td>
                                <td>{{ $guest->group_name ?? '—' }}</td>
                                <td>{{ $guest->table_number ?? '—' }}</td>
                                <td>{{ $guest->phone ?? '—' }}</td>
                            </tr>
                        @empty
                            <tr><td colspan="5" class="text-center text-muted py-4">Belum ada tamu terdaftar.</td></tr>
                        @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

            @can('clients.manage')
                <div class="card">
                    <div class="card-header"><strong>Tambah Tamu</strong></div>
                    <div class="card-body">
                        <form action="{{ route('clients.guests.store', $client) }}" method="POST" class="form-row align-items-end">
                            @csrf
                            <div class="form-group col-md-3">
                                <label>Nama *</label>
                                <input type="text" name="name" class="form-control" required maxlength="120" placeholder="cth. Nama tamu">
                            </div>
                            <div class="form-group col-md-2">
                                <label>Kategori</label>
                                <select name="category" class="form-control">
                                    @foreach (['Umum', 'VIP', 'Keluarga Pria', 'Keluarga Wanita', 'Teman', 'Rekanan'] as $category)
                                        <option value="{{ $category }}">{{ $category }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="form-group col-md-2">
                                <label>Grup</label>
                                <input type="text" name="group_name" class="form-control" maxlength="80" placeholder="cth. VIP">
                            </div>
                            <div class="form-group col-md-2">
                                <label>No. Meja</label>
                                <input type="text" name="table_number" class="form-control" maxlength="20" placeholder="cth. A1">
                            </div>
                            <div class="form-group col-md-2">
                                <label>Telepon</label>
                                <input type="text" name="phone" class="form-control" maxlength="20" placeholder="cth. 0812-3456-7890">
                            </div>
                            <div class="form-group col-md-1">
                                <button type="submit" class="btn btn-success btn-block"><i class="fas fa-plus"></i></button>
                            </div>
                        </form>
                    </div>
                </div>
            @endcan
        </div>

        {{-- MEETING --}}
        <div class="tab-pane fade" id="tab-meeting">
            <div class="card mb-3">
                <div class="card-header"><strong>Jadwal Pertemuan</strong></div>
                <div class="card-body p-0">
                    <table class="table table-sm mb-0">
                        <thead class="thead-light">
                        <tr><th>Jenis</th><th>Waktu</th><th>Lokasi</th><th>Agenda</th><th>Hasil</th></tr>
                        </thead>
                        <tbody>
                        @forelse ($client->meetings ?? [] as $meeting)
                            <tr>
                                <td><span class="badge badge-info">{{ $meeting->type?->label() }}</span></td>
                                <td>{{ $meeting->meeting_date?->format('d M Y H:i') }} ({{ $meeting->duration_minutes }} mnt)</td>
                                <td>{{ $meeting->location ?? '—' }}</td>
                                <td>{{ $meeting->agenda ?? '—' }}</td>
                                <td>{{ $meeting->result ?? '—' }}</td>
                            </tr>
                        @empty
                            <tr><td colspan="5" class="text-center text-muted py-4">Belum ada pertemuan.</td></tr>
                        @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

            @can('clients.manage')
                <div class="card">
                    <div class="card-header"><strong>Jadwalkan Pertemuan</strong></div>
                    <div class="card-body">
                        <form action="{{ route('clients.meetings.store', $client) }}" method="POST" class="form-row align-items-end">
                            @csrf
                            <div class="form-group col-md-2">
                                <label>Jenis</label>
                                <select name="type" class="form-control">
                                    @foreach (\App\Core\Enums\MeetingType::cases() as $type)
                                        <option value="{{ $type->value }}">{{ $type->label() }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="form-group col-md-3">
                                <label>Waktu *</label>
                                <input type="datetime-local" name="meeting_date" class="form-control" required placeholder="cth. tanggal & jam meeting">
                            </div>
                            <div class="form-group col-md-3">
                                <label>Lokasi</label>
                                <input type="text" name="location" class="form-control" maxlength="180" placeholder="cth. Tempat kegiatan">
                            </div>
                            <div class="form-group col-md-3">
                                <label>Agenda</label>
                                <input type="text" name="agenda" class="form-control" maxlength="255" placeholder="cth. Agenda pertemuan">
                            </div>
                            <div class="form-group col-md-1">
                                <button type="submit" class="btn btn-success btn-block"><i class="fas fa-plus"></i></button>
                            </div>
                        </form>
                    </div>
                </div>
            @endcan
        </div>

        {{-- SURAT --}}
        <div class="tab-pane fade" id="tab-surat">
            <div class="card mb-3">
                <div class="card-header"><strong>Dokumen Klien</strong></div>
                <div class="card-body p-0">
                    <table class="table table-sm mb-0">
                        <thead class="thead-light">
                        <tr><th>Nomor</th><th>Judul</th><th>Tipe</th><th>Status</th><th class="text-center">Aksi</th></tr>
                        </thead>
                        <tbody>
                        @forelse ($client->documents ?? [] as $document)
                            <tr>
                                <td>{{ $document->document_number }}</td>
                                <td>{{ $document->title }}</td>
                                <td>{{ $document->type?->label() }}</td>
                                <td>
                                    <span class="badge badge-{{ $document->status?->value === 'final' ? 'success' : 'secondary' }}">
                                        {{ $document->status?->label() }}
                                    </span>
                                </td>
                                <td class="text-center">
                                    <a href="{{ route('documents.show', $document) }}" class="btn btn-sm btn-outline-primary"><i class="fas fa-eye"></i></a>
                                    <a href="{{ route('documents.print', $document) }}" target="_blank" class="btn btn-sm btn-outline-secondary"><i class="fas fa-print"></i></a>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="5" class="text-center text-muted py-4">Belum ada dokumen.</td></tr>
                        @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

            <div class="card">
                <div class="card-header"><strong>Buat Dokumen Baru</strong></div>
                <div class="card-body">
                    <form action="{{ route('documents.store') }}" method="POST" class="form-row align-items-end">
                        @csrf
                        <input type="hidden" name="client_id" value="{{ $client->id }}">
                        <div class="form-group col-md-5">
                            <label>Template *</label>
                            <select name="document_template_id" class="form-control" required>
                                <option value="">Pilih template…</option>
                                @foreach ($templates ?? [] as $template)
                                    <option value="{{ $template->id }}">{{ $template->name }} ({{ $template->type?->label() }})</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="form-group col-md-5">
                            <label>Judul (opsional)</label>
                            <input type="text" name="title" class="form-control" maxlength="180" placeholder="cth. Judul item / kegiatan">
                        </div>
                        <div class="form-group col-md-2">
                            <button type="submit" class="btn btn-primary btn-block"><i class="fas fa-file-signature mr-1"></i> Generate</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        {{-- SPREADSHEET --}}
        <div class="tab-pane fade" id="tab-sheet">
            <div class="card mb-3">
                <div class="card-header"><strong>Spreadsheet Klien</strong></div>
                <div class="card-body p-0">
                    <table class="table table-sm mb-0">
                        <thead class="thead-light">
                        <tr><th>Nama</th><th>Jenis</th><th>Versi</th><th>Diperbarui</th><th class="text-center">Aksi</th></tr>
                        </thead>
                        <tbody>
                        @forelse ($client->spreadsheets ?? [] as $sheet)
                            <tr>
                                <td>{{ $sheet->name }}</td>
                                <td><span class="badge badge-info">{{ $sheet->type?->label() }}</span></td>
                                <td>v{{ $sheet->version }}</td>
                                <td>{{ $sheet->updated_at?->diffForHumans() }}</td>
                                <td class="text-center">
                                    <a href="{{ route('spreadsheets.show', $sheet) }}" class="btn btn-sm btn-outline-primary">
                                        <i class="fas fa-table"></i> Buka
                                    </a>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="5" class="text-center text-muted py-4">Belum ada spreadsheet.</td></tr>
                        @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

            @can('spreadsheets.manage')
                <div class="card">
                    <div class="card-header"><strong>Buat Spreadsheet</strong></div>
                    <div class="card-body">
                        <form action="{{ route('spreadsheets.store') }}" method="POST" class="form-row align-items-end">
                            @csrf
                            <input type="hidden" name="client_id" value="{{ $client->id }}">
                            <div class="form-group col-md-4">
                                <label>Nama *</label>
                                <input type="text" name="name" class="form-control" required maxlength="150"
                                       value="RAB — {{ $client->fullName() }}" placeholder="cth. Nama tamu">
                            </div>
                            <div class="form-group col-md-3">
                                <label>Jenis</label>
                                <select name="type" class="form-control">
                                    @foreach (\App\Core\Enums\SpreadsheetType::cases() as $type)
                                        <option value="{{ $type->value }}" @selected($type->value === 'rab')>{{ $type->label() }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="form-group col-md-2">
                                <button type="submit" class="btn btn-primary btn-block"><i class="fas fa-plus mr-1"></i> Buat</button>
                            </div>
                        </form>
                    </div>
                </div>
            @endcan
        </div>
    </div>
@endsection
