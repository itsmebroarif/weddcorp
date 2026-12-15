@php($vendor = $vendor ?? null)
<div class="form-row">
    <div class="form-group col-md-5">
        <label for="name">Nama Vendor *</label>
        <input type="text" id="name" name="name" class="form-control" required maxlength="120"
               value="{{ old('name', $vendor?->name) }}" placeholder="cth. Gedung Sasana Kriya">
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
            <option value="__new__" @selected(old('vendor_category_id') === '__new__' || old('new_category_name'))>➕ Yang Lainnya (kategori baru)…</option>
        </select>
        <small class="text-muted">Belum ada kategorinya? Pilih <strong>Yang Lainnya</strong>, lalu isi nama kategori baru di bawah ini.</small>
    </div>
    <div class="form-group col-md-2">
        <label for="rating">Rating (0–5)</label>
        <input type="number" id="rating" name="rating" class="form-control" min="0" max="5"
               value="{{ old('rating', $vendor?->rating ?? 5) }}" placeholder="cth. 5 (maksimal 5)">
    </div>
    <div class="form-group col-md-1">
        <label for="is_active">Status</label>
        <select id="is_active" name="is_active" class="form-control">
            <option value="1" @selected(old('is_active', $vendor?->is_active ?? true))>Aktif</option>
            <option value="0" @selected(! old('is_active', $vendor?->is_active ?? true))>Nonaktif</option>
        </select>
    </div>
</div>

{{-- Kategori baru: muncul hanya bila opsi "Yang Lainnya" dipilih --}}
<div class="form-row d-none" id="new-category-wrap">
    <div class="form-group col-md-6">
        <label for="new_category_name">Nama Kategori Baru *</label>
        <input type="text" id="new_category_name" name="new_category_name" class="form-control" maxlength="80"
               placeholder="cth. Transportasi, Hiburan Anak, Dekorasi …"
               value="{{ old('new_category_name') }}">
        <small class="text-muted">Kategori ini akan langsung tersimpan dan dapat dipilih lagi untuk vendor berikutnya.</small>
        @error('new_category_name')
            <div class="invalid-feedback d-block">{{ $message }}</div>
        @enderror
    </div>
</div>

<div class="form-row">
    <div class="form-group col-md-3">
        <label for="contact_person">Kontak Person</label>
        <input type="text" id="contact_person" name="contact_person" class="form-control" maxlength="120"
               value="{{ old('contact_person', $vendor?->contact_person) }}" placeholder="cth. Budi Santoso">
    </div>
    <div class="form-group col-md-3">
        <label for="phone">Telepon</label>
        <input type="text" id="phone" name="phone" class="form-control" maxlength="20"
               value="{{ old('phone', $vendor?->phone) }}" placeholder="cth. 0812-3456-7890">
    </div>
    <div class="form-group col-md-3">
        <label for="email">Email</label>
        <input type="email" id="email" name="email" class="form-control" maxlength="160"
               value="{{ old('email', $vendor?->email) }}" placeholder="cth. nama@email.com">
    </div>
    <div class="form-group col-md-3">
        <label for="website">Website</label>
        <input type="text" id="website" name="website" class="form-control" maxlength="255"
               value="{{ old('website', $vendor?->website) }}" placeholder="cth. https://www.contoh.com">
    </div>
</div>

<div class="form-row">
    <div class="form-group col-md-6">
        <label for="address">Alamat</label>
        <input type="text" id="address" name="address" class="form-control" maxlength="255"
               value="{{ old('address', $vendor?->address) }}" placeholder="cth. Jl. Merdeka Raya No. 12">
    </div>
    <div class="form-group col-md-3">
        <label for="city">Kota</label>
        <input type="text" id="city" name="city" class="form-control" maxlength="80"
               value="{{ old('city', $vendor?->city) }}" placeholder="cth. Jakarta">
    </div>
</div>

<h6 class="text-muted border-bottom pb-1 mt-2">Data Rekening (untuk pembayaran vendor)</h6>
<div class="form-row">
    <div class="form-group col-md-4">
        <label for="bank_name">Nama Bank</label>
        <input type="text" id="bank_name" name="bank_name" class="form-control" maxlength="80"
               value="{{ old('bank_name', $vendor?->bank_name) }}" placeholder="cth. BCA / Mandiri / BRI">
    </div>
    <div class="form-group col-md-4">
        <label for="bank_account">No. Rekening</label>
        <input type="text" id="bank_account" name="bank_account" class="form-control" maxlength="40"
               value="{{ old('bank_account', $vendor?->bank_account) }}" placeholder="cth. 1234567890">
    </div>
    <div class="form-group col-md-4">
        <label for="bank_holder">Nama Pemilik</label>
        <input type="text" id="bank_holder" name="bank_holder" class="form-control" maxlength="120"
               value="{{ old('bank_holder', $vendor?->bank_holder) }}" placeholder="cth. Nama pemilik rekening">
    </div>
</div>

<div class="form-group">
    <label for="notes">Catatan</label>
    <textarea id="notes" name="notes" rows="3" class="form-control" placeholder="cth. Vendor langganan, biasanya pesan dekorasi untuk 300–500 tamu …">{{ old('notes', $vendor?->notes) }}</textarea>
</div>

<script>
(function () {
    function syncNewCategory() {
        var select = document.getElementById('vendor_category_id');
        var wrap = document.getElementById('new-category-wrap');
        var input = document.getElementById('new_category_name');

        if (!select || !wrap || !input) return;

        var isNew = select.value === '__new__';
        wrap.classList.toggle('d-none', !isNew);
        input.required = isNew;

        if (isNew) {
            wrap.classList.remove('vendor-new-category-in');
            void wrap.offsetWidth; // restart animasi masuk
            wrap.classList.add('vendor-new-category-in');
        }
    }

    if (!window.__vendorNewCategoryBound) {
        window.__vendorNewCategoryBound = true;

        document.addEventListener('change', function (event) {
            if (event.target && event.target.id === 'vendor_category_id') {
                syncNewCategory();

                if (event.target.value === '__new__') {
                    var input = document.getElementById('new_category_name');
                    if (input) input.focus();
                }
            }
        });

        document.addEventListener('turbo:load', syncNewCategory);
        document.addEventListener('DOMContentLoaded', syncNewCategory);
    }

    syncNewCategory();
})();
</script>
