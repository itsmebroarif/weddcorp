@extends('layouts.app')

@section('title', 'Detail Paket — '.($package->name ?? ''))

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-3">
        <div>
            <h1 class="h3 mb-1">{{ $package->name ?? '' }}</h1>
            <span class="badge badge-{{ ($package->is_active ?? false) ? 'success' : 'secondary' }}">
                {{ ($package->is_active ?? false) ? 'Aktif' : 'Nonaktif' }}
            </span>
            <small class="text-muted ml-2">/ {{ $package->slug ?? '' }}</small>
        </div>
        <div>
            @can('packages.manage')
                <a href="{{ route('packages.edit', $package) }}" class="btn btn-secondary">
                    <i class="fas fa-pen mr-1"></i> Ubah
                </a>
            @endcan
            <a href="{{ route('packages.index') }}" class="btn btn-outline-secondary">Kembali</a>
        </div>
    </div>

    <div class="row">
        <div class="col-lg-8">
            <div class="card mb-3">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <strong>Item Paket ({{ $package->items->count() ?? 0 }})</strong>
                    @can('packages.manage')
                        <button type="button" class="btn btn-sm btn-primary" data-inline-toggle="package-items-form-panel"
                                aria-expanded="{{ $errors->any() ? 'true' : 'false' }}" aria-controls="package-items-form-panel">
                            <i class="fas fa-plus mr-1"></i> Kelola Item
                        </button>
                    @endcan
                </div>
                <div class="card-body p-0">
                    <table class="table table-sm mb-0">
                        <thead class="thead-light">
                        <tr>
                            <th>#</th><th>Service Item</th><th>Kategori</th>
                            <th class="text-right">Qty</th><th class="text-right">HPP</th>
                            <th class="text-right">Harga Jual</th><th class="text-right">Subtotal</th>
                        </tr>
                        </thead>
                        <tbody>
                        @forelse ($package->items ?? [] as $item)
                            <tr>
                                <td>{{ $item->sort_order }}</td>
                                <td>{{ $item->serviceItem?->name ?? '—' }}</td>
                                <td><span class="badge badge-light">{{ $item->serviceItem?->category ?? '—' }}</span></td>
                                <td class="text-right">{{ rtrim(rtrim(number_format((float) $item->qty, 2, ',', '.'), '0'), ',') }}</td>
                                <td class="text-right text-muted">{{ \App\Core\Support\Rupiah::format($item->effectiveCostPrice()) }}</td>
                                <td class="text-right">
                                    {{ \App\Core\Support\Rupiah::format($item->effectiveSellingPrice()) }}
                                    @if ($item->custom_price !== null)
                                        <br><small class="text-warning">custom</small>
                                    @endif
                                </td>
                                <td class="text-right font-weight-bold">{{ \App\Core\Support\Rupiah::format($item->lineTotal()) }}</td>
                            </tr>
                        @empty
                            <tr><td colspan="7" class="text-center text-muted py-4">Belum ada item dalam paket ini.</td></tr>
                        @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <div class="col-lg-4">
            <div class="card mb-3">
                <div class="card-header"><strong>Ringkasan Biaya</strong></div>
                <div class="card-body">
                    <div class="d-flex justify-content-between mb-2">
                        <span class="text-muted">Total HPP</span>
                        <strong>{{ \App\Core\Support\Rupiah::format($package->cost_price ?? 0) }}</strong>
                    </div>
                    <div class="d-flex justify-content-between mb-2">
                        <span class="text-muted">Harga Jual</span>
                        <strong class="text-primary">{{ \App\Core\Support\Rupiah::format($package->selling_price ?? 0) }}</strong>
                    </div>
                    <hr>
                    <div class="d-flex justify-content-between mb-2">
                        <span class="text-muted">Margin</span>
                        <strong class="text-success">{{ \App\Core\Support\Rupiah::format($package->margin()) }}</strong>
                    </div>
                    <div class="d-flex justify-content-between">
                        <span class="text-muted">Margin %</span>
                        <strong class="text-success">{{ $package->marginPercent() }}%</strong>
                    </div>
                </div>
            </div>

            <div class="card">
                <div class="card-header"><strong>Deskripsi</strong></div>
                <div class="card-body text-muted">
                    {{ $package->description ?? '—' }}
                </div>
            </div>
        </div>
    </div>

    {{-- Form kelola item (inline, tanpa popup) --}}
    @can('packages.manage')
        <div class="card mb-3 {{ $errors->any() ? '' : 'd-none' }}" id="package-items-form-panel" data-inline-panel>
            <div class="card-header d-flex justify-content-between align-items-center">
                <strong><i class="fas fa-layer-group mr-1 text-primary"></i> Kelola Item — {{ $package->name }}</strong>
                <button type="button" class="btn btn-sm btn-outline-secondary" data-inline-close aria-label="Tutup form item">
                    <i class="fas fa-times"></i>
                </button>
            </div>
            <form action="{{ route('packages.items.save', $package) }}" method="POST" id="items-form">
                @csrf
                @method('PUT')
                <div class="card-body">
                            <p class="text-muted small">Pilih service item beserta qty-nya. Harga kosong = memakai harga jual master.</p>
                            <div id="item-rows">
                                @forelse ($package->items ?? [] as $item)
                                    <div class="form-row align-items-center mb-2 item-row">
                                        <div class="form-group col-md-6 mb-0">
                                            <select name="rows[0][service_item_id]" class="form-control item-service" data-placeholder="Pilih item…">
                                                <option value="">Pilih item…</option>
                                                @foreach ($serviceItems ?? [] as $serviceItem)
                                                    <option value="{{ $serviceItem->id }}"
                                                        data-cost="{{ $serviceItem->cost_price }}"
                                                        data-selling="{{ $serviceItem->selling_price }}"
                                                        @selected($serviceItem->id === $item->service_item_id)>
                                                        {{ $serviceItem->name }}
                                                    </option>
                                                @endforeach
                                            </select>
                                        </div>
                                        <div class="form-group col-md-2 mb-0">
                                            <input type="number" step="0.5" min="0" name="rows[0][qty]" class="form-control item-qty"
                                                   value="{{ rtrim(rtrim(number_format((float) $item->qty, 2, '.', ''), '0'), '.') }}">
                                        </div>
                                        <div class="form-group col-md-3 mb-0">
                                            <input type="number" min="0" name="rows[0][custom_price]" class="form-control"
                                                   placeholder="Harga custom" value="{{ $item->custom_price }}">
                                        </div>
                                        <div class="form-group col-md-1 mb-0 text-right">
                                            <button type="button" class="btn btn-sm btn-outline-danger remove-row"><i class="fas fa-times"></i></button>
                                        </div>
                                    </div>
                                @empty
                                    <div class="form-row align-items-center mb-2 item-row">
                                        <div class="form-group col-md-6 mb-0">
                                            <select name="rows[0][service_item_id]" class="form-control item-service">
                                                <option value="">Pilih item…</option>
                                                @foreach ($serviceItems ?? [] as $serviceItem)
                                                    <option value="{{ $serviceItem->id }}"
                                                        data-cost="{{ $serviceItem->cost_price }}"
                                                        data-selling="{{ $serviceItem->selling_price }}">
                                                        {{ $serviceItem->name }}
                                                    </option>
                                                @endforeach
                                            </select>
                                        </div>
                                        <div class="form-group col-md-2 mb-0">
                                            <input type="number" step="0.5" min="0" name="rows[0][qty]" class="form-control item-qty" value="1">
                                        </div>
                                        <div class="form-group col-md-3 mb-0">
                                            <input type="number" min="0" name="rows[0][custom_price]" class="form-control" placeholder="Harga custom">
                                        </div>
                                        <div class="form-group col-md-1 mb-0 text-right">
                                            <button type="button" class="btn btn-sm btn-outline-danger remove-row"><i class="fas fa-times"></i></button>
                                        </div>
                                    </div>
                                @endforelse
                            </div>
                            <button type="button" id="add-row" class="btn btn-sm btn-outline-primary">
                                <i class="fas fa-plus mr-1"></i> Tambah baris
                            </button>

                            <hr>
                            <div class="d-flex justify-content-between">
                                <span class="text-muted">Total HPP</span>
                                <strong id="total-cost">Rp 0</strong>
                            </div>
                            <div class="d-flex justify-content-between">
                                <span class="text-muted">Total Harga Jual</span>
                                <strong id="total-selling" class="text-primary">Rp 0</strong>
                            </div>
                        </div>
                <div class="card-footer d-flex justify-content-between align-items-center">
                    <button type="button" class="btn btn-secondary" data-inline-close>Batal</button>
                    <button type="submit" class="btn btn-primary"><i class="fas fa-save mr-1"></i> Simpan Item</button>
                </div>
            </form>
        </div>
    @endcan
