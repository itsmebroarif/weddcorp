<?php

namespace Database\Seeders;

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
use App\Modules\Auth\Models\User;
use App\Modules\Clients\Models\Client;
use App\Modules\Clients\Models\ClientGuest;
use App\Modules\Clients\Models\ClientPackageItem;
use App\Modules\Clients\Models\ClientStatusHistory;
use App\Modules\Clients\Models\ClientVendor;
use App\Modules\Clients\Models\Meeting;
use App\Modules\Clients\Models\Rundown;
use App\Modules\Documents\Models\DocumentTemplate;
use App\Modules\Documents\Models\GeneratedDocument;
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
    private User $admin;

    private User $coordinator;

    private User $finance;

    public function run(): void
    {
        $this->seedUsers();
        $this->seedSettingsAndTemplates();
        $this->seedVendorsAndCatalog();
        $this->seedPackages();
        $this->seedClients();
    }

    private function seedUsers(): void
    {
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
            ['group' => 'company', 'key' => 'company_name', 'value' => 'WedFlow Wedding Organizer', 'type' => SettingType::String, 'description' => null],
            ['group' => 'company', 'key' => 'company_address', 'value' => 'Jl. Bahagia No. 42, Jakarta Selatan', 'type' => SettingType::String, 'description' => null],
            ['group' => 'company', 'key' => 'company_phone', 'value' => '6281200001111', 'type' => SettingType::String, 'description' => null],
            ['group' => 'company', 'key' => 'company_email', 'value' => 'hello@wedflow.test', 'type' => SettingType::String, 'description' => null],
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
            Setting::firstOrCreate(['key' => $setting['key']], $setting + ['updated_by' => $this->admin->id]);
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
                'body' => '<h2>QUOTATION</h2><p>Nomor: {{nomor_surat}} — {{tanggal_surat}}</p><p>Yth. {{nama_pria}} &amp; {{nama_wanita}},</p><p>Kami mengajukan penawaran paket <strong>{{nama_paket}}</strong> untuk pernikahan pada {{tanggal_nikah}} di {{lokasi_venue}}.</p>{{daftar_item_paket}}<p>Total: {{total_biaya}} ({{terbilang_biaya}})</p>{{tabel_termin_pembayaran}}'],
            ['name' => 'SPK (Surat Perintah Kerja)', 'slug' => 'spk-surat-perintah-kerja', 'type' => DocumentType::Spk, 'prefix' => 'SPK-WO',
                'body' => '<h2>SURAT PERINTAH KERJA</h2><p>Nomor: {{nomor_surat}} — {{tanggal_surat}}</p><p>Dengan ini memerintahkan pelaksanaan pernikahan {{nama_pria}} &amp; {{nama_wanita}} pada {{tanggal_nikah}} di {{lokasi_venue}} dengan rincian: {{nama_paket}} — {{total_biaya}} ({{terbilang_biaya}}).</p>{{daftar_item_paket}}'],
            ['name' => 'Invoice / Kuitansi', 'slug' => 'invoice-kuitansi', 'type' => DocumentType::Invoice, 'prefix' => 'INV-WO',
                'body' => '<h2>INVOICE</h2><p>Nomor: {{nomor_surat}} — {{tanggal_surat}}</p><p>Kepada {{nama_pria}} &amp; {{nama_wanita}} ({{no_hp_klien}}).</p>{{tabel_termin_pembayaran}}<p>Total tagihan: {{total_biaya}} ({{terbilang_biaya}})</p>'],
            ['name' => 'Surat Tugas Vendor', 'slug' => 'surat-tugas-vendor', 'type' => DocumentType::VendorAssignment, 'prefix' => 'TGS-WO',
                'body' => '<h2>SURAT TUGAS</h2><p>Nomor: {{nomor_surat}} — {{tanggal_surat}}</p><p>Penugasan untuk acara {{nama_pria}} &amp; {{nama_wanita}} pada {{tanggal_nikah}} di {{lokasi_venue}}. Jumlah tamu: {{jumlah_tamu}}.</p>'],
        ];

        foreach ($documentTemplates as $template) {
            DocumentTemplate::firstOrCreate(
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
        $packages = [
            ['name' => 'Silver Package', 'slug' => 'silver-package', 'items' => ['CAT-002', 'DOC-001', 'DEC-002', 'ENT-001'], 'markup' => 1.35],
            ['name' => 'Gold Package', 'slug' => 'gold-package', 'items' => ['VEN-001', 'CAT-001', 'DOC-001', 'DEC-001', 'ENT-001', 'ATT-002'], 'markup' => 1.4],
            ['name' => 'Platinum Package', 'slug' => 'platinum-package', 'items' => ['VEN-001', 'CAT-001', 'DOC-001', 'DOC-002', 'DEC-001', 'ENT-001', 'ENT-002', 'ATT-002', 'SOU-001'], 'markup' => 1.45],
            ['name' => 'Deluxe Intimate', 'slug' => 'deluxe-intimate', 'items' => ['CAT-002', 'DOC-001', 'ENT-001', 'ATT-002'], 'markup' => 1.3],
        ];

        foreach ($packages as $index => $definition) {
            $package = Package::firstOrCreate(
                ['slug' => $definition['slug']],
                [
                    'name' => $definition['name'],
                    'description' => 'Paket pernikahan '.$definition['name'].' lengkap dengan tim profesional WedFlow.',
                    'is_active' => true,
                    'created_by' => $this->admin->id,
                    'cost_price' => 0,
                    'selling_price' => 0,
                ],
            );

            $cost = 0;
            $selling = 0;
            $sort = 1;

            foreach ($definition['items'] as $sku) {
                $item = $this->serviceItems[$sku] ?? null;

                if ($item === null) {
                    continue;
                }

                PackageItem::firstOrCreate(
                    ['package_id' => $package->id, 'service_item_id' => $item->id],
                    ['qty' => 1, 'custom_price' => null, 'sort_order' => $sort++],
                );

                $cost += (float) $item->cost_price;
                $selling += (float) $item->selling_price;
            }

            $package->update([
                'cost_price' => $cost,
                'selling_price' => round($selling * $definition['markup'], 2),
            ]);

            $this->packages[$definition['slug']] = $package->fresh();
        }
    }

    private function seedClients(): void
    {
        $definitions = [
            ['groom' => 'Rizky Pratama', 'bride' => 'Nadia Putri', 'package' => 'gold-package', 'status' => ClientStatus::Deal, 'source' => LeadSource::LandingPage, 'assigned' => $this->coordinator],
            ['groom' => 'Andi Wijaya', 'bride' => 'Sinta Dewi', 'package' => 'platinum-package', 'status' => ClientStatus::Preparation, 'source' => LeadSource::Instagram, 'assigned' => $this->coordinator],
            ['groom' => 'Bayu Saputra', 'bride' => 'Melati Ayu', 'package' => 'silver-package', 'status' => ClientStatus::Meeting, 'source' => LeadSource::Whatsapp, 'assigned' => $this->admin],
            ['groom' => 'Dimas Prakoso', 'bride' => 'Clara Hidayat', 'package' => 'deluxe-intimate', 'status' => ClientStatus::Completed, 'source' => LeadSource::Referral, 'assigned' => $this->coordinator],
            ['groom' => 'Fajar Nugroho', 'bride' => 'Putri Amelia', 'package' => 'gold-package', 'status' => ClientStatus::Inquiry, 'source' => LeadSource::LandingPage, 'assigned' => null],
        ];

        $sequence = [ClientStatus::Inquiry, ClientStatus::Meeting, ClientStatus::Deal, ClientStatus::Preparation, ClientStatus::Completed];

        foreach ($definitions as $index => $definition) {
            $package = $this->packages[$definition['package']];
            $weddingDate = now()->addMonths(4 + $index)->addDays($index * 7);

            $client = Client::create([
                'uuid' => (string) Str::uuid(),
                'groom_name' => $definition['groom'],
                'bride_name' => $definition['bride'],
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
            ]);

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

            GeneratedDocument::firstOrCreate(
                ['client_id' => $client->id, 'document_template_id' => $template->id],
                [
                    'created_by' => $this->admin->id,
                    'document_number' => str_pad((string) (5 + $index + $position), 3, '0', STR_PAD_LEFT).'/'.$template->effectivePrefix().'/XII/2026',
                    'type' => $template->type,
                    'title' => $template->name.' — '.$client->fullName(),
                    'content' => str_replace(
                        ['{{nama_pria}}', '{{nama_wanita}}', '{{tanggal_nikah}}'],
                        [$client->groom_name, $client->bride_name, $client->wedding_date->isoFormat('D MMMM Y')],
                        $template->body,
                    ),
                    'data' => ['client_uuid' => $client->uuid],
                    'status' => $position === 0 && $index < 3 ? DocumentStatus::Final : DocumentStatus::Draft,
                    'finalized_at' => $position === 0 && $index < 3 ? now()->subDays(3) : null,
                ],
            );
        }
    }
}
