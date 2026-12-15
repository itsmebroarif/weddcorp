<?php

namespace Database\Seeders;

use App\Core\Enums\AgendaStatus;
use App\Core\Enums\ClientPackageItemType;
use App\Core\Enums\ClientStatus;
use App\Core\Enums\DocumentStatus;
use App\Core\Enums\DocumentType;
use App\Core\Enums\LeadSource;
use App\Core\Enums\MessageChannel;
use App\Core\Enums\NotificationChannel;
use App\Core\Enums\NotificationStatus;
use App\Core\Enums\PaymentMethod;
use App\Core\Enums\PaymentStatus;
use App\Core\Enums\PaymentTermStatus;
use App\Core\Enums\ServiceUnit;
use App\Core\Enums\SettingType;
use App\Core\Enums\UserRole;
use App\Core\Enums\VendorAssignmentStatus;
use App\Core\Enums\WebhookEventStatus;
use App\Core\Support\HtmlSanitizer;
use App\Modules\Auth\Models\User;
use App\Modules\Clients\Models\AgendaItem;
use App\Modules\Clients\Models\Client;
use App\Modules\Clients\Models\ClientGuest;
use App\Modules\Clients\Models\ClientPackageItem;
use App\Modules\Clients\Models\ClientStatusHistory;
use App\Modules\Clients\Models\ClientVendor;
use App\Modules\Clients\Models\Meeting;
use App\Modules\Clients\Models\Rundown;
use App\Modules\Documents\Models\DocumentTemplate;
use App\Modules\Documents\Models\GeneratedDocument;
use App\Modules\Documents\Services\DocumentParserService;
use App\Modules\Leads\Models\WebhookEvent;
use App\Modules\Notifications\Models\MessageTemplate;
use App\Modules\Notifications\Models\NotificationLog;
use App\Modules\Packages\Models\Package;
use App\Modules\Packages\Models\PackageItem;
use App\Modules\Packages\Models\ServiceItem;
use App\Modules\Payments\Models\Expense;
use App\Modules\Payments\Models\Payment;
use App\Modules\Payments\Models\PaymentTerm;
use App\Modules\Settings\Models\Setting;
use App\Modules\Spreadsheets\Models\Spreadsheet;
use App\Modules\Vendors\Models\Vendor;
use App\Modules\Vendors\Models\VendorCategory;
use Carbon\Carbon;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

/**
 * Data demo lengkap untuk MVP (prd.md M0-07).
 *
 * Dijalankan oleh DatabaseSeeder setelah migrate:fresh.
 * Password semua user demo: "password".
 */
class DemoDataSeeder extends Seeder
{
    private User $superAdmin;

    private User $admin;

    private User $pic;

    private User $coordinator;

    private User $finance;

    public function run(): void
    {
        $this->seedUsers();
        $this->seedSettingsAndTemplates();
        $this->seedVendorsAndCatalog();
        $this->seedPackages();
        $this->seedClients();
        $this->seedAgenda();
    }

    /**
     * Kartu agenda awal untuk papan Kanban tiap project wedding.
     */
    private function seedAgenda(): void
    {
        $templates = [
            ['Konsultasi awal & pengajuan paket', AgendaStatus::Completed, -20, 'Kantor Vivace Jakarta'],
            ['Survey venue dan ukur lokasi', AgendaStatus::InProgress, -7, 'Gedung Sasana Kriya TMII'],
            ['Finalisasi dekorasi & katalog', AgendaStatus::InProgress, 3, 'Online Meeting'],
            ['Teknis rundown dengan vendor', AgendaStatus::Registered, 14, 'Lokasi Acara'],
            ['Serah terima dokumen acara', AgendaStatus::Registered, 30, 'Kantor Vivace Jakarta'],
        ];

        foreach (Client::all() as $client) {
            foreach ($templates as $index => [$title, $status, $offsetDay, $location]) {
                AgendaItem::firstOrCreate(
                    ['client_id' => $client->id, 'title' => $title],
                    [
                        'description' => 'Agenda otomatis untuk monitoring project '.$client->fullName().'.',
                        'scheduled_at' => now()->addDays($offsetDay)->setTime(10, 0),
                        'location' => $location,
                        'assigned_to' => $client->assigned_to,
                        'status' => $status,
                        'sort_order' => $index + 1,
                    ],
                );
            }
        }
    }

    private function seedUsers(): void
    {
        $this->superAdmin = User::firstOrCreate(
            ['email' => 'superadmin@wedflow.test'],
            [
                'name' => 'Vivace Super Admin',
                'phone' => '6285810712597',
                'password' => Hash::make('password'),
                'role' => UserRole::SuperAdmin,
                'last_login_at' => now(),
            ],
        );

        $this->admin = User::firstOrCreate(
            ['email' => 'admin@wedflow.test'],
            [
                'name' => 'Arif Administrator',
                'phone' => '6281111000001',
                'password' => Hash::make('password'),
                'role' => UserRole::Admin,
                'last_login_at' => now(),
            ],
        );

        $this->pic = User::firstOrCreate(
            ['email' => 'pic@wedflow.test'],
            [
                'name' => 'Rani PIC',
                'phone' => '6281286857772',
                'password' => Hash::make('password'),
                'role' => UserRole::Pic,
            ],
        );

        $this->coordinator = User::firstOrCreate(
            ['email' => 'coordinator@wedflow.test'],
            [
                'name' => 'Sari Koordinator',
                'phone' => '6281111000002',
                'password' => Hash::make('password'),
                'role' => UserRole::Coordinator,
            ],
        );

        $this->finance = User::firstOrCreate(
            ['email' => 'finance@wedflow.test'],
            [
                'name' => 'Budi Keuangan',
                'phone' => '6281111000003',
                'password' => Hash::make('password'),
                'role' => UserRole::Finance,
            ],
        );
    }