@endsection

@push('scripts')
<script>
(function () {
    const rowsContainer = document.getElementById('item-rows');
    if (!rowsContainer) return;

    const money = n => 'Rp ' + Number(n || 0).toLocaleString('id-ID');

    function recalc() {
        let cost = 0, selling = 0;
        rowsContainer.querySelectorAll('.item-row').forEach(row => {
            const select = row.querySelector('.item-service');
            const option = select && select.options[select.selectedIndex];
            const qty = parseFloat((row.querySelector('.item-qty') || {}).value || 0);
            const custom = parseFloat((row.querySelector('input[name$="[custom_price]"]') || {}).value || 0);
            if (!option || !option.value) return;
            cost += parseFloat(option.dataset.cost || 0) * qty;
            selling += (custom > 0 ? custom : parseFloat(option.dataset.selling || 0)) * qty;
        });
        document.getElementById('total-cost').textContent = money(cost);
        document.getElementById('total-selling').textContent = money(selling);
    }

    function reindex() {
        rowsContainer.querySelectorAll('.item-row').forEach((row, i) => {
            row.querySelectorAll('[name]').forEach(input => {
                input.name = input.name.replace(/rows\[\d+\]/, 'rows[' + i + ']');
            });
        });
    }

    document.getElementById('add-row').addEventListener('click', () => {
        const first = rowsContainer.querySelector('.item-row');
        if (!first) return;
        const clone = first.cloneNode(true);
        clone.querySelectorAll('input').forEach(i => i.value = i.tagName === 'INPUT' && i.type === 'number' && i.classList.contains('item-qty') ? 1 : '');
        clone.querySelectorAll('select').forEach(s => s.selectedIndex = 0);
        rowsContainer.appendChild(clone);
        reindex();
        recalc();
    });

    rowsContainer.addEventListener('click', e => {
        if (e.target.closest('.remove-row')) {
            const rows = rowsContainer.querySelectorAll('.item-row');
            if (rows.length > 1) e.target.closest('.item-row').remove();
            reindex();
            recalc();
        }
    });

    rowsContainer.addEventListener('change', recalc);
    rowsContainer.addEventListener('input', recalc);
    recalc();
})();
</script>
@endpush
