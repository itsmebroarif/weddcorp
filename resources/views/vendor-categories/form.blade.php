@php($category = $category ?? null)
<div class="form-row">
    <div class="form-group col-md-5">
        <label for="name">Nama Kategori *</label>
        <input type="text" id="name" name="name" class="form-control" required maxlength="100"
               value="{{ old('name', $category?->name) }}" placeholder="cth. Venue / Catering / Dokumentasi">
    </div>
    <div class="form-group col-md-2">
        <label for="sort_order">Urutan</label>
        <input type="number" id="sort_order" name="sort_order" class="form-control" min="0"
               value="{{ old('sort_order', $category?->sort_order ?? 0) }}" placeholder="cth. 1">
    </div>
</div>

<div class="form-group">
    <label for="description">Deskripsi</label>
    <textarea id="description" name="description" rows="3" class="form-control" placeholder="Tulis keterangan singkat di sini …">{{ old('description', $category?->description) }}</textarea>
</div>