    private function seedSettingsAndTemplates(): void
    {
        $settings = [
            ['group' => 'webhook', 'key' => 'webhook_api_key', 'value' => Crypt::encryptString('wf_live_demo_9f4c2b7a1e8d'), 'type' => SettingType::Encrypted, 'description' => 'API key untuk webhook landing page'],
            ['group' => 'company', 'key' => 'company_name', 'value' => 'Vivace Wedding Planner', 'type' => SettingType::String, 'description' => null],
            ['group' => 'company', 'key' => 'company_address', 'value' => 'Jl. Krendang Raya No.58, RT.10/RW.1, Krendang, Tambora, Jakarta Barat, DKI Jakarta 11260', 'type' => SettingType::String, 'description' => null],
            ['group' => 'company', 'key' => 'company_phone', 'value' => '6285810712597', 'type' => SettingType::String, 'description' => 'WhatsApp Vivace Jakarta 1'],
            ['group' => 'company', 'key' => 'company_email', 'value' => '', 'type' => SettingType::String, 'description' => null],
            ['group' => 'company', 'key' => 'company_bank_name', 'value' => 'BCA', 'type' => SettingType::String, 'description' => null],
            ['group' => 'company', 'key' => 'company_bank_account', 'value' => '1234567890', 'type' => SettingType::String, 'description' => null],
            ['group' => 'company', 'key' => 'company_bank_holder', 'value' => 'PT WedFlow Indonesia', 'type' => SettingType::String, 'description' => null],
            ['group' => 'whatsapp', 'key' => 'wa_enabled', 'value' => '0', 'type' => SettingType::Boolean, 'description' => 'Aktifkan gateway WA'],
            ['group' => 'whatsapp', 'key' => 'wa_api_url', 'value' => '', 'type' => SettingType::String, 'description' => 'Endpoint gateway'],
            ['group' => 'whatsapp', 'key' => 'wa_api_token', 'value' => '', 'type' => SettingType::Encrypted, 'description' => 'Token gateway'],
            ['group' => 'whatsapp', 'key' => 'wa_admin_number', 'value' => '6281111000001', 'type' => SettingType::String, 'description' => 'Nomor admin notifikasi'],
            ['group' => 'google_calendar', 'key' => 'gcal_calendar_id', 'value' => '', 'type' => SettingType::String, 'description' => 'Calendar ID'],
            ['group' => 'google_calendar', 'key' => 'gcal_service_account_json', 'value' => '', 'type' => SettingType::Encrypted, 'description' => 'JSON Service Account'],
        ];

        foreach ($settings as $setting) {
            Setting::updateOrCreate(['key' => $setting['key']], $setting + ['updated_by' => $this->admin->id]);
        }

        $templates = [
            ['channel' => MessageChannel::Whatsapp, 'key' => 'lead_welcome_client', 'name' => 'Sambutan Prospek (Klien)', 'body' => 'Halo {{nama_pria}} & {{nama_wanita}}, terima kasih sudah tertarik dengan WedFlow! 🎉 Konsultasi awal Anda dijadwalkan {{tanggal_konsultasi}}. Lihat ringkasan Anda di {{portal_url}}.'],
            ['channel' => MessageChannel::Whatsapp, 'key' => 'lead_notify_admin', 'name' => 'Notifikasi Prospek (Admin)', 'body' => '📞 Prospek baru: {{nama_pria}} & {{nama_wanita}} ({{telefon}}) — pernikahan {{tanggal_nikah}}. Detail: {{portal_url}}'],
            ['channel' => MessageChannel::Whatsapp, 'key' => 'payment_reminder_h3', 'name' => 'Pengingat Jatuh Tempo H-3', 'body' => 'Halo {{nama}}, pengingat pembayaran {{termin}} sebesar {{nominal}} jatuh tempo {{tanggal}}. Terima kasih 🙏'],
            ['channel' => MessageChannel::Whatsapp, 'key' => 'event_reminder_h7', 'name' => 'Pengingat Acara H-7', 'body' => 'Halo {{nama}}, acara pernikahan Anda {{tanggal}} di {{venue}} tinggal 7 hari. Rundown: {{portal_url}}'],
        ];

        foreach ($templates as $template) {
            MessageTemplate::firstOrCreate(
                ['channel' => $template['channel'], 'key' => $template['key']],
                $template,
            );
        }

        $documentTemplates = [
            ['name' => 'Quotation / Penawaran', 'slug' => 'quotation-penawaran', 'type' => DocumentType::Quotation, 'prefix' => 'QT-WO',
                'body' => '<div class="doc-title">QUOTATION</div>'
                    .'<p class="doc-subtitle">Penawaran paket layanan pernikahan</p>'
                    .'<div class="doc-number"><span>Nomor: <strong>{{nomor_surat}}</strong></span><span>{{tanggal_surat}}</span></div>'
                    .'<p class="doc-salutation">Yth. {{nama_pria}} &amp; {{nama_wanita}},</p>'
                    .'<p>Dengan hormat, kami mengajukan penawaran paket <strong>{{nama_paket}}</strong> untuk acara pernikahan pada <strong>{{tanggal_nikah}}</strong> di {{lokasi_venue}}.</p>'
                    .'<p>Berikut rincian item dan estimasi biaya yang kami tawarkan:</p>'
                    .'{{daftar_item_paket}}'
                    .'<div class="doc-total"><span>Total keseluruhan</span><strong>{{total_biaya}}</strong></div>'
                    .'<p><em>Terbilang: {{terbilang_biaya}}</em></p>'
                    .'<p>Demikian penawaran ini kami sampaikan. Kami siap mendiskusikan penyesuaian lebih lanjut sesuai kebutuhan Anda.</p>'
                    .'<div class="doc-sign"><div class="doc-sign__block"><div>Hormat kami,</div><div class="doc-sign__space"></div>'
                    .'<div class="doc-sign__name">{{company_name}}</div></div></div>'],
            ['name' => 'SPK (Surat Perintah Kerja)', 'slug' => 'spk-surat-perintah-kerja', 'type' => DocumentType::Spk, 'prefix' => 'SPK-WO',
                'body' => '<div class="doc-title">SURAT PERINTAH KERJA</div>'
                    .'<p class="doc-subtitle">Penugasan pelaksanaan acara pernikahan</p>'
                    .'<div class="doc-number"><span>Nomor: <strong>{{nomor_surat}}</strong></span><span>{{tanggal_surat}}</span></div>'
                    .'<p class="doc-salutation">Yth. Tim Operasional,</p>'
                    .'<p>Dengan ini kami perintahkan pelaksanaan acara pernikahan <strong>{{nama_pria}} &amp; {{nama_wanita}}</strong> pada <strong>{{tanggal_nikah}}</strong> di {{lokasi_venue}}.</p>'
                    .'<p>Paket yang dikerjakan: <strong>{{nama_paket}}</strong>. Nilai kontrak: <strong>{{total_biaya}}</strong> ({{terbilang_biaya}}).</p>'
                    .'{{daftar_item_paket}}'
                    .'<p>Apabila terdapat perubahan teknis, mohon koordinasi dengan PIC yang ditunjuk.</p>'
                    .'<div class="doc-sign"><div class="doc-sign__block"><div>Hormat kami,</div><div class="doc-sign__space"></div>'
                    .'<div class="doc-sign__name">{{company_name}}</div></div></div>'],
            ['name' => 'Invoice / Kuitansi', 'slug' => 'invoice-kuitansi', 'type' => DocumentType::Invoice, 'prefix' => 'INV-WO',
                'body' => '<div class="doc-title">INVOICE</div>'
                    .'<p class="doc-subtitle">Tagihan pembayaran paket pernikahan</p>'
                    .'<div class="doc-number"><span>Nomor: <strong>{{nomor_surat}}</strong></span><span>{{tanggal_surat}}</span></div>'
                    .'<p class="doc-salutation">Yth. {{nama_pria}} &amp; {{nama_wanita}},</p>'
                    .'<p>Tagihan atas paket <strong>{{nama_paket}}</strong> untuk acara pada {{tanggal_nikah}} di {{lokasi_venue}}.</p>'
                    .'{{tabel_termin_pembayaran}}'
                    .'<div class="doc-total"><span>Total tagihan</span><strong>{{total_biaya}}</strong></div>'
                    .'<p><em>Terbilang: {{terbilang_biaya}}</em></p>'
                    .'<p>Mohon pembayaran dilakukan sesuai jadwal termin di atas. Hubungi {{company_phone}} untuk konfirmasi.</p>'
                    .'<div class="doc-sign"><div class="doc-sign__block"><div>Hormat kami,</div><div class="doc-sign__space"></div>'
                    .'<div class="doc-sign__name">{{company_name}}</div></div></div>'],
            ['name' => 'Surat Tugas Vendor', 'slug' => 'surat-tugas-vendor', 'type' => DocumentType::VendorAssignment, 'prefix' => 'TGS-WO',
                'body' => '<div class="doc-title">SURAT TUGAS VENDOR</div>'
                    .'<p class="doc-subtitle">Penugasan dukungan teknis acara</p>'
                    .'<div class="doc-number"><span>Nomor: <strong>{{nomor_surat}}</strong></span><span>{{tanggal_surat}}</span></div>'
                    .'<p class="doc-salutation">Yth. Vendor yang ditunjuk,</p>'
                    .'<p>Dengan ini kami tugaskan vendor untuk mendukung pelaksanaan acara pernikahan <strong>{{nama_pria}} &amp; {{nama_wanita}}</strong> pada <strong>{{tanggal_nikah}}</strong> di {{lokasi_venue}}.</p>'
                    .'<p>Jumlah tamu: <strong>{{jumlah_tamu}}</strong> orang. Rincian layanan tercantum di bawah ini.</p>'
                    .'{{daftar_item_paket}}'
                    .'<p>Mohon konfirmasi kesediaan dan koordinasi teknis dengan PIC kami.</p>'
                    .'<div class="doc-sign"><div class="doc-sign__block"><div>Hormat kami,</div><div class="doc-sign__space"></div>'
                    .'<div class="doc-sign__name">{{company_name}}</div></div></div>'],
        ];

        foreach ($documentTemplates as $template) {
            DocumentTemplate::updateOrCreate(
                ['slug' => $template['slug']],
                $template + [
                    'description' => 'Template bawaan WedFlow CRM',
                    'is_active' => true,
                    'created_by' => $this->admin->id,
                ],
            );
        }
    }

