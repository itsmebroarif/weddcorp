<p align="center">
  <img src="docs/screenshots/dashboard.png" alt="WedFlow CRM — Dashboard" width="100%">
</p>

<h1 align="center">💍 WedFlow CRM</h1>

<p align="center">
  <b>All-in-One Wedding Organizer Operating System</b><br>
  CRM · Pipeline Lead · Manajemen Paket · RAB/Spreadsheet · Surat Menyurat · Pembayaran · Portal Klien
</p>

<p align="center">
  <img src="https://img.shields.io/badge/Laravel-13-FF2D20?style=flat-square&logo=laravel&logoColor=white" alt="Laravel">
  <img src="https://img.shields.io/badge/PHP-8.3%2B-777BB4?style=flat-square&logo=php&logoColor=white" alt="PHP">
  <img src="https://img.shields.io/badge/Bootstrap-4-7952B3?style=flat-square&logo=bootstrap&logoColor=white" alt="Bootstrap">
  <img src="https://img.shields.io/badge/AdminLTE-3.2.0-007BFF?style=flat-square" alt="AdminLTE">
  <img src="https://img.shields.io/badge/Pest-5-testing?style=flat-square&logo=pest&logoColor=white" alt="Pest">
  <img src="https://img.shields.io/badge/MySQL-8-4479A1?style=flat-square&logo=mysql&logoColor=white" alt="MySQL">
  <img src="https://img.shields.io/badge/license-MIT-green?style=flat-square" alt="License">
</p>

---

## 📑 Daftar Isi

