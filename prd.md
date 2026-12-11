# WedFlow CRM — Product Requirements Document (PRD) & Development Playbook v3.0

> Dokumen induk produk: kebutuhan fungsional, arsitektur modular MVC, kamus data model, kontrak API/layanan, hingga panduan eksekusi tim. Menggantikan PRD v2.0 & playbook terdahulu.

| Item | Detail |
| :--- | :--- |
| Produk | WedFlow CRM — All-in-One Wedding Organizer OS |
| Versi | 3.0 — 10 Desember 2026 |
| Stack | Laravel 13 (PHP 8.3+), AdminLTE 3 (Bootstrap 4), PostgreSQL (Neon) / MySQL (TiDB) / SQLite (dev & test) |
| Deploy demo | Vercel (vercel-php), `SESSION_DRIVER=cookie`, `QUEUE_CONNECTION=sync` |
| Target | MVP demo end-to-end: Landing → CRM → Calendar → WhatsApp → Operasional |
| Status | Ready for Development |

---

## Daftar Isi

**A. Product Requirements**
1. [Ringkasan Produk](#a1-ringkasan-produk)
2. [Pengguna, Peran & Matriks Hak Akses](#a2-pengguna-peran--matriks-hak-akses)
3. [Kebutuhan Fungsional per Modul](#a3-kebutuhan-fungsional-per-modul)
4. [Kebutuhan Non-Fungsional](#a4-kebutuhan-non-fungsional)

**B. Arsitektur & Konvensi Teknis**
5. [Arsitektur Modular MVC](#b1-arsitektur-modular-mvc)
6. [Kontrak Layanan Lintas Modul](#b2-kontrak-layanan-lintas-modul)
7. [Katalog Route](#b3-katalog-route)
8. [Kontrak API Webhook](#b4-kontrak-api-webhook)
9. [Konvensi Kode & Keamanan](#b5-konvensi-kode--keamanan)

**C. Data Model**
10. [ERD](#c1-erd)
11. [Kamus Tabel (26 tabel domain)](#c2-kamus-tabel-26-tabel-domain)
12. [Aturan Relasi, Index & Migrasi](#c3-atan-relasi-index--migrasi)
13. [Merge Tags Surat](#c4-merge-tags-surat)

**D. Delivery Playbook**
14. [Keputusan Teknis](#d1-keputusan-teknis)
15. [Peran Tim & Roadmap Sprint](#d2-peran-tim--roadmap-sprint)
16. [Breakdown Task per Modul](#d3-breakdown-task-per-modul)
17. [Environment & Checklist Vercel](#d4-environment--checklist-vercel)
18. [Skenario Demo & QA](#d5-skenario-demo--qa)
19. [Risiko & Mitigasi](#d6-risiko--mitigasi)
20. [Definition of Done & Release Checklist](#d7-definition-of-done--release-checklist)

---

# A. Product Requirements

## A1. Ringkasan Produk

### Visi
WedFlow CRM menjadi sistem operasi tunggal (*All-in-One Wedding Organizer OS*) bagi tim Wedding Organizer kecil–menengah: dari prospek masuk lewat landing page, pipeline CRM, penawaran paket, anggaran (RAB), pembayaran, surat menyurat, rundown hari-H, hingga portal klien — semuanya dalam satu aplikasi.

### Masalah yang Diselesaikan
- Lead dari landing page/WhatsApp tersebar dan sering telit direspons.
- Anggaran (RAB) hidup di file Excel terpisah dari data klien & pembayaran.
- Surat (SPK, Invoice) dibuat manual, penomoran rawan salah/berulang.
- Klien tidak punya kanal resmi untuk melihat status & tagihan.

### Sasaran MVP (OKR)
| # | Objective | Key Result |
| :-: | :--- | :--- |
| O1 | Satu sumber data lead | 100% lead landing page masuk otomatis ke CRM ≤ 5 detik setelah submit |
| O2 | Pipeline terkontrol | Setiap klien punya status pipeline & riwayat perubahan yang dapat diaudit |
| O3 | Anggaran akurat | Margin per klien dihitung otomatis dari snapshot paket (HPP vs harga jual) |
| O4 | Keuangan tertib | Termin, invoice bernomor unik, dan rekap kas selalu konsisten dengan data pembayaran |
| O5 | Klien puas | Portal klien menampilkan ringkasan, tagihan, dan rundown tanpa membocorkan data internal |

### Ruang Lingkup MVP
In: Landing webhook → CRM, pipeline, paket & snapshot item, vendor & penugasan, payment/termin, rundown, surat + PDF, spreadsheet RAB/kas, settings & webhook tester, portal klien, RBAC 3 role.
Out (post-MVP): multi-tenant, e-signature, marketplace vendor publik, mobile app native, akuntansi penuh (jurnal/COA), pembayaran online terintegrasi.

## A2. Pengguna, Peran & Matriks Hak Akses

### Personas
| Persona | Peran sistem | Kebutuhan utama |
| :--- | :--- | :--- |
| Owner WO | `admin` | Visi bisnis, margin, settings & API key, kontrol penuh |
| Koordinator acara | `coordinator` | Pipeline klien, vendor, rundown, surat operasional |
| Staf keuangan | `finance` | Pembayaran, termin, invoice, rekap kas, RAB |

### Matriks Hak Akses
| Fitur | admin | coordinator | finance | Gate |
| :--- | :-: | :-: | :-: | :--- |
| Settings & API Key | ✅ | ❌ | ❌ | `settings.manage` |
| Klien (CRUD) | ✅ | ✅ | 👁 baca | `clients.manage` / `clients.view` |
| Paket & Service Item | ✅ | 👁 baca | 👁 baca | `packages.manage` / `packages.view` |
| Vendor & Penugasan | ✅ | ✅ | 👁 baca | `vendors.manage` / `vendors.view` |
| Payment & Invoice | ✅ | 👁 baca | ✅ | `payments.manage` / `payments.view` |
| Spreadsheet RAB / Kas | ✅ | 👁 baca | ✅ | `spreadsheets.manage` / `spreadsheets.view` |
| Surat Menyurat | ✅ | ✅ | ✅ | `documents.manage` (semua role) |
| Rundown | ✅ | ✅ | 👁 baca | `rundowns.manage` / `rundowns.view` |
| Webhook Tester | ✅ | ❌ | ❌ | middleware `role:admin` |

Implementasi: **PHP backed enum** `App\Core\Enums\UserRole` + Gate di `AppServiceProvider` + middleware `role` + policy-level check di controller. Portal klien memakai **UUID v4** tanpa autentikasi.

## A3. Kebutuhan Fungsional per Modul

> Setiap modul dikerjakan sebagai unit MVC mandiri (lihat B1). ID task dipakai di branch/PR/board: `M0-01` … `M7-07`.

### M0 — Fondasi (Auth, Layout, RBAC, Database)
- **M0-01** Inisialisasi struktur modular (`app/Core`, `app/Modules/*`) + autoload PSR-4.
- **M0-02** AdminLTE 3 lokal di `public/template/` (tanpa CDN).
- **M0-03** Layout Blade (`layouts/app`, sidebar per role, navbar dengan lonceng notifikasi).
- **M0-04** Migrasi seluruh tabel (kamus C2) + factory + seeder; `migrate:fresh --seed` hijau di MySQL, PostgreSQL, SQLite.
- **M0-05** Auth login email+password (bcrypt), logout, throttle, tombol "Isi Kredensial Demo".
- **M0-06** RBAC: Gate per matriks A2 + middleware `role`.
- **M0-07** Seeder demo: 3 user, 4 paket, ±15 service item, 5 klien, 3 vendor, termin & pembayaran, rundown, notifikasi.
- **M0-08** CI: Pint + Pest; template PR.

### M1 — Omnichannel Lead Capture
- **M1-01** `POST /api/v1/leads/incoming` + `IncomingLeadRequest` (422 per field).
- **M1-02** Middleware `EnsureWebhookApiKey` — bandingkan `X-CRM-API-KEY` dengan `settings.webhook_api_key` via `hash_equals` (401).
- **M1-03** Rate limit `lead-webhook` 30 req/menit/IP (429).
- **M1-04** `LeadAutomationService::handle()` — orkestrasi: simpan klien (`inquiry` + `uuid`) → `notification_logs` → GCal → WA; tiap langkah terisolasi (gagal satu tidak membatalkan lain).
- **M1-05** Lonceng notifikasi: daftar & tandai-baca (`notification_logs` channel `crm_internal`).
- **M1-06** `GoogleCalendarLinkBuilder` (fallback link "Add to Google Calendar").
- **M1-07** Sinkron GCal via Service Account (**menunggu approval dependency `google/apiclient`**) — kontrak `CalendarGateway` sudah disiapkan; fallback link bila tidak aktif.
- **M1-08** `WhatsappSender` (kontrak) + implementasi HTTP gateway, timeout ≤ 5 dtk, normalisasi nomor `62…`.
- **M1-09** Template pesan WA dapat diubah di Settings (`message_templates`).
- **M1-10** Riwayat pesan + tombol **Kirim Ulang** untuk `failed`.
- **M1-11** Response 201 sesuai kontrak B4 (`client_uuid`, `portal_url`, `calendar_url`).
- **M1-12** Idempotensi via `webhook_events.dedupe_key` (kombinasi `phone` + `wedding_date`, 10 menit) → `duplicate`.
- **M1-13** Feature test: sukses, 401, 422, 429, duplikat, GCal/WA gagal (di-fake).

### M2 — Package Management
- **M2-01** CRUD Service Item (kategori, satuan `pax/paket/hari/unit/jam`, HPP, harga jual, vendor default).
- **M2-02** CRUD Paket (base price, aktif/nonaktif).
- **M2-03** Package builder: pilih item + qty + `custom_price` (`PUT /packages/{id}/items`).
- **M2-04** Kalkulasi otomatis Total HPP, Harga Jual, Margin (Rp & %) — disimpan di `packages.cost_price` & `packages.selling_price`.
- **M2-05** Terapkan paket ke klien → salin ke `client_package_items` (**snapshot**, `source=package`); ubah master tidak mengubah klien lama.
- **M2-06** Add-on / pengurangan per klien (`source=add_on|discount`) → `clients.total_budget` & `total_cost` ikut terbarui.
- **M2-07** Event `ClientPackageChanged` → listener memicu penyegaran RAB (hook M3).

### M3 — Spreadsheet & RAB Manager
- **M3-01** `SpreadsheetController` CRUD + `PUT /spreadsheets/{id}/data` (JSON `grid_data` + versi).
- **M3-02** Integrasi Jspreadsheet CE di `spreadsheets/show.blade.php` (aset dari `public/template/`).
- **M3-03** Auto-save debounce ±1,5 dtk + indikator "Tersimpan" (optimistic lock lewat `version`).
- **M3-04** Formula dasar (`SUM`, `IF`, aritmetika, referensi sel) — engine via **formula.js/HyperFormula** (menunggu approval lisensi; MVP batasi rumus dasar).
- **M3-05** Template **RAB & Margin** terisi dari `client_package_items` (item, qty, HPP, harga jual, margin, laba bersih).
- **M3-06** Template **Rekap Kas** global dari `payments` + `expenses`.
- **M3-07** Template **Daftar Tamu & Seating** dari `client_guests`.
- **M3-08** Export `.xlsx` (SheetJS). **M3-09** Import `.xlsx`. **M3-10** Kunci konflik edit (peringatan versi).

### M4 — Surat Menyurat & Document Center
- **M4-01** CRUD Template Dokumen + editor HTML (sanitasi sebelum simpan).
- **M4-02** `DocumentParserService`: substitusi `{{tag}}` (C4), escape input pengguna.
- **M4-03** Helper `Terbilang` (angka → kata Indonesia).
- **M4-04** Penomoran `NNN/PREFIX/BULAN-ROMAWI/TAHUN` via `DocumentNumberGenerator` + tabel `document_sequences` (unik per `prefix`+`period`, aman race).
- **M4-05** Generate dokumen → `generated_documents` (draft, bisa diedit). **M4-06** Finalisasi (`final`, terkunci).
- **M4-07** Export PDF — kontrak `PdfRenderer`; implementasi default **printable HTML** (dompdf menyusul bila dependency disetujui).
- **M4-08** Seeder template: Quotation, SPK, Invoice/Kuitansi, Surat Tugas Vendor. **M4-09** Surat izin keramaian (P2).
- **M4-10** Tab "Surat" di workspace klien.

### M5 — Klien, Vendor, Payment, Rundown & Portal
- **M5-01** CRUD Klien + filter status/sumber/tanggal + pencarian (index gabungan).
- **M5-02** Workspace 360° klien (tab: Overview, Paket, RAB Sheet, Surat, Vendor, Payment, Rundown, Tamu, Meeting).
- **M5-03** Pipeline `inquiry → meeting → deal → preparation → completed|cancelled` via `ClientStatus::transitions()` + `client_status_histories` (transisi tidak valid → 422).
- **M5-04** CRUD Vendor + kategori. **M5-05** Penugasan vendor (`client_vendors`: harga sepakat, status, bayar).
- **M5-06** Payment tracker: termin (`payment_terms`) + pembayaran (`payments`); sisa tagihan real-time, `paid_amount` per termin direkalkulasi.
- **M5-07** Nomor invoice unik otomatis (`payments.invoice_number`).
- **M5-08** Event `PaymentRecorded` → listener (Rekap Kas, notifikasi).
- **M5-09** Pengingat jatuh tempo WA (H-3 & hari-H) via endpoint cron/scheduler; cegah kirim ganda (`notification_logs.event` + dedupe).
- **M5-10** Rundown hari-H (`rundowns`, urut `start_time`, index `(client_id, start_time)`).
- **M5-11** **Public Client Portal** `/client-portal/{uuid}` tanpa login — ringkasan, tagihan, rundown; **tanpa** HPP/margin; UUID salah → 404.
- **M5-12** Pengingat H-7 acara (P2). **M5-13** Dashboard KPI (lead baru, deal, omzet, piutang, kalender, lonceng).

### M6 — Pengaturan, Integrasi & Keamanan
- **M6-01** Settings identitas WO (nama, logo base64, alamat, kop surat, rekening) — grup `company`.
- **M6-02** Settings WA gateway (URL, token **terenkripsi**, nomor admin, template).
- **M6-03** Settings Google Calendar (Calendar ID + JSON Service Account terenkripsi) + "Tes Koneksi".
- **M6-04** Manajemen API key webhook (generate/rotate, tampil sekali) — `settings.api-key.rotate`.
- **M6-05** **Webhook Tester** `/webhook-tester` — simulasi landing page, hasil tiap langkah tampil.
- **M6-06** Audit log aksi sensitif via trait `Auditable` (`audit_logs`).

### M7 — Deployment & Demo Mode
- **M7-01** `api/index.php` + `vercel.json` (route `/template/*` ke `public/template/*`).
- **M7-02** Arahkan cache/view/config/log ke `/tmp`.
- **M7-03** Koneksi Neon/TiDB + SSL + migrasi di pipeline.
- **M7-04** Env: `SESSION_DRIVER=cookie`, `QUEUE_CONNECTION=sync`, `APP_KEY`.
- **M7-05** Uji renderer PDF di Vercel. **M7-06** Preview per PR. **M7-07** Skrip reset data demo.

## A4. Kebutuhan Non-Fungsional
| ID | Kategori | Kebutuhan |
| :-: | :--- | :--- |
| N1 | Performa | Pencarian/filter klien < 1 dtk pada 10.000 baris (index + eager loading, tanpa N+1) |
| N2 | Portabilitas | Skema kompatibel MySQL, PostgreSQL, SQLite; uang selalu `decimal(15,2)` |
| N3 | Keamanan | Secret (API key, token WA, JSON SA) terenkripsi; portal tanpa data internal; throttle login & webhook; HTML editor disanitasi |
| N4 | Reliabilitas | Gagalnya GCal/WA tidak menggagalkan webhook (201 tetap terkirim, status dicatat) |
| N5 | Auditabilitas | Perubahan status klien & aksi sensitif tercatat (`client_status_histories`, `audit_logs`) |
| N6 | Aksesibilitas data | Semua tabel punya PK, FK ber-index, dan index untuk kolom filter/laporan yang sering dipakai |
| N7 | Serverless | Semua path tulis ke `/tmp`; session cookie ≤ 4 KB; timeout integrasi ≤ 5 dtk |
| N8 | Uji | Test otomatis unit & feature untuk logika inti; CI hijau di tiap PR |

---

# B. Arsitektur & Konvensi Teknis

## B1. Arsitektur Modular MVC

### Prinsip
1. **Modul = unit fungsional mandiri** (Model, View, Controller, Service, Request, Route sendiri). Menambah modul baru = menambah folder + mendaftarkan di `config/modules.php`, **tanpa** menyentuh modul lain.
2. **Model tidak pernah menampilkan data** (view/Blade hanya membaca hasil controller). **Controller tidak pernah berisi logika bisnis** — hanya menerima request, memanggil service, memilih response.
3. **Reusable core** (`app/Core`) berisi bangunan bersama: enum domain, trait, utilitas murni, kontrak integrasi, base controller, middleware global. Core **tidak boleh** meng-import class dari `app/Modules/*`.
4. **Lintas modul hanya lewat kontrak** (B2): service/enum/model publik. Dilarang `App\Modules\A\...` memanggil controller/ request modul lain.

### Struktur Folder
```text
app/
├── Core/                                # reusable, bebas modul
│   ├── Enums/                           # UserRole, ClientStatus, PaymentStatus, ...
│   ├── Exceptions/                      # InvalidStatusTransition, DomainException
│   ├── Http/
│   │   ├── Controllers/Controller.php   # base controller semua modul
│   │   └── Middleware/EnsureRole.php     # middleware 'role'
│   ├── Support/                         # Rupiah, Terbilang, PhoneNormalizer, RomanMonth
│   ├── Contracts/                       # WhatsappSender, CalendarGateway, PdfRenderer
│   └── Integrations/                    # implementasi kontrak (HTTP gateway, link builder)
├── Modules/
│   ├── Auth/        {Models,Http/Controllers,Http/Requests,Routes}
│   ├── Dashboard/   {Http/Controllers,Routes}
│   ├── Leads/       {Models,Services,Http/Controllers/Api,Http/Controllers,Http/Middleware,Http/Requests,Routes}
│   ├── Clients/     {Models,Services,Http/Controllers,Http/Requests,Routes}
│   ├── Packages/    {Models,Services,Http/Controllers,Http/Requests,Routes}
│   ├── Vendors/     {Models,Http/Controllers,Http/Requests,Routes}
│   ├── Payments/    {Models,Services,Events,Listeners,Http/Controllers,Http/Requests,Routes}
│   ├── Documents/   {Models,Services,Http/Controllers,Http/Requests,Routes}
│   ├── Spreadsheets/{Models,Services,Http/Controllers,Http/Requests,Routes}
│   ├── Notifications/{Models,Services,Http/Controllers,Routes}
│   └── Settings/    {Models,Services,Http/Controllers,Http/Requests,Routes}
├── Providers/                           # AppServiceProvider + ModuleServiceProvider
config/modules.php                       # registry modul (enabled + path + nav)
bootstrap/providers.php                  # mendaftarkan ModuleServiceProvider
bootstrap/app.php                        # alias middleware 'role'
database/
├── migrations/                          # urutan timestamp ketat (C3)
├── factories/                           # 1 model = 1 factory
└── seeders/                             # DatabaseSeeder → DemoDataSeeder
resources/views/
├── layouts/app.blade.php                # shell AdminLTE (sidebar, navbar lonceng)
├── partials/{sidebar,navbar}.blade.php
├── auth/, dashboard/, clients/, documents/, spreadsheets/, settings/, ...
```

### Anatomi Modul (kontrak internal)
```text
app/Modules/Clients/
├── Models/Client.php                    # Eloquent: relasi, cast enum, scope, helper
├── Services/ClientService.php           # logika bisnis (create, update, transisi, rekap)
├── Http/Controllers/ClientController.php# tipis: validate → service → view/json
├── Http/Requests/StoreClientRequest.php # validasi & authorization (FormRequest)
└── Routes/web.php                       # Route::resource + route khusus, pakai nama route standar
```

### Pendaftaran Modul
- `config/modules.php` → `'enabled' => [Auth::class, ...]` (nama & path).
- `App\Providers\ModuleServiceProvider` (terdaftar di `bootstrap/providers.php`):
  - me-load `Routes/web.php` tiap modul dalam grup `web`,
  - me-load `Routes/api.php` dalam grup `api` + prefix `api`,
  - me-load provider modul bila ada (`Providers\{Modul}ServiceProvider`).
- Gate RBAC & rate limiter `lead-webhook` didefinisikan di `AppServiceProvider`.

### Alur Request MVC
```text
HTTP → Routes/web.php (modul) → FormRequest (validasi + auth)
     → Controller (tipis) → Service (logika bisnis, transaksi)
     → Model (relasi/query) → View Blade (layout + partials) / JSON
     → [bila aksi sensitif] trait Auditable → audit_logs
```

### Dependensi Antar Modul
```text
Core ──(dipakai semua modul)──► tidak pernah mengimport modul
Auth, Dashboard ──► Clients, Notifications
Leads ──► Clients, Notifications, Settings, Core\Integrations
Packages ──► Clients (snapshot), Vendors
Payments ──► Clients, Packages(total), Notifications, Documents(invoice)
Documents ──► Clients, Packages, Payments (merge tags)
Spreadsheets ──► Clients, Packages, Payments
Settings ──► Core (dipakai Leads untuk key/token)
```

## B2. Kontrak Layanan Lintas Modul

Signature yang **wajib dipatuhi** (dipakai controller, seeder, test, dan agent paralel):

```php
// App\Core\Enums
enum UserRole: string        { case Admin='admin'; case Coordinator='coordinator'; case Finance='finance'; }
enum ClientStatus: string    { case Inquiry='inquiry'; case Meeting='meeting'; case Deal='deal';
                               case Preparation='preparation'; case Completed='completed'; case Cancelled='cancelled';
    /** @return array<string> daftar status yang boleh dituju */
    public function allowedTransitions(): array;
    public function canTransitionTo(self $next): bool; }
enum LeadSource: string      { case LandingPage='landing_page'; case Whatsapp='whatsapp';
                               case Instagram='instagram'; case Referral='referral'; }
enum PaymentStatus: string   { case Paid='paid'; case Pending='pending'; case Void='void'; }
enum PaymentMethod: string   { case Transfer='transfer'; case Cash='cash'; case Qris='qris';
                               case Edc='edc'; case Other='other'; }
enum PaymentTermStatus: string { case Unpaid='unpaid'; case Partial='partial'; case Paid='paid'; }
enum VendorAssignmentStatus: string { case Pending='pending'; case Confirmed='confirmed';
                               case Paid='paid'; case Cancelled='cancelled'; }
enum MeetingType: string     { case Initial='initial'; case FollowUp='follow_up'; case Survey='survey';
                               case Closing='closing'; case Coordination='coordination'; }
enum RundownStatus: string   { case Pending='pending'; case Done='done'; case Cancelled='cancelled'; }
enum ClientPackageItemType: string { case Package='package'; case AddOn='add_on'; case Discount='discount'; }
enum DocumentType: string    { case Quotation='quotation'; case Spk='spk'; case Invoice='invoice';
                               case Kuitansi='kuitansi'; case VendorAssignment='vendor_assignment';
                               case Permit='permit'; case Custom='custom'; }
enum DocumentStatus: string  { case Draft='draft'; case Final='final'; case Void='void'; }
enum SpreadsheetType: string { case Rab='rab'; case Cashflow='cashflow'; case GuestList='guest_list';
                               case Seating='seating'; case Custom='custom'; }
enum NotificationChannel: string { case CrmInternal='crm_internal'; case Whatsapp='whatsapp';
                               case GoogleCalendar='google_calendar'; case Email='email'; }
enum NotificationStatus: string { case Pending='pending'; case Sent='sent'; case Failed='failed';
                               case Read='read'; case Skipped='skipped'; }
enum WebhookEventStatus: string { case Received='received'; case Processed='processed';
                               case Duplicate='duplicate'; case Failed='failed'; }
enum MessageChannel: string  { case Whatsapp='whatsapp'; case Email='email'; case Sms='sms'; }
enum SettingType: string     { case String='string'; case Number='number'; case Boolean='boolean';
                               case Json='json'; case Encrypted='encrypted'; case ImageBase64='image_base64'; }

// App\Core\Support
final class Rupiah     { public static function format(int|float|string $amount): string; }   // "Rp 25.000.000"
final class Terbilang  { public static function convert(int|float|string $amount): string; }  // "satu juta ... rupiah"
final class PhoneNormalizer { public static function normalize(string $phone): ?string; }     // → "628…", null bila invalid
final class RomanMonth { public static function from(int $month): string; }                   // 12 → "XII"

// App\Core\Contracts
interface WhatsappSender  { public function send(string $phone, string $message): WhatsappSendResult; }
interface CalendarGateway { public function createEvent(CalendarEvent $event): ?string; /* external id|null */
                            public function link(CalendarEvent $event): string; }
interface PdfRenderer     { public function render(string $html, array $options = []): string; }

// Modul Clients — Services\ClientService
public function create(array $data): Client;
public function update(Client $client, array $data): Client;
public function transitionTo(Client $client, ClientStatus $to, ?User $actor = null, ?string $notes = null): Client;
public function recalculateTotals(Client $client): Client;   // total_budget & total_cost dari client_package_items

// Modul Packages — Services\PackageService
public function saveItems(Package $package, array $rows): Package;      // builder: replace + hitung ulang
public function recalculate(Package $package): Package;                 // cost_price & selling_price
public function applyToClient(Package $package, Client $client, User $actor): Client;  // snapshot
public function addClientItem(Client $client, array $data): ClientPackageItem;         // add_on/discount
public function removeClientItem(Client $client, ClientPackageItem $item): void;

// Modul Payments — Services\PaymentService
public function record(array $data, User $actor): Payment;   // + sinkron payment_terms.paid_amount & event PaymentRecorded
public function void(Payment $payment, User $actor): Payment;
public function recalculateTerm(PaymentTerm $term): PaymentTerm;

// Modul Settings — Services\SettingService
public function get(string $key, mixed $default = null): mixed;
public function set(string $key, mixed $value, SettingType $type = SettingType::String): void;
public function group(string $group): array;                 // ['key' => ['value'=>..,'type'=>..]]
public function secret(string $key): ?string;                // decrypt (type encrypted)
public function webhookApiKey(): string;
public function rotateApiKey(): string;                      // simpan terenkripsi, return plaintext sekali

// Modul Notifications — Services\NotificationService
public function log(array $attrs): NotificationLog;          // channel, event, client_id, status, payload…
public function markRead(NotificationLog $log): NotificationLog;
public function markAllRead(): int;

// Modul Leads — Services\LeadAutomationService
/** @return array{client: Client, portal_url: string, calendar_url: string,
 *                automation: array<string,string>} */
public function handle(array $payload): array;

// Modul Documents — Services
DocumentNumberGenerator::next(string $prefix, ?CarbonInterface $date = null): string; // "015/SPK-WO/XII/2026"
DocumentParserService::parse(string $html, array $context): string;                    // {{tag}} → nilai (escape)
DocumentParserService::unknownTags(string $html): array;                               // untuk peringatan editor

// Modul Spreadsheets — Services\SpreadsheetService
public function saveGrid(Spreadsheet $sheet, array $grid, int $expectedVersion, User $actor): Spreadsheet;
// melempar VersionConflictException bila versi tidak cocok (M3-10)
```

**Pemanggilan cross-module** hanya boleh lewat kontrak di atas + model publik (`App\Modules\Clients\Models\Client`, `App\Modules\Notifications\Models\NotificationLog`, `App\Modules\Settings\Models\Setting`).

## B3. Katalog Route

Semua route admin memakai middleware `web` + `auth` + Gate (kecuali ditandai). `→` = controller@method.

### Auth & Dashboard
| Method | URI | Name | Aksi |
| :--- | :--- | :--- | :--- |
| GET | `/login` | `login` | Auth\LoginController@show (guest) |
| POST | `/login` | `login.store` | Auth\LoginController@store (guest, throttle login) |
| POST | `/logout` | `logout` | Auth\LoginController@destroy |
| GET | `/` | `dashboard.index` | Dashboard\DashboardController@index |

### Clients (Gate: `clients.view` / `clients.manage`)
| Method | URI | Name | Aksi |
| :--- | :--- | :--- | :--- |
| GET | `/clients` | `clients.index` | ClientController@index |
| GET | `/clients/create` | `clients.create` | ClientController@create |
| POST | `/clients` | `clients.store` | ClientController@store |
| GET | `/clients/{client}` | `clients.show` | ClientController@show (workspace) |
| PUT | `/clients/{client}` | `clients.update` | ClientController@update |
| DELETE | `/clients/{client}` | `clients.destroy` | ClientController@destroy |
| POST | `/clients/{client}/status` | `clients.status` | ClientController@transition |
| POST | `/clients/{client}/meetings` | `clients.meetings.store` | MeetingController@store |
| PUT | `/meetings/{meeting}` | `clients.meetings.update` | MeetingController@update |
| DELETE | `/meetings/{meeting}` | `clients.meetings.destroy` | MeetingController@destroy |
| POST | `/clients/{client}/rundowns` | `clients.rundowns.store` | RundownController@store |
| PUT | `/rundowns/{rundown}` | `clients.rundowns.update` | RundownController@update |
| DELETE | `/rundowns/{rundown}` | `clients.rundowns.destroy` | RundownController@destroy |
| POST | `/clients/{client}/guests` | `clients.guests.store` | GuestController@store |
| PUT | `/guests/{guest}` | `clients.guests.update` | GuestController@update |
| DELETE | `/guests/{guest}` | `clients.guests.destroy` | GuestController@destroy |
| POST | `/clients/{client}/vendors` | `clients.vendors.store` | ClientVendorController@store |
| PUT | `/client-vendors/{clientVendor}` | `clients.vendors.update` | ClientVendorController@update |
| DELETE | `/client-vendors/{clientVendor}` | `clients.vendors.destroy` | ClientVendorController@destroy |
| GET | `/client-portal/{uuid:uuid}` | `clients.portal` | ClientPortalController@show (**publik**, tanpa auth) |

### Packages & Service Items (Gate: `packages.view` / `packages.manage`)
| Method | URI | Name | Aksi |
| :--- | :--- | :--- | :--- |
| resource | `/service-items` | `service-items.*` | ServiceItemController (index/create/store/edit/update/destroy) |
| resource | `/packages` | `packages.*` | PackageController |
| PUT | `/packages/{package}/items` | `packages.items.save` | PackageController@saveItems |
| POST | `/clients/{client}/packages` | `packages.apply-to-client` | PackageController@applyToClient |
| PUT | `/clients/{client}/package-items/{packageItem}` | `packages.client-items.update` | ClientPackageItemController@update |
| DELETE | `/clients/{client}/package-items/{packageItem}` | `packages.client-items.destroy` | ClientPackageItemController@destroy |

### Vendors (Gate: `vendors.view` / `vendors.manage`)
| Method | URI | Name | Aksi |
| :--- | :--- | :--- | :--- |
| resource | `/vendors` | `vendors.*` | VendorController |
| resource | `/vendor-categories` | `vendor-categories.*` | VendorCategoryController |

### Payments & Expenses (Gate: `payments.view` / `payments.manage`)
| Method | URI | Name | Aksi |
| :--- | :--- | :--- | :--- |
| GET | `/payments` | `payments.index` | PaymentController@index |
| POST | `/payments` | `payments.store` | PaymentController@store |
| PUT | `/payments/{payment}` | `payments.update` | PaymentController@update |
| DELETE | `/payments/{payment}` | `payments.destroy` | PaymentController@destroy |
| POST | `/payments/{payment}/void` | `payments.void` | PaymentController@voidPayment |
| POST | `/clients/{client}/payment-terms` | `payment-terms.store` | PaymentTermController@store |
| PUT | `/payment-terms/{paymentTerm}` | `payment-terms.update` | PaymentTermController@update |
| DELETE | `/payment-terms/{paymentTerm}` | `payment-terms.destroy` | PaymentTermController@destroy |
| resource | `/expenses` | `expenses.*` | ExpenseController (index/create/store/edit/update/destroy) |

### Documents (Gate: `documents.manage` — semua role)
| Method | URI | Name | Aksi |
| :--- | :--- | :--- | :--- |
| resource | `/document-templates` | `document-templates.*` | DocumentTemplateController |
| GET | `/documents` | `documents.index` | GeneratedDocumentController@index |
| POST | `/documents` | `documents.store` | GeneratedDocumentController@store (generate) |
| GET | `/documents/{generatedDocument}` | `documents.show` | GeneratedDocumentController@show |
| PUT | `/documents/{generatedDocument}` | `documents.update` | GeneratedDocumentController@update (draft) |
| POST | `/documents/{generatedDocument}/finalize` | `documents.finalize` | GeneratedDocumentController@finalize |
| GET | `/documents/{generatedDocument}/print` | `documents.print` | GeneratedDocumentController@print (printable HTML) |

### Spreadsheets (Gate: `spreadsheets.view` / `spreadsheets.manage`)
| Method | URI | Name | Aksi |
| :--- | :--- | :--- | :--- |
| GET | `/spreadsheets` | `spreadsheets.index` | SpreadsheetController@index |
| GET | `/spreadsheets/create` | `spreadsheets.create` | SpreadsheetController@create |
| POST | `/spreadsheets` | `spreadsheets.store` | SpreadsheetController@store |
| GET | `/spreadsheets/{spreadsheet}` | `spreadsheets.show` | SpreadsheetController@show |
| PUT | `/spreadsheets/{spreadsheet}/data` | `spreadsheets.data` | SpreadsheetController@saveData (auto-save + versi) |
| DELETE | `/spreadsheets/{spreadsheet}` | `spreadsheets.destroy` | SpreadsheetController@destroy |

### Notifications (semua role login)
| Method | URI | Name | Aksi |
| :--- | :--- | :--- | :--- |
| GET | `/notifications` | `notifications.index` | NotificationController@index |
| POST | `/notifications/{notificationLog}/read` | `notifications.read` | NotificationController@markRead |
| POST | `/notifications/read-all` | `notifications.read-all` | NotificationController@markAllRead |

### Settings & Webhook Tester (`role:admin` / Gate `settings.manage`)
| Method | URI | Name | Aksi |
| :--- | :--- | :--- | :--- |
| GET | `/settings` | `settings.index` | SettingController@index |
| PUT | `/settings` | `settings.update` | SettingController@update |
| POST | `/settings/api-key/rotate` | `settings.api-key.rotate` | SettingController@rotateApiKey |
| POST | `/settings/test/whatsapp` | `settings.test.whatsapp` | SettingController@testWhatsapp |
| GET | `/webhook-tester` | `leads.tester.show` | Leads\WebhookTesterController@show |
| POST | `/webhook-tester` | `leads.tester.run` | Leads\WebhookTesterController@run |

### API
| Method | URI | Name | Middleware | Aksi |
| :--- | :--- | :--- | :--- | :--- |
| POST | `/api/v1/leads/incoming` | `api.leads.incoming` | `api`, `throttle:lead-webhook`, `webhook.apikey` | Leads\Api\LeadWebhookController@store |

## B4. Kontrak API Webhook

```http
POST /api/v1/leads/incoming
Content-Type: application/json
Accept: application/json
X-CRM-API-KEY: wf_live_xxxxxxxxxxxxxxxx
```

```json
{
  "groom_name": "Rizky Pratama",
  "bride_name": "Nadia Putri",
  "phone": "6281234567890",
  "email": "rizky.nadia@example.com",
  "wedding_date": "2027-05-15",
  "venue_name": "Gedung Sasana Kriya TMII",
  "guest_count": 500,
  "package_id": 2,
  "preferred_meeting_date": "2026-12-15 14:00:00",
  "lead_source": "landing_page",
  "notes": "Ingin konsultasi paket Gold All-In."
}
```

| Field | Aturan |
| :--- | :--- |
| `groom_name`, `bride_name` | wajib, string, maks 120 |
| `phone` | wajib, dinormalisasi `PhoneNormalizer` → `62…`, 10–15 digit |
| `email` | opsional, format email |
| `wedding_date` | wajib, tanggal ≥ hari ini |
| `guest_count` | opsional, integer 1–10000 |
| `package_id` | opsional, harus ada & `is_active` |
| `preferred_meeting_date` | opsional, datetime ≥ sekarang |
| `lead_source` | opsional: `landing_page` (default), `whatsapp`, `instagram`, `referral` |

**Respons 201 Created:**
```json
{
  "success": true,
  "data": {
    "client_uuid": "9f1c0a7e-...",
    "status": "inquiry",
    "portal_url": "https://domain.vercel.app/client-portal/9f1c0a7e-...",
    "calendar_url": "https://calendar.google.com/calendar/render?action=TEMPLATE&...",
    "automation": {
      "crm_notification": "created",
      "google_calendar": "link_generated",
      "whatsapp_client": "sent",
      "whatsapp_admin": "failed"
    }
  }
}
```

| Kode | Kondisi |
| :--- | :--- |
| `401` | API key hilang/salah (`hash_equals`) |
| `422` | Validasi gagal (errors per field) |
| `429` | Rate limit `lead-webhook` (30/menit/IP) |
| `500` | Kesalahan internal (tanpa stack trace) |

> **Prinsip:** kegagalan integrasi (WA/GCal) **tidak** mengubah response menjadi error — lead tetap tersimpan; status tiap langkah dibawa di `automation` dan dicatat di `notification_logs`. Duplikat (10 menit) → `200` dengan `automation.duplicate = true` dan `webhook_events.status = duplicate`.

## B5. Konvensi Kode & Keamanan

- **Branch:** `feature/M1-04-lead-automation`, `fix/M5-06-sisa-tagihan`. **Commit:** Conventional (`feat(M1-04): ...`).
- **PR:** judul `[M1-04] ...`, minimal 1 reviewer owner modul, diff > 400 baris dipecah.
- Logika bisnis di **Services**; validasi di **FormRequest**; response view/JSON dari **Controller tipis**.
- Nama tabel/kolom **bahasa Inggris**; label UI **bahasa Indonesia**; pesan validasi bahasa Indonesia.
- Uang `decimal(15,2)`; JSON disimpan `longText` + cast `array` di model; **tanpa** SQL khusus satu DB.
- Query tabel besar: **index** + `with()` eager loading (anti N+1); pencarian pakai scope.
- Format kode: **Laravel Pint** (`vendor/bin/pint --dirty`). Test: **Pest**.
- Keamanan: semua route admin di balik `auth` + Gate/`role`; secret terenkripsi (`Crypt`); portal UUID v4 tanpa data internal; sanitasi HTML editor; jangan log token/API key.

---

# C. Data Model

## C1. ERD

```mermaid
erDiagram
    users ||--o{ clients : "assigned_to"
    users ||--o{ audit_logs : "actor"
    users ||--o{ payments : "received_by"
    users ||--o{ generated_documents : "created_by"
    packages ||--o{ package_items : "composition"
    service_items ||--o{ package_items : "referenced"
    vendor_categories ||--o{ vendors : "classification"
    vendors ||--o{ service_items : "default_vendor"
    packages ||--o{ clients : "selected_package"
    clients ||--o{ client_status_histories : "pipeline"
    clients ||--o{ client_package_items : "snapshot"
    service_items ||--o{ client_package_items : "snapshot_source"
    clients ||--o{ client_vendors : "assignment"
    vendors ||--o{ client_vendors : "assigned"
    clients ||--o{ client_guests : "guest_list"
    clients ||--o{ meetings : "schedule"
    clients ||--o{ rundowns : "run_of_show"
    vendors ||--o{ rundowns : "responsible"
    clients ||--o{ payment_terms : "billing_plan"
    clients ||--o{ payments : "transactions"
    payment_terms ||--o{ payments : "settles"
    clients ||--o{ expenses : "cost_tracking"
    vendors ||--o{ expenses : "paid_to"
    clients ||--o{ generated_documents : "issued"
    document_templates ||--o{ generated_documents : "source"
    clients ||--o{ spreadsheets : "rab_cashflow"
    spreadsheets ||--o{ spreadsheet_revisions : "versioning"
    clients ||--o{ notification_logs : "history"
    clients ||--o{ webhook_events : "ingestion"
    settings ||--o{ audit_logs : "context"
```

## C2. Kamus Tabel (26 tabel domain)

> Konvensi tipe: PK `id` bigint AI · uang `decimal(15,2)` · qty `decimal(10,2)` · JSON `longText` + cast array · status/kategori `string` + **PHP backed enum** (portabel MySQL/PostgreSQL/SQLite) · setiap tabel punya `timestamps` · `softDeletes` ditandai ✓.

### 1. `users` (memperluas migrasi default `0001_01_01_000000`)
| Kolom | Tipe | Ketentuan |
| :--- | :--- | :--- |
| id | bigint PK AI | |
| name | string(120) | |
| email | string(160) | **unique** |
| phone | string(20) | nullable |
| password | string | bcrypt |
| role | string(20) | default `coordinator`, **index**, nilai: `admin\|coordinator\|finance` (enum `UserRole`) |
| avatar | string(255) | nullable (path/base64) |
| last_login_at | timestamp | nullable |
| remember_token, created_at, updated_at | | |

### 2. `settings`
| Kolom | Tipe | Ketentuan |
| :--- | :--- | :--- |
| id | bigint PK | |
| group | string(50) | default `general`, **index** (`general`, `company`, `whatsapp`, `google_calendar`, `webhook`) |
| key | string(100) | **unique** (mis. `webhook_api_key`, `company_name`, `wa_token`) |
| value | longText | nullable; JSON/`Crypt` sesuai `type` |
| type | string(20) | default `string` (`SettingType`) |
| description | string(255) | nullable |
| updated_by | bigint FK → users | nullable, nullOnDelete |
| timestamps | | |

### 3. `audit_logs`
| Kolom | Tipe | Ketentuan |
| :--- | :--- | :--- |
| id | bigint PK | |
| user_id | bigint FK → users | nullable, nullOnDelete, **index** |
| action | string(50) | **index** (mis. `settings.updated`, `document.finalized`) |
| auditable_type | string(100) | FQCN model |
| auditable_id | bigint | **index komposit (auditable_type, auditable_id)** |
| old_values / new_values | longText | nullable, JSON cast |
| ip_address | string(45) | nullable |
| user_agent | string(255) | nullable |
| created_at | timestamp | (tanpa updated_at) |
| **index lain** | | `(created_at)` |

### 4. `vendor_categories`
| Kolom | Tipe | Ketentuan |
| :--- | :--- | :--- |
| id | bigint PK | |
| name | string(100) | |
| slug | string(120) | **unique** |
| description | string(255) | nullable |
| sort_order | int | default 0 |
| timestamps | | |

### 5. `vendors` ✓softDeletes
| Kolom | Tipe | Ketentuan |
| :--- | :--- | :--- |
| id | bigint PK | |
| vendor_category_id | bigint FK → vendor_categories | nullable, nullOnDelete, **index** |
| name | string(120) | **index** |
| contact_person | string(120) | nullable |
| phone / email | string(20)/string(160) | nullable |
| address / city | string(255)/string(80) | nullable |
| bank_name / bank_account / bank_holder | string(80)/string(40)/string(120) | nullable |
| website | string(255) | nullable |
| rating | unsignedTinyInteger | default 0 (0–5) |
| notes | text | nullable |
| is_active | boolean | default true, **index** |
| timestamps, deleted_at | | |

### 6. `service_items` ✓softDeletes
| Kolom | Tipe | Ketentuan |
| :--- | :--- | :--- |
| id | bigint PK | |
| vendor_id | bigint FK → vendors | nullable, nullOnDelete, **index** |
| name | string(150) | **index** |
| sku | string(60) | nullable, **unique** |
| category | string(80) | **index** (Venue, Catering, Decoration, Dokumentasi, MC, Entertainment, Transportasi, Attire, Souvenir, Lainnya) |
| unit | string(20) | `pax\|paket\|hari\|unit\|jam` (enum `ServiceUnit` — nilai string) |
| cost_price | decimal(15,2) | default 0 (HPP) |
| selling_price | decimal(15,2) | default 0 |
| description | text | nullable |
| is_active | boolean | default true, **index** |
| timestamps, deleted_at | | |

### 7. `packages` ✓softDeletes
| Kolom | Tipe | Ketentuan |
| :--- | :--- | :--- |
| id | bigint PK | |
| name | string(120) | |
| slug | string(140) | **unique** |
| description | text | nullable |
| cost_price | decimal(15,2) | default 0 — agregat HPP |
| selling_price | decimal(15,2) | default 0 — base price |
| thumbnail | string(255) | nullable |
| is_active | boolean | default true, **index** |
| created_by | bigint FK → users | nullable, nullOnDelete |
| timestamps, deleted_at | | |

### 8. `package_items`
| Kolom | Tipe | Ketentuan |
| :--- | :--- | :--- |
| id | bigint PK | |
| package_id | bigint FK → packages | **cascadeOnDelete**, **index (package_id, sort_order)** |
| service_item_id | bigint FK → service_items | **cascadeOnDelete**, **index** |
| qty | decimal(10,2) | default 1 |
| custom_price | decimal(15,2) | nullable (bila NULL → pakai `service_items.selling_price`) |
| sort_order | int | default 0 |
| timestamps | | |

### 9. `clients` ✓softDeletes
| Kolom | Tipe | Ketentuan |
| :--- | :--- | :--- |
| id | bigint PK | |
| uuid | char(36) | **unique** (UUID v4, portal key) |
| groom_name / bride_name | string(120) | **index** masing-masing? — cukup index gabungan pencarian: **index (groom_name, bride_name)** tidak lazim; pakai index `created_at` + pencarian LIKE. |
| phone | string(20) | **index** (setelah normalisasi `62…`) |
| email | string(160) | nullable, **index** |
| wedding_date | date | **index** |
| venue_name | string(180) | nullable |
| guest_count | unsignedInteger | default 0 |
| package_id | bigint FK → packages | nullable, nullOnDelete, **index** |
| lead_source | string(30) | default `landing_page`, **index** (`LeadSource`) |
| status | string(30) | default `inquiry`, **index**, **index komposit (status, created_at)** (`ClientStatus`) |
| assigned_to | bigint FK → users | nullable, nullOnDelete, **index** |
| total_budget | decimal(15,2) | default 0 — harga jual kontrak |
| total_cost | decimal(15,2) | default 0 — HPP kontrak |
| preferred_meeting_date | datetime | nullable |
| google_calendar_event_id | string(120) | nullable |
| deal_at / completed_at | timestamp | nullable (metrik pipeline) |
| notes | text | nullable |
| timestamps, deleted_at | | **index (created_at)** untuk list |

### 10. `client_status_histories`
| Kolom | Tipe | Ketentuan |
| :--- | :--- | :--- |
| id | bigint PK | |
| client_id | bigint FK → clients | **cascadeOnDelete**, **index (client_id, created_at)** |
| from_status | string(30) | nullable (awal = NULL) |
| to_status | string(30) | |
| changed_by | bigint FK → users | nullable, nullOnDelete |
| notes | string(255) | nullable |
| created_at | timestamp | |

### 11. `client_package_items` (SNAPSHOT)
| Kolom | Tipe | Ketentuan |
| :--- | :--- | :--- |
| id | bigint PK | |
| client_id | bigint FK → clients | **cascadeOnDelete**, **index** |
| service_item_id | bigint FK → service_items | nullable, nullOnDelete, **index** |
| package_item_id | bigint FK → package_items | nullable, nullOnDelete |
| name | string(150) | snapshot nama |
| category / unit | string(80)/string(20) | nullable, snapshot |
| type | string(20) | default `package`, **index** (`ClientPackageItemType`) |
| qty | decimal(10,2) | default 1 |
| cost_price / selling_price | decimal(15,2) | default 0 (snapshot harga saat apply) |
| discount | decimal(15,2) | default 0 |
| total_price | decimal(15,2) | default 0 = (selling_price × qty) − discount |
| total_cost | decimal(15,2) | default 0 = cost_price × qty |
| sort_order | int | default 0 |
| timestamps | | |

### 12. `client_vendors`
| Kolom | Tipe | Ketentuan |
| :--- | :--- | :--- |
| id | bigint PK | |
| client_id | bigint FK → clients | **cascadeOnDelete**, **index (client_id, status)** |
| vendor_id | bigint FK → vendors | nullable, nullOnDelete, **index** |
| service_item_id | bigint FK → service_items | nullable, nullOnDelete |
| title | string(180) | nullable — pekerjaan/ruang lingkup |
| agreed_price | decimal(15,2) | default 0 |
| paid_amount | decimal(15,2) | default 0 (terbayar ke vendor) |
| status | string(20) | default `pending`, **index** (`VendorAssignmentStatus`) |
| due_date | date | nullable |
| assigned_by | bigint FK → users | nullable, nullOnDelete |
| notes | text | nullable |
| timestamps | | |

### 13. `client_guests`
| Kolom | Tipe | Ketentuan |
| :--- | :--- | :--- |
| id | bigint PK | |
| client_id | bigint FK → clients | **cascadeOnDelete**, **index (client_id, table_number)** |
| name | string(120) | |
| category | string(50) | default `Umum`, **index (client_id, category)** (VIP, Keluarga Pria, Keluarga Wanita, Teman, Rekanan…) |
| phone | string(20) | nullable |
| table_number | string(20) | nullable (seating) |
| group_name | string(80) | nullable (rombongan) |
| notes | string(255) | nullable |
| timestamps | | |

### 14. `meetings`
| Kolom | Tipe | Ketentuan |
| :--- | :--- | :--- |
| id | bigint PK | |
| client_id | bigint FK → clients | **cascadeOnDelete**, **index** |
| type | string(30) | default `initial` (`MeetingType`) |
| meeting_date | datetime | **index** |
| duration_minutes | unsignedInteger | default 60 |
| location | string(180) | nullable |
| agenda | string(255) | nullable |
| result | string(255) | nullable |
| notes | text | nullable |
| created_by | bigint FK → users | nullable, nullOnDelete |
| timestamps | | |

### 15. `rundowns`
| Kolom | Tipe | Ketentuan |
| :--- | :--- | :--- |
| id | bigint PK | |
| client_id | bigint FK → clients | **cascadeOnDelete**, **index komposit (client_id, start_time)** |
| vendor_id | bigint FK → vendors | nullable, nullOnDelete |
| title | string(150) | |
| description | text | nullable |
| start_time | datetime | **index** |
| end_time | datetime | nullable |
| location | string(180) | nullable |
| responsible_person | string(120) | nullable |
| sort_order | int | default 0 |
| status | string(20) | default `pending`, **index** (`RundownStatus`) |
| timestamps | | |

### 16. `payment_terms`
| Kolom | Tipe | Ketentuan |
| :--- | :--- | :--- |
| id | bigint PK | |
| client_id | bigint FK → clients | **cascadeOnDelete**, **index (client_id, sequence)** |
| label | string(80) | (Booking Fee, DP, Termin 2, Pelunasan) |
| sequence | unsignedTinyInteger | default 1 |
| due_date | date | nullable |
| amount | decimal(15,2) | default 0 — target termin |
| paid_amount | decimal(15,2) | default 0 — direkalkulasi dari `payments` |
| status | string(20) | default `unpaid`, **index** (`PaymentTermStatus`) |
| notes | string(255) | nullable |
| timestamps | | |

### 17. `payments` ✓softDeletes
| Kolom | Tipe | Ketentuan |
| :--- | :--- | :--- |
| id | bigint PK | |
| client_id | bigint FK → clients | **cascadeOnDelete**, **index (client_id, status)** |
| payment_term_id | bigint FK → payment_terms | nullable, nullOnDelete, **index** |
| invoice_number | string(60) | **unique** (`INV/…` otomatis) |
| amount | decimal(15,2) | > 0 |
| method | string(20) | default `transfer` (`PaymentMethod`) |
| bank_account | string(80) | nullable (rekening tujuan) |
| paid_at | datetime | **index** |
| received_by | bigint FK → users | nullable, nullOnDelete |
| status | string(20) | default `paid`, **index** (`PaymentStatus`) |
| notes | text | nullable |
| timestamps, deleted_at | | |

### 18. `expenses`
| Kolom | Tipe | Ketentuan |
| :--- | :--- | :--- |
| id | bigint PK | |
| client_id | bigint FK → clients | nullable, nullOnDelete, **index** (NULL = biaya global) |
| vendor_id | bigint FK → vendors | nullable, nullOnDelete, **index** |
| category | string(80) | **index** (Sewa, Catering, Transportasi, Gaji Tim, Marketing, Lainnya) |
| description | string(255) | |
| amount | decimal(15,2) | default 0 |
| incurred_at | date | **index** |
| recorded_by | bigint FK → users | nullable, nullOnDelete |
| timestamps | | |

### 19. `document_templates`
| Kolom | Tipe | Ketentuan |
| :--- | :--- | :--- |
| id | bigint PK | |
| name | string(120) | |
| slug | string(140) | **unique** |
| type | string(30) | **index** (`DocumentType`) |
| prefix | string(30) | nullable (untuk penomoran: `SPK-WO`, `INV-WO`, `QT-WO`) |
| body | longText | HTML + merge tags (C4) |
| description | string(255) | nullable |
| is_active | boolean | default true |
| created_by | bigint FK → users | nullable, nullOnDelete |
| timestamps | | |

### 20. `document_sequences`
| Kolom | Tipe | Ketentuan |
| :--- | :--- | :--- |
| id | bigint PK | |
| prefix | string(30) | **unique komposit (prefix, period)** |
| period | string(10) | `2026` atau `2026-12` |
| current_number | unsignedInteger | default 0 — dinaikkan dalam transaksi + lock |
| updated_at | timestamp | |

### 21. `generated_documents` ✓softDeletes
| Kolom | Tipe | Ketentuan |
| :--- | :--- | :--- |
| id | bigint PK | |
| document_template_id | bigint FK → document_templates | nullable, nullOnDelete, **index** |
| client_id | bigint FK → clients | nullable, nullOnDelete, **index** |
| created_by | bigint FK → users | nullable, nullOnDelete, **index** |
| document_number | string(60) | **unique** (`015/SPK-WO/XII/2026`) |
| type | string(30) | **index** (`DocumentType`) |
| title | string(180) | |
| content | longText | HTML hasil render |
| data | longText | nullable — JSON snapshot konteks render |
| status | string(20) | default `draft`, **index** (`DocumentStatus`) |
| finalized_at | timestamp | nullable |
| timestamps, deleted_at | | |

### 22. `spreadsheets`
| Kolom | Tipe | Ketentuan |
| :--- | :--- | :--- |
| id | bigint PK | |
| client_id | bigint FK → clients | nullable, nullOnDelete, **index (client_id, type)** |
| type | string(30) | default `custom`, **index** (`SpreadsheetType`) |
| name | string(150) | |
| grid_data | longText | JSON grid (cast array) |
| version | unsignedInteger | default 1 (optimistic lock) |
| created_by | bigint FK → users | nullable, nullOnDelete |
| timestamps | | |

### 23. `spreadsheet_revisions`
| Kolom | Tipe | Ketentuan |
| :--- | :--- | :--- |
| id | bigint PK | |
| spreadsheet_id | bigint FK → spreadsheets | **cascadeOnDelete**, **unique komposit (spreadsheet_id, version)** |
| version | unsignedInteger | |
| grid_data | longText | JSON |
| changed_by | bigint FK → users | nullable, nullOnDelete |
| change_summary | string(255) | nullable |
| created_at | timestamp | |

### 24. `message_templates`
| Kolom | Tipe | Ketentuan |
| :--- | :--- | :--- |
| id | bigint PK | |
| channel | string(20) | default `whatsapp`, **index** (`MessageChannel`) |
| key | string(80) | **unique komposit (channel, key)** — `lead_welcome_client`, `lead_notify_admin`, `payment_reminder_h3`, `event_reminder_h7` |
| name | string(120) | |
| body | text | mendukung `{{variabel}}` |
| description | string(255) | nullable |
| is_active | boolean | default true |
| timestamps | | |

### 25. `notification_logs`
| Kolom | Tipe | Ketentuan |
| :--- | :--- | :--- |
| id | bigint PK | |
| client_id | bigint FK → clients | nullable, nullOnDelete, **index** |
| channel | string(30) | **index komposit (channel, status)** (`NotificationChannel`) |
| event | string(60) | **index** (`lead.created`, `payment.recorded`, `payment.reminder`, `event.reminder`, `document.finalized`) |
| recipient | string(160) | nullable (nomor/email/pengguna) |
| subject | string(180) | nullable |
| body | longText | nullable |
| status | string(20) | default `pending`, **index** (`NotificationStatus`) |
| payload | longText | nullable JSON |
| error_message | text | nullable |
| external_id | string(120) | nullable (id pesan gateway / event GCal) |
| retry_count | unsignedTinyInteger | default 0 |
| sent_at / read_at | timestamp | nullable |
| timestamps | | **index (created_at)** |

### 26. `webhook_events`
| Kolom | Tipe | Ketentuan |
| :--- | :--- | :--- |
| id | bigint PK | |
| event_type | string(60) | default `lead.incoming` |
| dedupe_key | string(120) | **unique** — `sha1(phone|wedding_date)` dalam jendela 10 menit |
| payload | longText | JSON mentah |
| status | string(20) | default `received`, **index** (`WebhookEventStatus`) |
| client_id | bigint FK → clients | nullable, nullOnDelete, **index** |
| ip_address | string(45) | nullable |
| error_message | text | nullable |
| timestamps | | |

> Framework tables yang sudah ada: `cache`, `jobs`/`job_batches`, `sessions`, `password_reset_tokens` (bawaan Laravel).

## C3. Aturan Relasi, Index & Migrasi

### Aturan FK
- Baris **milik** satu parent → `cascadeOnDelete` (`package_items`, `client_*`, `meetings`, `rundowns`, `payment_terms`, `spreadsheet_revisions`, `client_status_histories`).
- **Referensi/tautan** → `nullOnDelete` (vendor di `service_items`, `package_id` di `clients`, `payment_term_id` di `payments`, user sebagai pelaku/penjawab).
- `payments.client_id` & `client_vendors.client_id` pakai cascade; penghapusan soft (`softDeletes`) sehingga data laporan tetap utuh sebelum force delete.

### Aturan Index (untuk indexing mudah)
1. Setiap FK di-index (baik yang dibuat `constrained()` maupun eksplisit).
2. Kolom filter/list selalu ber-index: `status`, `type`, `channel`, `category`, `lead_source`, `paid_at`, `wedding_date`, `meeting_date`, `start_time`, `incurred_at`.
3. Index komposit untuk query gabungan: `clients(status, created_at)`, `rundowns(client_id, start_time)`, `notification_logs(channel, status)`, `payment_terms(client_id, sequence)`, `client_vendors(client_id, status)`, `client_guests(client_id, table_number)`, `audit_logs(auditable_type, auditable_id)`.
4. Unique sebagai jaminan integritas: `users.email`, `settings.key`, `clients.uuid`, `payments.invoice_number`, `generated_documents.document_number`, `webhook_events.dedupe_key`, `document_sequences(prefix, period)`, `message_templates(channel, key)`, `spreadsheet_revisions(spreadsheet_id, version)`, slug master.
5. Uang selalu `decimal(15,2)`; jangan `float`.

### Urutan Migrasi (timestamp file — FK tidak mungkin error)
| # | File | Tabel | Catatan |
| :-: | :--- | :--- | :--- |
| 0 | `0001_01_01_000000` (diedit) | `users` (+ `password_reset_tokens`, `sessions`) | tambah `role`, `phone`, `avatar`, `last_login_at` |
| 1 | `2026_12_10_000001` | `settings` | |
| 2 | `…_000002` | `audit_logs` | |
| 3 | `…_000003` | `vendor_categories` | sebelum `vendors` |
| 4 | `…_000004` | `vendors` | sebelum `service_items` |
| 5 | `…_000005` | `service_items` | |
| 6 | `…_000006` | `packages` | |
| 7 | `…_000007` | `package_items` | |
| 8 | `…_000008` | `clients` | |
| 9 | `…_000009` | `client_status_histories` | |
| 10 | `…_000010` | `client_package_items` | |
| 11 | `…_000011` | `client_vendors` | |
| 12 | `…_000012` | `client_guests` | |
| 13 | `…_000013` | `meetings` | |
| 14 | `…_000014` | `rundowns` | |
| 15 | `…_000015` | `payment_terms` | |
| 16 | `…_000016` | `payments` | |
| 17 | `…_000017` | `expenses` | |
| 18 | `…_000018` | `document_templates` | |
| 19 | `…_000019` | `document_sequences` | |
| 20 | `…_000020` | `generated_documents` | |
| 21 | `…_000021` | `spreadsheets` | |
| 22 | `…_000022` | `spreadsheet_revisions` | |
| 23 | `…_000023` | `message_templates` | |
| 24 | `…_000024` | `notification_logs` | |
| 25 | `…_000025` | `webhook_events` | |

## C4. Merge Tags Surat

| Kelompok | Tag |
| :--- | :--- |
| Surat | `{{nomor_surat}}`, `{{tanggal_surat}}` |
| Klien | `{{nama_pria}}`, `{{nama_wanita}}`, `{{alamat_klien}}`, `{{no_hp_klien}}`, `{{email_klien}}` |
| Acara | `{{tanggal_nikah}}`, `{{lokasi_venue}}`, `{{jumlah_tamu}}` |
| Paket & biaya | `{{nama_paket}}`, `{{total_biaya}}`, `{{terbilang_biaya}}`, `{{daftar_item_paket}}`, `{{tabel_termin_pembayaran}}` |

Aturan `DocumentParserService`:
1. Rupiah `Rp 25.000.000`; tanggal locale `id` (`15 Mei 2027`).
2. `{{daftar_item_paket}}` & `{{tabel_termin_pembayaran}}` → tabel HTML siap cetak dari `client_package_items` / `payment_terms`.
3. Escape nilai input pengguna (anti XSS) kecuali dua tag tabel dari sumber tepercaya.
4. Tag tak dikenal dibiarkan + peringatan di editor (`unknownTags()`).
5. Unit test per tag.

---

# D. Delivery Playbook

## D1. Keputusan Teknis

| # | Temuan | Keputusan |
| :-- | :--- | :--- |
| D1 | Endpoint webhook dua versi di PRD lama | **`POST /api/v1/leads/incoming`** satu-satunya (B3/B4) |
| D2 | Bootstrap 4/5 campur | Kunci **Bootstrap 4** (AdminLTE 3) |
| D3 | Pilihan grid | **Jspreadsheet CE** untuk grid; **SheetJS** hanya import/export `.xlsx`; cek lisensi |
| D4 | Rumus `=SUM`, `=IF` | formula.js/HyperFormula menyusul (approval lisensi); MVP rumus dasar |
| D5 | Cookie session Vercel ≤ 4 KB | Simpan hanya `user_id` + role |
| D6 | `QUEUE_CONNECTION=sync` | Timeout ≤ 5 dtk/integrasi; kegagalan GCal/WA tidak menggagalkan 201 |
| D7 | Filesystem Vercel read-only | Cache/view/log → `/tmp`; logo disimpan base64 di `settings` |
| D8 | dompdf di serverless | Kontrak `PdfRenderer` + default printable HTML; dompdf bila dependency disetujui |
| D9 | Dependensi baru (`google/apiclient`, `dompdf`, `formula.js`) | **Menunggu approval** — kontrak/interface sudah disiapkan agar plug-and-play |
| D10 | Status di DB | `string` + PHP backed enum (portabel lintas DB; penambahan nilai = ubah enum saja) |

> Catat keputusan lanjutan di `docs/decisions.md` (tanggal, keputusan, alasan, pemutus).

## D2. Peran Tim & Roadmap Sprint

| Peran | Tanggung jawab | Modul |
| :--- | :--- | :--- |
| Tech Lead | Arsitektur, review PR, Vercel & CI, keputusan teknis | Fondasi (M0), Deployment (M7) |
| Backend A | Integrasi & otomasi | M1 (Lead Webhook, GCal, WA) |
| Backend B | Domain bisnis | M2 (Paket), M5 (Klien, Vendor, Payment, Rundown) |
| Fullstack C | Editor & grid | M3 (Spreadsheet), M4 (Surat) |
| Frontend / UI | Layout AdminLTE, Blade, UX | Layout, dashboard, portal, tab klien |
| QA | Skenario uji, regresi, demo script | Semua modul |

| Sprint | Fokus | Output demo |
| :--- | :--- | :--- |
| 0 | Kickoff, keputusan teknis, CI, deploy hello world | Login live di Vercel |
| 1 | M0 Fondasi + M1 Lead Webhook | POST → klien muncul, lonceng menyala, log WA/GCal tercatat |
| 2 | M2 Paket + M5 Klien & Pipeline | Kelola paket, snapshot klien, pipeline |
| 3 | M5 Vendor/Payment/Rundown + Portal | Termin, rundown, portal UUID |
| 4 | M4 Surat + PDF | SPK/Invoice bernomor otomatis |
| 5 | M3 Spreadsheet/RAB | RAB otomatis, export `.xlsx` |
| 6 | M6 Settings, Demo Simulator, hardening, UAT | Rilis demo |

> Waktu mepet → **potong dari belakang**: seating (P2), import `.xlsx` (P2), surat izin (P2).

## D3. Breakdown Task per Modul

> Rincian acceptance criteria per task (M0-01 … M7-07) ada di **A3 Kebutuhan Fungsional per Modul** — ID yang sama dipakai di branch, PR, dan board. Estimasi story point (SP): 1 = ±2 jam, 2 = ±½ hari, 3 = ±1 hari, 5 = ±2 hari, 8 = ±3–4 hari; > 8 → pecah. Prioritas: `P0` wajib demo, `P1` penting, `P2` nice-to-have.

**Urutan kerja (dependensi):**
```text
M0 Fondasi ──► M1 Lead Webhook ──► M6 Settings & Webhook Tester
     │
     ├──► M2 Paket ──► M5 Klien/Vendor/Payment/Rundown/Portal
     │                     │
     │                     ├──► M3 Spreadsheet/RAB
     │                     └──► M4 Surat Menyurat
     └─────────────────────────► M7 Deployment & Demo Mode
```
**Jalur kritis demo:** `M0 → M1 → M5 (klien) → M7`. M2/M3/M4 paralel setelah M0.

## D4. Environment & Checklist Vercel

```dotenv
APP_NAME="WedFlow CRM"
APP_ENV=production
APP_KEY=base64:...
APP_DEBUG=false
APP_URL=https://domain-crm.vercel.app

DB_CONNECTION=pgsql        # atau mysql
DB_HOST=...  DB_PORT=5432  DB_DATABASE=...  DB_USERNAME=...  DB_PASSWORD=...
DB_SSLMODE=require

SESSION_DRIVER=cookie
QUEUE_CONNECTION=sync
CACHE_STORE=array
LOG_CHANNEL=stderr

VIEW_COMPILED_PATH=/tmp/views
APP_CONFIG_CACHE=/tmp/config.php
APP_ROUTES_CACHE=/tmp/routes.php
APP_SERVICES_CACHE=/tmp/services.php
APP_PACKAGES_CACHE=/tmp/packages.php
```

Checklist sebelum deploy:
- [ ] `vercel.json` merutekan `/template/*` → `public/template/*`
- [ ] Semua path tulis diarahkan ke `/tmp`
- [ ] `APP_KEY` di dashboard Vercel (bukan di repo)
- [ ] Database cloud + SSL; migrasi & seeder dijalankan
- [ ] Login bertahan antar request; webhook merespons dari luar (curl)
- [ ] Renderer PDF teruji; tidak ada rahasia di repository

Uji cepat:
```bash
curl -X POST https://domain-crm.vercel.app/api/v1/leads/incoming \
  -H "Content-Type: application/json" -H "Accept: application/json" \
  -H "X-CRM-API-KEY: wf_live_xxx" \
  -d '{"groom_name":"Rizky","bride_name":"Nadia","phone":"6281234567890","wedding_date":"2027-05-15"}'
```

## D5. Skenario Demo & QA

### Demo script (±10 menit)
| # | Aksi | Hasil |
| :-: | :--- | :--- |
| 1 | Login "Isi Kredensial Demo" | Dashboard tampil |
| 2 | Buka **Simulasi Landing Page**, isi calon pengantin | Respons 201 + link portal & kalender |
| 3 | Lihat navbar | Lonceng merah menyala |
| 4 | Buka log notifikasi | Status GCal & WA tercatat |
| 5 | Klien → **Paket Gold** + add-on | Total kontrak & margin terhitung |
| 6 | Tab **RAB Sheet** | Anggaran vs HPP vs laba terisi; edit → auto-save |
| 7 | Tab **Surat** → buat SPK | Nomor otomatis, tag terisi, unduh PDF/print |
| 8 | Tab **Payment** → catat DP | Sisa tagihan berubah, Rekap Kas terbarui |
| 9 | Buka `/client-portal/{uuid}` jendela anonim | Ringkasan & rundown tanpa login |

### Matriks uji minimum
| Area | Uji |
| :--- | :--- |
| Webhook | API key salah, payload invalid, duplikat, GCal/WA down, rate limit |
| Pipeline | Transisi valid & tidak valid (422) |
| Paket | Ubah master tidak mengubah snapshot klien |
| Kalkulasi | Margin, total kontrak, sisa tagihan (desimal) |
| Surat | Semua tag, penomoran berurutan paralel, final terkunci |
| Spreadsheet | Formula, auto-save, versi konflik, export |
| Akses | Role hanya melihat fitur yang diizinkan |
| Portal | UUID salah → 404; tidak ada data internal bocor |

## D6. Risiko & Mitigasi
| ID | Risiko | Dampak | Mitigasi |
| :-: | :--- | :-: | :--- |
| R1 | Webhook lambat (sync queue: GCal+WA) | Tinggi | Timeout ≤ 5 dtk, error tak membatalkan 201; queue DB pasca-demo |
| R2 | Gateway WA tidak stabil/berubah format | Sedang | Kontrak `WhatsappSender`; log lengkap; tombol Kirim Ulang |
| R3 | PDF di serverless | Tinggi | Default printable HTML; uji dompdf bila disetujui |
| R4 | Lisensi library grid/formula | Sedang | Jspreadsheet CE; verifikasi sebelum rilis komersial |
| R5 | Formula ≠ Excel | Sedang | Dokumentasikan rumus yang didukung |
| R6 | Perilaku MySQL vs PostgreSQL | Sedang | CI dua DB; hindari SQL khusus; enum = string+PHP enum |
| R7 | Data pribadi klien | Tinggi | RBAC, portal tanpa data internal, secret terenkripsi, retensi |
| R8 | Spam endpoint publik | Sedang | API key, rate limit, honeypot di form landing |
| R9 | Scope membengkak | Tinggi | Patuhi P0/P1/P2; potong dari belakang |
| R10 | Race nomor surat/invoice | Sedang | `document_sequences` + transaksi/lock |
| R11 | Optimistic lock spreadsheet bentrok | Sedang | `version` + `VersionConflictException` (peringatan, bukan timpa diam-diam) |

## D7. Definition of Done & Release Checklist

### Definition of Done (per task)
- [ ] Memenuhi seluruh acceptance criteria (A3)
- [ ] Ada test otomatis untuk logika utama (Pest unit/feature)
- [ ] Lolos Pint & CI
- [ ] Hak akses per role diuji
- [ ] Pesan error validasi bahasa Indonesia, jelas
- [ ] Tidak ada rahasia/token di kode/log
- [ ] PR di-review owner modul; dokumentasi modul diperbarui bila perilaku berubah

### Release Checklist (MVP Demo)
- [ ] Semua task **P0** selesai
- [ ] `php artisan migrate:fresh --seed` hijau di MySQL **&** PostgreSQL **&** SQLite
- [ ] Skenario D5 lolos end-to-end di Vercel
- [ ] Seeder demo & skrip reset siap
- [ ] API key demo dibuat & dicatat aman; kredensial demo ada di halaman login
- [ ] Known issues terdokumentasi; backup data demo tersimpan

---

*Dokumen ini hidup: perbarui estimasi, status task, dan keputusan teknis di setiap akhir sprint.*