    /**
     * @var array<string, ServiceItem>
     */
    private array $serviceItems = [];

    private function seedVendorsAndCatalog(): void
    {
        $categories = collect([
            ['name' => 'Venue', 'slug' => 'venue'],
            ['name' => 'Catering', 'slug' => 'catering'],
            ['name' => 'Dokumentasi', 'slug' => 'dokumentasi'],
            ['name' => 'Dekorasi', 'slug' => 'dekorasi'],
            ['name' => 'Entertainment', 'slug' => 'entertainment'],
        ])->map(fn (array $data) => VendorCategory::firstOrCreate(
            ['slug' => $data['slug']],
            $data + ['sort_order' => 0, 'description' => null],
        ));

        $vendors = [
            ['name' => 'Gedung Sasana Kriya', 'category' => 'venue', 'city' => 'Jakarta'],
            ['name' => 'Catering Rasa Kita', 'category' => 'catering', 'city' => 'Jakarta'],
            ['name' => 'Lensa Bahagia Studio', 'category' => 'dokumentasi', 'city' => 'Depok'],
            ['name' => 'Dekor Anggun Florist', 'category' => 'dekorasi', 'city' => 'Bekasi'],
            ['name' => 'Sentosa Music Ensemble', 'category' => 'entertainment', 'city' => 'Jakarta'],
        ];

        $vendorModels = [];

        foreach ($vendors as $index => $data) {
            $category = $categories->firstWhere('slug', $data['category']);

            $vendorModels[$data['category']] = Vendor::firstOrCreate(
                ['name' => $data['name']],
                [
                    'vendor_category_id' => $category?->id,
                    'contact_person' => fake()->name(),
                    'phone' => '62822220000'.($index + 1),
                    'email' => Str::slug($data['name']).'@vendor.test',
                    'address' => 'Jl. Contoh No. '.($index + 1),
                    'city' => $data['city'],
                    'bank_name' => 'BCA',
                    'bank_account' => '987654321'.$index,
                    'bank_holder' => strtoupper($data['name']),
                    'website' => null,
                    'rating' => 5 - $index % 3,
                    'notes' => null,
                    'is_active' => true,
                ],
            );
        }

        $catalog = [
            ['name' => 'Sewa Gedung 8 Jam', 'sku' => 'VEN-001', 'category' => 'Venue', 'unit' => ServiceUnit::Hari, 'cost' => 15_000_000, 'selling' => 20_000_000, 'vendor' => 'venue'],
            ['name' => 'Paket Catering 500 Pax', 'sku' => 'CAT-001', 'category' => 'Catering', 'unit' => ServiceUnit::Pax, 'cost' => 45_000_000, 'selling' => 60_000_000, 'vendor' => 'catering'],
            ['name' => 'Catering 300 Pax', 'sku' => 'CAT-002', 'category' => 'Catering', 'unit' => ServiceUnit::Pax, 'cost' => 27_000_000, 'selling' => 36_000_000, 'vendor' => 'catering'],
            ['name' => 'Photo & Video Cinematic', 'sku' => 'DOC-001', 'category' => 'Dokumentasi', 'unit' => ServiceUnit::Paket, 'cost' => 12_000_000, 'selling' => 18_000_000, 'vendor' => 'dokumentasi'],
            ['name' => 'Photobooth + Album', 'sku' => 'DOC-002', 'category' => 'Dokumentasi', 'unit' => ServiceUnit::Paket, 'cost' => 4_000_000, 'selling' => 6_500_000, 'vendor' => 'dokumentasi'],
            ['name' => 'Dekorasi Pelaminan Premium', 'sku' => 'DEC-001', 'category' => 'Decoration', 'unit' => ServiceUnit::Paket, 'cost' => 18_000_000, 'selling' => 27_000_000, 'vendor' => 'dekorasi'],
            ['name' => 'Dekorasi Meja Tamu', 'sku' => 'DEC-002', 'category' => 'Decoration', 'unit' => ServiceUnit::Unit, 'cost' => 500_000, 'selling' => 900_000, 'vendor' => 'dekorasi'],
            ['name' => 'MC Profesional', 'sku' => 'ENT-001', 'category' => 'MC', 'unit' => ServiceUnit::Hari, 'cost' => 3_000_000, 'selling' => 5_000_000, 'vendor' => 'entertainment'],
            ['name' => 'Band Akustik 4 Jam', 'sku' => 'ENT-002', 'category' => 'Entertainment', 'unit' => ServiceUnit::Jam, 'cost' => 6_000_000, 'selling' => 9_500_000, 'vendor' => 'entertainment'],
            ['name' => 'DJ & Sound System', 'sku' => 'ENT-003', 'category' => 'Entertainment', 'unit' => ServiceUnit::Paket, 'cost' => 7_000_000, 'selling' => 11_000_000, 'vendor' => 'entertainment'],
            ['name' => 'Mobil Pengantin Alphard', 'sku' => 'TRA-001', 'category' => 'Transportasi', 'unit' => ServiceUnit::Unit, 'cost' => 3_500_000, 'selling' => 5_500_000, 'vendor' => null],
            ['name' => 'Wedding Organizer 15 Orang', 'sku' => 'ATT-001', 'category' => 'Attire', 'unit' => ServiceUnit::Unit, 'cost' => 10_000_000, 'selling' => 15_000_000, 'vendor' => null],
            ['name' => 'Rias Pengantin & Busana', 'sku' => 'ATT-002', 'category' => 'Attire', 'unit' => ServiceUnit::Paket, 'cost' => 8_000_000, 'selling' => 12_500_000, 'vendor' => null],
            ['name' => 'Souvenir 500 pcs', 'sku' => 'SOU-001', 'category' => 'Souvenir', 'unit' => ServiceUnit::Unit, 'cost' => 5_000_000, 'selling' => 8_000_000, 'vendor' => null],
            ['name' => 'Sultan & Dokumen Pernikahan', 'sku' => 'LAIN-001', 'category' => 'Lainnya', 'unit' => ServiceUnit::Paket, 'cost' => 2_000_000, 'selling' => 3_500_000, 'vendor' => null],
            // Item layanan tambahan dari rincian paket vivace.id (diperiksa 15 Des 2026).
            ['name' => 'Koordinator Acara Profesional', 'sku' => 'WO-001', 'category' => 'Wedding Organizer', 'unit' => ServiceUnit::Paket, 'cost' => 8_000_000, 'selling' => 12_000_000, 'vendor' => null],
            ['name' => 'Buku Pernikahan Custom', 'sku' => 'WO-002', 'category' => 'Wedding Organizer', 'unit' => ServiceUnit::Paket, 'cost' => 500_000, 'selling' => 1_500_000, 'vendor' => null],
            ['name' => 'Konsultasi Onsite Privat & Pencatatan Sipil', 'sku' => 'WO-003', 'category' => 'Wedding Organizer', 'unit' => ServiceUnit::Paket, 'cost' => 1_000_000, 'selling' => 2_500_000, 'vendor' => null],
            ['name' => 'Usher Kotak Angpao & Wedding Content Creator', 'sku' => 'WO-004', 'category' => 'Wedding Organizer', 'unit' => ServiceUnit::Paket, 'cost' => 2_000_000, 'selling' => 3_500_000, 'vendor' => null],
            ['name' => 'Gaun Pengantin Eksklusif, Gaun Ibu & Bridesmaid', 'sku' => 'ATT-003', 'category' => 'Attire', 'unit' => ServiceUnit::Paket, 'cost' => 20_000_000, 'selling' => 35_000_000, 'vendor' => null],
            ['name' => 'Jas Pengantin Pria Custom', 'sku' => 'ATT-004', 'category' => 'Attire', 'unit' => ServiceUnit::Paket, 'cost' => 6_000_000, 'selling' => 10_000_000, 'vendor' => null],
            ['name' => 'Busana Sangjit, Cheongsam & Changsan', 'sku' => 'ATT-005', 'category' => 'Attire', 'unit' => ServiceUnit::Paket, 'cost' => 3_000_000, 'selling' => 6_000_000, 'vendor' => null],
            ['name' => 'Foto Prewedding Studio & Outdoor', 'sku' => 'DOC-003', 'category' => 'Dokumentasi', 'unit' => ServiceUnit::Paket, 'cost' => 5_000_000, 'selling' => 9_000_000, 'vendor' => 'dokumentasi'],
            ['name' => 'Same Day Edit Video Pernikahan', 'sku' => 'DOC-004', 'category' => 'Dokumentasi', 'unit' => ServiceUnit::Paket, 'cost' => 4_000_000, 'selling' => 8_000_000, 'vendor' => 'dokumentasi'],
            ['name' => 'Backdrop Sangjit Custom 4 x 2,5 m', 'sku' => 'DEC-003', 'category' => 'Decoration', 'unit' => ServiceUnit::Paket, 'cost' => 2_500_000, 'selling' => 5_000_000, 'vendor' => 'dekorasi'],
            ['name' => 'Kue Pengantin Bertingkat', 'sku' => 'DEC-004', 'category' => 'Decoration', 'unit' => ServiceUnit::Unit, 'cost' => 3_000_000, 'selling' => 6_000_000, 'vendor' => 'dekorasi'],
            ['name' => 'Penyanyi, Keyboard & Saksofon', 'sku' => 'ENT-004', 'category' => 'Entertainment', 'unit' => ServiceUnit::Paket, 'cost' => 5_000_000, 'selling' => 9_000_000, 'vendor' => 'entertainment'],
            ['name' => 'Make Up Artist Pengantin & Ibu', 'sku' => 'MUA-001', 'category' => 'Rias', 'unit' => ServiceUnit::Paket, 'cost' => 4_000_000, 'selling' => 7_500_000, 'vendor' => null],
            ['name' => 'Fotografer Sangjit 3 Jam + Edit Tanpa Batas', 'sku' => 'DOC-005', 'category' => 'Dokumentasi', 'unit' => ServiceUnit::Paket, 'cost' => 1_500_000, 'selling' => 3_000_000, 'vendor' => 'dokumentasi'],
        ];

        foreach ($catalog as $item) {
            $this->serviceItems[$item['sku']] = ServiceItem::firstOrCreate(
                ['sku' => $item['sku']],
                [
                    'vendor_id' => $item['vendor'] !== null ? ($vendorModels[$item['vendor']]?->id ?? null) : null,
                    'name' => $item['name'],
                    'category' => $item['category'],
                    'unit' => $item['unit'],
                    'cost_price' => $item['cost'],
                    'selling_price' => $item['selling'],
                    'description' => null,
                    'is_active' => true,
                ],
            );
        }
    }

