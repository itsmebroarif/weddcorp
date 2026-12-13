@extends('layouts.app')

@section('title', 'Panduan Penggunaan')

@push('styles')
    <style>
        .md-tablist { display: flex; flex-wrap: nowrap; gap: .35rem; overflow-x: auto; padding-bottom: .4rem; -webkit-overflow-scrolling: touch; }
        .md-tablist .nav-link { white-space: nowrap; display: inline-flex; align-items: center; gap: .4rem; }
        .md-tablist .nav-link i { font-size: .8rem; }

        .guide-intro {
            display: flex; align-items: flex-start; gap: .9rem;
            padding: 1rem 1.1rem;
            border-radius: var(--md-radius);
            background: var(--md-primary-container);
            border: 1px solid color-mix(in srgb, var(--crm-accent) 16%, #ffffff);
            margin-bottom: 1.25rem;
        }
        .guide-intro i { color: var(--crm-accent); font-size: 1.1rem; margin-top: .15rem; }
        .guide-intro h3 { font-size: .92rem; font-weight: 700; margin: 0 0 .2rem; color: var(--md-on-primary-container); }
        .guide-intro p { margin: 0; font-size: .82rem; color: var(--md-on-surface-variant); }

        .guide-step { display: flex; gap: .85rem; padding: .95rem 0; border-bottom: 1px solid var(--md-outline); }
        .guide-step:first-child { padding-top: .1rem; }
        .guide-step:last-child { border-bottom: 0; padding-bottom: 0; }
        .guide-step__num {
            width: 32px; height: 32px; flex: 0 0 32px;
            border-radius: 50%;
            display: inline-flex; align-items: center; justify-content: center;
            background: var(--md-primary-container);
            color: var(--md-on-primary-container);
            font-weight: 800; font-size: .82rem;
        }
        .guide-step__body { min-width: 0; }
        .guide-step__body h3 { font-size: .9rem; font-weight: 700; margin: 0 0 .2rem; }
        .guide-step__body p { margin: 0; font-size: .82rem; color: var(--md-on-surface-variant); line-height: 1.6; }
        .guide-step__body p + p { margin-top: .35rem; }

        .guide-tip {
            display: flex; gap: .7rem;
            padding: .85rem .95rem;
            border-radius: var(--md-radius-sm);
            background: var(--md-info-container);
            color: var(--md-on-info-container);
            font-size: .8rem;
            line-height: 1.55;
        }
        .guide-tip i { margin-top: .15rem; }
        .guide-tip strong { display: block; margin-bottom: .1rem; }

        .guide-shortcuts { display: flex; flex-direction: column; gap: .5rem; margin-top: .9rem; }
        .guide-side-title { font-size: .72rem; font-weight: 800; letter-spacing: .1em; text-transform: uppercase; color: var(--md-on-surface-variant); }
    </style>
@endpush

@section('content')
    <x-m-page-header
        title="Panduan Penggunaan"
        subtitle="Tutorial singkat per modul agar tim langsung produktif"
    >
        <x-slot:actions>
            <a href="{{ route('dashboard.index') }}" class="btn btn-light">
                <i class="fas fa-th-large"></i> Ke dashboard
            </a>
            <a href="{{ route('dashboard.presentation') }}" class="btn btn-primary">
                <i class="fas fa-chalkboard-teacher"></i> Presentasi bisnis
            </a>
        </x-slot:actions>
    </x-m-page-header>

    <div class="guide-intro md-animate">
        <i class="fas fa-lightbulb"></i>
        <div>
            <h3>Cara memakai panduan ini</h3>
            <p>Pilih tab sesuai pekerjaan yang sedang Anda kerjakan. Setiap tab berisi langkah berurutan, tips, dan tombol pintas ke halaman terkait.</p>
        </div>
    </div>

    <div class="card md-animate">
        <div class="card-body">
            <ul class="nav nav-tabs md-tablist" role="tablist">
                <li class="nav-item">
                    <a class="nav-link active" id="tab-quick-link" data-toggle="tab" href="#tab-quick" role="tab" aria-controls="tab-quick" aria-selected="true">
                        <i class="fas fa-bolt"></i> Mulai Cepat
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" id="tab-klien-link" data-toggle="tab" href="#tab-klien" role="tab" aria-controls="tab-klien" aria-selected="false">
                        <i class="fas fa-user-friends"></i> Klien &amp; Pipeline
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" id="tab-paket-link" data-toggle="tab" href="#tab-paket" role="tab" aria-controls="tab-paket" aria-selected="false">
                        <i class="fas fa-box-open"></i> Paket &amp; Vendor
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" id="tab-keuangan-link" data-toggle="tab" href="#tab-keuangan" role="tab" aria-controls="tab-keuangan" aria-selected="false">
                        <i class="fas fa-wallet"></i> Keuangan
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" id="tab-dokumen-link" data-toggle="tab" href="#tab-dokumen" role="tab" aria-controls="tab-dokumen" aria-selected="false">
                        <i class="fas fa-file-signature"></i> Dokumen &amp; RAB
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" id="tab-presentasi-link" data-toggle="tab" href="#tab-presentasi" role="tab" aria-controls="tab-presentasi" aria-selected="false">
                        <i class="fas fa-chart-bar"></i> Presentasi &amp; Laporan
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" id="tab-pengaturan-link" data-toggle="tab" href="#tab-pengaturan" role="tab" aria-controls="tab-pengaturan" aria-selected="false">
                        <i class="fas fa-cog"></i> Pengaturan
                    </a>
                </li>
            </ul>

            <div class="tab-content pt-4">
                {{-- Mulai cepat --}}
                <div class="tab-pane fade show active" id="tab-quick" role="tabpanel" aria-labelledby="tab-quick-link">
                    <div class="row">
                        <div class="col-lg-8">
                            <div class="guide-step">
                                <span class="guide-step__num">1</span>
                                <div class="guide-step__body">
                                    <h3>Kenali halaman dashboard</h3>
                                    <p>Dashboard merangkum omzet bulan ini, lead baru, deal, piutang, dan klien aktif. Grafik di tengah menampilkan tren omzet, biaya, dan lead selama enam bulan terakhir.</p>
                                    <p>Kartu pipeline, sumber lead, paket terlaris, agenda 30 hari, pembayaran, dan pengeluaran membantu Anda melihat kondisi bisnis tanpa membuka menu lain.</p>
                                </div>
                            </div>
                            <div class="guide-step">
                                <span class="guide-step__num">2</span>
                                <div class="guide-step__body">
                                    <h3>Gunakan sidebar dan navigasi bawah</h3>
                                    <p>Di layar lebar, menu ada di sidebar kiri dan bisa diciutkan lewat tombol menu di app bar. Di ponsel, menu berpindah menjadi navigasi bawah agar mudah dijangkau satu tangan.</p>
                                </div>
                            </div>
                            <div class="guide-step">
                                <span class="guide-step__num">3</span>
                                <div class="guide-step__body">
                                    <h3>Pantau notifikasi</h3>
                                    <p>Lonceng di app bar menampilkan jumlah notifikasi baru. Buka menu Notifikasi untuk membaca detail, atau pilih “Tandai semua dibaca” agar daftar kembali bersih.</p>
                                </div>
                            </div>
                            <div class="guide-step">
                                <span class="guide-step__num">4</span>
                                <div class="guide-step__body">
                                    <h3>Cetak atau presentasikan hasil kerja</h3>
                                    <p>Tombol <strong>Cetak Laporan</strong> di dashboard membuka pilihan bagian laporan. Untuk rapat internal, gunakan <strong>Presentasi Bisnis</strong> yang sudah tersusun dalam delapan slide siap tampil.</p>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-4">
                            <div class="guide-tip">
                                <i class="fas fa-mouse-pointer"></i>
                                <div>
                                    <strong>Tips</strong>
                                    Tekan <kbd>Ctrl</kbd> + <kbd>P</kbd> pada halaman presentasi untuk menyimpan deck sebagai PDF, atau tombol printer untuk mencetak seluruh slide.
                                </div>
                            </div>

                            <div class="guide-side-title mt-4">Pintasan</div>
                            <div class="guide-shortcuts">
                                <a href="{{ route('dashboard.presentation') }}" class="md-quick">
                                    <i class="fas fa-chalkboard-teacher"></i> Buka presentasi bisnis
                                </a>
                                <a href="{{ route('dashboard.report') }}" class="md-quick">
                                    <i class="fas fa-print"></i> Lihat laporan cetak
                                </a>
                                <a href="#tab-klien" data-toggle="tab" class="md-quick">
                                    <i class="fas fa-user-friends"></i> Mulai dari data klien
                                </a>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- Klien --}}
                <div class="tab-pane fade" id="tab-klien" role="tabpanel" aria-labelledby="tab-klien-link">
                    <div class="row">
                        <div class="col-lg-8">
                            @can('clients.view')
                                <div class="guide-step">
                                    <span class="guide-step__num">1</span>
                                    <div class="guide-step__body">
                                        <h3>Tambahkan klien baru</h3>
                                        <p>Buka menu <strong>Klien</strong>, lalu pilih <strong>Tambah Klien</strong>. Isi nama pasangan, tanggal pernikahan, venue, jumlah tamu, paket, dan anggaran.</p>
                                    </div>
                                </div>
                                <div class="guide-step">
                                    <span class="guide-step__num">2</span>
                                    <div class="guide-step__body">
                                        <h3>Perbarui status pipeline</h3>
                                        <p>Ubah status klien mengikuti proses: <em>inquiry</em>, <em>meeting</em>, <em>deal</em>, <em>preparation</em>, <em>completed</em>, atau <em>cancelled</em>. Dashboard memakai status ini untuk menghitung konversi dan pipeline.</p>
                                    </div>
                                </div>
                                <div class="guide-step">
                                    <span class="guide-step__num">3</span>
                                    <div class="guide-step__body">
                                        <h3>Bagi pekerjaan ke tim</h3>
                                        <p>Pilih PIC pada detail klien agar koordinator dan tim keuangan tahu siapa yang menangani. Semua perubahan tercatat untuk memudahkan serah terima.</p>
                                    </div>
                                </div>
                                <div class="guide-step">
                                    <span class="guide-step__num">4</span>
                                    <div class="guide-step__body">
                                        <h3>Bagikan portal klien</h3>
                                        <p>Halaman detail klien menyediakan tautan portal publik. Bagikan tautan ini agar calon pengantin dapat melihat ringkasan acara tanpa harus masuk ke aplikasi.</p>
                                    </div>
                                </div>
                            @endcan
                            @cannot('clients.view')
                                <div class="md-empty">
                                    <i class="fas fa-lock"></i>
                                    Modul klien hanya tersedia untuk admin dan koordinator.
                                </div>
                            @endcannot
                        </div>
                        <div class="col-lg-4">
                            <div class="guide-tip">
                                <i class="fas fa-check-circle"></i>
                                <div>
                                    <strong>Data yang wajib lengkap</strong>
                                    Tanggal pernikahan dan anggaran membuat agenda, piutang, dan laporan otomatis akurat. Isi lebih awal sebelum mengirim penawaran.
                                </div>
                            </div>
                            @can('clients.view')
                                <div class="guide-side-title mt-4">Pintasan</div>
                                <div class="guide-shortcuts">
                                    <a href="{{ route('clients.index') }}" class="md-quick">
                                        <i class="fas fa-list"></i> Daftar klien
                                    </a>
                                    <a href="{{ route('clients.create') }}" class="md-quick">
                                        <i class="fas fa-user-plus"></i> Tambah klien
                                    </a>
                                </div>
                            @endcan
                        </div>
                    </div>
                </div>

                {{-- Paket & vendor --}}
                <div class="tab-pane fade" id="tab-paket" role="tabpanel" aria-labelledby="tab-paket-link">
                    <div class="row">
                        <div class="col-lg-8">
                            @can('packages.view')
                                <div class="guide-step">
                                    <span class="guide-step__num">1</span>
                                    <div class="guide-step__body">
                                        <h3>Susun paket layanan</h3>
                                        <p>Di menu <strong>Paket</strong>, buat paket dengan harga jual dan daftar service item. Paket yang sering dipilih akan muncul di kartu “Paket Terlaris” pada dashboard.</p>
                                    </div>
                                </div>
                                <div class="guide-step">
                                    <span class="guide-step__num">2</span>
                                    <div class="guide-step__body">
                                        <h3>Kelola service item</h3>
                                        <p><strong>Service Item</strong> adalah komponen biaya di dalam paket, misalnya dekorasi, katering, atau dokumentasi. Lengkapi harga modal agar margin paket bisa dihitung.</p>
                                    </div>
                                </div>
                            @endcan
                            @can('vendors.view')
                                <div class="guide-step">
                                    <span class="guide-step__num">3</span>
                                    <div class="guide-step__body">
                                        <h3>Daftarkan vendor</h3>
                                        <p>Buka menu <strong>Vendor</strong> untuk menyimpan kontak dan kategori mitra. Gunakan kategori vendor agar pencarian saat persiapan acara lebih cepat.</p>
                                    </div>
                                </div>
                            @endcan
                            @cannot('packages.view')
                                @cannot('vendors.view')
                                    <div class="md-empty">
                                        <i class="fas fa-lock"></i>
                                        Modul paket dan vendor tidak termasuk dalam hak akses Anda.
                                    </div>
                                @endcannot
                            @endcannot
                        </div>
                        <div class="col-lg-4">
                            <div class="guide-tip">
                                <i class="fas fa-lightbulb"></i>
                                <div>
                                    <strong>Tips margin</strong>
                                    Perbarui harga modal service item secara berkala. Selisih harga jual dan modal dipakai untuk menghitung margin paket di presentasi.
                                </div>
                            </div>
                            <div class="guide-side-title mt-4">Pintasan</div>
                            <div class="guide-shortcuts">
                                @can('packages.view')
                                    <a href="{{ route('packages.index') }}" class="md-quick"><i class="fas fa-box-open"></i> Daftar paket</a>
                                    <a href="{{ route('service-items.index') }}" class="md-quick"><i class="fas fa-layer-group"></i> Service item</a>
                                @endcan
                                @can('vendors.view')
                                    <a href="{{ route('vendors.index') }}" class="md-quick"><i class="fas fa-handshake"></i> Daftar vendor</a>
                                @endcan
                            </div>
                        </div>
                    </div>
                </div>

                {{-- Keuangan --}}
                <div class="tab-pane fade" id="tab-keuangan" role="tabpanel" aria-labelledby="tab-keuangan-link">
                    <div class="row">
                        <div class="col-lg-8">
                            @can('payments.view')
                                <div class="guide-step">
                                    <span class="guide-step__num">1</span>
                                    <div class="guide-step__body">
                                        <h3>Catat pembayaran klien</h3>
                                        <p>Melalui menu <strong>Pembayaran</strong>, catat invoice, nominal, tanggal, dan status. Pembayaran berstatus <em>lunas</em> dihitung sebagai omzet pada dashboard dan laporan.</p>
                                    </div>
                                </div>
                                <div class="guide-step">
                                    <span class="guide-step__num">2</span>
                                    <div class="guide-step__body">
                                        <h3>Catat pengeluaran operasional</h3>
                                        <p>Gunakan menu <strong>Pengeluaran</strong> untuk biaya vendor, transport, dan kebutuhan acara. Pilih kategori yang tepat agar rincian pengeluaran di dashboard tetap rapi.</p>
                                    </div>
                                </div>
                                <div class="guide-step">
                                    <span class="guide-step__num">3</span>
                                    <div class="guide-step__body">
                                        <h3>Pantau piutang</h3>
                                        <p>Piutang dihitung dari sisa anggaran klien yang belum dibayar. Cek angka ini di dashboard dan kartu keuangan laporan untuk menyusun jadwal penagihan.</p>
                                    </div>
                                </div>
                            @endcan
                        </div>
                        <div class="col-lg-4">
                            <div class="guide-tip">
                                <i class="fas fa-exclamation-circle"></i>
                                <div>
                                    <strong>Perhatikan status</strong>
                                    Pembayaran <em>pending</em> belum masuk omzet. Segera ubah status setelah dana diterima agar laporan keuangan tidak tertinggal.
                                </div>
                            </div>
                            @can('payments.view')
                                <div class="guide-side-title mt-4">Pintasan</div>
                                <div class="guide-shortcuts">
                                    <a href="{{ route('payments.index') }}" class="md-quick"><i class="fas fa-wallet"></i> Pembayaran</a>
                                    <a href="{{ route('expenses.index') }}" class="md-quick"><i class="fas fa-receipt"></i> Pengeluaran</a>
                                </div>
                            @endcan
                        </div>
                    </div>
                </div>

                {{-- Dokumen & RAB --}}
                <div class="tab-pane fade" id="tab-dokumen" role="tabpanel" aria-labelledby="tab-dokumen-link">
                    <div class="row">
                        <div class="col-lg-8">
                            <div class="guide-step">
                                <span class="guide-step__num">1</span>
                                <div class="guide-step__body">
                                    <h3>Siapkan template surat</h3>
                                    <p>Buka <strong>Surat Menyurat</strong> lalu kelola template dokumen. Template memakai placeholder data klien sehingga surat penawaran atau kontrak bisa dibuat berulang.</p>
                                </div>
                            </div>
                            <div class="guide-step">
                                <span class="guide-step__num">2</span>
                                <div class="guide-step__body">
                                    <h3>Buat dokumen dari klien</h3>
                                    <p>Pilih klien, lalu buat dokumen dari template yang tersedia. Dokumen hasil generate dapat dilihat, diunduh, dan dicetak langsung dari halaman detail.</p>
                                </div>
                            </div>
                            @can('spreadsheets.view')
                                <div class="guide-step">
                                    <span class="guide-step__num">3</span>
                                    <div class="guide-step__body">
                                        <h3>Susun RAB di spreadsheet</h3>
                                        <p>Menu <strong>Spreadsheet / RAB</strong> membantu menyusun anggaran per acara. Simpan versi terakhir agar tim keuangan memakai angka yang sama.</p>
                                    </div>
                                </div>
                            @endcan
                        </div>
                        <div class="col-lg-4">
                            <div class="guide-tip">
                                <i class="fas fa-file-alt"></i>
                                <div>
                                    <strong>Tips dokumen</strong>
                                    Cetak dokumen dari halaman detail agar tata letaknya sesuai template. Periksa data klien sebelum mencetak.
                                </div>
                            </div>
                            <div class="guide-side-title mt-4">Pintasan</div>
                            <div class="guide-shortcuts">
                                <a href="{{ route('documents.index') }}" class="md-quick"><i class="fas fa-file-signature"></i> Dokumen</a>
                                @can('spreadsheets.view')
                                    <a href="{{ route('spreadsheets.index') }}" class="md-quick"><i class="fas fa-table"></i> Spreadsheet / RAB</a>
                                @endcan
                            </div>
                        </div>
                    </div>
                </div>

                {{-- Presentasi & laporan --}}
                <div class="tab-pane fade" id="tab-presentasi" role="tabpanel" aria-labelledby="tab-presentasi-link">
                    <div class="row">
                        <div class="col-lg-8">
                            <div class="guide-step">
                                <span class="guide-step__num">1</span>
                                <div class="guide-step__body">
                                    <h3>Pilih rentang presentasi</h3>
                                    <p>Halaman presentasi menyediakan pilihan 3, 6, atau 12 bulan. Semua slide mengikuti rentang yang dipilih, termasuk grafik dan ringkasan periode.</p>
                                </div>
                            </div>
                            <div class="guide-step">
                                <span class="guide-step__num">2</span>
                                <div class="guide-step__body">
                                    <h3>Navigasi seperti aplikasi</h3>
                                    <p>Gunakan tombol panah, tombol di toolbar, atau tombol <kbd>←</kbd> <kbd>→</kbd> di keyboard. Tekan tombol layar penuh untuk mode presentasi, dan titik di bawah untuk melompat antar slide.</p>
                                </div>
                            </div>
                            <div class="guide-step">
                                <span class="guide-step__num">3</span>
                                <div class="guide-step__body">
                                    <h3>Cetak bagian laporan yang dibutuhkan</h3>
                                    <p>Klik <strong>Cetak Laporan</strong> di dashboard, centang bagian yang ingin dicetak, lalu buka laporan. Halaman laporan berformat A4 dan siap disimpan sebagai PDF.</p>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-4">
                            <div class="guide-tip">
                                <i class="fas fa-chart-line"></i>
                                <div>
                                    <strong>Data otomatis</strong>
                                    Presentasi dan laporan memakai sumber data yang sama dengan dashboard, jadi angkanya selalu konsisten.
                                </div>
                            </div>
                            <div class="guide-side-title mt-4">Pintasan</div>
                            <div class="guide-shortcuts">
                                <a href="{{ route('dashboard.presentation') }}" class="md-quick"><i class="fas fa-chalkboard-teacher"></i> Presentasi bisnis</a>
                                <a href="{{ route('dashboard.report') }}" class="md-quick"><i class="fas fa-print"></i> Laporan cetak</a>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- Pengaturan --}}
                <div class="tab-pane fade" id="tab-pengaturan" role="tabpanel" aria-labelledby="tab-pengaturan-link">
                    <div class="row">
                        <div class="col-lg-8">
                            @can('settings.manage')
                                <div class="guide-step">
                                    <span class="guide-step__num">1</span>
                                    <div class="guide-step__body">
                                        <h3>Atur identitas dan penampilan</h3>
                                        <p>Di <strong>Pengaturan</strong>, ubah skin sidebar dan warna aksen aplikasi. Warna aksen langsung dipakai tombol, menu aktif, grafik, dan laporan.</p>
                                    </div>
                                </div>
                            @endcan
                            <div class="guide-step">
                                <span class="guide-step__num">2</span>
                                <div class="guide-step__body">
                                    <h3>Pahami peran pengguna</h3>
                                    <p>Admin memiliki akses penuh, koordinator mengelola klien dan operasional, sedangkan tim keuangan fokus pada pembayaran dan pengeluaran. Menu yang tidak menjadi hak akses otomatis disembunyikan.</p>
                                </div>
                            </div>
                            <div class="guide-step">
                                <span class="guide-step__num">3</span>
                                <div class="guide-step__body">
                                    <h3>Jaga keamanan akun</h3>
                                    <p>Selalu keluar dari perangkat bersama melalui menu pengguna di app bar. Gunakan kata sandi yang kuat dan jangan membagikan akun antar anggota tim.</p>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-4">
                            <div class="guide-tip">
                                <i class="fas fa-shield-alt"></i>
                                <div>
                                    <strong>Butuh bantuan lain?</strong>
                                    Hubungi admin organisasi Anda untuk penambahan pengguna, perubahan hak akses, atau penyesuaian data master.
                                </div>
                            </div>
                            @can('settings.manage')
                                <div class="guide-side-title mt-4">Pintasan</div>
                                <div class="guide-shortcuts">
                                    <a href="{{ route('settings.index') }}" class="md-quick"><i class="fas fa-cog"></i> Pengaturan aplikasi</a>
                                    <a href="{{ route('notifications.index') }}" class="md-quick"><i class="fas fa-bell"></i> Notifikasi</a>
                                </div>
                            @endcan
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
