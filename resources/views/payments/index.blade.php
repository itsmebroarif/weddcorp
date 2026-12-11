@extends('layouts.app')

@section('title', 'Pembayaran')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-3">
        <div>
            <h1 class="h3 mb-1 text-gray-800">Pembayaran</h1>
            <small class="text-muted">Rekap kas masuk & pembayaran klien</small>
        </div>
        @can('payments.manage')
            <div>
                <a href="{{ route('expenses.index') }}" class="btn btn-outline-secondary">
                    <i class="fas fa-receipt mr-1"></i> Pengeluaran
                </a>
                <button class="btn btn-primary" data-toggle="modal" data-target="#recordPaymentModal">
                    <i class="fas fa-plus mr-1"></i> Catat Pembayaran
                </button>
            </div>
        @endcan
    </div>

    {{-- KPI --}}
    <div class="row mb-3">
        <div class="col-md-3 col-sm-6 mb-2">
            <div class="card kpi-card kpi-green">
                <div class="card-body py-2">
                    <div class="text-muted text-uppercase small">Total Masuk</div>
                    <div class="font-weight-bold">{{ \App\Core\Support\Rupiah::format($totalMasuk ?? 0) }}</div>
                </div>
            </div>
        </div>
        <div class="col-md-3 col-sm-6 mb-2">
            <div class="card kpi-card kpi-orange">
                <div class="card-body py-2">
                    <div class="text-muted text-uppercase small">Total Keluar</div>
                    <div class="font-weight-bold">{{ \App\Core\Support\Rupiah::format($totalKeluar ?? 0) }}</div>
                </div>
            </div>
        </div>
        <div class="col-md-3 col-sm-6 mb-2">
            <div class="card kpi-card">
                <div class="card-body py-2">
                    <div class="text-muted text-uppercase small">Saldo Bersih</div>
                    <div class="font-weight-bold">{{ \App\Core\Support\Rupiah::format(($totalMasuk ?? 0) - ($totalKeluar ?? 0)) }}</div>
                </div>
            </div>
        </div>
        <div class="col-md-3 col-sm-6 mb-2">
            <div class="card kpi-card kpi-red">
                <div class="card-body py-2">
                    <div class="text-muted text-uppercase small">Piutang Klien</div>
                    <div class="font-weight-bold">{{ \App\Core\Support\Rupiah::format($piutang ?? 0) }}</div>
                </div>
            </div>
        </div>
    </div>

    <form method="GET" action="{{ route('payments.index') }}" class="card card-body mb-3">
        <div class="form-row align-items-end">
            <div class="form-group col-md-4">
                <label for="q">Pencarian</label>
                <input type="text" id="q" name="q" value="{{ $filters['q'] ?? '' }}" class="form-control" placeholder="Nama klien / nomor invoice">
            </div>
            <div class="form-group col-md-2">
                <label for="status">Status</label>
                <select id="status" name="status" class="form-control">
                    <option value="">Semua</option>
                    @foreach (\App\Core\Enums\PaymentStatus::cases() as $status)
                        <option value="{{ $status->value }}" @selected(($filters['status'] ?? '') === $status->value)>{{ $status->label() }}</option>
                    @endforeach
                </select>
            </div>
            <div class="form-group col-md-2">
                <label for="date_from">Dari Tanggal</label>
                <input type="date" id="date_from" name="date_from" class="form-control" value="{{ $filters['date_from'] ?? '' }}">
            </div>
            <div class="form-group col-md-2">
                <label for="date_to">Sampai</label>
                <input type="date" id="date_to" name="date_to" class="form-control" value="{{ $filters['date_to'] ?? '' }}">
            </div>
            <div class="form-group col-md-1">
                <button type="submit" class="btn btn-secondary btn-block"><i class="fas fa-filter"></i></button>
            </div>
            <div class="form-group col-md-1">
                <a href="{{ route('payments.index') }}" class="btn btn-outline-secondary btn-block">Reset</a>
            </div>
        </div>
    </form>

    <div class="card">
        <div class="card-body p-0">
            <table class="table table-hover table-striped mb-0">
                <thead class="thead-light">
                <tr>
                    <th>Invoice</th>
                    <th>Klien</th>
                    <th>Termin</th>
                    <th>Tanggal</th>
                    <th>Metode</th>
                    <th class="text-right">Nominal</th>
                    <th>Status</th>
                    <th>Penerima</th>
                    <th class="text-center">Aksi</th>
                </tr>
                </thead>
                <tbody>
                @forelse ($payments ?? [] as $payment)
                    <tr>
                        <td><code>{{ $payment->invoice_number }}</code></td>
                        <td>
                            <a href="{{ route('clients.show', $payment->client) }}">{{ $payment->client?->fullName() ?? '—' }}</a>
                        </td>
                        <td>{{ $payment->paymentTerm?->label ?? '—' }}</td>
                        <td>{{ $payment->paid_at?->isoFormat('D MMM Y') ?? '—' }}</td>
                        <td>{{ $payment->method?->label() ?? '—' }}</td>
                        <td class="text-right font-weight-bold">{{ \App\Core\Support\Rupiah::format($payment->amount) }}</td>
                        <td>
                            <span class="badge badge-{{ $payment->status?->value === 'paid' ? 'success' : ($payment->status?->value === 'void' ? 'danger' : 'warning') }}">
                                {{ $payment->status?->label() }}
                            </span>
                        </td>
                        <td>{{ $payment->receivedBy?->name ?? '—' }}</td>
                        <td class="text-center text-nowrap">
                            @can('payments.manage')
                                @if ($payment->status?->value !== 'void')
                                    <form action="{{ route('payments.void', $payment) }}" method="POST" class="d-inline"
                                          onsubmit="return confirm('Batalkan pembayaran ini? Status menjadi Dibatalkan.')">
                                        @csrf
                                        <button class="btn btn-sm btn-outline-warning" title="Batalkan (void)"><i class="fas fa-ban"></i></button>
                                    </form>
                                @endif
                                <form action="{{ route('payments.destroy', $payment) }}" method="POST" class="d-inline"
                                      onsubmit="return confirm('Hapus pembayaran ini?')">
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
                    <tr><td colspan="9" class="text-center text-muted py-5">Belum ada pembayaran.</td></tr>
                @endforelse
                </tbody>
            </table>
        </div>
        @if (isset($payments) && $payments->hasPages())
            <div class="card-footer">{{ $payments->links() }}</div>
        @endif
    </div>

    {{-- Modal catat pembayaran --}}
    @can('payments.manage')
        <div class="modal fade" id="recordPaymentModal" tabindex="-1" role="dialog">
            <div class="modal-dialog" role="document">
                <form action="{{ route('payments.store') }}" method="POST" class="modal-content">
                    @csrf
                    <div class="modal-header">
                        <h5 class="modal-title">Catat Pembayaran</h5>
                        <button type="button" class="close" data-dismiss="modal"><span>&times;</span></button>
                    </div>
                    <div class="modal-body">
                        <div class="form-group">
                            <label for="client_id">Klien *</label>
                            <select id="client_id" name="client_id" class="form-control" required>
                                <option value="">Pilih klien…</option>
                                @foreach ($clients ?? [] as $client)
                                    <option value="{{ $client->id }}">{{ $client->fullName() }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="form-group">
                            <label for="payment_term_id">Termin</label>
                            <select id="payment_term_id" name="payment_term_id" class="form-control">
                                <option value="">— Tanpa termin —</option>
                            </select>
                        </div>
                        <div class="form-row">
                            <div class="form-group col-md-6">
                                <label for="amount">Nominal *</label>
                                <input type="number" id="amount" name="amount" class="form-control" min="1" required value="0">
                            </div>
                            <div class="form-group col-md-6">
                                <label for="method">Metode</label>
                                <select id="method" name="method" class="form-control">
                                    @foreach (\App\Core\Enums\PaymentMethod::cases() as $method)
                                        <option value="{{ $method->value }}">{{ $method->label() }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                        <div class="form-row">
                            <div class="form-group col-md-6">
                                <label for="paid_at">Tanggal *</label>
                                <input type="date" id="paid_at" name="paid_at" class="form-control" value="{{ now()->toDateString() }}">
                            </div>
                            <div class="form-group col-md-6">
                                <label for="bank_account">Rekening Tujuan</label>
                                <input type="text" id="bank_account" name="bank_account" class="form-control" maxlength="80">
                            </div>
                        </div>
                        <div class="form-group">
                            <label for="notes">Catatan</label>
                            <textarea id="notes" name="notes" rows="2" class="form-control"></textarea>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-dismiss="modal">Batal</button>
                        <button type="submit" class="btn btn-primary"><i class="fas fa-save mr-1"></i> Simpan</button>
                    </div>
                </form>
            </div>
        </div>
    @endcan
@endsection