    /**
     * @var array<string, Package>
     */
    private array $packages = [];

    private function seedPackages(): void
    {
        // Katalog produk diambil dari https://vivace.id/ (nama, harga "Mulai dari",
        // dan rincian cakupan per paket — diperiksa 15 Des 2026).
        $packages = [
            ['name' => 'Half Day — Wedding Organizer', 'slug' => 'half-day-wedding-organizer', 'price' => 14_888_000, 'items' => ['WO-001', 'WO-002', 'WO-003', 'ENT-001'], 'description' => 'Mulai dari IDR 14.888.000. 10 jam layanan khusus di hari perayaan, 7 koordinator acara profesional, buku pernikahan custom, pengaturan teknis onsite menyeluruh, untuk maksimal 500 tamu (standing party). Termasuk koordinasi online tanpa batas, akses properti premium VWP, konsultasi onsite privat, dan pencatatan sipil.'],
            ['name' => 'Full Day — Wedding Organizer', 'slug' => 'full-day-wedding-organizer', 'price' => 29_888_000, 'items' => ['WO-001', 'WO-002', 'WO-003', 'WO-004', 'ENT-001'], 'description' => 'Mulai dari IDR 29.888.000. 20 jam layanan khusus di hari perayaan, 10 koordinator acara profesional, buku pernikahan custom, layanan untuk maksimal 500 tamu (standing party), serta 2 usher kotak angpao & wedding content creator. Termasuk koordinasi online tanpa batas, pengaturan teknis onsite, akses properti premium VWP, konsultasi onsite privat, dan pencatatan sipil.'],
            ['name' => '9 Months Journey — Wedding Planner', 'slug' => '9-months-journey-wedding-planner', 'price' => 43_888_000, 'items' => ['WO-001', 'WO-002', 'WO-003', 'WO-004', 'DOC-001'], 'description' => 'Mulai dari IDR 43.888.000. Timeline persiapan pernikahan selama 9 bulan, mood board impian, penyusunan buku keuangan sejak awal, follow-up vendor & lembar pengecekan, sudah termasuk layanan & benefit Wedding Organizer, pengingat checklist, pencatatan sipil, 2 usher kotak angpao, wedding content creator, layanan check-in tamu, antar-jemput perlengkapan, serta MC & 2 kru untuk hari lamaran/sangjit (S&K).'],
            ['name' => 'Majestic Love', 'slug' => 'majestic-love', 'price' => 169_888_000, 'items' => ['WO-001', 'ATT-003', 'ATT-004', 'DEC-001', 'DEC-004', 'DOC-003', 'DOC-001', 'TRA-001', 'ENT-004', 'MUA-001'], 'description' => 'Mulai dari IDR 169.888.000. Paket all-in-one: Wedding Planner & Organizer (direktur proyek, manajer proyek & 9 koordinator, persiapan 9 bulan), 1 gaun pengantin eksklusif (atau gaun prewedding/cheongsam), 2 gaun ibu, 2 gaun bridesmaid, 1 setelan jas pengantin pria custom, dekorasi lengkap & kue pengantin 3 tingkat + 3 kue keluarga, foto prewedding studio & outdoor plus hari-H (2 fotografer & 2 videografer), mobil pengantin Alphard dengan sopir & dekorasi, hiburan (MC, penyanyi, keyboard & saksofon), serta MUA untuk pengantin & 2 ibu.'],
            ['name' => 'Vivace Signature', 'slug' => 'vivace-signature', 'price' => 248_888_000, 'items' => ['WO-001', 'ATT-003', 'ATT-004', 'DEC-001', 'DEC-004', 'DOC-003', 'DOC-001', 'DOC-004', 'TRA-001', 'ENT-004', 'ENT-002', 'MUA-001'], 'description' => 'Mulai dari IDR 248.888.000. Paket signature all-in-one: Wedding Planner & Organizer oleh Yohan Chris (direktur proyek, manajer proyek, administrasi & 9 koordinator), 1 gaun pengantin eksklusif (atau gaun prewedding/cheongsam), 2 gaun ibu, 2 gaun bridesmaid, jas pengantin pria custom lengkap dengan fitting home service, dekorasi lengkap & kue pengantin 5 tingkat + 8 kue keluarga, foto prewedding studio & outdoor plus hari-H dengan same day edit, mobil pengantin Alphard dengan sopir & dekorasi, hiburan lengkap (MC, 2 penyanyi, bass, drum, keyboard & saksofon), serta MUA untuk pengantin & 2 ibu.'],
            ['name' => 'Dynasty — Sangjit Package', 'slug' => 'dynasty-sangjit-package', 'price' => 9_888_000, 'items' => ['DEC-003', 'DEC-002', 'DOC-005', 'ENT-001'], 'description' => 'IDR 9.888.000 net. Backdrop sangjit custom 4 x 2,5 m, 2 standing flower + lighting, fotografer 3 jam + edit tanpa batas, MC profesional, sangjit organizer + 2 kru, shuangxi besar + 10 standing baki emas, 8 baki akrilik premium + 2 keranjang buah, label custom, konten video story Instagram, dan briefing keluarga 30 menit sebelum acara.'],
            ['name' => 'Heritage — Sangjit Package', 'slug' => 'heritage-sangjit-package', 'price' => 12_888_000, 'items' => ['DEC-003', 'DEC-002', 'DOC-005', 'ENT-001', 'ATT-005'], 'description' => 'IDR 12.888.000 net. Semua isi Dynasty, ditambah busana sangjit untuk pria & wanita, cheongsam lengkap dengan aksesoris rambut & kipas/lampion sangjit, serta changsan untuk mempelai pria.'],
        ];

        foreach ($packages as $definition) {
            $package = Package::firstOrCreate(
                ['slug' => $definition['slug']],
                [
                    'name' => $definition['name'],
                    'description' => $definition['description'],
                    'is_active' => true,
                    'created_by' => $this->admin->id,
                    'cost_price' => 0,
                    'selling_price' => $definition['price'],
                ],
            );

            $cost = 0;
            $sort = 1;
            $itemIds = [];

            foreach ($definition['items'] as $sku) {
                $item = $this->serviceItems[$sku] ?? null;

                if ($item === null) {
                    continue;
                }

                $itemIds[] = $item->id;

                PackageItem::firstOrCreate(
                    ['package_id' => $package->id, 'service_item_id' => $item->id],
                    ['qty' => 1, 'custom_price' => null, 'sort_order' => $sort],
                );

                $package->items()
                    ->where('service_item_id', $item->id)
                    ->update(['sort_order' => $sort++]);

                $cost += (float) $item->cost_price;
            }

            // Buang item lama yang tidak lagi menjadi bagian paket ini (idempoten saat re-seed).
            $package->items()->whereNotIn('service_item_id', $itemIds)->delete();

            $package->update([
                'cost_price' => $cost,
                'selling_price' => $definition['price'],
                'description' => $definition['description'],
                'is_active' => true,
            ]);

            $this->packages[$definition['slug']] = $package->fresh();
        }
    }

