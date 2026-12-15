@php($item = $item ?? null)
<div class="form-row">
    <div class="form-group col-md-5">
        <label for="name">Nama Item *</label>
        <input type="text" id="name" name="name" class="form-control" required maxlength="150"
               value="{{ old('name', $item?->name) }}" placeholder="cth. Sewa Gedung 8 Jam">
    </div>
    <div class="form-group col-md-2">
        <label for="sku">SKU</label>
        <input type="text" id="sku" name="sku" class="form-control" maxlength="60"
               value="{{ old('sku', $item?->sku) }}" placeholder="cth. VEN-001">
    </div>
    <div class="form-group col-md-3">
        <label for="category">Kategori *</label>
        <select id="category" name="category" class="form-control" required>
            <option value="" @selected(old('category', $item?->category) === null)>— Pilih kategori —</option>
            @foreach (['Venue', 'Catering', 'Decoration', 'Dokumentasi', 'MC', 'Entertainment', 'Transportasi', 'Attire', 'Souvenir', 'Lainnya'] as $category)
                <option value="{{ $category }}" @selected(old('category', $item?->category) === $category)>{{ $category }}</option>
            @endforeach
        </select>
    </div>
    <div class="form-group col-md-2">
        <label for="unit">Satuan *</label>
        <select id="unit" name="unit" class="form-control" required>
            <option value="" @selected(old('unit', $item?->unit?->value) === null)>— Pilih satuan —</option>
            @foreach (\App\Core\Enums\ServiceUnit::cases() as $unit)
                <option value="{{ $unit->value }}" @selected(old('unit', $item?->unit?->value) === $unit->value)>{{ $unit->label() }}</option>
            @endforeach
        </select>
    </div>
    <div class="form-group col-md-2">
        <label for="is_active">Status</label>
        <select id="is_active" name="is_active" class="form-control">
            <option value="1" @selected(old('is_active', $item?->is_active ?? true))>Aktif</option>
            <option value="0" @selected(! old('is_active', $item?->is_active ?? true))>Nonaktif</option>
        </select>
    </div>
</div>

<div class="form-row">
    <div class="form-group col-md-3">
        <label for="cost_price">HPP (Rp) *</label>
        <input type="number" id="cost_price" name="cost_price" class="form-control" min="0" required
               value="{{ old('cost_price', $item?->cost_price ?? 0) }}" placeholder="cth. 15000000">
    </div>
    <div class="form-group col-md-3">
        <label for="selling_price">Harga Jual (Rp) *</label>
        <input type="number" id="selling_price" name="selling_price" class="form-control" min="0" required
               value="{{ old('selling_price', $item?->selling_price ?? 0) }}" placeholder="cth. 20000000">
    </div>
    <div class="form-group col-md-6">
        <label for="vendor_id">Vendor Default</label>
        <select id="vendor_id" name="vendor_id" class="form-control">
            <option value="">— Tanpa vendor —</option>
            @foreach ($vendors ?? [] as $vendor)
                <option value="{{ $vendor->id }}" @selected((string) old('vendor_id', $item?->vendor_id) === (string) $vendor->id)>
                    {{ $vendor->name }}
                </option>
            @endforeach
        </select>
    </div>
</div>

<div class="form-group">
    <label for="description">Deskripsi</label>
    <textarea id="description" name="description" rows="3" class="form-control" placeholder="Tulis keterangan singkat di sini …">{{ old('description', $item?->description) }}</textarea>
</div>
