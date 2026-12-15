@php($package = $package ?? null)
<div class="form-row">
    <div class="form-group col-md-6">
        <label for="name">Nama Paket *</label>
        <input type="text" id="name" name="name" class="form-control" required maxlength="120"
               value="{{ old('name', $package?->name) }}" placeholder="cth. Paket Pernikahan Lengkap">
    </div>
    <div class="form-group col-md-3">
        <label for="selling_price">Harga Jual (Rp)</label>
        <input type="number" id="selling_price" name="selling_price" class="form-control" min="0"
               value="{{ old('selling_price', $package?->selling_price) }}" placeholder="cth. 20000000">
        <small class="text-muted">Otomatis terhitung dari item bila memakai package builder.</small>
    </div>
    <div class="form-group col-md-3">
        <label for="is_active">Status</label>
        <select id="is_active" name="is_active" class="form-control">
            <option value="1" @selected(old('is_active', $package?->is_active ?? true))>Aktif</option>
            <option value="0" @selected(! old('is_active', $package?->is_active ?? true))>Nonaktif</option>
        </select>
    </div>
</div>

<div class="form-group">
    <label for="description">Deskripsi</label>
    <textarea id="description" name="description" rows="4" class="form-control" placeholder="Tulis keterangan singkat di sini …">{{ old('description', $package?->description) }}</textarea>
</div>