    private function seedClients(): void
    {
        $definitions = [
            ['groom' => 'Rizky Pratama', 'bride' => 'Nadia Putri', 'package' => 'vivace-signature', 'status' => ClientStatus::Deal, 'source' => LeadSource::LandingPage, 'assigned' => $this->coordinator],
            ['groom' => 'Andi Wijaya', 'bride' => 'Sinta Dewi', 'package' => 'majestic-love', 'status' => ClientStatus::Preparation, 'source' => LeadSource::Instagram, 'assigned' => $this->pic],
            ['groom' => 'Bayu Saputra', 'bride' => 'Melati Ayu', 'package' => 'full-day-wedding-organizer', 'status' => ClientStatus::Meeting, 'source' => LeadSource::Whatsapp, 'assigned' => $this->pic],
            ['groom' => 'Dimas Prakoso', 'bride' => 'Clara Hidayat', 'package' => 'half-day-wedding-organizer', 'status' => ClientStatus::Completed, 'source' => LeadSource::Referral, 'assigned' => $this->coordinator],
            ['groom' => 'Fajar Nugroho', 'bride' => 'Putri Amelia', 'package' => '9-months-journey-wedding-planner', 'status' => ClientStatus::Inquiry, 'source' => LeadSource::LandingPage, 'assigned' => null],
        ];

        $sequence = [ClientStatus::Inquiry, ClientStatus::Meeting, ClientStatus::Deal, ClientStatus::Preparation, ClientStatus::Completed];

        foreach ($definitions as $index => $definition) {
            $package = $this->packages[$definition['package']];
            $weddingDate = now()->addMonths(4 + $index)->addDays($index * 7);

            $client = Client::firstOrCreate(
                ['groom_name' => $definition['groom'], 'bride_name' => $definition['bride']],
                [
                    'uuid' => (string) Str::uuid(),
                    'phone' => '62833330000'.($index + 1),
                    'email' => Str::slug($definition['groom']).'@client.test',
                    'wedding_date' => $weddingDate->toDateString(),
                    'venue_name' => 'Gedung Sasana Kriya TMII',
                    'guest_count' => 300 + $index * 50,
                    'package_id' => $package->id,
                    'lead_source' => $definition['source'],
                    'status' => $definition['status'],
                    'assigned_to' => $definition['assigned']?->id,
                    'preferred_meeting_date' => now()->addDays(3 + $index),
                    'notes' => 'Klien demo #'.($index + 1),
                    'deal_at' => $definition['status'] !== ClientStatus::Inquiry && $definition['status'] !== ClientStatus::Meeting ? now()->subDays(20 - $index) : null,
                    'completed_at' => $definition['status'] === ClientStatus::Completed ? now()->subDays(5) : null,
                ],
            );

            $this->seedClientHistory($client, $sequence, $definition['status']);
            $this->seedClientPackageSnapshot($client, $package);
            $this->seedBilling($client, $index);
            $this->seedClientOperations($client, $index, $weddingDate);
        }
    }

