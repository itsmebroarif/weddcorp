@extends('layouts.app')

@section('title', 'Panduan Penggunaan')

@push('styles')
    <style>
        .md-tablist { display: flex; flex-wrap: nowrap; gap: .35rem; overflow-x: auto; padding-bottom: .4rem; -webkit-overflow-scrolling: touch; }
        .md-tablist .nav-link { white-space: nowrap; display: inline-flex; align-items: center; gap: .4rem; font-size: .95rem; }
        .md-tablist .nav-link i { font-size: .9rem; }

        .guide-intro {
            display: flex; align-items: flex-start; gap: .9rem;
            padding: 1.1rem 1.2rem;
            border-radius: var(--md-radius);
            background: var(--md-primary-container);
            border: 1px solid color-mix(in srgb, var(--crm-accent) 16%, #ffffff);
            margin-bottom: 1.25rem;
        }
        .guide-intro i { color: var(--crm-accent); font-size: 1.2rem; margin-top: .15rem; }
        .guide-intro h3 { font-size: 1.02rem; font-weight: 700; margin: 0 0 .25rem; color: var(--md-on-primary-container); }
        .guide-intro p { margin: 0; font-size: .95rem; line-height: 1.65; color: var(--md-on-surface-variant); }

        .guide-step { display: flex; gap: .9rem; padding: 1.05rem 0; border-bottom: 1px solid var(--md-outline); }
        .guide-step:first-child { padding-top: .1rem; }
        .guide-step:last-child { border-bottom: 0; padding-bottom: 0; }
        .guide-step__num {
            width: 36px; height: 36px; flex: 0 0 36px;
            border-radius: 50%;
            display: inline-flex; align-items: center; justify-content: center;
            background: var(--md-primary-container);
            color: var(--md-on-primary-container);
            font-weight: 800; font-size: .95rem;
        }
        .guide-step__body { min-width: 0; }
        .guide-step__body h3 { font-size: 1rem; font-weight: 700; margin: 0 0 .3rem; }
        .guide-step__body p { margin: 0; font-size: .95rem; color: var(--md-on-surface-variant); line-height: 1.7; }
        .guide-step__body p + p { margin-top: .4rem; }
        .guide-step__body ul { margin: .35rem 0 0; padding-left: 1.2rem; font-size: .95rem; line-height: 1.7; color: var(--md-on-surface-variant); }

        .guide-tip {
            display: flex; gap: .7rem;
            padding: .95rem 1rem;
            border-radius: var(--md-radius-sm);
            background: var(--md-info-container);
            color: var(--md-on-info-container);
            font-size: .92rem;
            line-height: 1.65;
        }
        .guide-tip i { margin-top: .15rem; }
        .guide-tip strong { display: block; margin-bottom: .1rem; }

        .guide-words { display: flex; flex-direction: column; gap: .45rem; font-size: .92rem; line-height: 1.6; }
        .guide-words div { display: flex; gap: .5rem; }
        .guide-words dt { flex: 0 0 110px; font-weight: 700; color: var(--md-on-surface); }
        .guide-words dd { margin: 0; color: var(--md-on-surface-variant); }

        .guide-shortcuts { display: flex; flex-direction: column; gap: .5rem; margin-top: .9rem; }
        .guide-side-title { font-size: .78rem; font-weight: 800; letter-spacing: .1em; text-transform: uppercase; color: var(--md-on-surface-variant); }
    </style>
@endpush

@section('content')
    <x-m-page-header
        title="Panduan Penggunaan"
        subtitle="Penjelasan santai langkah demi langkah — ditulis untuk semua anggota tim, tanpa istilah teknis"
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
            <h3>Baru pertama kali? Tenang, mulai dari sini</h3>
            <p>Aplikasi ini adalah tempat menyimpan semua pekerjaan wedding organizer dalam satu tempat — data calon pengantin, paket dan harga, vendor, pembayaran, surat-surat, sampai rundown hari-H. Ikuti tab di bawah ini sesuai pekerjaan yang sedang Anda lakukan. Setiap langkah ditulis persis seperti tombol yang Anda klik di layar. Tidak perlu menghafal istilah: kata-kata yang mungkin baru (misalnya “termin”) selalu dijelaskan dengan kalimat sederhana.</p>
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
                        <i class="fas fa-user-friends"></i> Klien &amp; Tahapan
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" id="tab-paket-link" data-toggle="tab" href="#tab-paket" role="tab" aria-controls="tab-paket" aria-selected="false">
                        <i class="fas fa-box-open"></i> Paket &amp; Vendor
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" id="tab-keuangan-link" data-toggle="tab" href="#tab-keuangan" role="tab" aria-controls="tab-keuangan" aria-selected="false">
                        <i class="fas fa-wallet"></i> Uang Masuk &amp; Keluar
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" id="tab-dokumen-link" data-toggle="tab" href="#tab-dokumen" role="tab" aria-controls="tab-dokumen" aria-selected="false">
                        <i class="fas fa-file-signature"></i> Surat &amp; RAB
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
                                    <h3>Masuk ke aplikasi</h3>
                                    <p>Buka alamat aplikasi, isi <strong>email</strong> dan <strong>kata sandi</strong> Anda, lalu klik <strong>Masuk</strong>. Untuk latihan atau demo, gunakan tombol <strong>Isi Kredensial Demo</strong> di halaman masuk — email dan kata sandinya terisi otomatis, tinggal klik Masuk.</p>
                                    <p>Setelah masuk, Anda langsung melihat <strong>Dashboard</strong>: ringkasan uang masuk bulan ini, jumlah calon pengantin baru, dan daftar acara terdekat. Anggap dashboard sebagai papan pengumuman kantor.</p>
                                </div>
                            </div>
                            <div class="guide-step">
                                <span class="guide-step__num">2</span>
                                <div class="guide-step__body">
                                    <h3>Mengenal menu di layar Anda</h3>
                                    <p>Di komputer atau tablet besar, menu ada di <strong>sidebar kiri</strong> (Dashboard, Klien, Paket, Vendor, Pembayaran, dan lain-lain). Tombol garis tiga di pojok kiri atas berfungsi menyembunyikan atau menampilkan kembali menu itu.</p>
                                    <p>Di ponsel, menu utama pindah ke <strong>bilah bawah</strong>: Dashboard, Klien, Presentasi, Notifikasi, dan <strong>Lainnya</strong>. Semua menu lain ada di dalam tombol <strong>Lainnya</strong> — tinggal ketuk, lalu pilih yang Anda butuhkan.</p>
                                </div>
                            </div>
                            <div class="guide-step">
                                <span class="guide-step__num">3</span>
                                <div class="guide-step__body">
                                    <h3>Cek lonceng notifikasi</h3>
                                    <p>Angka merah kecil di gambar lonceng artinya ada <strong>pemberitahuan baru</strong> — misalnya calon pengantin baru atau pembayaran masuk. Klik lonceng untuk membacanya, atau buka menu <strong>Notifikasi</strong> lalu pilih <strong>Tandai semua dibaca</strong> supaya daftarnya bersih kembali.</p>
                                </div>
                            </div>
                            <div class="guide-step">
                                <span class="guide-step__num">4</span>
                                <div class="guide-step__body">
                                    <h3>Alur kerja sehari-hari (urutan paling umum)</h3>
                                    <ul>
                                        <li><strong>Calon pengantin baru datang</strong> → catat di menu <strong>Klien → Tambah Klien</strong>.</li>
                                        <li><strong>Sudah meeting / deal</strong> → naikkan tahapannya di halaman detail klien.</li>
                                        <li><strong>Pilih paket</strong> → harga paket tersalin ke data klien dan terkunci di sana.</li>
                                        <li><strong>Buat jadwal pembayaran</strong> (DP, cicilan, pelunasan) di tab Pembayaran milik klien.</li>
                                        <li><strong>Uang masuk</strong> → catat di menu <strong>Pembayaran → Catat Pembayaran</strong>; formulirnya muncul langsung di halaman, bukan jendela popup.</li>
                                        <li><strong>Surat menyurat</strong> → buat dari menu <strong>Surat Menyurat</strong>, periksa, lalu finalisasi.</li>
                                        <li><strong>Hari-H</strong> → ikuti Agenda dan Rundown di halaman klien.</li>
                                    </ul>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-4">
                            <div class="guide-tip">
                                <i class="fas fa-book-open"></i>
                                <div>
                                    <strong>Kata-kata yang sering muncul</strong>
                                    <dl class="guide-words mb-0">
                                        <div><dt>Tahapan</dt><dd>Posisi klien sekarang: baru bertanya, sudah meeting, deal, persiapan, atau selesai.</dd></div>
                                        <div><dt>Termin</dt><dd>Jadwal membayar bertahap, contoh: DP 30%, pelunasan 70%.</dd></div>
                                        <div><dt>Piutang</dt><dd>Uang klien yang belum dibayarkan.</dd></div>
                                        <div><dt>RAB</dt><dd>Rincian rencana biaya satu acara.</dd></div>
                                        <div><dt>Omzet</dt><dd>Total uang masuk yang sudah benar-benar diterima.</dd></div>
                                    </dl>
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
                                        <h3>Tambahkan calon pengantin baru</h3>
                                        <p>Klik menu <strong>Klien</strong> di sebelah kiri, lalu klik tombol <strong>Tambah Klien</strong>. Isi nama kedua mempelai, nomor telepon/WhatsApp, tanggal nikah, gedung/tempat acara, perkiraan jumlah tamu, dan paket yang diminati. Kolom bertanda <strong>*</strong> wajib diisi; contoh pengisian sudah ditulis kecil di dalam kolomnya.</p>
                                        <p>Calon pengantin juga bisa datang sendiri dari formulir di website perusahaan — namanya otomatis muncul di daftar Klien dengan tahapan <strong>Baru Bertanya (Inquiry)</strong>. Anda tinggal melanjutkan tahap berikutnya.</p>
                                    </div>
                                </div>
                                <div class="guide-step">
                                    <span class="guide-step__num">2</span>
                                    <div class="guide-step__body">
                                        <h3>Geser tahapannya pelan-pelan</h3>
                                        <p>Buka halaman klien (klik namanya), lalu gunakan pengubah tahapan. Urutannya:</p>
                                        <ul>
                                            <li><strong>Baru Bertanya</strong> — baru masuk, belum dibalas serius.</li>
                                            <li><strong>Meeting</strong> — sudah konsultasi atau bertemu.</li>
                                            <li><strong>Deal</strong> — sudah sepakat dan siap dikerjakan.</li>
                                            <li><strong>Persiapan</strong> — sedang disiapkan acaranya.</li>
                                            <li><strong>Selesai</strong> — acara sudah lewat, data tetap disimpan untuk laporan.</li>
                                        </ul>
                                        <p>Anda hanya bisa naik satu tahap yang masuk akal, misalnya tidak bisa langsung dari Baru Bertanya ke Deal. Kalau salah klik, aplikasi akan memberi tahu dengan sopan — tenang, data Anda aman.</p>
                                    </div>
                                </div>
                                <div class="guide-step">
                                    <span class="guide-step__num">3</span>
                                    <div class="guide-step__body">
                                        <h3>Tunjuk satu penanggung jawab (PIC)</h3>
                                        <p>Pada halaman klien, pilih siapa <strong>PIC</strong>-nya (orang yang bertanggung jawab atas klien itu). Dengan begitu koordinator dan tim keuangan tahu harus bertanya ke siapa, dan tidak saling lempar.</p>
                                    </div>
                                </div>
                                <div class="guide-step">
                                    <span class="guide-step__num">4</span>
                                    <div class="guide-step__body">
                                        <h3>Satu halaman untuk semua keperluan klien itu</h3>
                                        <p>Halaman detail klien berisi semua hal tentang pasangan tersebut: paket dan harganya, jadwal pembayaran, surat-surat, vendor yang ditugaskan, agenda, rundown (susunan acara hari-H), dan daftar tamu. Buka halaman itu setiap kali Anda mengerjakan klien tersebut — tidak perlu berpindah-pindah tempat lagi.</p>
                                    </div>
                                </div>
                                <div class="guide-step">
                                    <span class="guide-step__num">5</span>
                                    <div class="guide-step__body">
                                        <h3>Kirim tautan khusus untuk pasangan pengantin</h3>
                                        <p>Di halaman klien ada tombol <strong>Portal Klien</strong>. Salin tautannya dan kirim ke pasangan. Mereka bisa membuka halaman itu tanpa kata sandi dan melihat ringkasan: sampai tahap mana persiapannya dan berapa tagihan yang sudah atau belum dibayar. Data internal perusahaan tidak ikut terlihat.</p>
                                    </div>
                                </div>
                            @endcan
                            @cannot('clients.view')
                                <div class="md-empty">
                                    <i class="fas fa-lock"></i>
                                    Menu klien hanya bisa dibuka oleh peran tertentu. Jika Anda membutuhkannya, hubungi Admin perusahaan Anda.
                                </div>
                            @endcannot
                        </div>
                        <div class="col-lg-4">
                            <div class="guide-tip">
                                <i class="fas fa-check-circle"></i>
                                <div>
                                    <strong>Isi tanggal nikah dan perkiraan biaya sejak awal</strong>
                                    Dua isian ini membuat agenda otomatis, hitungan piutang di dashboard, dan surat penawaran menjadi akurat — tanpa menghitung ulang manual.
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
                                        <h3>Susun paket yang dijual perusahaan</h3>
                                        <p>Buka menu <strong>Paket</strong>, klik <strong>Tambah Paket</strong>, isi nama paket dan harga jualnya. Paket bawaan dari website Vivace (Half Day, Full Day, 9 Months Journey, Majestic Love, Vivace Signature, Dynasty, dan Heritage) sudah terisi.</p>
                                    </div>
                                </div>
                                <div class="guide-step">
                                    <span class="guide-step__num">2</span>
                                    <div class="guide-step__body">
                                        <h3>Isi paket dengan layanan-layanannya</h3>
                                        <p>Buka detail paket, klik <strong>Kelola Item</strong>. Formulirnya muncul langsung di halaman (bukan popup) — pilih layanan satu per satu beserta jumlahnya, misalnya “Koordinator Acara × 1” atau “MC Profesional × 1 hari”. Harga jual dan harga modal (HPP) terisi otomatis dari daftar layanan; Anda juga bisa menimpa harga khusus untuk paket ini bila perlu.</p>
                                        <p>Setelah selesai klik <strong>Simpan Item</strong>. Total modal, harga jual, dan margin langsung terhitung di halaman yang sama.</p>
                                    </div>
                                </div>
                                <div class="guide-step">
                                    <span class="guide-step__num">3</span>
                                    <div class="guide-step__body">
                                        <h3>Tambah layanan baru bila belum ada</h3>
                                        <p>Menu <strong>Service Item</strong> adalah daftar semua layanan yang bisa dimasukkan ke paket (sewa gedung, catering, dokumentasi, dekorasi, dan sebagainya). Tambahkan layanan baru di sana lengkap dengan satuan (per hari / per pax / per paket), harga modal, dan harga jual — baru kemudian layanan itu bisa dipilih di langkah 2.</p>
                                    </div>
                                </div>
                                <div class="guide-step">
                                    <span class="guide-step__num">4</span>
                                    <div class="guide-step__body">
                                        <h3>Harga klien lama tidak ikut berubah</h3>
                                        <p>Saat paket dipilihkan untuk seorang klien, harga dan isinya <strong>tersalin dan terkunci</strong> pada data klien itu. Jadi kalau besok Anda menaikkan harga katalog, penawaran klien lama tetap sama — klien tidak akan protes soal harga yang berubah sendiri.</p>
                                    </div>
                                </div>
                            @endcan
                            @can('vendors.view')
                                <div class="guide-step">
                                    <span class="guide-step__num">5</span>
                                    <div class="guide-step__body">
                                        <h3>Daftarkan vendor (penyedia jasa)</h3>
                                        <p>Buka menu <strong>Vendor → Tambah Vendor</strong>. Isi nama vendor, orang yang bisa dihubungi, nomor telepon, kota, dan rekening pembayaran bila ada.</p>
                                        <p>Pada kolom <strong>Kategori</strong>, pilih kategori yang ada (Venue, Catering, Dokumentasi, dan lain-lain). Belum ada kategorinya? Pilih <strong>“Yang Lainnya”</strong> — kolom tambahan <strong>Nama Kategori Baru</strong> akan muncul. Isi namanya, misalnya “Transportasi” atau “Hiburan Anak”. Kategori itu langsung tersimpan dan bisa dipakai lagi untuk vendor berikutnya.</p>
                                        <p>Tugas vendor ke acara klien dilakukan dari halaman detail klien, tab <strong>Vendor</strong>: pilih vendornya, tulis harga yang disepakati, dan catat status pembayarannya.</p>
                                    </div>
                                </div>
                            @endcan
                            @cannot('packages.view')
                                @cannot('vendors.view')
                                    <div class="md-empty">
                                        <i class="fas fa-lock"></i>
                                        Menu paket dan vendor tidak termasuk dalam hak Anda. Hubungi Admin bila Anda membutuhkannya.
                                    </div>
                                @endcannot
                            @endcannot
                        </div>
                        <div class="col-lg-4">
                            <div class="guide-tip">
                                <i class="fas fa-lightbulb"></i>
                                <div>
                                    <strong>Tips soal margin (keuntungan)</strong>
                                    Margin adalah selisih harga jual dengan harga modal. Perbarui harga modal di Service Item setiap kali harga vendor naik, supaya margin yang dihitung aplikasi tetap jujur.
                                </div>
                            </div>
                            <div class="guide-side-title mt-4">Pintasan</div>
                            <div class="guide-shortcuts">
                                @can('packages.view')
                                    <a href="{{ route('packages.index') }}" class="md-quick"><i class="fas fa-box-open"></i> Daftar paket</a>
                                    <a href="{{ route('service-items.index') }}" class="md-quick"><i class="fas fa-layer-group"></i> Daftar layanan</a>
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
                                        <h3>Buat jadwal pembayaran klien (termin)</h3>
                                        <p>Buka halaman klien → tab <strong>Pembayaran</strong> → tambah termin. Contoh yang paling sering dipakai:</p>
                                        <ul>
                                            <li><strong>Booking Fee</strong> — uang tanda jadi (misalnya 20%).</li>
                                            <li><strong>DP (uang muka)</strong> — misalnya 30%.</li>
                                            <li><strong>Pelunasan</strong> — sisa 50% sebelum atau sesudah acara.</li>
                                        </ul>
                                        <p>Isi nominal dan tanggal jatuh temponya. Aplikasi yang menghitung sisanya — Anda tidak perlu spreadsheet lagi untuk tahu siapa yang belum lunas.</p>
                                    </div>
                                </div>
                                <div class="guide-step">
                                    <span class="guide-step__num">2</span>
                                    <div class="guide-step__body">
                                        <h3>Catat uang yang masuk</h3>
                                        <p>Buka menu <strong>Pembayaran</strong>, klik tombol <strong>Catat Pembayaran</strong>. Formulirnya muncul langsung di halaman (bukan popup, jadi tidak ada layar hitam yang menutupi). Pilih kliennya, termin yang dibayar, nominal, metode (transfer/tunai/kartu), dan tanggalnya. Klik <strong>Simpan Pembayaran</strong>.</p>
                                        <p>Aplikasi otomatis membuatkan <strong>nomor invoice</strong> yang unik, mengurangi piutang klien tersebut, dan memberi tahu tim lewat lonceng notifikasi. Uang yang statusnya <strong>Lunas (Paid)</strong> langsung terhitung di omzet dashboard.</p>
                                    </div>
                                </div>
                                <div class="guide-step">
                                    <span class="guide-step__num">3</span>
                                    <div class="guide-step__body">
                                        <h3>Salah catat? Batalkan dengan Void</h3>
                                        <p>Kalau ada pembayaran yang keliru, klik tombol <strong>batalkan (ikon larang)</strong> pada barisnya. Pembayaran itu menjadi <strong>Void</strong> — tidak ikut dihitung omzet, tetapi riwayatnya tetap tersimpan untuk pemeriksaan. Jangan khawatir, tidak ada data yang hilang diam-diam.</p>
                                    </div>
                                </div>
                                <div class="guide-step">
                                    <span class="guide-step__num">4</span>
                                    <div class="guide-step__body">
                                        <h3>Catat uang keluar (pengeluaran)</h3>
                                        <p>Gunakan menu <strong>Pengeluaran</strong> untuk setiap biaya: membayar vendor, transportasi, sewa alat, dan lain-lain. Pilih klien dan vendor terkait bila ada, isi kategori, nominal, dan tanggal — dashboard akan mengurangi omzet dengan pengeluaran ini sehingga <strong>laba bersih</strong> terlihat jujur.</p>
                                    </div>
                                </div>
                                <div class="guide-step">
                                    <span class="guide-step__num">5</span>
                                    <div class="guide-step__body">
                                        <h3>Cek siapa yang masih punya tagihan</h3>
                                        <p>Di dashboard ada kartu <strong>Piutang</strong>: total uang klien yang belum dibayar. Di menu Pembayaran Anda juga bisa menyaring daftar berdasarkan status dan tanggal untuk menyusun jadwal penagihan minggu ini.</p>
                                    </div>
                                </div>
                            @endcan
                        </div>
                        <div class="col-lg-4">
                            <div class="guide-tip">
                                <i class="fas fa-exclamation-circle"></i>
                                <div>
                                    <strong>Perhatikan kata “Lunas”</strong>
                                    Pembayaran yang baru dicatat tapi belum berstatus Lunas belum masuk omzet. Setelah uang benar-benar diterima di rekening, ubah statusnya menjadi Lunas agar laporan tidak tertinggal.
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
                                    <h3>Siapkan contoh surat perusahaan</h3>
                                    <p>Buka menu <strong>Surat Menyurat</strong>. Di sana ada daftar contoh surat bawaan: Penawaran (Quotation), SPK (Surat Perintah Kerja), Invoice/Kuitansi, dan Surat Tugas Vendor. Contoh-contoh ini memakai kode isian otomatis, misalnya kode nama_pria di dalam kurung kurawal akan diganti nama mempelai pria dari data klien saat surat dibuat.</p>
                                    <p>Bila perusahaan Anda punya format surat sendiri, Admin dapat menambah atau mengubah template di menu <strong>Template Surat</strong>. Cukup sekali — surat berikutnya dibuatkan otomatis.</p>
                                </div>
                            </div>
                            <div class="guide-step">
                                <span class="guide-step__num">2</span>
                                <div class="guide-step__body">
                                    <h3>Buat surat untuk satu klien</h3>
                                    <p>Klik <strong>Buat Dokumen</strong>, pilih klien dan jenis suratnya. Aplikasi mengisi nama pasangan, tanggal nikah, paket, dan total biaya secara otomatis, lalu memberi nomor surat yang unik (contoh: <code>012/QT-WO/XII/2026</code>) — nomor ini tidak akan pernah dipakai dua kali, jadi tidak ada surat yang tertukar.</p>
                                </div>
                            </div>
                            <div class="guide-step">
                                <span class="guide-step__num">3</span>
                                <div class="guide-step__body">
                                    <h3>Periksa, lalu kunci dengan Finalisasi</h3>
                                    <p>Selagi statusnya <strong>Draft</strong>, isi surat masih boleh diubah. Setelah yakin benar, klik <strong>Finalisasi</strong> — surat terkunci dan tidak bisa diubah lagi, persis seperti surat yang sudah ditandatangani. Dari halaman dokumen Anda bisa langsung <strong>mencetak</strong> atau menyimpannya sebagai PDF lewat dialog cetak browser.</p>
                                </div>
                            </div>
                            @can('spreadsheets.view')
                                <div class="guide-step">
                                    <span class="guide-step__num">4</span>
                                    <div class="guide-step__body">
                                        <h3>Susun rincian biaya (RAB) seperti memakai Excel</h3>
                                        <p>Buka menu <strong>Spreadsheet / RAB</strong>, pilih kliennya, lalu ketik rincian biayanya langsung di tabelnya. Tidak ada tombol Simpan yang perlu dicari — perubahan <strong>tersimpan sendiri</strong> dalam hitungan detik, dan setiap perubahan tersimpan sebagai versi baru (badge <code>v2</code>, <code>v3</code>, dan seterusnya). Kalau dua orang membuka file yang sama, aplikasi menjaga agar isian terbaru tidak tertimpa yang lama.</p>
                                    </div>
                                </div>
                            @endcan
                        </div>
                        <div class="col-lg-4">
                            <div class="guide-tip">
                                <i class="fas fa-file-alt"></i>
                                <div>
                                    <strong>Sebelum mencetak, periksa tiga hal ini</strong>
                                    Nama pasangan, tanggal nikah, dan total biaya. Tiga hal itu yang paling sering berubah di menit-menit terakhir menjelang penandatanganan.
                                </div>
                            </div>
                            <div class="guide-side-title mt-4">Pintasan</div>
                            <div class="guide-shortcuts">
                                <a href="{{ route('documents.index') }}" class="md-quick"><i class="fas fa-file-signature"></i> Surat menyurat</a>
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
                                    <h3>Tampilkan presentasi bisnis di layar</h3>
                                    <p>Klik <strong>Presentasi Bisnis</strong> di dashboard. Halaman ini berisi slide-slide ringkasan: omzet, klien baru, paket terlaris, dan agenda terdekat. Pindah slide dengan tombol panah, tombol <kbd>←</kbd> <kbd>→</kbd> di keyboard, atau titik-titik kecil di bawah layar. Tombol layar penuh membuat slide memenuhi layar saat rapat.</p>
                                    <p>Di bagian atas ada pilihan rentang <strong>3, 6, atau 12 bulan</strong> — seluruh angka di slide ikut berubah mengikuti pilihan itu.</p>
                                </div>
                            </div>
                            <div class="guide-step">
                                <span class="guide-step__num">2</span>
                                <div class="guide-step__body">
                                    <h3>Cetak laporan untuk dibagikan atau diarsipkan</h3>
                                    <p>Di dashboard, klik <strong>Cetak Laporan</strong>. Formulirnya muncul langsung di halaman — centang bagian yang ingin dicetak (omzet, pipeline, pengeluaran, dan lain-lain), pilih rentang bulannya, lalu klik <strong>Buka Laporan</strong>.</p>
                                    <p>Halaman laporan sudah rapi dalam ukuran kertas A4. Untuk menyimpannya sebagai berkas PDF, klik tombol cetak pada halaman laporan, lalu pada dialog yang muncul pilih <strong>Save as PDF</strong> (Simpan sebagai PDF).</p>
                                </div>
                            </div>
                            <div class="guide-step">
                                <span class="guide-step__num">3</span>
                                <div class="guide-step__body">
                                    <h3>Angka di presentasi selalu sama dengan dashboard</h3>
                                    <p>Presentasi dan laporan membaca data yang sama persis dengan dashboard, jadi tidak ada cerita “angka di slide berbeda dengan angka di sistem”. Selama data klien dan pembayaran dicatat dengan benar, semua laporan ikut benar.</p>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-4">
                            <div class="guide-tip">
                                <i class="fas fa-chart-line"></i>
                                <div>
                                    <strong>Simpan PDF untuk rapat?</strong>
                                    Tekan <kbd>Ctrl</kbd> + <kbd>P</kbd> pada halaman presentasi untuk menyimpan seluruh slide sebagai satu berkas PDF yang mudah dibagikan lewat WhatsApp atau email.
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
                                        <h3>Isi identitas perusahaan Anda</h3>
                                        <p>Buka menu <strong>Pengaturan</strong>. Pada tab <strong>Perusahaan</strong> isi nama perusahaan, alamat, telepon, dan rekening perusahaan. Isian ini dipakai pada surat penawaran dan invoice, jadi pastikan tidak ada yang tertukar.</p>
                                    </div>
                                </div>
                                <div class="guide-step">
                                    <span class="guide-step__num">2</span>
                                    <div class="guide-step__body">
                                        <h3>Hubungkan website dan WhatsApp bila siap</h3>
                                        <p>Pada tab <strong>API Connect</strong> ada tombol <strong>Rotasi API Key</strong> untuk membuat “kunci rahasia” baru agar formulir di website perusahaan bisa mengirim calon pengantin langsung ke aplikasi ini. Kunci lama otomatis berhenti berlaku, jadi ganti kunci bila ada yang bocor atau berganti orang yang mengurus website.</p>
                                        <p>Bagian WhatsApp dan Google Calendar boleh dikosongkan dulu — aplikasi tetap berjalan normal untuk semua pekerjaan internal. Isi bagian ini belakangan bersama tim teknis bila perusahaan sudah siap.</p>
                                    </div>
                                </div>
                                <div class="guide-step">
                                    <span class="guide-step__num">3</span>
                                    <div class="guide-step__body">
                                        <h3>Atur warna menu dan tombol</h3>
                                        <p>Pada tab <strong>Tampilan</strong> Anda dapat memilih warna sisi menu dan warna tombol. Perubahan langsung terlihat dan berlaku untuk semua orang di perusahaan — pilih yang paling nyaman dibaca tim Anda.</p>
                                    </div>
                                </div>
                                <div class="guide-step">
                                    <span class="guide-step__num">4</span>
                                    <div class="guide-step__body">
                                        <h3>Khusus Super Admin: bersihkan data demo untuk presentasi</h3>
                                        <p>Tab <strong>Reset Data</strong> (hanya terlihat oleh Super Admin) menghapus seluruh data contoh — klien, pembayaran, surat, dan seisinya — tetapi <strong>akun, pengaturan, dan contoh surat tetap ada</strong>. Gunakan ini sebelum presentasi besar agar layar terlihat bersih dan siap diisi data asli. Tindakan ini tidak bisa dibatalkan, aplikasi akan meminta konfirmasi terlebih dahulu.</p>
                                    </div>
                                </div>
                            @endcan
                            <div class="guide-step">
                                <span class="guide-step__num">5</span>
                                <div class="guide-step__body">
                                    <h3>Pahami batas wewenang masing-masing peran</h3>
                                    <p>Setiap orang masuk dengan perannya sendiri, dan menu yang bukan wewenangnya otomatis disembunyikan:</p>
                                    <ul>
                                        <li><strong>Super Admin &amp; Admin</strong> — bisa membuka semuanya, termasuk Pengaturan.</li>
                                        <li><strong>PIC</strong> — mengurus kliennya dari awal sampai selesai.</li>
                                        <li><strong>Koordinator</strong> — fokus ke vendor, agenda, dan hari-H di lapangan.</li>
                                        <li><strong>Finance</strong> — fokus ke pembayaran, pengeluaran, dan laporan uang.</li>
                                    </ul>
                                    <p>Kalau Anda merasa butuh menu yang tidak terlihat, itu artinya menu tersebut memang di luar wewenang peran Anda — hubungi Admin, jangan memakai akun orang lain.</p>
                                </div>
                            </div>
                            <div class="guide-step">
                                <span class="guide-step__num">6</span>
                                <div class="guide-step__body">
                                    <h3>Jaga akun Anda</h3>
                                    <p>Gunakan kata sandi yang kuat dan jangan dipakai bersama-sama. Selesai bekerja di komputer bersama, klik foto/nama Anda di pojok kanan atas lalu pilih <strong>Keluar</strong>. Satu akun untuk satu orang membuat jejak pekerjaan setiap orang jelas dan aman.</p>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-4">
                            <div class="guide-tip">
                                <i class="fas fa-shield-alt"></i>
                                <div>
                                    <strong>Butuh bantuan lain?</strong>
                                    Hubungi Admin perusahaan Anda untuk menambah pengguna baru, mengganti kata sandi yang lupa, atau mengubah wewenang seseorang. Admin dapat mengaturnya di tab Pengelolaan Akun — tanpa perlu bantuan teknis luar.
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
