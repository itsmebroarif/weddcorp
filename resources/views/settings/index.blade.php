@extends('layouts.app')

@section('title', 'Pengaturan')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-3">
        <div>
            <h1 class="h3 mb-1 text-gray-800">Pengaturan</h1>
            <small class="text-muted">Identitas perusahaan, integrasi API, dan hak akses</small>
        </div>
        <div>
            @can('webhook_tester')
                <a href="{{ route('leads.tester.show') }}" class="btn btn-outline-secondary">
                    <i class="fas fa-flask mr-1"></i> Webhook Tester
                </a>
            @endcan
        </div>
    </div>

    @include('settings.partials.tabs', ['active' => 'company', 'onSettingsPage' => true])

    <form action="{{ route('settings.update') }}" method="POST" class="tab-content pt-3" id="settings-form">
        @csrf
        @method('PUT')

        {{-- COMPANY --}}
        <div class="tab-pane fade show active" id="group-company">
            <div class="card card-body">
                <div class="form-row">
                    <div class="form-group col-md-6">
                        <label for="company_name">Nama Perusahaan *</label>
                        <input type="text" id="company_name" name="company[company_name]" class="form-control"
                               value="{{ old('company.company_name', $settings['company']['company_name']['value'] ?? '') }}" placeholder="cth. PT / CV Nama Perusahaan Anda">
                    </div>
                    <div class="form-group col-md-3">
                        <label for="company_phone">Telepon</label>
                        <input type="text" id="company_phone" name="company[company_phone]" class="form-control"
                               value="{{ old('company.company_phone', $settings['company']['company_phone']['value'] ?? '') }}" placeholder="cth. 021-555-1234 atau 0812-3456-7890">
                    </div>
                    <div class="form-group col-md-3">
                        <label for="company_email">Email</label>
                        <input type="email" id="company_email" name="company[company_email]" class="form-control"
                               value="{{ old('company.company_email', $settings['company']['company_email']['value'] ?? '') }}" placeholder="cth. halo@perusahaan.com">
                    </div>
                </div>
                <div class="form-group">
                    <label for="company_address">Alamat</label>
                    <textarea id="company_address" name="company[company_address]" rows="2" class="form-control" placeholder="cth. Jl. Nama Jalan No. 12, Kota">{{ old('company.company_address', $settings['company']['company_address']['value'] ?? '') }}</textarea>
                </div>
                <h6 class="text-muted border-bottom pb-1">Rekening Perusahaan</h6>
                <div class="form-row">
                    <div class="form-group col-md-4">
                        <label for="company_bank_name">Nama Bank</label>
                        <input type="text" id="company_bank_name" name="company[company_bank_name]" class="form-control"
                               value="{{ old('company.company_bank_name', $settings['company']['company_bank_name']['value'] ?? '') }}" placeholder="cth. BCA">
                    </div>
                    <div class="form-group col-md-4">
                        <label for="company_bank_account">No. Rekening</label>
                        <input type="text" id="company_bank_account" name="company[company_bank_account]" class="form-control"
                               value="{{ old('company.company_bank_account', $settings['company']['company_bank_account']['value'] ?? '') }}" placeholder="cth. 1234567890">
                    </div>
                    <div class="form-group col-md-4">
                        <label for="company_bank_holder">Nama Pemilik</label>
                        <input type="text" id="company_bank_holder" name="company[company_bank_holder]" class="form-control"
                               value="{{ old('company.company_bank_holder', $settings['company']['company_bank_holder']['value'] ?? '') }}" placeholder="cth. Atas nama perusahaan">
                    </div>
                </div>
                <div class="form-group">
                    <label for="company_logo">Logo (Base64 / URL)</label>
                    <input type="text" id="company_logo" name="company[company_logo]" class="form-control"
                           placeholder="data:image/png;base64,…" value="{{ old('company.company_logo', $settings['company']['company_logo']['value'] ?? '') }}">
                    <small class="text-muted">Disimpan sebagai gambar base64 agar kompatibel serverless (prd.md D7).</small>
                </div>
            </div>
        </div>

        {{-- API CONNECT: WhatsApp Gateway + API & Webhook --}}
        <div class="tab-pane fade" id="group-api_connect">
            <div class="card card-body mb-3">
                <h6 class="text-muted border-bottom pb-1 mb-3"><i class="fab fa-whatsapp mr-1"></i> WhatsApp Gateway</h6>
                <div class="form-group">
                    <label>
                        <input type="checkbox" name="whatsapp[wa_enabled]" value="1"
                               @checked(old('whatsapp.wa_enabled', ($settings['whatsapp']['wa_enabled']['value'] ?? '0') === '1'))>
                        Aktifkan pengiriman WhatsApp
                    </label>
                </div>
                <div class="form-row">
                    <div class="form-group col-md-6">
                        <label for="wa_api_url">Endpoint Gateway</label>
                        <input type="text" id="wa_api_url" name="whatsapp[wa_api_url]" class="form-control"
                               placeholder="https://gateway.example.com/send"
                               value="{{ old('whatsapp.wa_api_url', $settings['whatsapp']['wa_api_url']['value'] ?? '') }}">
                    </div>
                    <div class="form-group col-md-6">
                        <label for="wa_api_token">Token Gateway</label>
                        <input type="password" id="wa_api_token" name="whatsapp[wa_api_token]" class="form-control"
                               placeholder="{{ ! empty($settings['whatsapp']['wa_api_token']['has_value']) ? '•••••••• (terisi — isi ulang untuk mengganti)' : 'Belum diisi' }}"
                               autocomplete="new-password">
                        <small class="text-muted">Disimpan terenkripsi. Kosongkan untuk mempertahankan yang lama.</small>
                    </div>
                </div>
                <div class="form-group">
                    <label for="wa_admin_number">Nomor Admin (notifikasi)</label>
                    <input type="text" id="wa_admin_number" name="whatsapp[wa_admin_number]" class="form-control"
                           placeholder="6281234567890"
                           value="{{ old('whatsapp.wa_admin_number', $settings['whatsapp']['wa_admin_number']['value'] ?? '') }}">
                </div>
                @can('settings.manage')
                    <button type="button" class="btn btn-outline-primary" id="btn-test-wa">
                        <i class="fas fa-paper-plane mr-1"></i> Tes Koneksi WhatsApp
                    </button>
                @endcan
            </div>

            <div class="card card-body">
                <h6 class="text-muted border-bottom pb-1 mb-3"><i class="fas fa-plug mr-1"></i> API &amp; Webhook</h6>
                <div class="form-group">
                    <label>API Key Webhook</label>
                    <div class="input-group">
                        <input type="text" class="form-control font-monospace" id="api-key-display" readonly
                               value="{{ $apiKeyHint ?? 'Belum dibuat' }}">
                        <div class="input-group-append">
                            <button class="btn btn-outline-secondary" type="button" id="btn-copy-key" title="Salin">
                                <i class="fas fa-copy"></i>
                            </button>
                        </div>
                    </div>
                    <small class="text-muted">Dikirim pada header <code>X-CRM-API-KEY</code> saat landing page mengirim lead.</small>
                </div>

                @can('settings.manage')
                    <button type="submit" form="rotate-api-key-form" class="btn btn-warning">
                        <i class="fas fa-sync-alt mr-1"></i> Rotasi API Key
                    </button>
                @endcan

                <hr>
                <h6 class="text-muted">Endpoint Webhook</h6>
                <pre class="bg-light border rounded p-3 mb-0 small">POST {{ url('/api/v1/leads/incoming') }}