    /**
     * @param  list<ClientStatus>  $sequence
     */
    private function seedClientHistory(Client $client, array $sequence, ClientStatus $current): void
    {
        $reached = array_slice($sequence, 0, array_search($current, $sequence, true) + 1);
        $previous = null;

        foreach ($reached as $status) {
            ClientStatusHistory::firstOrCreate(
                ['client_id' => $client->id, 'to_status' => $status->value, 'created_at' => now()->subDays(count($reached) - array_search($status, $reached, true))],
                [
                    'from_status' => $previous?->value,
                    'changed_by' => ($this->coordinator->id),
                    'notes' => 'Riwayat pipeline demo',
                ],
            );

            $previous = $status;
        }
    }

    private function seedClientPackageSnapshot(Client $client, Package $package): void
    {
        $sort = 1;

        foreach ($package->items as $item) {
            $serviceItem = $item->serviceItem;

            if ($serviceItem === null) {
                continue;
            }

            $selling = $item->effectiveSellingPrice();
            $cost = $item->effectiveCostPrice();

            ClientPackageItem::firstOrCreate(
                ['client_id' => $client->id, 'package_item_id' => $item->id],
                [
                    'service_item_id' => $serviceItem->id,
                    'name' => $serviceItem->name,
                    'category' => $serviceItem->category,
                    'unit' => $serviceItem->unit->value,
                    'type' => ClientPackageItemType::Package,
                    'qty' => $item->qty,
                    'cost_price' => $cost,
                    'selling_price' => $selling,
                    'discount' => 0,
                    'total_price' => round($selling * (float) $item->qty, 2),
                    'total_cost' => round($cost * (float) $item->qty, 2),
                    'sort_order' => $sort++,
                ],
            );
        }

        $client->update([
            'total_budget' => (float) $client->packageItems()->sum('total_price'),
            'total_cost' => (float) $client->packageItems()->sum('total_cost'),
        ]);
    }

