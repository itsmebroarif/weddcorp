<p align="center">
  <img src="docs/screenshots/dashboard.jpg" alt="WedFlow CRM — Dashboard" width="100%">
</p>

<h1 align="center">💍 WedFlow CRM</h1>

<p align="center">
  <b>All-in-One Wedding Organizer Operating System</b><br>
  CRM · Pipeline Lead · Paket · RAB/Spreadsheet · Surat Menyurat · Pembayaran · Portal Klien
</p>

<p align="center">
  <img src="https://img.shields.io/badge/Laravel-13-FF2D20?style=flat-square&logo=laravel&logoColor=white" alt="Laravel">
  <img src="https://img.shields.io/badge/PHP-8.3%2B-777BB4?style=flat-square&logo=php&logoColor=white" alt="PHP">
  <img src="https://img.shields.io/badge/AdminLTE-3.2-007BFF?style=flat-square" alt="AdminLTE">
  <img src="https://img.shields.io/badge/SweetAlert2-lokal-D97706?style=flat-square" alt="SweetAlert2">
  <img src="https://img.shields.io/badge/Chart.js-lokal-FF6384?style=flat-square" alt="Chart.js">
  <img src="https://img.shields.io/badge/Pest-5-22C55E?style=flat-square" alt="Pest">
  <img src="https://img.shields.io/badge/MySQL-8-4479A1?style=flat-square&logo=mysql&logoColor=white" alt="MySQL">
</p>