1. [Tentang & Penggunaan Project](#-tentang--penggunaan-project)
2. [Snapshot](#-snapshot)
3. [Keunggulan](#-keunggulan)
4. [Flow Aplikasi](#-flow-aplikasi)
5. [Data Flow Diagram (DFD)](#-data-flow-diagram-dfd)
6. [Entity Relationship Diagram (ERD)](#-entity-relationship-diagram-erd)
7. [Arsitektur Source Code](#-arsitektur-source-code)
8. [Peta Project untuk Modifikasi](#-peta-project-untuk-modifikasi)
9. [Instalasi & Menjalankan](#-instalasi--menjalankan)
10. [Testing](#-testing)

---

## 🎯 Tentang & Penggunaan Project

**WedFlow CRM** adalah aplikasi web internal untuk bisnis **wedding organizer** yang menggantikan pencatatan manual (Excel + WhatsApp + binder fisik) menjadi satu sistem terpadu.

### Dipakai untuk apa?

| Kebutuhan Bisnis WO | Fitur di WedFlow CRM |
|---|---|
| Lead masuk dari banyak channel (WA, IG, landing page, referral) | **M1 Omnichannel Lead Capture** — webhook API + Webhook Tester, otomatis jadi record klien |
| Follow-up calon klien agar tidak ada yang lupa | **Pipeline** `Inquiry → Meeting → Deal → Persiapan → Selesai` dengan riwayat transisi |
| Katalog paket pernikahan & harga | **M2 Package Management** — paket, item layanan, margin, snapshot harga per klien |
| Anggaran biaya (RAB) per acara | **M3 Spreadsheet/RAB** — sheet sel + versioning revisi |
| Surat kontrak, invoice, proposal | **M4 Document Center** — template + nomor urut romawi + merge tag + finalisasi terkunci |
| Pembayaran DP, termin, pelunasan, piutang | **M5 Payments** — termin billing, invoice otomatis, void, rekap kas, piutang |
| Biaya ke vendor (catering, dekor, dokumentasi) | **Expenses** terhubung ke klien & vendor |
| Klien menanyakan progres tanpa chat admin | **Portal Klien** (`client-portal/{uuid}`) — lihat paket, jadwal, tagihan |
| Notifikasi ke tim | **M5 Notifications** — lonceng unread + log channel |
| Konfigurasi perusahaan, gateway WA, API key | **M6 Settings** — identitas, WhatsApp gateway, Google Calendar, rotasi API key, **tampilan (skin sidebar + warna aksen)** |

### Peran Pengguna (RBAC)

| Role | Hak utama |
|---|---|
| `admin` | Semua, termasuk **Pengaturan** & Webhook Tester |
| `coordinator` | Klien, paket, vendor, rundown, dokumen, spreadsheet |
| `finance` | Pembayaran, pengeluaran, rekap kas, dokumen |

Enforcement ada di **2 lapis**: `Gate` (14 gate: `clients.view/manage`, `payments.view/manage`, dst.) + middleware `role`.

---

## 📸 Snapshot

| | |
|:--:|:--:|
| ![Login](docs/screenshots/login.png) | ![Klien](docs/screenshots/clients.png) |
| **Halaman Masuk** — kredensial demo sekali klik | **Daftar Klien** — filter, status pipeline, nilai kontrak |
| ![Detail Klien](docs/screenshots/client-detail.png) | ![Pembayaran](docs/screenshots/payments.png) |
| **Workspace Klien** — tab paket, bayar, rundown, tamu | **Pembayaran** — invoice, termin, void |
| ![Pengaturan](docs/screenshots/settings.png) | ![Dashboard](docs/screenshots/dashboard.png) |
| **Pengaturan** — perusahaan, WA, API key, tampilan | **Dashboard** — KPI lead, deal, omzet, piutang |

> Sumber file: [`docs/screenshots/`](docs/screenshots/)

---

## ⭐ Keunggulan

1. **Modular MVC yang benar-benar modular** — 11 modul mandiri (`Models/`, `Services/`, `Http/`, `Routes/`). `Core` tidak pernah mengimport modul, modul tidak pernah saling mengimport controller. Menambah modul baru = tambah folder + daftar di `config/modules.php`.
2. **Database berelasi penuh + index lengkap** — 28 migrasi / 26 tabel domain dengan foreign key, index per kolom filter, dan soft-delete di tabel transaksional.
3. **Bukan CRUD pasif** — ada logika bisnis: validasi transisi pipeline, snapshot harga (harga paket tidak ikut berubah saat katalog diedit), penomoran invoice & surat otomatis, audit log, finalisasi dokumen terkunci.
4. **Zero CDN** — AdminLTE 3.2, Bootstrap 4, Font Awesome, jQuery, Chart.js, SweetAlert2 semuanya lokal di `public/template/`. Aman untuk lingkungan offline/intranet.
5. **Tampilan bisa dikonfigurasi** — 20 skin sidebar (gelap/terang) + 8 warna aksen, disimpan di tabel `settings`, diterapkan langsung dari halaman Pengaturan.
6. **Data demo lengkap** — satu perintah `migrate:fresh --seed` langsung dapat 3 user, 5 klien, paket, vendor, pembayaran, dan API key webhook.
7. **Terkunci test** — suite Pest (auth, RBAC, pipeline, webhook, smoke 37 halaman, CRUD per modul) sehingga refactor tidak merusak fitur lama.
8. **SIAP integrasi** — kontrak `WhatsappSender`, `CalendarGateway`, `PdfRenderer` di `Core/Contracts` tinggal diimplementasikan tanpa menyentuh logika bisnis.

---

## 🔁 Flow Aplikasi

### 1. Alur Request MVC (semua halaman)

```mermaid
flowchart LR
    A[Browser] -->|HTTP Request| B["Routes/web.php<br>(modul terdaftar)"]
    B --> C["FormRequest<br>validasi + authorize"]
    C --> D["Controller<br>(tipis)"]
    D --> E["Service<br>logika bisnis + transaksi"]
    E --> F["Model Eloquent<br>relasi & query"]
    F --> G["View Blade<br>layout + partials"]
    G -->|HTML| A
    E -.->|aksi sensitif| H[("audit_logs")]
```

### 2. Alur Bisnis Utama (Lead → Lunas)

```mermaid
flowchart TD
    S1(["🌐 Landing Page / WhatsApp / Instagram / Referral"]) -->|POST /api/v1/leads/incoming<br>+ header X-CRM-API-KEY| P1
    subgraph M1 ["M1 — Lead Capture"]
        P1[Proses Webhook] -->|duplikat?| DUP["abaikan<br>10 menit"]
        P1 -->|baru| C1[("clients<br>status: Inquiry")]
        P1 --> N1[("notification_logs")]
        P1 --> W1[("webhook_events")]
    end

    C1 --> P2{Pipeline CRM}
    P2 -->|Meeting| C2[("clients<br>status: Meeting")]
    P2 -->|Deal| C3[("clients<br>status: Deal")]
    C3 --> S2[Pilih Paket]
    S2 --> SNAP[("client_package_items<br>SNAPSHOT harga")]
    C3 --> TERMS[("payment_terms<br>termin DP/pelunasan")]

    TERMS --> PAY[("payments<br>paid → invoice_number")]
    PAY --> DOC[("generated_documents<br>invoice / kontrak")]
    DOC --> FIN{Finalisasi?}
    FIN -->|ya| LOCK["terkunci<br>nomor urut romawi"]

    SNAP --> RAB[("spreadsheets +<br>spreadsheet_revisions")]
    SNAP --> VEND[("client_vendors")]
    VEND --> EXP[("expenses<br>biaya ke vendor")]

    PAY --> DASH["📊 Dashboard<br>KPI omzet & piutang"]
    EXP --> DASH
    DASH --> PORTAL(["🔗 Portal Klien<br>client-portal/{uuid}"])

    style C1 fill:#e3f2fd
    style SNAP fill:#fff3e0
    style PAY fill:#e8f5e9
    style LOCK fill:#fce4ec
```

### 3. Alur Autentikasi & RBAC

```mermaid
flowchart TD
    A["POST /login"] --> B{"Email + Password<br>cocok?"}
    B -->|tidak| A
    B -->|ya| C["regenerate session<br>ingat 2 minggu"]
    C --> D["/"]

    D --> E{Middleware<br>'auth' + Gate}
    E -->|admin| F["Semua halaman<br>termasuk /settings"]
    E -->|coordinator| G["Klien, Paket, Vendor,<br>Dokumen, Spreadsheet"]
    E -->|finance| H["Pembayaran, Pengeluaran,<br>Dokumen"]
    E -->|tanpa hak| X["403 Forbidden"]

    F --> I[POST /logout] --> A
```

---

## 📊 Data Flow Diagram (DFD)

### Level 0 — Konteks Sistem

```mermaid
flowchart LR
    EXT1(["🌐 Landing Page<br>(calon klien)"]) -->|JSON + API Key| P0(("WedFlow CRM<br>PROSES 0"))
    EXT2(["💬 WhatsApp<br>calon klien"]) -->|chat manual oleh admin| P0
    EXT3(["📸 Instagram /<br>Referral"]) -->|input manual admin| P0

    P0 --> EXT4(["📧 Gateway WhatsApp<br>(terkonfigurasi di Settings)"])
    P0 --> EXT5(["📅 Google Calendar<br>(link Add-to-Calendar)"])
    P0 --> EXT6(["👩‍💼 Admin /<br>Coordinator / Finance"])
    P0 --> EXT7(["👰 Portal Klien<br>(link UUID)"])

    EXT6 -->|CRUD + keputusan| P0
```

### Level 1 — Proses & Aliran Data

```mermaid
flowchart TB
    subgraph Sumber [SUMBER DATA]
        E1["Landing Page /<br>Webhook API"]
        E2["Input Admin<br>(koordinator)"]
        E3["Pembayaran<br>(finance)"]
        E4["Vendor & Biaya"]
    end

    subgraph Proses [PROSES]
        P1["1.0 Terima &<br>Validasi Lead"]
        P2["2.0 Kelola Pipeline<br>& Klien"]
        P3["3.0 Susun Paket,<br>RAB & Vendor"]
        P4["4.0 Tagih &<br>Terima Pembayaran"]
        P5["5.0 Terbitkan<br>Dokumen"]
        P6["6.0 Kirim Notifikasi<br>& Log Aktivitas"]
    end

    subgraph Store [PENYIMPANAN DATA]
        D1[("clients +<br>client_status_histories")]
        D2[("packages +<br>client_package_items")]
        D3[("payments +<br>payment_terms")]
        D4[("generated_documents +<br>document_sequences")]
        D5[("notification_logs +<br>audit_logs")]
        D6[("spreadsheets +<br>spreadsheet_revisions")]
        D7[("settings<br>(konfigurasi)")]
    end

    E1 -->|payload lead| P1
    P1 -->|create/update| D1
    P1 -->|API key| D7
    E2 --> P2 --> D1
    E2 --> P3 --> D2
    P3 --> D6
    E3 --> P4 --> D3
    E4 --> P4
    P4 --> P5 --> D4
    P4 -->|event| P6
    P2 --> P6 --> D5
    P6 -->|kirim| G1["📡 Gateway WhatsApp"]

    D1 -.->|data| P4
    D2 -.->|tagihan| P4
    D3 -.->|nominal| P4
```

**Legenda DFD**

| Simbol | Arti |
|---|---|
| `([rounded])` | Entitas eksternal (di luar sistem) |
| `[proses]` | Proses / transformasi data |
| `[(cylinder)]` | Penyimpanan data (tabel) |
| `-.->` | Aliran data baca (read) |
| `-->` | Aliran data utama (write) |

---

## 🗄 Entity Relationship Diagram (ERD)

26 tabel domain — selengkapnya di [`prd.md` §C2](prd.md) (kamus kolom, tipe, index).

```mermaid
erDiagram
    users ||--o{ clients : "assigned_to (PIC)"
    users ||--o{ audit_logs : "actor"
    users ||--o{ payments : "received_by"
    users ||--o{ generated_documents : "created_by"
    users ||--o{ expenses : "recorded_by"

    vendor_categories ||--o{ vendors : "classification"
    vendors ||--o{ service_items : "default_vendor"
    service_items ||--o{ package_items : "referenced"
    packages ||--o{ package_items : "composition"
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
    payment_terms ||--o{ payments : "settles"
    clients ||--o{ payments : "transactions"
    clients ||--o{ expenses : "cost_tracking"
    vendors ||--o{ expenses : "paid_to"

    document_templates ||--o{ generated_documents : "source"
    clients ||--o{ generated_documents : "issued"
    document_sequences ||--o{ document_templates : "numbering"

    clients ||--o{ spreadsheets : "rab_cashflow"
    spreadsheets ||--o{ spreadsheet_revisions : "versioning"

    clients ||--o{ notification_logs : "history"
    clients ||--o{ webhook_events : "ingestion"
    settings ||--o{ audit_logs : "context"
```

### Tabel Inti

| Grup | Tabel | Catatan |
|---|---|---|
| Fondasi | `users`, `settings`, `audit_logs` | `settings` = key/value terenkripsi untuk secret |
| Katalog | `vendor_categories`, `vendors`, `service_items`, `packages`, `package_items` | soft-delete |
| Klien | `clients`, `client_status_histories`, `client_package_items`, `client_vendors`, `client_guests`, `meetings`, `rundowns` | `client_package_items` = **snapshot** harga |
| Keuangan | `payment_terms`, `payments`, `expenses` | `payments.invoice_number` unik otomatis |
| Dokumen | `document_templates`, `document_sequences`, `generated_documents` | nomor urut romawi per tahun |
| Data | `spreadsheets`, `spreadsheet_revisions` | versioning per edit |
| Integrasi | `message_templates`, `notification_logs`, `webhook_events` | status enum per baris |

> 6 tabel lain (`cache`, `jobs`, `sessions`, `password_reset_tokens`, `failed_jobs`) adalah tabel framework Laravel.

---

## 🧬 Arsitektur Source Code

### Struktur Folder

```text
wedding-crm/
├── app/
│   ├── Core/                          # reusable — TIDAK BOLEH mengimport modul
│   │   ├── Enums/                     # 19 enum: ClientStatus, PaymentStatus, UserRole, ...
│   │   ├── Support/                   # Rupiah, Terbilang, PhoneNormalizer, RomanMonth
│   │   ├── Contracts/                 # WhatsappSender, CalendarGateway, PdfRenderer
│   │   ├── Integrations/              # implementasi kontrak (HTTP gateway, link builder)
│   │   ├── Exceptions/                # InvalidStatusTransition, DomainException
│   │   ├── Traits/                    # Auditable (audit_logs), dll.
│   │   └── Http/
│   │       ├── Controllers/Controller.php   # base controller semua modul
│   │       └── Middleware/EnsureRole.php     # alias middleware 'role'
│   │
│   ├── Modules/                       # 11 modul — unit fungsional mandiri
│   │   ├── Auth/        {Models, Http/Controllers, Http/Requests, Routes}
│   │   ├── Dashboard/   {Http/Controllers, Routes}
│   │   ├── Leads/       {Models, Services, Http/Controllers/Api, Http/Middleware, Routes}
│   │   ├── Clients/     {Models, Services, Http/Controllers, Http/Requests, Routes}
│   │   ├── Packages/    {Models, Services, Http/Controllers, Http/Requests, Routes}
│   │   ├── Vendors/     {Models, Http/Controllers, Http/Requests, Routes}
│   │   ├── Payments/    {Models, Services, Events, Listeners, Http/, Routes}
│   │   ├── Documents/   {Models, Services, Http/Controllers, Http/Requests, Routes}
│   │   ├── Spreadsheets/{Models, Services, Http/Controllers, Routes}
│   │   ├── Notifications/{Models, Services, Http/Controllers, Routes}
│   │   └── Settings/    {Models, Services, Http/Controllers, Support, Routes}
│   │
│   └── Providers/                      # AppServiceProvider + ModuleServiceProvider
│
├── config/modules.php                  # registry modul (enabled) — SATU-satunya tempat daftar
├── bootstrap/app.php                   # alias middleware 'role'
├── database/
│   ├── migrations/                     # 28 file, urutan timestamp ketat
│   ├── factories/                      # 24 factory (1 model = 1 factory)
│   └── seeders/                        # DatabaseSeeder → DemoDataSeeder
│
├── resources/views/
│   ├── layouts/app.blade.php           # shell AdminLTE (sidebar, navbar lonceng)
│   ├── partials/{sidebar,navbar}.blade.php
│   └── {auth,dashboard,clients,packages,vendors,payments,documents,
│        spreadsheets,settings,notifications,...}/
│
├── public/template/                    # AdminLTE 3.2 + plugin — LOKAL tanpa CDN
│   ├── dist/{css,js}/
│   └── plugins/{jquery,bootstrap,fontawesome-free,overlay-scrollbars,
│               chartjs,sweetalert2,turbo}/
│
├── routes/                             # hanya bootstrap; route per modul di Modules/*/Routes
├── tests/
│   ├── Feature/                        # Auth, RBAC, Pipeline, Webhook, Smoke 37 halaman, CRUD
│   └── Pest.php                        # RefreshDatabase untuk seluruh folder Feature
│
└── prd.md                              # PRD v3.0 — sumber kebenaran arsitektur & kontrak
```

### Anatomi Modul (kontrak internal)

```text
app/Modules/Clients/
├── Models/Client.php                      # relasi, cast enum, scope, helper — TANPA logika bisnis
├── Services/ClientService.php             # logika bisnis + DB transaction
├── Http/Controllers/ClientController.php  # tipis: validate → service → view
├── Http/Requests/StoreClientRequest.php   # validasi + authorize
└── Routes/web.php                         # Route::resource + route khusus
```

### Aturan dependensi (dipaksa konsisten)

```text
Core ──(dipakai semua)──►  TIDAK PERNAH mengimport Modules/*
Modules ──► hanya boleh lewat kontrak (service/enum/model publik) di Core
DILARANG: App\Modules\A\...\Controller memanggil App\Modules\B\...
```

---

## 🗺 Peta Project untuk Modifikasi

> **Aturan emas:** cari dulu barisnya di tabel ini sebelum membuka file acak.

### A. Menambah / mengubah fitur

| Ingin... | File yang disentuh | Jangan sentuh |
|---|---|---|
| **Menambah modul baru** (mis. `Catering`) | 1. `app/Modules/Catering/` (Models, Services, Http, Requests, Routes)<br>2. `config/modules.php` → tambah `'Catering'`<br>3. `database/migrations/` → migrasi baru | Modul lain, `app/Core` |
| **Menambah halaman/list baru di modul ada** | `Modules/{X}/Routes/web.php` + `Http/Controllers/XController.php` + `resources/views/x/` | — |
| **Menambah kolom tabel** | `database/migrations/` → file baru (`add_*_to_*_table`) + `Modules/{X}/Models/X.php` (fillable/casts) + FormRequest + view | Edit migrasi lama yang sudah jalan |
| **Menambah role baru** | `app/Core/Enums/UserRole.php` + gate di `App\Providers\AppServiceProvider.php` + `User::roleLabel()` | — |
| **Menambah hak akses (gate)** | `App\Providers\AppServiceProvider.php` (`Gate::define`) + cek di view (`@can`) & controller (`Gate::authorize`) | — |
| **Menambah status/kategori** | `app/Core/Enums/*.php` (tambah case + `label()`) — enum dipakai sebagai `string` di DB | Kolom jadi enum DB |
| **Menambah menu sidebar** | `resources/views/partials/sidebar.blade.php` (bungkus dengan `@can`) | — |
| **Menambah field validasi** | `Modules/{X}/Http/Requests/*Request.php` + view terkait | Validasi di controller |

### B. Mengubah tampilan

| Ingin... | File |
|---|---|
| **Skin sidebar / warna aksen** | Halaman **Pengaturan → Tampilan** (tersimpan di `settings`, diterapkan `app/Modules/Settings/Support/Appearance.php`) |
| **Layout shell (sidebar, navbar, footer)** | `resources/views/layouts/app.blade.php` + `partials/sidebar.blade.php` + `partials/navbar.blade.php` |
| **Style global** | Blok `<style>` di `layouts/app.blade.php` |
| **Tampilan halaman tertentu** | `resources/views/{modul}/*.blade.php` + `@push('styles')` / `@push('scripts')` |
| **Warna tombol/aksen default** | `app/Modules/Settings/Support/Appearance.php` (`DEFAULT_ACCENT`, `accentCss()`) |
| **Asset CSS/JS eksternal** | `public/template/` (**lokal — jangan pakai CDN**, prd M0-02) |

### C. Data & Bisnis

| Ingin... | File |
|---|---|
| **Aturan transisi pipeline** | `app/Core/Enums/ClientStatus.php` + `Modules/Clients/Services/ClientService.php` |
| **Format invoice / nomor surat** | `Modules/Payments` (invoice) · `Modules/Documents/Services` + `document_sequences` |
| **Cara hitung piutang/omzet** | `Modules/Dashboard/Http/Controllers/DashboardController.php` + `Modules/Payments/Services` |
| **Data demo** | `database/seeders/DemoDataSeeder.php` |
| **Kontrak integrasi (WA/Calendar/PDF)** | Interface: `app/Core/Contracts/` · Implementasi: `app/Core/Integrations/` · Pemakaian: `app/Modules/Settings/Support/` |

### D. Testing & Kualitas

| Ingin... | File/Perintah |
|---|---|
| **Test halaman baru** | `tests/Feature/PageSmokeTest.php` (tambah URL ke dataset) |
| **Test CRUD modul baru** | `php artisan make:test --pest {Nama}Test` → `tests/Feature/` |
| **Jalankan semua test** | `php -d extension=pdo_sqlite vendor/bin/pest` |
| **Format kode** | `vendor/bin/pint --format agent` (wajib sebelum selesai) |

### E. Cepat: "Di mana kode X?"

| Cari... | Pergi ke |
|---|---|
| Nama route & URL | `php artisan route:list --filter={nama}` · katalog di `prd.md` §B3 |
| Definisi tabel & index | `database/migrations/` · kamus di `prd.md` §C2 |
| Kontrak service lintas modul | `prd.md` §B2 |
| Middleware `role` | `app/Core/Http/Middleware/EnsureRole.php` |
| Pendaftaran event/listener | `app/Providers/AppServiceProvider.php` |
| Registry modul | `config/modules.php` |
| Gate (hak akses) | `app/Providers/AppServiceProvider.php` |

---

## 🚀 Instalasi & Menjalankan

### Prasyarat
PHP ≥ 8.3 · Composer · MySQL 8 (atau SQLite) · Node.js (opsional, untuk aset)

### Langkah

```bash
# 1. Salin environment
cp .env.example .env

# 2. Sesuaikan koneksi DB di .env
#    DB_CONNECTION=mysql  DB_DATABASE=db_wedding_crm

# 3. Install dependency
composer install

# 4. Migrasi + data demo (3 user, 5 klien, paket, vendor, pembayaran)
php artisan migrate:fresh --seed

# 5. Jalankan
php artisan serve
# buka http://127.0.0.1:8000/login
```

### Kredensial Demo

| Role | Email | Password |
|---|---|---|
| Admin | `admin@wedflow.test` | `password` |
| Koordinator | `coordinator@wedflow.test` | `password` |
| Keuangan | `finance@wedflow.test` | `password` |

**API Key Webhook:** `wf_live_demo_9f4c2b7a1e8d`
**Endpoint:** `POST /api/v1/leads/incoming` · header `X-CRM-API-KEY`

```bash
curl -X POST http://127.0.0.1:8000/api/v1/leads/incoming \
  -H "Content-Type: application/json" \
  -H "X-CRM-API-KEY: wf_live_demo_9f4c2b7a1e8d" \
  -d '{"groom_name":"Budi","bride_name":"Siti","phone":"6281234567890","wedding_date":"2027-05-15","guest_count":500}'
```

---

## 🧪 Testing

```bash
# seluruh suite (sqlite :memory:, RefreshDatabase otomatis)
php -d extension=pdo_sqlite vendor/bin/pest

# per file / per test
php -d extension=pdo_sqlite vendor/bin/pest tests/Feature/AuthFlowTest.php
php -d extension=pdo_sqlite vendor/bin/pest --filter="nama test"

# format kode sebelum commit
vendor/bin/pint --format agent
```

| File Test | Cakupan |
|---|---|
| `AuthFlowTest` | Login valid/salah, logout, 3 kredensial demo |
| `PipelineAndRbacTest` | Transisi pipeline + pembatasan role |
| `LeadWebhookTest` | Webhook lead, API key, duplikat, rate limit |
| `PageSmokeTest` | 37 halaman GET → 200 |
| `*CrudTest` | Create/Read/Update/Delete per modul |

---

## 📄 Dokumen Lain

- **[`prd.md`](prd.md)** — PRD v3.0: kebutuhan produk (A), arsitektur + kontrak service + katalog route (B), 26 tabel + ERD (C), playbook delivery (D).
- **[`docs/screenshots/`](docs/screenshots/)** — snapshot antarmuka.

---

## 📄 License

MIT — lihat [LICENSE](LICENSE) bila tersedia.
