# Documentation — WedFlow CRM

Folder ini berisi paket dokumentasi project WedFlow CRM untuk keperluan
presentasi/kick-off ke klien, tutorial penggunaan, dan serah-terima teknis
ke tim pengembang lanjutan.

© 2026 Kafeinarts — WedFlow CRM

| Berkas | Isi | Untuk siapa |
| :--- | :--- | :--- |
| `01_Modul_Dokumentasi_Project_WedFlow_CRM.docx` | Modul bergaya buku (Times New Roman): sampul, kata pengantar, daftar isi otomatis, footer bernomor, snapshot aplikasi. Bab 1–3 penjelasan umum & manfaat bisnis, Bab 4 fitur per modul, Bab 5 tutorial langkah demi langkah, Bab 6 teknis ringkas, Bab 7 catatan teknis lanjutan, Bab 8 timeline 7 hari, Bab 9 penutup, Lampiran (akun demo, glosarium, daftar snapshot) | Klien (presentasi) & tim teknis |
| `02_Presentasi_Kickoff_Project_WedFlow_CRM.pptx` | 15 slide kick-off: tujuan & agenda, masalah bisnis, solusi, alur ujung-ke-ujung, peran & hak akses, fitur unggulan, tampilan aplikasi, keamanan & kualitas (166 test), arsitektur, timeline 7 hari, skenario demo, kebutuhan data klien, penutup. Setiap slide dilengkapi catatan pembicara (presenter notes) | Pembawa acara kick-off / demo |
| `03_Timeline_Pengembangan_7_Hari.xlsx` | Spreadsheet 3 sheet: (1) Timeline 7 Hari (9–15 Des 2026) per hari — fokus, aktivitas, deliverable, status; (2) Ringkasan Modul; (3) Checklist Kick-off (item, penanggung jawab, status). Siap cetak landscape dengan header/footer Kafeinarts | Manajemen project & klien |
| `README.md` | Indeks folder ini | Semua pembaca |

## Sumber data produk

Katalog paket di aplikasi disinkronkan dari <https://vivace.id/> (diperiksa
15 Desember 2026): Half Day Wedding Organizer (Rp14.888.000), Full Day
Wedding Organizer (Rp29.888.000), 9 Months Journey Wedding Planner
(Rp43.888.000), Majestic Love (Rp169.888.000), Vivace Signature
(Rp248.888.000), Dynasty Sangjit (Rp9.888.000 net), dan Heritage Sangjit
(Rp12.888.000 net) — beserta rincian cakupan tiap paket. Sumber di kode:
`database/seeders/DemoDataSeeder.php` (`seedVendorsAndCatalog`, `seedPackages`).

## Cara memperbarui

1. Perbarui data di seeder bila katalog vivace.id berubah.
2. Jalankan ulang generator dokumentasi (skrip berada di luar repositori —
   minta tim Kafeinarts menjalankan `generate-docx.cjs`, `generate-pptx.cjs`,
   dan `generate-xlsx.cjs`).
3. Perbarui angka jumlah test setelah menjalankan `vendor/bin/pest`.

Dokumen pendamping di root repositori: `prd.md` (PRD & playbook teknis) dan
`README.md` (instalasi, tutorial teknis, laporan testing & keamanan).