> **Status verifikasi — 16 Desember 2026**
> `169 test lulus / 603 assertion`, Pint bersih, seluruh halaman GET utama merender 200.
> Ringkasan lengkap ada di [§9 Laporan Testing](#9-laporan-testing-aplikasi) dan
> [§10 Laporan Keamanan](#10-laporan-keamanan-pentest-manual).

---

## 📑 Daftar Isi

1. [Tentang Aplikasi & Fitur](#1-tentang-aplikasi--fitur)
2. [Mulai Cepat (Instalasi)](#2-mulai-cepat-instalasi)
3. [Tutorial Penggunaan](#3-tutorial-penggunaan)
4. [Arsitektur Modular](#4-arsitektur-modular)
5. [Peta File per Modul](#5-peta-file-per-modul)
6. [Panduan Kustomisasi](#6-panduan-kustomisasi)
7. [UI, Library & Animasi](#7-ui-library--animasi)
8. [Alur Bisnis & Diagram](#8-alur-bisnis--diagram)
9. [Laporan Testing Aplikasi](#9-laporan-testing-aplikasi)
10. [Laporan Keamanan (Pentest Manual)](#10-laporan-keamanan-pentest-manual)
11. [Troubleshooting](#11-troubleshooting)
12. [Dokumen Lain & Lisensi](#12-dokumen-lain--lisensi)

---

## 1. Tentang Aplikasi & Fitur

**WedFlow CRM** adalah aplikasi web internal untuk bisnis *wedding organizer*.
Semua pekerjaan yang biasanya tersebar di Excel, WhatsApp, dan binder fisik
disatukan ke satu sistem: lead masuk, pipeline, paket & harga, RAB, surat,
pembayaran, rundown, sampai portal klien.

| Kebutuhan bisnis | Fitur di WedFlow CRM |
|---|---|
| Lead dari landing page / WA / IG / referral | Webhook API + **Webhook Tester**, otomatis jadi klien `inquiry` |
| Follow-up agar tidak lupa | **Pipeline** `Inquiry → Meeting → Deal → Preparation → Completed/Cancelled` + riwayat transisi |
| Katalog paket & harga | Paket, item layanan, HPP, margin, **snapshot harga** per klien |
| Anggaran/RAB per acara | Spreadsheet grid + auto-save + versioning revisi |
| Surat kontrak / invoice / proposal | Template HTML, merge tag, nomor urut romawi, finalisasi terkunci |
| DP, termin, pelunasan, piutang | Termin billing, invoice otomatis, void, rekap kas, pengeluaran |
| Klien ingin cek progres | **Portal Klien** publik `/client-portal/{uuid}` tanpa data internal |
| Notifikasi tim | Lonceng notifikasi, log channel, kirim ulang yang gagal |
| Konfigurasi perusahaan & integrasi | Identitas, WhatsApp gateway, API key, skin sidebar, warna aksen |

### Peran & hak akses

| Role | Hak utama |
|---|---|
| `super_admin` | Semua izin (16), termasuk Pengaturan, Pengelolaan Akun, Webhook Tester, dan **Reset Data** |
| `admin` | Semua izin modul & Pengaturan seperti Super Admin, kecuali Reset Data (khusus Super Admin) |
| `pic` | Operasional: klien (lihat+kelola), paket (lihat), vendor (lihat+kelola), pembayaran (lihat), spreadsheet (lihat), rundown (lihat+kelola), surat (kelola) |
| `coordinator` | Set izin operasional yang sama dengan PIC |
| `finance` | Klien/paket/vendor (lihat), pembayaran (lihat+kelola), spreadsheet (lihat+kelola), rundown (lihat), surat (kelola) |

Hak akses dipaksa di **dua lapis**: `Gate` di `AppServiceProvider` dan
middleware `role` di route. Nilai izin per role disimpan sebagai kolom 1/0 di
tabel `tbl_role` (sumber kebenaran: `app/Modules/Auth/Support/RoleDefaults.php`)
sehingga Super Admin dapat mengubahnya lewat **Pengaturan → Pengelolaan Akun**
— perubahan gate langsung berlaku tanpa deploy. Penjelasan lengkap ada di
[§3.1 Autentikasi & Hak Akses](#31-autentikasi--hak-akses-auth--rbac) dan
matriks PRD di [`prd.md` §A2](prd.md).

### Snapshot antarmuka

<div align="center">

| | |
|---|---|
| ![Halaman login](docs/screenshots/login.jpg) | ![Dashboard](docs/screenshots/dashboard.jpg) |
| **Login** — semua akun demo + tombol isi otomatis | **Dashboard** — KPI, grafik 6 bulan, acara mendatang |
| ![Daftar klien](docs/screenshots/clients.jpg) | ![Detail klien](docs/screenshots/client-detail.jpg) |
| **Daftar Klien** — pencarian & filter pipeline | **Workspace klien** — paket, RAB, vendor, termin, rundown |
| ![Pembayaran](docs/screenshots/payments.jpg) | ![Spreadsheet RAB](docs/screenshots/spreadsheet-show.jpg) |
| **Pembayaran** — invoice, termin, void, rekap kas | **Spreadsheet / RAB** — grid auto-save dengan versi |
| ![Portal klien](docs/screenshots/portal.jpg) | ![Tampilan mobile](docs/screenshots/mobile-dashboard.jpg) |
| **Portal Klien** — publik via UUID, tanpa data internal | **Mobile** — navbar fixed, bottom nav, swipe kanan membuka menu |

</div>

Snapshot per modul ada di [§3 Tutorial Penggunaan](#3-tutorial-penggunaan);
semua berkasnya di [`docs/screenshots/`](docs/screenshots/).

---

## 2. Mulai Cepat (Instalasi)

### Prasyarat

- PHP **8.3+** (proyek ini diuji dengan PHP 8.5.12)
- Composer
- MySQL 8 / PostgreSQL / SQLite
- Node.js & npm hanya bila ingin memakai Vite (aset utama AdminLTE sudah statis)

### Langkah

```bash
# 1. Environment
cp .env.example .env
php artisan key:generate

# 2. Sesuaikan database di .env
#    DB_CONNECTION=mysql
#    DB_DATABASE=db_wedding_crm
#    DB_USERNAME=root
#    DB_PASSWORD=

# 3. Dependency PHP
composer install

# 4. Skema + data demo (3 user, 5 klien, paket, vendor, pembayaran, API key)
php artisan migrate:fresh --seed

# 5. Jalankan
php artisan serve
# buka http://127.0.0.1:8000/login
```

### Kredensial demo

| Role | Email | Password |
|---|---|---|
| Super Admin | `superadmin@wedflow.test` | `password` |
| Admin | `admin@wedflow.test` | `password` |
| PIC | `pic@wedflow.test` | `password` |
| Koordinator | `coordinator@wedflow.test` | `password` |
| Keuangan | `finance@wedflow.test` | `password` |

**Webhook API key demo:** `wf_live_demo_9f4c2b7a1e8d`
**Endpoint:** `POST /api/v1/leads/incoming` · header `X-CRM-API-KEY`

```bash
curl -X POST http://127.0.0.1:8000/api/v1/leads/incoming \
  -H "Content-Type: application/json" \
  -H "X-CRM-API-KEY: wf_live_demo_9f4c2b7a1e8d" \
  -d '{"groom_name":"Budi","bride_name":"Siti","phone":"6281234567890","wedding_date":"2027-05-15","guest_count":500}'
```

> ⚠️ Ganti API key dan password demo sebelum aplikasi dipakai di luar lokal
> (**Pengaturan → API Key → Rotasi**).

### Perintah harian

```bash
php artisan serve                     # server lokal
php artisan route:list --except-vendor # katalog route
php artisan migrate:fresh --seed      # reset data demo
vendor/bin/pint --dirty --format agent # format kode
```

---

## 3. Tutorial Penggunaan

Tutorial ini mengikuti alur kerja nyata sebuah WO: **lead masuk → follow-up →
deal → persiapan → acara → lunas**.

### 3.1 Autentikasi & Hak Akses (Auth + RBAC)

<p align="center">
  <img src="docs/screenshots/login.jpg" alt="Halaman login WedFlow CRM" width="420">
</p>

**Cara masuk**

1. Buka `/login` — halaman ini hanya untuk tamu; pengguna yang sudah masuk
   otomatis diarahkan ke dashboard.
2. Isi email dan password. Untuk latihan, kotak **Kredensial Demo** di bawah
   form mencantumkan kelima akun demo beserta tombol
   **Isi Kredensial Demo** yang mengisi email admin dan password `password`
   secara otomatis — tinggal klik **Masuk**.
3. Centang **Ingat saya** bila ingin sesi bertahan lebih lama di perangkat ini.
4. Berhasil masuk → diarahkan ke **Dashboard** (atau halaman tujuan sebelumnya
   bila membuka URL internal dari sesi tamu). Email/password salah atau akun
   berstatus nonaktif → kembali ke form dengan pesan error, email tetap terisi.

**Keamanan sesi**

- Password disimpan sebagai hash bcrypt (cast `password => hashed` di model
  `User`), tidak pernah disimpan teks biasa.
- Session ID **diregenerasi** setiap login berhasil (anti session-fixation),
  dan di-invalidate total saat logout; waktu login terakhir tercatat di
  `last_login_at`.
- Login dibatasi `throttle:login` — **5 percobaan per menit per email+IP**
  untuk menahan brute force.
- Logout dilakukan lewat menu user di navbar (POST `/logout` ber-CSRF).
- Sebelum produksi: ganti seluruh password demo, aktifkan
  `SESSION_ENCRYPT=true`, dan pastikan `APP_DEBUG=false`.

**Role & matriks menu**

Izin per role tersimpan sebagai kolom 1/0 di tabel `tbl_role` dan dibaca
`RolePermissionService` untuk mendefinisikan semua `Gate` (`@can` di view,
`authorize()` di FormRequest). Menu yang tidak berhak disembunyikan di UI
**dan** tetap ditolak server (403) bila URL-nya diakses langsung.

| Menu | Super Admin | Admin | PIC | Koordinator | Keuangan |
|---|:---:|:---:|:---:|:---:|:---:|
| Dashboard, Notifikasi, Panduan | ✅ | ✅ | ✅ | ✅ | ✅ |
| Klien — lihat | ✅ | ✅ | ✅ | ✅ | ✅ |
| Klien — kelola (tambah/ubah/status) | ✅ | ✅ | ✅ | ✅ | — |
| Paket & Service Item — lihat | ✅ | ✅ | ✅ | ✅ | ✅ |
| Paket & Service Item — kelola | ✅ | ✅ | — | — | — |
| Vendor — lihat / kelola | ✅ / ✅ | ✅ / ✅ | ✅ / ✅ | ✅ / ✅ | ✅ / — |
| Pembayaran & Pengeluaran — lihat | ✅ | ✅ | ✅ | ✅ | ✅ |
| Pembayaran & Pengeluaran — kelola | ✅ | ✅ | — | — | ✅ |
| Surat Menyurat | ✅ | ✅ | ✅ | ✅ | ✅ |
| Spreadsheet — lihat / kelola grid | ✅ / ✅ | ✅ / ✅ | ✅ / — | ✅ / — | ✅ / ✅ |
| Rundown & agenda — lihat / kelola | ✅ / ✅ | ✅ / ✅ | ✅ / ✅ | ✅ / ✅ | ✅ / — |
| Pengaturan, Pengelolaan Akun, Webhook Tester | ✅ | ✅ | — | — | — |
| Reset Data | ✅ | — | — | — | — |

Sumber matriks: `app/Modules/Auth/Support/RoleDefaults.php` (nilai awal
`tbl_role`, dapat dipulihkan dengan `RoleSeeder`). PIC dan Koordinator
memakai set izin operasional yang sama; Super Admin tidak dapat mengubah
izin rolenya sendiri.

**Mengelola akun pengguna**

Super Admin dapat membuka **Pengaturan → Pengelolaan Akun** untuk membuat
akun baru — role yang dapat dibuat dari UI hanya **PIC** dan **Koordinator**
(`UserRole::manageable()`); akun Super Admin/Admin dibuat lewat seeder.
Dari halaman yang sama akun dapat diubah role-nya, password-nya direset,
dinonaktifkan (akun nonaktif langsung ditolak saat login), dan izin per
role diatur lewat sakelar 1/0 yang langsung memengaruhi gate.

**Dua pengecualian tanpa login sesi**

| Jalur | Pengganti login | Catatan |
|---|---|---|
| Portal Klien (`/client-portal/{uuid}`) | UUID klien sebagai rahasia | Tanpa HPP/margin, throttle 60/menit — lihat [§3.4 Panduan per modul](#34-panduan-per-modul) |
| Webhook lead (`POST /api/v1/leads/incoming`) | Header `X-CRM-API-KEY` | Dibandingkan `hash_equals()`, fail-closed bila kosong — lihat [§2](#kredensial-demo) |

### 3.2 Mengenal layar & navigasi

1. **Navbar atas bersifat `fixed-top`** — selalu terlihat saat halaman
   digulir, berisi tombol lipat sidebar, brand, judul halaman, tanggal,
   lonceng notifikasi (badge jumlah belum dibaca + tandai semua dibaca),
   dan menu user (role, panduan, pengaturan, keluar). Tombol **instal**
   muncul hanya bila browser mendukung PWA. Saat halaman digulir, navbar
   fixed mendapatkan bayangan halus sebagai penanda posisi.
2. **Sidebar kiri** (desktop) berisi menu sesuai role bab 3.1; tombol garis
   tiga melipatnya menjadi rail ikon dan keadaannya diingat antar-halaman.
3. **Di ponsel**, menu utama pindah ke **bottom nav**: Dashboard, Klien,
   Presentasi, Notifikasi, dan **Lainnya** untuk seluruh menu lain dalam
   panel grid. Drawer sidebar juga dapat dibuka dengan **swipe kanan**
   dari tepi kiri layar atau dari navbar, dan ditutup dengan swipe kiri,
   ketuk overlay, atau tombol Escape.

<p align="center">
  <img src="docs/screenshots/dashboard.jpg" alt="Dashboard desktop" width="100%">
</p>

| | |
|---|---|
| ![Dashboard mobile](docs/screenshots/mobile-dashboard.jpg) | ![Menu Lainnya di mobile](docs/screenshots/mobile-lainnya.jpg) |
| **Dashboard mobile** — navbar fixed + bottom nav | **Panel Lainnya** — semua menu lain dalam satu lembar |

<p align="center">
  <img src="docs/screenshots/mobile-drawer.jpg" alt="Drawer menu terbuka di mobile" width="340">
</p>

**Drawer menu di mobile** — terbuka lewat tombol garis tiga atau swipe kanan
dari tepi kiri; konten di belakangnya meredup, swipe kiri menutupnya.

<p align="center">
  <img src="docs/screenshots/mobile-clients.jpg" alt="Daftar klien di mobile" width="340">
</p>

**Daftar klien di mobile** — tabel berubah menjadi kartu yang nyaman disentuh;
navbar tetap fixed dan filter tetap dapat diakses.

### 3.3 Alur kerja lengkap (dari lead sampai lunas)

| # | Langkah | Menu / aksi | Hasil |
|---|---|---|---|
| 1 | Lead masuk otomatis | Landing page kirim `POST /api/v1/leads/incoming` | Klien baru status `Inquiry`, muncul notifikasi |
| 2 | Lead masuk manual | **Klien → Tambah Klien** | Klien baru + riwayat status awal |
| 3 | Follow-up | **Klien → detail → ubah status** `Meeting` | Riwayat transisi tercatat |
| 4 | Deal | Ubah status ke `Deal` | Klien siap diberi paket & termin |
| 5 | Pilih paket | Detail klien → tab **Paket** → terapkan paket | Item paket disalin sebagai **snapshot** |
| 6 | Susun RAB | **Spreadsheet → Baru** (pilih klien, tipe RAB) → edit grid | Auto-save ±1,5 dtk, versi bertambah |
| 7 | Tugaskan vendor | Detail klien → tab **Vendor** | Vendor, harga sepakat, status pembayaran vendor |
| 8 | Buat termin | Detail klien → tab **Pembayaran** → tambah termin | Jadwal DP/pelunasan |
| 9 | Catat pembayaran | **Pembayaran → Catat** (pilih termin) | Invoice unik dibuat, termin ter-update, notifikasi |
| 10 | Terbitkan surat | **Dokumen → Buat** (pilih template + klien) | Nomor surat otomatis, draft bisa diedit |
| 11 | Finalisasi surat | Detail dokumen → **Finalisasi** | Terkunci, siap cetak / simpan PDF |
| 12 | Hari-H | Detail klien → tab **Rundown** & **Tamu** | Susunan acara dan daftar tamu |
| 13 | Selesai | Ubah status ke `Completed` | Acara ditutup, tetap tersimpan untuk laporan |
| 14 | Bagikan progres | Detail klien → **Portal Klien** | Link UUID untuk klien tanpa login |

> Transisi status yang tidak valid (mis. `Inquiry → Deal`) ditolak dan
> menampilkan pesan error, bukan error 500.

### 3.4 Panduan per modul

<details open>
<summary><b>Dashboard</b></summary>

<img src="docs/screenshots/dashboard-scroll.jpg" alt="Dashboard saat digulir — navbar tetap fixed di atas" width="100%">

<img src="docs/screenshots/presentation.jpg" alt="Mode presentasi bisnis" width="100%">

- **KPI**: lead bulan ini, deal/persiapan bulan ini, omzet bulan ini
  (pembayaran `paid`), dan piutang (`total_budget` klien − pembayaran `paid`).
- **Grafik**: batang omzet + garis lead untuk 6 bulan terakhir.
- **Daftar**: klien terbaru, pembayaran terbaru, pernikahan 30 hari ke depan.
- Data dihitung ulang setiap halaman dimuat (tidak ada cache yang perlu dibersihkan).
</details>

<details>
<summary><b>Klien & Pipeline</b></summary>

<img src="docs/screenshots/clients.jpg" alt="Daftar klien" width="100%">

<img src="docs/screenshots/client-detail.jpg" alt="Workspace detail klien" width="100%">

<img src="docs/screenshots/client-create.jpg" alt="Form tambah klien" width="100%">

- **Daftar klien** mendukung pencarian nama/telepon, filter status, sumber lead,
  dan PIC. Klik nama untuk membuka *workspace* 360°.
- **Workspace klien** berisi tab: ringkasan, paket, RAB, surat, vendor,
  pembayaran, rundown, tamu, dan meeting.
- **Ubah status** lewat tombol status di halaman detail. Hanya transisi yang
  diizinkan enum `ClientStatus` yang bisa dipilih.
- **Hapus klien** memakai soft delete; data transaksi tidak langsung hilang dari
  database.
</details>

<details>
<summary><b>Paket & Item Layanan</b></summary>

<img src="docs/screenshots/packages.jpg" alt="Daftar paket" width="100%">

<img src="docs/screenshots/package-detail.jpg" alt="Detail paket dan builder item" width="100%">

<img src="docs/screenshots/service-items.jpg" alt="Katalog service item" width="100%">

1. **Item Layanan → Tambah**: isi kategori, satuan, HPP, harga jual, vendor default.
2. **Paket → Tambah**: isi nama, harga dasar, aktif/nonaktif.
3. Buka detail paket → **Builder**: pilih item + qty, harga custom bila perlu.
4. Total HPP, harga jual, dan margin dihitung otomatis.
5. Terapkan paket ke klien dari halaman detail klien. Harga yang tersalin adalah
   **snapshot** — mengubah katalog tidak mengubah klien lama.
</details>

<details>
<summary><b>Vendor</b></summary>

<img src="docs/screenshots/vendors.jpg" alt="Daftar vendor" width="100%">

- Kelola **Kategori Vendor** lebih dulu, lalu **Vendor** (kontak, kategori, alamat).
- Tugaskan vendor ke klien dari workspace klien: harga sepakat, status
  (`pending/confirmed/paid/cancelled`), dan sisa kewajiban.
- Vendor yang masih dipakai tidak bisa dihapus (validasi relasi).
</details>

<details>
<summary><b>Pembayaran, Termin & Pengeluaran</b></summary>

<img src="docs/screenshots/payments.jpg" alt="Rekap pembayaran dan invoice" width="100%">

<img src="docs/screenshots/expenses.jpg" alt="Daftar pengeluaran" width="100%">

- Tambah **termin** di workspace klien (mis. DP 30%, pelunasan 70%).
- **Catat pembayaran** dari menu Pembayaran: pilih klien + termin, isi nominal,
  metode, tanggal. Sistem membuat nomor invoice unik dan menghitung ulang
  `paid_amount` termin.
- **Void** membatalkan pembayaran tanpa menghapus riwayat; status menjadi `void`
  dan tidak dihitung sebagai omzet.
- **Pengeluaran** mencatat biaya ke vendor, terhubung ke klien & vendor.
- Rekap kas dan piutang dihitung dari data pembayaran yang berstatus `paid`.
</details>

<details>
<summary><b>Spreadsheet / RAB</b></summary>

<img src="docs/screenshots/spreadsheets.jpg" alt="Daftar spreadsheet" width="100%">

<img src="docs/screenshots/spreadsheet-show.jpg" alt="Grid spreadsheet RAB" width="100%">

1. **Spreadsheet → Baru**: pilih klien, tipe (RAB, cashflow, guest list, seating, custom).
2. Klik sel untuk mengedit (contenteditable). Perubahan disimpan otomatis
   dengan debounce ±1,5 detik.
3. Badge `vN` menunjukkan versi; setiap penyimpanan membuat revisi.
4. Jika dua orang mengedit versi yang sama, penyimpanan versi lama ditolak
   (optimistic lock) dan data terbaru tetap aman.
</details>

<details>
<summary><b>Dokumen & Template Surat</b></summary>

<img src="docs/screenshots/documents.jpg" alt="Daftar surat menyurat" width="100%">

<img src="docs/screenshots/document-detail.jpg" alt="Detail dokumen dan finalisasi" width="100%">

<img src="docs/screenshots/document-templates.jpg" alt="Template dokumen" width="100%">

- **Template Dokumen**: tulis HTML surat dengan merge tag, contoh
  `{{nama_pria}}`, `{{nama_wanita}}`, `{{nomor_surat}}`, `{{tanggal_nikah}}`,
  `{{total_biaya}}`, `{{terbilang_biaya}}`, `{{daftar_item_paket}}`,
  `{{tabel_termin_pembayaran}}`.
- Tag yang tidak dikenal dibiarkan apa adanya dan bisa dicek lewat
  `DocumentParserService::unknownTags()`.
- **Dokumen → Buat**: pilih template + klien. Nomor surat mengikuti format
  `NNN/PREFIX/BULAN-ROMAWI/TAHUN` dan unik per prefix/periode.
- Dokumen berstatus **Draft** bisa diedit; setelah **Finalisasi** terkunci.
- **Cetak / Simpan PDF** membuka HTML siap cetak A4 — gunakan dialog print
  browser untuk menyimpan PDF (tanpa dependency PDF server).
- Seluruh HTML disanitasi sebelum disimpan dan saat dirender.
</details>

<details>
<summary><b>Notifikasi</b></summary>

<img src="docs/screenshots/notifications.jpg" alt="Halaman notifikasi" width="100%">

- Lonceng menampilkan jumlah belum dibaca.
- Halaman Notifikasi menampilkan 60 log terbaru; bisa tandai satu, tandai semua,
  atau **Kirim Ulang** untuk log yang gagal.
- Kanal internal selalu dicatat walau gateway WhatsApp tidak aktif.
</details>

<details>
<summary><b>Pengaturan (admin)</b></summary>

<img src="docs/screenshots/settings.jpg" alt="Halaman pengaturan perusahaan" width="100%">

<img src="docs/screenshots/settings-appearance.jpg" alt="Pengaturan tampilan skin dan warna aksen" width="100%">

<img src="docs/screenshots/webhook-tester.jpg" alt="Webhook Tester" width="100%">

- **Perusahaan**: nama, alamat, telepon, email, rekening, logo (Base64/URL).
- **WhatsApp**: aktif/nonaktif, URL gateway, token (terenkripsi), nomor admin,
  tombol **Tes Koneksi WhatsApp**.
- **Google Calendar**: Calendar ID + JSON service account (terenkripsi).
- **Tampilan**: 20 skin sidebar + 8 warna aksen, langsung diterapkan.
- **API Key**: rotasi dan tampilkan sekali. Key lama langsung tidak berlaku.
- **Webhook Tester**: simulasi payload landing page dan lihat hasil tiap langkah.
</details>

<details>
<summary><b>Portal Klien</b></summary>

<img src="docs/screenshots/portal.jpg" alt="Portal klien publik" width="100%">

- Buka detail klien → tombol **Portal Klien**.
- URL: `/client-portal/{uuid}` — tanpa login, hanya menampilkan nama, tanggal,
  venue, paket, rincian harga jual, termin, pembayaran, dan rundown.
- **Tidak pernah** menampilkan HPP, margin, `total_cost`, atau catatan internal.
  UUID salah/tidak ada → 404.
- Perlakukan URL ini seperti tautan rahasia: siapa pun yang memilikinya bisa
  membuka portal. Jangan sebarkan ke grup publik.
</details>

<details>
<summary><b>Panduan di Dalam Aplikasi (/panduan)</b></summary>

<img src="docs/screenshots/guide.jpg" alt="Halaman panduan penggunaan di dalam aplikasi" width="100%">

- Menu **Panduan** di sidebar berisi tutorial berbahasa santai untuk semua
  anggota tim: mulai cepat (termasuk login dan mengenal menu), tahapan klien,
  paket & vendor, uang masuk-keluar, surat & RAB, sampai presentasi & laporan.
- Istilah yang sering muncul (tahapan, termin, piutang, RAB, omzet) dijelaskan
  di kartu samping dengan kalimat sederhana.
- Halaman ini cocok dibuka oleh pengguna baru sebelum mencoba data demo.
</details>

---

## 4. Arsitektur Modular

### 4.1 Aturan inti

```text
Core ──(dipakai semua modul)──►  TIDAK PERNAH mengimpor Modules/*
Modules ──► hanya lewat kontrak/service/enum publik
DILARANG: Controller modul A memanggil Controller/Request modul B
```

1. **Modul = unit fungsional mandiri**: punya Model, Service, Controller,
   Request, Route, dan View sendiri.
2. **Controller tipis**: validasi ada di FormRequest, logika bisnis di Service,
   Model hanya relasi/scope/cast.
3. **Modul baru** cukup: buat folder di `app/Modules/{Nama}`, daftarkan di
   `config/modules.php`. `ModuleServiceProvider` memuat route-nya otomatis.
4. **Semua route admin** memakai `auth`; sebagian menambah `role:admin`.
   Otorisasi detail memakai `Gate` / `authorize()` di FormRequest.

### 4.2 Alur request

```mermaid
flowchart LR
    A[Browser] -->|HTTP| B["Routes/web.php modul"]
    B --> C["FormRequest<br>validasi + authorize"]
    C --> D["Controller tipis"]
    D --> E["Service<br>logika + DB transaction"]
    E --> F["Model Eloquent"]
    F --> G["Blade view"]
    G -->|HTML| A
    E -.->|aksi sensitif| H[("audit_logs")]
```

### 4.3 Struktur folder

```text
app/
├── Core/                          # reusable, tidak mengimpor modul
│   ├── Contracts/                 # WhatsappSender, CalendarGateway, PdfRenderer, ...
│   ├── Enums/                     # 19 enum domain
│   ├── Exceptions/                # DomainException, InvalidStatusTransition, VersionConflictException
│   ├── Http/Controllers/          # base Controller
│   ├── Http/Middleware/           # EnsureRole ('role')
│   ├── Integrations/              # implementasi default kontrak
│   ├── Models/                    # AuditLog
│   ├── Support/                   # Rupiah, Terbilang, PhoneNormalizer, RomanMonth, HtmlSanitizer
│   └── Traits/                    # Auditable, HasUuid
├── Modules/                       # 11 modul mandiri
│   ├── Auth/  Dashboard/  Leads/  Clients/  Packages/  Vendors/
│   ├── Payments/  Documents/  Spreadsheets/  Notifications/  Settings/
└── Providers/                     # AppServiceProvider, ModuleServiceProvider
config/modules.php                 # registry modul aktif
bootstrap/app.php                  # alias middleware role & webhook.apikey
bootstrap/providers.php            # daftar provider
database/                          # 28 migrasi, 24 factory, 2 seeder
resources/views/                   # 46 file Blade
public/template/                   # AdminLTE + plugin lokal (tanpa CDN)
tests/                             # Unit + Feature (Pest)
```

### 4.4 Registry modul

`config/modules.php`:

```php
'enabled' => ['Auth', 'Dashboard', 'Leads', 'Clients', 'Packages',
              'Vendors', 'Payments', 'Documents', 'Spreadsheets',
              'Notifications', 'Settings'],
```

`ModuleServiceProvider` melakukan:

- memuat `Modules/{Nama}/Routes/web.php` di grup `web`;
- memuat `Modules/{Nama}/Routes/api.php` bila ada, dengan prefix `api`;
- memuat provider modul bila ada.

---

## 5. Peta File per Modul

> **Cara membaca:** cari modul → lihat tabel → buka file yang disebut.
> Kolom *Isi / fungsi* menjelaskan method penting, bukan seluruh isi baris.

### 5.1 Core (fondasi bersama)

#### `app/Core/Enums/` — 19 enum domain

| File | Nilai / case | Helper |
|---|---|---|
| `ClientStatus.php` | `inquiry`, `meeting`, `deal`, `preparation`, `completed`, `cancelled` | `allowedTransitions()`, `canTransitionTo()`, `label()`, `isTerminal()` |
| `ClientPackageItemType.php` | `package`, `add_on`, `discount` | `label()` |
| `DocumentType.php` | `quotation`, `spk`, `invoice`, `kuitansi`, `vendor_assignment`, `permit`, `custom` | `label()`, `defaultPrefix()` |
| `DocumentStatus.php` | `draft`, `final`, `void` | `label()`, `isEditable()` |
| `LeadSource.php` | `landing_page`, `whatsapp`, `instagram`, `referral` | `label()` |
| `MeetingType.php` | `initial`, `follow_up`, `survey`, `closing`, `coordination` | `label()` |
| `MessageChannel.php` | `whatsapp`, `email`, `sms` | `label()` |
| `NotificationChannel.php` | `crm_internal`, `whatsapp`, `google_calendar`, `email` | `label()`, `isInternal()` |
| `NotificationStatus.php` | `pending`, `sent`, `failed`, `read`, `skipped` | `label()`, `isUnread()` |
| `PaymentMethod.php` | `transfer`, `cash`, `qris`, `edc`, `other` | `label()` |
| `PaymentStatus.php` | `paid`, `pending`, `void` | `label()` |
| `PaymentTermStatus.php` | `unpaid`, `partial`, `paid` | `label()`, `fromAmounts()` |
| `RundownStatus.php` | `pending`, `done`, `cancelled` | `label()` |
| `ServiceUnit.php` | `pax`, `paket`, `hari`, `unit`, `jam` | `label()` |
| `SettingType.php` | `string`, `number`, `boolean`, `json`, `encrypted`, `image_base64` | `isSecret()` |
| `SpreadsheetType.php` | `rab`, `cashflow`, `guest_list`, `seating`, `custom` | `label()` |
| `UserRole.php` | `admin`, `coordinator`, `finance` | `label()` |
| `VendorAssignmentStatus.php` | `pending`, `confirmed`, `paid`, `cancelled` | `label()` |
| `WebhookEventStatus.php` | `received`, `processed`, `duplicate`, `failed` | `label()` |

#### `app/Core/Support/` — utilitas murni

| File | Fungsi |
|---|---|
| `Rupiah.php` | `format()` → `Rp 25.000.000`; `plain()` → `25.000.000`; `parse()` → float |
| `Terbilang.php` | `convert()` angka → kata Indonesia (`satu juta rupiah`); `chunk()` internal |
| `PhoneNormalizer.php` | `normalize()` → `628…` / `null`; `isValid()` |
| `RomanMonth.php` | `from()` bulan 1–12 → `I`–`XII` (di luar rentang melempar error) |
| `HtmlSanitizer.php` | `sanitize()` membersihkan HTML dokumen: allowlist tag, buang `on*`, `javascript:`, `data:text/html` (mitigasi XSS) |

#### `app/Core/Contracts/` & `Integrations/`

| File | Fungsi |
|---|---|
| `Contracts/WhatsappSender.php` | `send(phone, message): WhatsappSendResult` |
| `Contracts/WhatsappGatewayConfig.php` | `enabled()`, `url()`, `token()`, `adminNumber()` |
| `Contracts/WhatsappSendResult.php` | DTO hasil; `sent()`, `failed()`, `skipped()` |
| `Contracts/CalendarGateway.php` | `createEvent()`, `link()` |
| `Contracts/CalendarEvent.php` | DTO event; `effectiveEnd()` |
| `Contracts/PdfRenderer.php` | `render(html, options)` |
| `Integrations/HttpWhatsappSender.php` | Implementasi HTTP gateway, timeout pendek, normalisasi nomor |
| `Integrations/LinkOnlyCalendarGateway.php` | Tidak memanggil API; hanya menghasilkan link kalender |
| `Integrations/GoogleCalendarLinkBuilder.php` | `build()`, `consultationEvent()` |
| `Integrations/PrintableHtmlRenderer.php` | Membungkus HTML dengan CSS cetak A4 |

#### `app/Core/` lainnya

| File | Fungsi |
|---|---|
| `Exceptions/DomainException.php` | `because()` — error domain dengan pesan |
| `Exceptions/InvalidStatusTransition.php` | `make()` — transisi status tidak valid |
| `Exceptions/VersionConflictException.php` | Konflik versi spreadsheet |
| `Http/Controllers/Controller.php` | Base controller seluruh modul |
| `Http/Middleware/EnsureRole.php` | `handle()` — middleware alias `role`, mendukung beberapa role |
| `Models/AuditLog.php` | `record()` + relasi `auditable()`, `user()` (polymorphic) |
| `Traits/Auditable.php` | `bootAuditable()`, `auditableActions()`, `recordAudit()`, `auditChanges()` |
| `Traits/HasUuid.php` | `bootHasUuid()` — isi UUID otomatis saat create |

### 5.2 Auth

| File | Isi / fungsi |
|---|---|
| `Modules/Auth/Models/User.php` | Cast, `isAdmin()`, `isCoordinator()`, `isFinance()`, `roleLabel()`, relasi `assignedClients()`, `receivedPayments()` |
| `Modules/Auth/Http/Controllers/LoginController.php` | `show()` form login; `store()` autentikasi + regenerate session + `last_login_at`; `destroy()` logout + invalidate |
| `Modules/Auth/Http/Requests/LoginRequest.php` | `authorize()`, `rules()` email/password, `messages()`, `attributes()` |
| `Modules/Auth/Services/RolePermissionService.php` | `allows()` membaca izin 1/0 dari `tbl_role` (cache per request) untuk gate `@can` |
| `Modules/Auth/Support/RoleDefaults.php` | Nilai awal izin 5 role; dipakai migrasi bootstrap & `RoleSeeder` |
| `Modules/Auth/Routes/web.php` | `GET/POST /login` (guest, POST `throttle:login`), `POST /logout` (auth) |
| `resources/views/auth/login.blade.php` | Halaman login + tombol isi kredensial demo |

### 5.3 Dashboard

| File | Isi / fungsi |
|---|---|
| `Modules/Dashboard/Http/Controllers/DashboardController.php` | `index()` KPI + daftar; `chartData()` omzet & lead 6 bulan |
| `Modules/Dashboard/Routes/web.php` | `GET /` → `dashboard.index` |
| `resources/views/dashboard/index.blade.php` | KPI, **grafik Chart.js**, klien/pembayaran terbaru, acara mendatang |

### 5.4 Leads (lead capture & webhook)

| File | Isi / fungsi |
|---|---|
| `Modules/Leads/Services/LeadAutomationService.php` | `handle()` — simpan klien, notifikasi, kalender, WhatsApp; tiap langkah terisolasi |
| `Modules/Leads/Http/Controllers/Api/LeadWebhookController.php` | `store()` — response 201 + `client_uuid`, `portal_url`, `calendar_url` |
| `Modules/Leads/Http/Controllers/WebhookTesterController.php` | `show()`, `run()`, `examplePayload()`, `apiKeyHint()` |
| `Modules/Leads/Http/Middleware/EnsureWebhookApiKey.php` | `handle()` — bandingkan header dengan `hash_equals()`, **fail-closed** |
| `Modules/Leads/Http/Requests/IncomingLeadRequest.php` | `authorize()`, `rules()` (nama, phone, tanggal, tamu, paket), `messages()` |
| `Modules/Leads/Models/WebhookEvent.php` | Cast, relasi `client()`, `dedupeKey()` (phone + tanggal, 10 menit) |
| `Modules/Leads/Routes/api.php` | `POST /v1/leads/incoming` + `throttle:lead-webhook` + `webhook.apikey` |
| `Modules/Leads/Routes/web.php` | `GET/POST /webhook-tester` (auth + `role:admin`) |
| `resources/views/leads/webhook-tester.blade.php` | Form simulasi payload + hasil tiap langkah |

### 5.5 Clients

| File | Isi / fungsi |
|---|---|
| `Modules/Clients/Services/ClientService.php` | `create()`, `update()`, `transitionTo()` (validasi pipeline + riwayat), `recalculateTotals()` |
| `Modules/Clients/Http/Controllers/ClientController.php` | `index()` filter/cari, `create()`, `edit()`, `store()`, `show()` workspace, `update()`, `destroy()`, `transition()` |
| `Modules/Clients/Http/Controllers/ClientPortalController.php` | `show($uuid)` — data aman untuk portal, tanpa HPP/margin, pembayaran void dikecualikan |
| `Modules/Clients/Http/Controllers/MeetingController.php` | `store()`, `update()`, `destroy()` meeting klien |
| `Modules/Clients/Http/Controllers/RundownController.php` | `store()`, `update()`, `destroy()` rundown hari-H |
| `Modules/Clients/Http/Controllers/GuestController.php` | `store()`, `update()`, `destroy()` daftar tamu |
| `Modules/Clients/Http/Controllers/ClientVendorController.php` | `store()`, `update()`, `destroy()` penugasan vendor |
| `Modules/Clients/Http/Requests/*.php` | 11 FormRequest: `Store/UpdateClient`, `TransitionClient`, `Store/UpdateMeeting`, `Store/UpdateRundown`, `Store/UpdateGuest`, `Store/UpdateClientVendor` — masing-masing `authorize()`, `rules()`, `messages()` |
| `Modules/Clients/Models/Client.php` | 15 relasi, cast status/sumber/tanggal, `fullName()`, `portalUrl()`, `totalPaid()`, `outstandingBalance()`, `hasStatus()`, scope `search/status/assignedTo/upcomingWeddings` |
| `Modules/Clients/Models/ClientPackageItem.php` | Snapshot item; `recalculateTotals()` |
| `Modules/Clients/Models/ClientVendor.php` | Penugasan vendor; `remainingPayable()` |
| `Modules/Clients/Models/ClientStatusHistory.php` | Riwayat transisi + `changedBy()` |
| `Modules/Clients/Models/ClientGuest.php` | Tamu + cast RSVP |
| `Modules/Clients/Models/Meeting.php` | Jadwal meeting + `createdBy()` |
| `Modules/Clients/Models/Rundown.php` | Susunan acara + `vendor()` |
| `Modules/Clients/Routes/web.php` | Resource klien + sub-resource meeting/rundown/guest/vendor; portal publik `whereUuid` |
| `resources/views/clients/index.blade.php` | Daftar klien, pencarian/filter |
| `resources/views/clients/create.blade.php` | Halaman tambah klien |
| `resources/views/clients/edit.blade.php` | Halaman ubah klien |
| `resources/views/clients/form.blade.php` | Partial form bersama |
| `resources/views/clients/show.blade.php` | Workspace 360° (banyak tab) |
| `resources/views/clients/portal.blade.php` | Portal publik tanpa layout admin |

### 5.6 Packages & Service Items

| File | Isi / fungsi |
|---|---|
| `Modules/Packages/Services/PackageService.php` | `saveItems()` builder, `recalculate()` HPP/jual/margin, `applyToClient()` snapshot, `addClientItem()`, `removeClientItem()` |
| `Modules/Packages/Http/Controllers/PackageController.php` | CRUD paket, `saveItems()`, `applyToClient()`, `activeServiceItems()`, `uniqueSlug()` |
| `Modules/Packages/Http/Controllers/ServiceItemController.php` | CRUD item layanan; `categories()` |
| `Modules/Packages/Http/Controllers/ClientPackageItemController.php` | `update()`, `destroy()`, `guardOwnership()` (item harus milik klien) |
| `Modules/Packages/Http/Requests/*.php` | 7 FormRequest: store/update paket, item, item klien, apply paket, simpan builder |
| `Modules/Packages/Models/Package.php` | Relasi items/clients; `margin()`, `marginPercent()` |
| `Modules/Packages/Models/PackageItem.php` | `effectiveSellingPrice()`, `effectiveCostPrice()`, `lineTotal()` |
| `Modules/Packages/Models/ServiceItem.php` | Relasi vendor/paket/klien; `margin()` |
| `Modules/Packages/Events/ClientPackageChanged.php` | Event perubahan paket klien (hook RAB) |
| `Modules/Packages/Routes/web.php` | Resource paket/service-item + route item klien & apply |
| `resources/views/packages/{index,create,edit,form,show}.blade.php` | Daftar, form, builder item, detail & margin |
| `resources/views/service-items/{index,create,edit,form}.blade.php` | Katalog item layanan |

### 5.7 Vendors

| File | Isi / fungsi |
|---|---|
| `Modules/Vendors/Http/Controllers/VendorController.php` | `index()`, `create()`, `store()`, `edit()`, `update()`, `destroy()` |
| `Modules/Vendors/Http/Controllers/VendorCategoryController.php` | CRUD kategori + `uniqueSlug()` |
| `Modules/Vendors/Http/Requests/*.php` | 4 FormRequest store/update vendor & kategori |
| `Modules/Vendors/Models/Vendor.php` | Relasi kategori/service item/penugasan/pengeluaran |
| `Modules/Vendors/Models/VendorCategory.php` | Relasi `vendors()` |
| `Modules/Vendors/Routes/web.php` | Resource vendor & vendor-categories |
| `resources/views/vendors/{index,create,edit,form}.blade.php` | CRUD vendor |
| `resources/views/vendor-categories/{index,create,edit,form}.blade.php` | CRUD kategori |

### 5.8 Payments (pembayaran, termin, pengeluaran)

| File | Isi / fungsi |
|---|---|
| `Modules/Payments/Services/PaymentService.php` | `record()` (invoice + event), `void()`, `recalculateTerm()`, `nextInvoiceNumber()` |
| `Modules/Payments/Http/Controllers/PaymentController.php` | `index()` rekap, `store()`, `update()`, `destroy()`, `voidPayment()` |
| `Modules/Payments/Http/Controllers/PaymentTermController.php` | `store()`, `update()`, `destroy()` termin |
| `Modules/Payments/Http/Controllers/ExpenseController.php` | CRUD pengeluaran; `categories()` |
| `Modules/Payments/Http/Requests/*.php` | 6 FormRequest pembayaran/termin/pengeluaran |
| `Modules/Payments/Models/Payment.php` | Relasi klien/termin/penerima |
| `Modules/Payments/Models/PaymentTerm.php` | `remainingAmount()`, `progressPercent()` |
| `Modules/Payments/Models/Expense.php` | Relasi klien/vendor/pencatat |
| `Modules/Payments/Events/PaymentRecorded.php` | Event pembayaran tercatat |
| `Modules/Payments/Listeners/NotifyPaymentRecorded.php` | `handle()` — catat notifikasi & kirim WA bila aktif |
| `Modules/Payments/Routes/web.php` | Route pembayaran, termin, expenses |
| `resources/views/payments/index.blade.php` | Rekap kas, invoice, void |
| `resources/views/expenses/{index,create,edit,form}.blade.php` | CRUD pengeluaran |

### 5.9 Documents

| File | Isi / fungsi |
|---|---|
| `Modules/Documents/Services/DocumentNumberGenerator.php` | `next()` → `NNN/PREFIX/ROMAN/YEAR`, aman race via `document_sequences` |
| `Modules/Documents/Services/DocumentParserService.php` | `parse()`, `buildContext()`, `unknownTags()`, builder tabel item & termin |
| `Modules/Documents/Http/Controllers/DocumentTemplateController.php` | CRUD template + **sanitasi body** + slug unik |
| `Modules/Documents/Http/Controllers/GeneratedDocumentController.php` | `index()`, `show()`, `store()` generate, `update()` draft, `finalize()`, `print()` (HTML cetak, disanitasi) |
| `Modules/Documents/Http/Requests/*.php` | 4 FormRequest template & dokumen |
| `Modules/Documents/Models/DocumentTemplate.php` | `effectivePrefix()`, relasi createdBy/generatedDocuments |
| `Modules/Documents/Models/GeneratedDocument.php` | `isEditable()`, relasi template/client/createdBy |
| `Modules/Documents/Models/DocumentSequence.php` | Counter nomor per prefix/periode |
| `Modules/Documents/Routes/web.php` | Resource template + route dokumen (generate, finalize, print) |
| `resources/views/document-templates/{index,create,edit,form}.blade.php` | CRUD template + editor HTML |
| `resources/views/documents/{index,show}.blade.php` | Daftar dokumen & preview/finalisasi |

### 5.10 Spreadsheets

| File | Isi / fungsi |
|---|---|
| `Modules/Spreadsheets/Services/SpreadsheetService.php` | `saveGrid()` — simpan data, naikkan versi, catat revisi, tolak versi usang |
| `Modules/Spreadsheets/Http/Controllers/SpreadsheetController.php` | `index()`, `create()`, `store()`, `show()`, `saveData()` (JSON), `destroy()` |
| `Modules/Spreadsheets/Http/Requests/*.php` | 2 FormRequest buat sheet & simpan data |
| `Modules/Spreadsheets/Models/Spreadsheet.php` | Cast grid, versi; relasi client/createdBy/revisions |
| `Modules/Spreadsheets/Models/SpreadsheetRevision.php` | Snapshot revisi + `changedBy()` |
| `Modules/Spreadsheets/Routes/web.php` | CRUD + `PUT /spreadsheets/{id}/data` |
| `resources/views/spreadsheets/index.blade.php` | Daftar sheet |
| `resources/views/spreadsheets/create.blade.php` | Form sheet baru |
| `resources/views/spreadsheets/show.blade.php` | Grid contenteditable + auto-save + badge versi |

### 5.11 Notifications

| File | Isi / fungsi |
|---|---|
| `Modules/Notifications/Services/NotificationService.php` | `log()`, `markRead()`, `markAllRead()`, `unreadCount()`, `retry()`, `notifyWhatsapp()` |
| `Modules/Notifications/Http/Controllers/NotificationController.php` | `index()`, `markRead()`, `markAllRead()`, `retry()` |
| `Modules/Notifications/Models/NotificationLog.php` | Scope `unread/channel/hasEvent`, relasi klien |
| `Modules/Notifications/Models/MessageTemplate.php` | `forChannel()`, `resolve()`, `render()` |
| `Modules/Notifications/Models/MessageTemplateRenderer.php` | `render()` escape nilai + trusted keys, `unknownTags()`, `trusted()` |
| `Modules/Notifications/Routes/web.php` | Daftar, tandai baca, tandai semua, kirim ulang |
| `resources/views/notifications/index.blade.php` | Riwayat notifikasi + aksi |

### 5.12 Settings

| File | Isi / fungsi |
|---|---|
| `Modules/Settings/Services/SettingService.php` | `get()`, `set()`, `group()`, `secret()`, `webhookApiKey()`, `rotateApiKey()`, encode/decode + decrypt aman |
| `Modules/Settings/Http/Controllers/SettingController.php` | `index()`, `update()`, `rotateApiKey()`, `testWhatsapp()` |
| `Modules/Settings/Http/Requests/UpdateSettingsRequest.php` | Whitelist key per grup, validasi skin/aksen/email/URL |
| `Modules/Settings/Models/Setting.php` | Cast value by type, `updatedBy()` |
| `Modules/Settings/Support/Appearance.php` | Daftar skin/aksen, `sidebarSkin()`, `accentColor()`, `accentCss()`, validasi whitelist |
| `Modules/Settings/Support/WhatsappGatewayConfig.php` | Implementasi kontrak konfigurasi WA dari tabel settings |
| `Modules/Settings/Routes/web.php` | Binding `WhatsappGatewayConfig` + route settings (auth + `role:admin`) |
| `resources/views/settings/index.blade.php` | Form pengaturan + tes WA + rotasi API key |

### 5.13 Providers, config & bootstrap

| File | Isi / fungsi |
|---|---|
| `app/Providers/AppServiceProvider.php` | `register()` binding kontrak + factory naming; `boot()` gate, rate limiter, listener; `registerGates()`, `registerRateLimiters()`, `registerListeners()` |
| `app/Providers/ModuleServiceProvider.php` | `boot()` muat route modul; `modules()`, `loadModuleRoutes()` |
| `config/modules.php` | Daftar modul aktif |
| `bootstrap/app.php` | Alias `role` & `webhook.apikey`, render JSON untuk `api/*` |
| `bootstrap/providers.php` | Daftar provider aplikasi |
| `routes/web.php` | Sengaja kosong — semua route ada di modul |
| `routes/console.php` | Command contoh `inspire` (tempat menambah command/scheduler) |

### 5.14 Database

| Folder | Isi |
|---|---|
| `database/migrations/` | **28 file** — 25 tabel bisnis + `users` + tabel framework (`cache`, `jobs`, `sessions`), urutan timestamp ketat |
| `database/factories/` | **24 factory**, 1 model = 1 factory (state `admin()`, `coordinator()`, `finance()`) |
| `database/seeders/DatabaseSeeder.php` | Entry point seeding |
| `database/seeders/DemoDataSeeder.php` | 3 user, 5 klien, paket, vendor, termin, pembayaran, template, notifikasi, API key |

### 5.15 View global & aset

| File | Isi |
|---|---|
| `resources/views/layouts/app.blade.php` | Shell AdminLTE: CSS, aksen, animasi, flash → SweetAlert2, JS global |
| `resources/views/partials/navbar.blade.php` | Navbar, lonceng notifikasi, menu user |
| `resources/views/partials/sidebar.blade.php` | Menu per role, skin dari Settings |
| `resources/views/welcome.blade.php` | Halaman bawaan Laravel, tidak dipakai route aplikasi |
| `public/template/dist/` | `adminlte.min.css`, `adminlte.min.js` |
| `public/template/plugins/jquery/` | jQuery |
| `public/template/plugins/bootstrap/` | Bootstrap 4 bundle |
| `public/template/plugins/fontawesome-free/` | Ikon Font Awesome |
| `public/template/plugins/overlay-scrollbars/` | Scrollbar sidebar |
| `public/template/plugins/sweetalert2/` | SweetAlert2 CSS + JS |
| `public/template/plugins/chartjs/` | Chart.js UMD |
| `public/template/plugins/turbo/` | Aset Turbo (belum diaktifkan di layout) |

---

## 6. Panduan Kustomisasi

> **Aturan emas:** cari dulu di [§5](#5-peta-file-per-modul). Jangan mengedit
> migrasi lama yang sudah dijalankan; buat migrasi baru.

### 6.1 Menambah modul baru

Contoh modul `Catering`:

1. Buat `app/Modules/Catering/` dengan struktur:
   `Models/`, `Services/`, `Http/Controllers/`, `Http/Requests/`, `Routes/web.php`.
2. Tambahkan `'Catering'` ke `config/modules.php`.
3. Buat migrasi: `php artisan make:migration create_caterings_table`.
4. Buat model + factory + (opsional) seeder.
5. Tambahkan menu di `resources/views/partials/sidebar.blade.php` dengan `@can`.
6. Tambahkan route di `Routes/web.php` modul, gunakan middleware `auth`.
7. Tambahkan test di `tests/Feature/` dan URL ke `PageSmokeTest`.

Tidak perlu menyentuh `app/Core`, modul lain, atau `bootstrap/app.php`.

### 6.2 Menambah kolom / field

1. `php artisan make:migration add_{kolom}_to_{tabel}_table`.
2. Tambahkan kolom ke `$fillable` dan `casts()` model terkait.
3. Tambahkan validasi di FormRequest (bukan di controller).
4. Tambahkan input di view form + tampilkan di index/show.
5. Tambahkan factory state bila perlu; jalankan test modul.

### 6.3 Menambah / mengubah status pipeline

1. Tambahkan case di `app/Core/Enums/ClientStatus.php`.
2. Perbarui `allowedTransitions()`, `label()`, `isTerminal()`.
3. Perbarui pilihan status di `resources/views/clients/show.blade.php`
   (biasanya sudah otomatis dari enum) dan seeder bila perlu.
4. Jalankan `PipelineAndRbacTest`.

### 6.4 Menambah role atau gate

1. Tambahkan case di `app/Core/Enums/UserRole.php` + `label()`.
2. Definisikan gate baru di `AppServiceProvider::registerGates()`.
3. Gunakan `@can` di view dan `$this->authorize()` / `Gate::allows()` di server.
4. Tambahkan middleware `role:nama_role` pada route bila perlu.
5. Update seeder demo + test RBAC.

### 6.5 Mengubah tampilan

| Ingin mengubah | File |
|---|---|
| Skin sidebar / warna aksen | **Pengaturan → Tampilan** (disimpan di tabel `settings`) |
| Layout shell, footer, CSS global | `resources/views/layouts/app.blade.php` |
| Menu sidebar | `resources/views/partials/sidebar.blade.php` |
| Navbar / lonceng | `resources/views/partials/navbar.blade.php` |
| Halaman modul | `resources/views/{modul}/*.blade.php` |
| Style khusus halaman | `@push('styles')` di view halaman |
| Script khusus halaman | `@push('scripts')` di view halaman |
| Warna default | `Appearance::DEFAULT_ACCENT` |
| Daftar skin/aksen | `Modules/Settings/Support/Appearance.php` (`SKINS_DARK`, `SKINS_LIGHT`, `accents()`) |

### 6.6 Mengubah logika bisnis

| Ingin mengubah | File |
|---|---|
| Aturan transisi pipeline | `Core/Enums/ClientStatus.php` + `Clients/Services/ClientService.php` |
| Snapshot harga paket | `Packages/Services/PackageService.php` (`applyToClient`) |
| Rumus margin | `Packages/Services/PackageService.php` (`recalculate`) |
| Penomoran invoice | `Payments/Services/PaymentService.php` (`nextInvoiceNumber`) |
| Format nomor surat | `Documents/Services/DocumentNumberGenerator.php` |
| Merge tag surat | `Documents/Services/DocumentParserService.php` (`buildContext`) |
| Perhitungan omzet/piutang | `Dashboard/Http/Controllers/DashboardController.php` |
| Format Rupiah/terbilang | `Core/Support/Rupiah.php`, `Terbilang.php` |

### 6.7 Integrasi WhatsApp / Calendar / PDF

- **Kontrak**: `app/Core/Contracts/`.
- **Implementasi default**: `app/Core/Integrations/`.
- **Binding**: `AppServiceProvider::register()` (WA, Calendar, PDF) dan
  `Modules/Settings/Routes/web.php` (konfigurasi WA).
- Untuk mengganti implementasi, buat class baru yang mengimplementasikan kontrak,
  lalu ubah binding. Logika bisnis tidak perlu diubah.
- Saat ini WhatsApp dikirim via HTTP gateway sederhana, kalender memakai link
  "Add to Google Calendar", dan PDF memakai HTML siap cetak.

### 6.8 Mengubah data demo

Edit `database/seeders/DemoDataSeeder.php`, lalu:

```bash
php artisan migrate:fresh --seed
```

### 6.9 Yang sebaiknya **tidak** diubah

- Mengedit migrasi yang sudah pernah dijalankan di production.
- Menaruh logika bisnis di controller atau model.
- Memanggil controller/request modul lain langsung.
- Menambahkan CDN eksternal (aplikasi dirancang offline/intranet).
- Menonaktifkan `HtmlSanitizer` pada konten dokumen.
- Mengubah `webhook_api_key` lewat form biasa (hanya lewat rotasi).

---

## 7. UI, Library & Animasi

Semua aset **lokal di `public/template/`** — tidak ada CDN, aman untuk intranet.

### 7.1 Library yang dipakai

| Library | Lokasi | Dipakai untuk |
|---|---|---|
| AdminLTE 3.2 | `public/template/dist/` | Shell layout, sidebar, navbar, card |
| Bootstrap 4 | `plugins/bootstrap/` | Grid, form, modal, dropdown |
| jQuery | `plugins/jquery/` | Diperlukan AdminLTE |
| Font Awesome 5 | `plugins/fontawesome-free/` | Ikon |
| OverlayScrollbars | `plugins/overlay-scrollbars/` | Scrollbar sidebar |
| **SweetAlert2** | `plugins/sweetalert2/` | Notifikasi flash, konfirmasi aksi, toast |
| **Chart.js** | `plugins/chartjs/` | Grafik omzet & lead di dashboard |
| **CSS animations** | `<style>` di layout | Fade-up halaman, hover card, transisi tabel/tombol/sidebar |

### 7.2 SweetAlert2

**A. Flash message otomatis** — controller cukup:

```php
session()->flash('success', 'Data berhasil disimpan.');
session()->flash('error', 'Terjadi kesalahan.');
```

Layout akan menampilkan toast di kanan atas.

**B. Konfirmasi form** — tambahkan `data-confirm` pada `<form>`:

```blade
<form action="{{ route('vendors.destroy', $vendor) }}" method="POST"
      data-confirm="Hapus vendor ini?">
    @csrf
    @method('DELETE')
    <button class="btn btn-sm btn-danger">Hapus</button>
</form>
```

Handler global di `layouts/app.blade.php` mencegah submit, menampilkan dialog,
lalu mengirim ulang form setelah dikonfirmasi. Tidak perlu `onsubmit="confirm()"`.

**C. Dialog manual:**

```js
Swal.fire({ title: 'Judul', text: 'Pesan', icon: 'info' });
```

### 7.3 Chart.js

Contoh grafik ada di `resources/views/dashboard/index.blade.php`:

- data disiapkan controller (`chartData()`),
- dikirim ke view dengan `@json`,
- canvas `<canvas id="revenue-chart">` di dalam `.chart-box`,
- script diletakkan di `@push('scripts')` agar berjalan setelah Chart.js dimuat.

Menambah grafik baru:

```blade
@push('scripts')
<script>
    new Chart(document.getElementById('chart-saya'), {
        type: 'doughnut',
        data: { labels: ['A', 'B'], datasets: [{ data: [10, 20] }] }
    });
</script>
@endpush
```

### 7.4 Animasi

Didefinisikan di blok `<style>` `layouts/app.blade.php`:

- `crm-fade-up` — konten halaman muncul halus;
- `.card-animate:hover` — card terangkat saat hover;
- transisi `background-color` pada baris tabel dan item sidebar;
- `.swal2-popup` sudut membulat;
- `prefers-reduced-motion: reduce` mematikan animasi bagi pengguna yang
  mengaktifkan pengurangan gerak.

### 7.5 Menambah aset library baru

1. Letakkan file di `public/template/plugins/{nama}/`.
2. Tambahkan `<link>` di `<head>` atau `<script>` sebelum `@stack('scripts')`
   pada `layouts/app.blade.php`.
3. Jangan memakai URL CDN agar tetap bisa jalan offline.

---

## 8. Alur Bisnis & Diagram

### 8.1 Lead → lunas

```mermaid
flowchart TD
    S1["Landing Page / WhatsApp / IG / Referral"] -->|POST /api/v1/leads/incoming| P1
    subgraph M1["M1 — Lead Capture"]
        P1[Proses webhook] -->|duplikat?| DUP["abaikan 10 menit"]
        P1 -->|baru| C1[("clients status: inquiry")]
        P1 --> N1[("notification_logs")]
        P1 --> W1[("webhook_events")]
    end
    C1 --> P2{Pipeline}
    P2 -->|Meeting| C2[("meeting")]
    P2 -->|Deal| C3[("deal")]
    C3 --> S2[Pilih paket]
    S2 --> SNAP[("client_package_items snapshot")]
    C3 --> TERMS[("payment_terms")]
    TERMS --> PAY[("payments paid + invoice")]
    PAY --> DOC[("generated_documents")]
    SNAP --> RAB[("spreadsheets + revisions")]
    SNAP --> VEND[("client_vendors")]
    VEND --> EXP[("expenses")]
    PAY --> DASH["Dashboard KPI"]
    EXP --> DASH
    DASH --> PORTAL["Portal Klien /client-portal/{uuid}"]
```

### 8.2 Autentikasi & RBAC

```mermaid
flowchart TD
    A["POST /login"] --> B{"Email + password cocok?"}
    B -->|tidak| A
    B -->|ya| C["regenerate session"]
    C --> D["Dashboard"]
    D --> E{Middleware auth + Gate}
    E -->|admin| F["Semua + Settings"]
    E -->|coordinator| G["Klien, Vendor, Dokumen, Rundown"]
    E -->|finance| H["Pembayaran, Pengeluaran, Spreadsheet"]
    E -->|tanpa hak| X["403"]
```

### 8.3 ERD ringkas

26 tabel domain (kamus kolom lengkap di [`prd.md` §C2](prd.md)):

```text
users ──< clients ──< client_status_histories
                 ├──< client_package_items >── service_items
                 ├──< client_vendors >── vendors >── vendor_categories
                 ├──< clients_guests / meetings / rundowns
                 ├──< payment_terms ──< payments
                 ├──< expenses >── vendors
                 ├──< generated_documents >── document_templates
                 ├──< spreadsheets ──< spreadsheet_revisions
                 └──< notification_logs / webhook_events
packages ──< package_items >── service_items
document_templates ──< document_sequences
settings, audit_logs
```

---

## 9. Laporan Testing Aplikasi

### 9.1 Lingkungan & perintah

| Item | Nilai |
|---|---|
| Tanggal | 16 Desember 2026 |
| PHP | 8.5.12 (NTS, Windows) |
| Laravel | 13.17 |
| Database test | SQLite `:memory:` + `RefreshDatabase` |
| Framework test | Pest 5 |
| Perintah | `php -d extension=pdo_sqlite vendor/bin/pest` |
| Pint | `vendor/bin/pint --dirty --format agent` → **passed** |

> Di Windows/Laragon, ekstensi `pdo_sqlite` bisa belum aktif di `php.ini`.
> Flag `-d extension=pdo_sqlite` memuatnya tanpa mengubah konfigurasi global.
> Di Linux/macOS cukup `vendor/bin/pest`.

### 9.2 Hasil

```text
Tests:    169 passed (603 assertions)
Duration: 53.63s (run 16 Desember 2026; run dingin bisa ±80 dtk)
Blade:    view:cache berhasil mengompilasi seluruh template
Pint:     passed
```

**Tidak ada test yang gagal, di-skip, atau error.**

### 9.3 Cakupan per file

| File test | Yang diverifikasi |
|---|---|
| `AuthFlowTest` | Login valid/salah, logout, tiga kredensial demo |
| `PipelineAndRbacTest` | Transisi pipeline valid/tidak valid, pembatasan role admin/coordinator/finance |
| `LeadWebhookTest` | Webhook sukses, API key salah, validasi 422, duplikat, rate limit |
| `PageSmokeTest` | Semua halaman GET utama (dashboard, klien, paket, vendor, pembayaran, dokumen, spreadsheet, pengaturan, notifikasi, portal) merender 200 |
| `ClientsCrudTest` | CRUD klien + filter + transisi status |
| `PackagesCrudTest` | Paket, builder item, snapshot, margin |
| `ServiceItemsCrudTest` | CRUD item layanan + SKU unik |
| `VendorsCrudTest` | CRUD vendor + validasi kategori |
| `VendorCategoriesCrudTest` | CRUD kategori + proteksi penghapusan |
| `PaymentsCrudTest` | Pembayaran, termin, invoice, void, pengeluaran |
| `ExpensesCrudTest` | CRUD pengeluaran |
| `DocumentsCrudTest` | Generate dokumen, finalisasi, print |
| `DocumentTemplatesCrudTest` | CRUD template + merge tag |
| `SpreadsheetsCrudTest` | Simpan grid, revisi, konflik versi |
| `NotificationsTest` | Daftar, tandai baca, retry |
| `SettingsCrudTest` | Simpan pengaturan, enkripsi token, rotasi API key, tes WA tanpa nomor |
| `MobileNavigationTest` | Bottom nav mobile, panel Lainnya per role, navbar `fixed-top`, tinggi konten-sidebar sejajar, swipe kanan drawer |
| `AccountManagementTest` | Pengelolaan akun (buat/ubah PIC & Koordinator), reset password, akun nonaktif, izin `tbl_role` 1/0 |
| `AgendaKanbanTest` | Papan kanban agenda per project, pindah kolom tanpa mengubah status klien, isolasi antar-project |
| `DashboardPresentationTest` | Presentasi bisnis, ganti rentang bulan, identitas perusahaan, cetak PDF, aset PWA |
| `CoreSupportTest` (Unit) | Rupiah, Terbilang, PhoneNormalizer, RomanMonth, **HtmlSanitizer**, transisi enum |

### 9.4 Apakah sudah sesuai PRD?

**Kesimpulan: MVP demo sudah berjalan end-to-end dan seluruh fitur inti
terverifikasi otomatis. Beberapa item PRD sengaja belum diimplementasikan.**

| Area | Status | Catatan |
|---|---|---|
| Auth, RBAC, layout, database | ✅ Sesuai | 5 role dengan izin 1/0 di `tbl_role`, gate per modul, 28 migrasi |
| Lead capture + webhook + tester | ✅ Sesuai | Dedupe, rate limit, notifikasi |
| Pipeline & riwayat status | ✅ Sesuai | Transisi tidak valid ditolak |
| Paket, snapshot, margin | ✅ Sesuai | Harga klien tidak ikut berubah |
| Vendor & penugasan | ✅ Sesuai | — |
| Termin, invoice, void, kas | ✅ Sesuai | Invoice unik otomatis |
| Dokumen & penomoran | ✅ Sesuai | Finalisasi mengunci |
| Spreadsheet RAB | 🟡 Sebagian | Grid + auto-save + versi; **belum** formula & import/export XLSX |
| Notifikasi & retry | ✅ Sesuai | Log channel + kirim ulang |
| Settings & tampilan | ✅ Sesuai | WA test; **belum** tes koneksi Google Calendar |
| Portal klien | ✅ Sesuai | Tanpa HPP/margin |
| Sinkron Google Calendar | ❌ Belum | Hanya link "Add to Calendar" |
| Pengingat jatuh tempo WA otomatis | ❌ Belum | Belum ada scheduler/command |
| PDF server-side (dompdf) | ❌ Belum | Memakai HTML siap cetak |
| Deploy Vercel | ❌ Belum | Belum ada `vercel.json` / `api/index.php` |

Item di luar MVP (multi-tenant, e-signature, mobile app, akuntansi penuh)
memang tidak termasuk ruang lingkup.

### 9.5 Bug yang diperbaiki pada rilis ini

| Bug | Dampak | Perbaikan | Bukti |
|---|---|---|---|
| KPI **Total Masuk / Total Keluar / Piutang** di halaman Pembayaran selalu `Rp 0` | Admin salah membaca rekap kas | Controller kini menghitung pembayaran `paid`, total `expenses`, dan piutang klien | `PaymentsCrudTest` — "KPI rekap kas menghitung pembayaran lunas dan pengeluaran" |
| Pembayaran `void` muncul di **Pembayaran Terbaru** dashboard | Data lama seolah masih sah | Query dashboard mengecualikan status `void` | Smoke test dashboard + query review |
| Pembayaran `void` muncul di **riwayat portal klien** | Klien melihat pembayaran yang sudah dibatalkan | Query portal memfilter `status != void` | Review kode + smoke portal |
| Anchor "Tandai semua dibaca" menunjuk route POST lewat `href` | 405 bila JavaScript gagal | `href="#"` + submit form POST ber-CSRF | Review kode |
| Body template & konten dokumen bisa berisi `<script>` | Stored XSS | `HtmlSanitizer` di simpan, render, dan cetak | `CoreSupportTest` — 2 test sanitizer |
| Portal publik tanpa batas akses | Enumerasi UUID / abuse | `throttle:60,1` pada route portal | Route review |

### 9.6 Batasan pengujian

- Test berjalan di SQLite in-memory; perilaku MySQL/PostgreSQL yang sangat
  spesifik (collation, DDL) tidak diuji.
- Tidak ada browser/E2E test (Playwright/Dusk), sehingga tampilan visual,
  grafik, dan animasi tidak diverifikasi otomatis.
- Integrasi eksternal (WhatsApp gateway nyata, Google API) di-fake atau tidak
  diaktifkan.
- Test keamanan bersifat *code review* + unit test sanitizer, bukan pentest
  black-box dengan tools eksternal.

---

## 10. Laporan Keamanan (Pentest Manual)

### 10.1 Ruang lingkup & metode

- **Metode**: review kode manual (route → middleware → FormRequest → controller
  → service → view), pencarian pola berisiko (`{!! !!}`, `raw`, `eval`, query
  mentah, upload, secret), dan verifikasi lewat test suite.
- **Tanggal**: 11 Desember 2026.
- **Batasan**: bukan pentest black-box; tidak ada scanning tools, uji beban,
  atau eksploitasi terhadap server produksi. Aplikasi berjalan lokal.

### 10.2 Ringkasan temuan

| ID | Temuan | Tingkat | Status |
|---|---|---|---|
| SEC-01 | **Stored XSS** pada body template dokumen & konten dokumen (`{!! !!}` tanpa sanitasi) | 🔴 Tinggi | ✅ **Diperbaiki** |
| SEC-02 | Halaman cetak dokumen merender konten mentah (jalur XSS kedua) | 🔴 Tinggi | ✅ **Diperbaiki** |
| SEC-03 | Portal klien menampilkan pembayaran `void` sebagai riwayat pembayaran | 🟠 Sedang | ✅ **Diperbaiki** |
| SEC-04 | Anchor "Tandai semua dibaca" menunjuk route POST lewat `href` GET | 🟡 Rendah | ✅ **Diperbaiki** |
| SEC-05 | Tidak ada Content-Security-Policy / security headers | 🟡 Rendah | ⚠️ Terbuka (rekomendasi) |
| SEC-06 | Belum ada 2FA untuk akun admin | 🟡 Rendah | ⚠️ Terbuka (rekomendasi) |
| SEC-07 | Portal publik hanya dilindungi UUID, rawan enumerasi/abuse | 🟠 Sedang | ✅ **Diperbaiki** (throttle 60/menit) |
| SEC-08 | API key baru ditampilkan lewat flash session | 🟡 Rendah | ⚠️ Diterima (hanya admin, sekali) |
| SEC-09 | `APP_DEBUG=true` pada `.env` lokal | ℹ️ Info | ⚠️ Checklist produksi |

### 10.3 Detail perbaikan

#### SEC-01 / SEC-02 — Stored XSS dokumen

**Masalah:** body template dapat diisi HTML oleh semua role (`documents.manage`
= semua role), lalu dirender dengan `{!! $document->content !!}`. Payload
`<script>` atau `<img onerror=...>` dapat mencuri sesi pengguna lain.

**Perbaikan:**

- Tambah `app/Core/Support/HtmlSanitizer.php`:
  - allowlist tag surat (tabel, heading, paragraf, list, image, dsb.);
  - membuang tag berbahaya (`script`, `style`, `iframe`, `object`, `form`, ...);
  - membuang atribut `on*`, `srcdoc`, `formaction`;
  - menolak URL `javascript:` / `vbscript:` / `data:text/html`;
  - mengizinkan `data:image/(png|jpeg|gif|webp);base64`.
- Sanitasi diterapkan **tiga lapis**:
  1. saat simpan template (`DocumentTemplateController@store/update`);
  2. saat simpan/ubah konten dokumen (`GeneratedDocumentController`);
  3. saat render (`documents/show.blade.php`) dan cetak
     (`GeneratedDocumentController@print`).
- Test unit ditambahkan di `tests/Unit/CoreSupportTest.php`.

#### SEC-03 — Pembayaran void di portal

Query portal sekarang memuat `payments` dengan filter `status != void` dan
urutan `paid_at`, sehingga riwayat yang dibatalkan tidak tampil sebagai
pembayaran sah.

#### SEC-04 — Anchor notifikasi

`href` diubah menjadi `#`; aksi tetap mengirim form POST berisi CSRF. Tidak ada
lagi request GET ke route POST saat JavaScript gagal.

#### SEC-07 — Rate limit portal klien

Route portal publik sekarang memakai `throttle:60,1` (60 request/menit/IP),
sehingga percobaan menebak UUID atau pengambilan data massal dibatasi.
UUID tetap menjadi rahasia utama; tautan portal diperlakukan seperti token.

### 10.4 Kontrol keamanan yang diverifikasi

| Kontrol | Bukti |
|---|---|
| CSRF | Semua form POST/PUT/DELETE memakai `@csrf`; middleware web Laravel aktif |
| Autentikasi | Password bcrypt, session regenerate saat login, logout invalidate |
| Brute force | `throttle:login` 5 percobaan/menit per email+IP |
| Otorisasi | Gate per modul + middleware `role`; test RBAC lulus |
| Webhook | `hash_equals()` + fail-closed bila key kosong; throttle 30/menit/IP |
| Secret | Token WA & JSON Google disimpan tipe `encrypted`; API key hanya lewat rotasi |
| XSS merge tag | Nilai pengguna di-escape `e()`; hanya tabel internal yang trusted |
| XSS dokumen | `HtmlSanitizer` di simpan + render + cetak |
| Mass assignment | `$fillable` eksplisit di semua model |
| SQL injection | Eloquent/query builder dengan binding; tidak ada `DB::raw` dari input |
| IDOR | Item paket klien dicek kepemilikannya (`guardOwnership`); route model binding |
| Data portal | Hanya harga jual; HPP/margin/total_cost tidak dikirim; throttle 60/menit |
| Soft delete | Tabel transaksional memakai soft delete |
| Audit | Aksi sensitif dicatat di `audit_logs` |

### 10.5 Rekomendasi sebelum produksi

1. Set `APP_ENV=production`, `APP_DEBUG=false`, dan `APP_URL` HTTPS.
2. Ganti seluruh password demo, rotasi API key, aktifkan `SESSION_ENCRYPT=true`.
3. Tambahkan security headers (CSP, `X-Frame-Options`, `Referrer-Policy`,
   `X-Content-Type-Options`) lewat middleware.
4. Pertimbangkan 2FA untuk admin dan pencatatan akses portal klien.
5. Batasi akses `/webhook-tester` dan `/settings` di level jaringan bila perlu.
6. Jalankan `composer audit` / `npm audit` secara berkala.
7. Backup database dan `storage/` terjadwal.
8. Gunakan queue worker nyata bila `QUEUE_CONNECTION` bukan `sync`.

---

## 11. Troubleshooting

| Gejala | Penyebab & solusi |
|---|---|
| `could not find driver` saat test | `pdo_sqlite` belum aktif. Jalankan `php -d extension=pdo_sqlite vendor/bin/pest` atau aktifkan di `php.ini` |
| `Unable to locate file in Vite manifest` | Aset Vite belum dibangun: `npm install && npm run build`, atau pakai aset statis `public/template` |
| Sidebar/grafik tidak muncul | Pastikan `public/template/plugins/...` ada dan tidak diblokir server |
| Menu mobile tidak terbuka dengan swipe | Swipe kanan harus dimulai dari tepi kiri (≤32px) atau navbar dan hanya pada lebar ≤991px; area yang digeser horizontal sendiri (tabel, tab) dikecualikan agar tidak terganggu |
| Grafik kosong | Belum ada pembayaran `paid`/lead pada 6 bulan terakhir — data nol tetap valid |
| Login selalu gagal | Cek `php artisan migrate:fresh --seed`; pastikan memakai email demo yang benar |
| Webhook 401 | Header `X-CRM-API-KEY` tidak cocok. Lihat hint 4 karakter terakhir di Pengaturan |
| Webhook 429 | Rate limit 30/menit/IP tercapai — tunggu satu menit |
| Portal 404 | UUID salah atau klien sudah dihapus |
| Dokumen kehilangan tag HTML | Sanitizer membuang tag yang tidak ada di allowlist — gunakan tag surat standar |
| Perubahan kode tidak tampil | `php artisan optimize:clear` (view/config/route cache) |
| Format kode gagal | Jalankan `vendor/bin/pint --dirty --format agent` |

---

## 12. Dokumen Lain & Lisensi

- **[`prd.md`](prd.md)** — PRD v3.0: kebutuhan produk, arsitektur, kontrak
  service, katalog route, kamus 26 tabel, playbook delivery.
- **[`docs/screenshots/`](docs/screenshots/)** — 28 snapshot antarmuka terbaru
  (login, dashboard & presentasi, klien & detailnya, paket, vendor, pembayaran,
  pengeluaran, dokumen & templatenya, spreadsheet/RAB, notifikasi, pengaturan,
  webhook tester, panduan, portal klien, dan tampilan mobile termasuk drawer
  swipe & panel Lainnya).
- **[`docs/screenshots/dashboard.jpg`](docs/screenshots/dashboard.jpg)** — gambar header README.

**Lisensi:** MIT — lihat `LICENSE` bila tersedia.
