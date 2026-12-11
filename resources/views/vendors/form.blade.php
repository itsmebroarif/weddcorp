@php($vendor = $vendor ?? null)
<div class="form-row">
    <div class="form-group col-md-5">
        <label for="name">Nama Vendor *</label>
        <input type="text" id="name" name="name" class="form-control" required maxlength="120"
               value="{{ old('name', $vendor?->name) }}">
    </div>
    <div class="form-group col-md-4">
        <label for="vendor_category_id">Kategori</label>
        <select id="vendor_category_id" name="vendor_category_id" class="form-control">
            <option value="">— Tanpa kategori —</option>
            @foreach ($categories ?? [] as $category)
                <option value="{{ $category->id }}" @selected((string) old('vendor_category_id', $vendor?->vendor_category_id) === (string) $category->id)>
                    {{ $category->name }}
                </option>
            @endforeach
        </select>
    </div>
    <div class="form-group col-md-2">
        <label for="rating">Rating (0–5)</label>
        <input type="number" id="rating" name="rating" class="form-control" min="0" max="5"
               value="{{ old('rating', $vendor?->rating ?? 5) }}">
    </div>
    <div class="form-group col-md-1">
        <label for="is_active">Status</label>
        <select id="is_active" name="is_active" class="form-control">
            <option value="1" @selected(old('is_active', $vendor?->is_active ?? true))>Aktif</option>
            <option value="0" @selected(! old('is_active', $vendor?->is_active ?? true))>Nonaktif</option>
        </select>
    </div>
</div>

<div class="form-row">
    <div class="form-group col-md-3">
        <label for="contact_person">Kontak Person</label>
        <input type="text" id="contact_person" name="contact_person" class="form-control" maxlength="120"
               value="{{ old('contact_person', $vendor?->contact_person) }}">
    </div>
    <div class="form-group col-md-3">
        <label for="phone">Telepon</label>
        <input type="text" id="phone" name="phone" class="form-control" maxlength="20"
               value="{{ old('phone', $vendor?->phone) }}">
    </div>
    <div class="form-group col-md-3">
        <label for="email">Email</label>
        <input type="email" id="email" name="email" class="form-control" maxlength="160"
               value="{{ old('email', $vendor?->email) }}">
    </div>
    <div class="form-group col-md-3">
        <label for="website">Website</label>
        <input type="text" id="website" name="website" class="form-control" maxlength="255"
               value="{{ old('website', $vendor?->website) }}">
    </div>
</div>

<div class="form-row">
    <div class="form-group col-md-6">
        <label for="address">Alamat</label>
        <input type="text" id="address" name="address" class="form-control" maxlength="255"
               value="{{ old('address', $vendor?->address) }}">
    </div>
    <div class="form-group col-md-3">
        <label for="city">Kota</label>
        <input type="text" id="city" name="city" class="form-control" maxlength="80"
               value="{{ old('city', $vendor?->city) }}">
    </div>
</div>

<h6 class="text-muted border-bottom pb-1 mt-2">Data Rekening (untuk pembayaran vendor)</h6>
<div class="form-row">
    <div class="form-group col-md-4">
        <label for="bank_name">Nama Bank</label>
        <input type="text" id="bank_name" name="bank_name" class="form-control" maxlength="80"
               value="{{ old('bank_name', $vendor?->bank_name) }}">
    </div>
    <div class="form-group col-md-4">
        <label for="bank_account">No. Rekening</label>
        <input type="text" id="bank_account" name="bank_account" class="form-control" maxlength="40"
               value="{{ old('bank_account', $vendor?->bank_account) }}">
    </div>
    <div class="form-group col-md-4">
        <label for="bank_holder">Nama Pemilik</label>
        <input type="text" id="bank_holder" name="bank_holder" class="form-control" maxlength="120"
               value="{{ old('bank_holder', $vendor?->bank_holder) }}">
    </div>
</div>

<div class="form-group">
    <label for="notes">Catatan</label>
    <textarea id="notes" name="notes" rows="3" class="form-control">{{ old('notes', $vendor?->notes) }}</textarea>
</div>
