@php($expense = $expense ?? null)
<div class="form-row">
    <div class="form-group col-md-3">
        <label for="incurred_at">Tanggal *</label>
        <input type="date" id="incurred_at" name="incurred_at" class="form-control" required
               value="{{ old('incurred_at', $expense?->incurred_at?->toDateString() ?? now()->toDateString()) }}" placeholder="cth. tanggal pengeluaran">
    </div>
    <div class="form-group col-md-3">
        <label for="category">Kategori *</label>
        <select id="category" name="category" class="form-control" required>
            <option value="" @selected(old('category', $expense?->category) === null)>— Pilih kategori pengeluaran —</option>
            @foreach (['Sewa', 'Catering', 'Transportasi', 'Gaji Tim', 'Marketing', 'Dekorasi', 'Lainnya'] as $category)
                <option value="{{ $category }}" @selected(old('category', $expense?->category) === $category)>{{ $category }}</option>
            @endforeach
        </select>
    </div>
    <div class="form-group col-md-3">
        <label for="amount">Nominal *</label>
        <input type="number" id="amount" name="amount" class="form-control" min="0" required
               value="{{ old('amount', $expense?->amount ?? 0) }}" placeholder="cth. 5000000">
    </div>
    <div class="form-group col-md-3">
        <label for="vendor_id">Vendor</label>
        <select id="vendor_id" name="vendor_id" class="form-control">
            <option value="">— Tanpa vendor —</option>
            @foreach ($vendors ?? [] as $vendor)
                <option value="{{ $vendor->id }}" @selected((string) old('vendor_id', $expense?->vendor_id) === (string) $vendor->id)>
                    {{ $vendor->name }}
                </option>
            @endforeach
        </select>
    </div>
</div>

<div class="form-row">
    <div class="form-group col-md-6">
        <label for="client_id">Klien Terkait</label>
        <select id="client_id" name="client_id" class="form-control">
            <option value="">— Biaya global —</option>
            @foreach ($clients ?? [] as $client)
                <option value="{{ $client->id }}" @selected((string) old('client_id', $expense?->client_id) === (string) $client->id)>
                    {{ $client->fullName() }}
                </option>
            @endforeach
        </select>
    </div>
</div>

<div class="form-group">
    <label for="description">Deskripsi *</label>
    <textarea id="description" name="description" rows="3" class="form-control" required maxlength="255" placeholder="Tulis keterangan singkat di sini …">{{ old('description', $expense?->description) }}</textarea>
</div>