Content-Type: application/json
Accept: application/json
X-CRM-API-KEY: &lt;api-key-anda&gt;

{
  "groom_name": "Rizky Pratama",
  "bride_name": "Nadia Putri",
  "phone": "6281234567890",
  "wedding_date": "2027-05-15",
  "guest_count": 500,
  "package_id": 2
}</pre>
                <small class="text-muted d-block mt-2">
                    Rate limit: 30 request/menit/IP. Duplikat (phone + wedding_date) dalam 10 menit diabaikan.
                </small>
            </div>
        </div>

        {{-- GOOGLE CALENDAR --}}
        <div class="tab-pane fade" id="group-google_calendar">
            <div class="card card-body">
                <div class="form-group">
                    <label for="gcal_calendar_id">Calendar ID</label>
                    <input type="text" id="gcal_calendar_id" name="google_calendar[gcal_calendar_id]" class="form-control"
                           placeholder="xxxxx@group.calendar.google.com"
                           value="{{ old('google_calendar.gcal_calendar_id', $settings['google_calendar']['gcal_calendar_id']['value'] ?? '') }}">
                </div>
                <div class="form-group">
                    <label for="gcal_service_account_json">JSON Service Account</label>
                    <textarea id="gcal_service_account_json" name="google_calendar[gcal_service_account_json]" rows="6" class="form-control font-monospace"
                              placeholder='{"type":"service_account", ...}'>{{ old('google_calendar.gcal_service_account_json', ! empty($settings['google_calendar']['gcal_service_account_json']['has_value']) ? '•••••••• (terenkripsi — isi ulang untuk mengganti)' : '') }}</textarea>
                    <small class="text-muted">
                        Disimpan terenkripsi. Bila dependency <code>google/apiclient</code> belum aktif,
                        sistem otomatis memakai link "Add to Google Calendar" (prd.md M1-07).
                    </small>
                </div>
            </div>
        </div>

        {{-- APPEARANCE --}}
        <div class="tab-pane fade" id="group-appearance">
            <div class="card card-body">
                <div class="form-group">
                    <label for="sidebar_skin">Skin Sidebar</label>
                    <select id="sidebar_skin" name="appearance[sidebar_skin]" class="form-control">
                        @foreach ($skins as $skin => $label)
                            <option value="{{ $skin }}"
                                @selected(old('appearance.sidebar_skin', $settings['appearance']['sidebar_skin']['value'] ?? \App\Modules\Settings\Support\Appearance::DEFAULT_SKIN) === $skin)>
                                {{ $label }}
                            </option>
                        @endforeach
                    </select>
                    <small class="text-muted">Warna latar menu samping kiri (mode gelap / terang).</small>
                </div>
                <div class="form-group">
                    <label for="accent_color">Warna Aksen</label>
                    <div class="d-flex flex-wrap align-items-center">
                        @foreach ($accents as $hex => $label)
                            <label class="mr-3 mb-2 d-flex align-items-center" style="cursor: pointer;">
                                <input type="radio" name="appearance[accent_color]" value="{{ $hex }}"
                                       @checked(old('appearance.accent_color', $settings['appearance']['accent_color']['value'] ?? \App\Modules\Settings\Support\Appearance::DEFAULT_ACCENT) === $hex)>
                                <span class="ml-1 d-inline-block rounded-circle border mr-1"
                                      style="width: 18px; height: 18px; background: {{ $hex }};"></span>
                                <small>{{ $label }}</small>
                            </label>
                        @endforeach
                    </div>
                    <small class="text-muted">Warna tombol utama, menu aktif, dan link (diterapkan langsung tanpa refresh).</small>
                </div>
            </div>
        </div>

        {{-- RESET DATA --}}
        @if (auth()->user()?->isSuperAdmin())
            <div class="tab-pane fade" id="group-reset">
                <div class="card card-body border-danger">
                    <h6 class="text-danger border-bottom border-danger pb-1 mb-3">
                        <i class="fas fa-exclamation-triangle mr-1"></i> Zona Berbahaya
                    </h6>
                    <p class="mb-2">
                        Gunakan ini sebelum presentasi atau saat ingin memulai dari data kosong.
                        Seluruh data transaksi demo akan dihapus permanen dan tidak dapat dikembalikan.
                    </p>
                    <div class="row small text-muted mb-3">
                        <div class="col-md-6">
                            <h6 class="text-dark">Akan dihapus</h6>
                            <ul class="mb-0 pl-3">
                                <li>Klien &amp; pipeline, paket, vendor, meeting, rundown, agenda, tamu</li>
                                <li>Pembayaran, termin, pengeluaran, dokumen, spreadsheet</li>
                                <li>Notifikasi, event webhook, log audit, dan nomor urut surat</li>
                            </ul>
                        </div>
                        <div class="col-md-6">
                            <h6 class="text-dark">Tetap tersimpan</h6>
                            <ul class="mb-0 pl-3">
                                <li>Akun pengguna &amp; hak akses (tbl_role)</li>
                                <li>Pengaturan perusahaan, API, dan tampilan</li>
                                <li>Template surat &amp; template pesan</li>
                            </ul>
                        </div>
                    </div>
                    <button type="submit" form="reset-data-form" class="btn btn-danger">
                        <i class="fas fa-trash-alt mr-1"></i> Reset Data Transaksi
                    </button>
                </div>
            </div>
        @endif

        <div class="mt-3">
            @can('settings.manage')
                <button type="submit" class="btn btn-primary"><i class="fas fa-save mr-1"></i> Simpan Pengaturan</button>
            @endcan
            <a href="{{ route('dashboard.index') }}" class="btn btn-outline-secondary">Kembali</a>
        </div>
    </form>

    {{-- Form terpisah agar tidak bersarang di form pengaturan --}}
    @can('settings.manage')
        <form action="{{ route('settings.api-key.rotate') }}" method="POST" id="rotate-api-key-form"
              data-confirm="Rotasi API key? Key lama tidak akan berlaku lagi.">
            @csrf
        </form>
    @endcan

    {{-- Form terpisah agar tidak bersarang di form pengaturan --}}
    @if (auth()->user()?->isSuperAdmin())
        <form action="{{ route('settings.reset-data') }}" method="POST" id="reset-data-form"
              data-confirm="Reset data? Seluruh data transaksi akan dihapus permanen. Akun, hak akses, pengaturan, dan template tetap tersimpan.">
            @csrf
        </form>
    @endif