    private function seedBilling(Client $client, int $index): void
    {
        $budget = (float) $client->total_budget;

        $terms = [
            ['label' => 'Booking Fee', 'sequence' => 1, 'ratio' => 0.2],
            ['label' => 'DP', 'sequence' => 2, 'ratio' => 0.3],
            ['label' => 'Pelunasan', 'sequence' => 3, 'ratio' => 0.5],
        ];

        foreach ($terms as $term) {
            PaymentTerm::firstOrCreate(
                ['client_id' => $client->id, 'sequence' => $term['sequence']],
                [
                    'label' => $term['label'],
                    'due_date' => now()->addDays($term['sequence'] * 30 + $index)->toDateString(),
                    'amount' => round($budget * $term['ratio'], 2),
                    'paid_amount' => 0,
                    'status' => PaymentTermStatus::Unpaid,
                    'notes' => null,
                ],
            );
        }

        // Bayar termin pertama untuk klien tertentu (status meeting ke atas).
        if (! in_array($client->status, [ClientStatus::Inquiry, ClientStatus::Meeting], true)) {
            $firstTerm = $client->paymentTerms()->where('sequence', 1)->first();

            if ($firstTerm !== null) {
                $payment = Payment::firstOrCreate(
                    ['client_id' => $client->id, 'payment_term_id' => $firstTerm->id],
                    [
                        'invoice_number' => 'INV/'.now()->format('Ym').'/'.str_pad((string) (100 + $index), 4, '0', STR_PAD_LEFT),
                        'amount' => (float) $firstTerm->amount,
                        'method' => PaymentMethod::Transfer,
                        'bank_account' => 'BCA - 1234567890',
                        'paid_at' => now()->subDays(15 - $index),
                        'received_by' => $this->finance->id,
                        'status' => PaymentStatus::Paid,
                        'notes' => 'Pembayaran demo',
                    ],
                );

                $paid = (float) $client->payments()->where('status', PaymentStatus::Paid)->sum('amount');

                $firstTerm->update([
                    'paid_amount' => $paid,
                    'status' => PaymentTermStatus::fromAmounts((float) $firstTerm->amount, $paid),
                ]);

                NotificationLog::create([
                    'client_id' => $client->id,
                    'channel' => NotificationChannel::CrmInternal,
                    'event' => 'payment.recorded',
                    'recipient' => 'finance',
                    'subject' => 'Pembayaran masuk: '.$payment->invoice_number,
                    'body' => 'Pembayaran '.rtrim(rtrim(number_format($payment->amount, 0, ',', '.'), '0'), ',').' diterima dari '.$client->fullName(),
                    'status' => NotificationStatus::Sent,
                    'payload' => ['payment_id' => $payment->id],
                    'sent_at' => now(),
                ]);
            }
        }
    }

