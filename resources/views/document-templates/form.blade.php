@php($template = $template ?? null)
<div class="form-row">
    <div class="form-group col-md-5">
        <label for="name">Nama Template *</label>
        <input type="text" id="name" name="name" class="form-control" required maxlength="120"
               value="{{ old('name', $template?->name) }}" placeholder="cth. Quotation / Penawaran">
    </div>
    <div class="form-group col-md-3">
        <label for="type">Tipe *</label>
        <select id="type" name="type" class="form-control" required>
            <option value="" @selected(old('type', $template?->type?->value) === null)>— Pilih jenis surat —</option>
            @foreach (\App\Core\Enums\DocumentType::cases() as $type)
                <option value="{{ $type->value }}" @selected(old('type', $template?->type?->value) === $type->value)>{{ $type->label() }}</option>
            @endforeach
        </select>
    </div>
    <div class="form-group col-md-2">
        <label for="prefix">Prefix Nomor</label>
        <input type="text" id="prefix" name="prefix" class="form-control" maxlength="30"
               placeholder="SPK-WO" value="{{ old('prefix', $template?->prefix) }}">
    </div>
    <div class="form-group col-md-2">
        <label for="is_active">Status</label>
        <select id="is_active" name="is_active" class="form-control">
            <option value="1" @selected(old('is_active', $template?->is_active ?? true))>Aktif</option>
            <option value="0" @selected(! old('is_active', $template?->is_active ?? true))>Nonaktif</option>
        </select>
    </div>
</div>

<div class="form-group">
    <label for="description">Deskripsi</label>
    <input type="text" id="description" name="description" class="form-control" maxlength="255"
           value="{{ old('description', $template?->description) }}" placeholder="Tulis keterangan singkat di sini …">
</div>

<div class="form-group">
    <label for="body">Isi Template (HTML + merge tag) *</label>
    <textarea id="body" name="body" rows="16" class="form-control font-monospace" required
              placeholder="<h2>JUDUL SURAT</h2><p>Nomor: &#123;&#123;nomor_surat&#125;&#125;</p>...">{{ old('body', $template?->body) }}</textarea>
    <small class="text-muted">
        Gunakan merge tag seperti <code>&#123;&#123;nama_pria&#125;&#125;</code>, <code>&#123;&#123;total_biaya&#125;&#125;</code>.
        Tag <code>&#123;&#123;daftar_item_paket&#125;&#125;</code> dan <code>&#123;&#123;tabel_termin_pembayaran&#125;&#125;</code> akan menjadi tabel HTML.
    </small>
</div>