@endsection

@push('scripts')
<script>
(function () {
    function activateFromHash() {
        const hash = window.location.hash;
        if (!hash) return;
        const link = document.querySelector('a[data-toggle="tab"][href="' + hash + '"]');
        if (link && window.jQuery) {
            window.jQuery(link).tab('show');
        }
    }

    activateFromHash();
    document.addEventListener('turbo:load', activateFromHash);

    const copyBtn = document.getElementById('btn-copy-key');
    if (copyBtn) {
        copyBtn.addEventListener('click', () => {
            const input = document.getElementById('api-key-display');
            navigator.clipboard.writeText(input.value).then(() => {
                copyBtn.innerHTML = '<i class="fas fa-check"></i>';
                setTimeout(() => copyBtn.innerHTML = '<i class="fas fa-copy"></i>', 1500);
            });
        });
    }

    const testWa = document.getElementById('btn-test-wa');
    if (testWa) {
        testWa.addEventListener('click', async () => {
            testWa.disabled = true;
            testWa.innerHTML = '<i class="fas fa-spinner fa-spin mr-1"></i> Menguji…';
            try {
                const response = await fetch(@json(route('settings.test.whatsapp')), {
                    method: 'POST',
                    headers: {
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                    },
                });
                const data = await response.json();
                alert(data.message || (response.ok ? 'Pesan terkirim.' : 'Gagal mengirim.'));
            } catch (e) {
                alert('Gagal menghubungi server.');
            } finally {
                testWa.disabled = false;
                testWa.innerHTML = '<i class="fas fa-paper-plane mr-1"></i> Tes Koneksi WhatsApp';
            }
        });
    }
})();
</script>
@endpush