    private function seedClientOperations(Client $client, int $index, Carbon $weddingDate): void
    {
        // Pertemuan.
        Meeting::firstOrCreate(
            ['client_id' => $client->id, 'meeting_date' => now()->addDays(2 + $index)->setTime(14, 0)],
            [
                'type' => 'initial',
                'duration_minutes' => 60,
                'location' => 'Kantor WedFlow',
                'agenda' => 'Konsultasi paket & konsep acara',
                'result' => null,
                'notes' => 'Meeting demo',
                'created_by' => $this->coordinator->id,
            ],
        );

        // Penugasan vendor.
        foreach (array_slice(Vendor::all()->all(), 0, 2) as $position => $vendor) {
            ClientVendor::firstOrCreate(
                ['client_id' => $client->id, 'vendor_id' => $vendor->id],
                [
                    'service_item_id' => null,
                    'title' => 'Penugasan '.$vendor->name,
                    'agreed_price' => 5_000_000 + $position * 2_500_000,
                    'paid_amount' => $position === 0 ? 5_000_000 : 0,
                    'status' => $position === 0 ? VendorAssignmentStatus::Paid : VendorAssignmentStatus::Confirmed,
                    'due_date' => $weddingDate->copy()->subDays(14)->toDateString(),
                    'assigned_by' => $this->coordinator->id,
                    'notes' => null,
                ],
            );
        }

        // Rundown (klien meeting ke atas).
        if (! in_array($client->status, [ClientStatus::Inquiry], true)) {
            $items = [
                ['title' => 'Registrasi Tamu', 'offset' => -180, 'duration' => 60],
                ['title' => 'Akad Nikah', 'offset' => -60, 'duration' => 90],
                ['title' => 'Resepsi & Sambutan', 'offset' => 60, 'duration' => 120],
            ];

            foreach ($items as $position => $item) {
                Rundown::firstOrCreate(
                    ['client_id' => $client->id, 'title' => $item['title']],
                    [
                        'vendor_id' => null,
                        'description' => 'Rundown demo',
                        'start_time' => $weddingDate->copy()->setTime(9, 0)->addMinutes($item['offset']),
                        'end_time' => $weddingDate->copy()->setTime(9, 0)->addMinutes($item['offset'] + $item['duration']),
                        'location' => 'Gedung Sasana Kriya TMII',
                        'responsible_person' => $this->coordinator->name,
                        'sort_order' => $position + 1,
                        'status' => 'pending',
                    ],
                );
            }
        }

        // Tamu VIP.
        foreach (['Pak Budi (Keluarga)', 'Ibu Sari (Keluarga)', 'Rekan Kantor'] as $position => $guestName) {
            ClientGuest::firstOrCreate(
                ['client_id' => $client->id, 'name' => $guestName],
                [
                    'category' => $position < 2 ? 'Keluarga' : 'Rekanan',
                    'phone' => null,
                    'table_number' => 'A'.($position + 1),
                    'group_name' => 'VIP',
                    'notes' => null,
                ],
            );
        }

        // Pengeluaran.
        Expense::firstOrCreate(
            ['client_id' => $client->id, 'description' => 'DP Vendor Dekorasi '.($index + 1)],
            [
                'vendor_id' => Vendor::first()?->id,
                'category' => 'Dekorasi',
                'amount' => 2_500_000,
                'incurred_at' => now()->subDays(10)->toDateString(),
                'recorded_by' => $this->finance->id,
            ],
        );

        // Notifikasi lonceng (unread untuk klien inquiry/meeting).
        NotificationLog::firstOrCreate(
            ['client_id' => $client->id, 'event' => 'lead.created'],
            [
                'channel' => NotificationChannel::CrmInternal,
                'recipient' => 'admin',
                'subject' => 'Prospek baru: '.$client->fullName(),
                'body' => 'Pernikahan '.$client->wedding_date->isoFormat('D MMMM Y').' — '.$client->guest_count.' tamu.',
                'status' => NotificationStatus::Sent,
                'payload' => ['source' => $client->lead_source->value],
                'sent_at' => now()->subDays($index),
                'read_at' => in_array($client->status, [ClientStatus::Inquiry, ClientStatus::Meeting], true) ? null : now(),
            ],
        );

        // Event webhook.
        WebhookEvent::firstOrCreate(
            ['client_id' => $client->id],
            [
                'event_type' => 'lead.incoming',
                'dedupe_key' => WebhookEvent::dedupeKey($client->phone, $client->wedding_date->toDateString()),
                'payload' => [
                    'groom_name' => $client->groom_name,
                    'bride_name' => $client->bride_name,
                    'phone' => $client->phone,
                    'wedding_date' => $client->wedding_date->toDateString(),
                    'lead_source' => $client->lead_source->value,
                ],
                'status' => WebhookEventStatus::Processed,
                'ip_address' => '127.0.0.1',
            ],
        );

        // Spreadsheet RAB per klien (meeting ke atas).
        if (! in_array($client->status, [ClientStatus::Inquiry, ClientStatus::Meeting], true)) {
            $rows = $client->packageItems()->get()->map(fn (ClientPackageItem $item) => [
                ['value' => $item->name],
                ['value' => $item->qty],
                ['value' => (float) $item->cost_price],
                ['value' => (float) $item->selling_price],
                ['value' => (float) $item->total_price - (float) $item->total_cost],
            ])->prepend([['value' => 'Item'], ['value' => 'Qty'], ['value' => 'HPP'], ['value' => 'Harga Jual'], ['value' => 'Margin']]);

            Spreadsheet::firstOrCreate(
                ['client_id' => $client->id, 'type' => 'rab'],
                [
                    'name' => 'RAB & Margin — '.$client->fullName(),
                    'grid_data' => ['data' => $rows->values()->all()],
                    'version' => 1,
                    'created_by' => $this->admin->id,
                ],
            );
        }

        // Dokumen.
        $this->seedDocuments($client, $index);
    }

    private function seedDocuments(Client $client, int $index): void
    {
        $templates = DocumentTemplate::where('is_active', true)->get();

        foreach ($templates as $position => $template) {
            if ($position > 1 || ($index > 2 && $position > 0)) {
                continue;
            }

            $documentNumber = str_pad((string) (5 + $index + $position), 3, '0', STR_PAD_LEFT)
                .'/'.$template->effectivePrefix().'/XII/2026';
            $isFinal = $position === 0 && $index < 3;

            /** @var DocumentParserService $parser */
            $parser = app(DocumentParserService::class);
            $context = $parser->buildContext($client, [
                'nomor_surat' => $documentNumber,
                'tanggal_surat' => now()->subDays(3)->locale('id')->isoFormat('D MMMM YYYY'),
            ]);

            GeneratedDocument::updateOrCreate(
                ['client_id' => $client->id, 'document_template_id' => $template->id],
                [
                    'created_by' => $this->admin->id,
                    'document_number' => $documentNumber,
                    'type' => $template->type,
                    'title' => $template->name.' — '.$client->fullName(),
                    'content' => HtmlSanitizer::sanitize($parser->parse($template->body, $context)),
                    'data' => $context + ['client_uuid' => $client->uuid],
                    'status' => $isFinal ? DocumentStatus::Final : DocumentStatus::Draft,
                    'finalized_at' => $isFinal ? now()->subDays(3) : null,
                ],
            );
        }
    }
}
