<?php

namespace App\Modules\Documents\Services;

use App\Core\Support\Rupiah;
use App\Core\Support\Terbilang;
use App\Modules\Clients\Models\Client;
use App\Modules\Notifications\Models\MessageTemplateRenderer;
use App\Modules\Settings\Services\SettingService;
use Carbon\Carbon;

/**
 * Substitusi merge tag {{...}} pada template surat (prd.md M4-02, C4).
 *
 * Aturan C4:
 * 1. Rupiah `Rp 25.000.000`; tanggal locale `id` (`15 Mei 2027`).
 * 2. `{{daftar_item_paket}}` & `{{tabel_termin_pembayaran}}` → tabel HTML
 *    siap cetak dari client_package_items / payment_terms.
 * 3. Nilai input pengguna di-escape; dua tag tabel dari sumber tepercaya.
 * 4. Tag tak dikenal dibiarkan + `unknownTags()` untuk peringatan editor.
 */
class DocumentParserService
{
    public function __construct(private readonly SettingService $settings) {}

    /**
     * Identitas perusahaan untuk kop surat.
     *
     * @return array{name: string, address: string, phone: string, email: string, logo: string}
     */
    public function company(): array
    {
        return [
            'name' => (string) ($this->settings->get('company_name') ?: config('app.name', 'WedFlow CRM')),
            'address' => (string) ($this->settings->get('company_address') ?? ''),
            'phone' => (string) ($this->settings->get('company_phone') ?? ''),
            'email' => (string) ($this->settings->get('company_email') ?? ''),
            'logo' => (string) ($this->settings->get('company_logo') ?? ''),
        ];
    }

    /**
     * Tag tepercaya yang TIDAK di-escape (dibangun dari data internal).
     *
     * @var list<string>
     */
    private const TRUSTED_TAGS = ['daftar_item_paket', 'tabel_termin_pembayaran'];

    /**
     * @param  array<string, mixed>  $context
     */
    public function parse(string $html, array $context): string
    {
        return MessageTemplateRenderer::render($html, $context, self::TRUSTED_TAGS);
    }

    /**
     * Bangun konteks merge tag dari satu klien (prd.md C4).
     *
     * @param  array<string, mixed>  $extra  nilai tambahan (nomor_surat, tanggal_surat, ...)
     * @return array<string, mixed>
     */
    public function buildContext(Client $client, array $extra = []): array
    {
        $client->loadMissing(['package:id,name', 'packageItems', 'paymentTerms']);

        $weddingDate = $client->wedding_date !== null
            ? Carbon::parse($client->wedding_date)->locale('id')->isoFormat('D MMMM YYYY')
            : '-';

        $company = $this->company();

        return [
            'company_name' => $company['name'],
            'company_address' => $company['address'],
            'company_phone' => $company['phone'],
            'company_email' => $company['email'],
            'nomor_surat' => (string) ($extra['nomor_surat'] ?? ''),
            'tanggal_surat' => (string) ($extra['tanggal_surat'] ?? Carbon::now()->locale('id')->isoFormat('D MMMM YYYY')),
            'nama_pria' => (string) $client->groom_name,
            'nama_wanita' => (string) $client->bride_name,
            'alamat_klien' => $this->orDash($client->notes),
            'no_hp_klien' => $this->orDash($client->phone),
            'email_klien' => $this->orDash($client->email),
            'tanggal_nikah' => $weddingDate,
            'lokasi_venue' => $this->orDash($client->venue_name),
            'jumlah_tamu' => (string) ($client->guest_count ?? 0),
            'nama_paket' => $client->package?->name ?? '-',
            'total_biaya' => Rupiah::format($client->total_budget),
            'terbilang_biaya' => Terbilang::convert($client->total_budget),
            'daftar_item_paket' => $this->packageItemsTable($client),
            'tabel_termin_pembayaran' => $this->paymentTermsTable($client),
        ];
    }

    /**
     * Tag dalam template yang tidak tersedia pada konteks (peringatan editor).
     *
     * @param  array<string, mixed>  $context
     * @return list<string>
     */
    public function unknownTags(string $html, array $context): array
    {
        return MessageTemplateRenderer::unknownTags($html, array_keys($context));
    }

    private function orDash(?string $value): string
    {
        return $value === null || trim($value) === '' ? '-' : $value;
    }

    private function packageItemsTable(Client $client): string
    {
        $rows = '';

        foreach ($client->packageItems as $item) {
            $rows .= sprintf(
                '<tr><td>%s</td><td>%s</td><td>%s</td></tr>',
                e($item->name),
                e((string) $item->qty),
                e(Rupiah::format($item->total_price)),
            );
        }

        if ($rows === '') {
            $rows = '<tr><td colspan="3">Belum ada item paket.</td></tr>';
        }

        return '<table class="doc-table"><thead><tr><th>Nama Item</th><th class="text-center">Qty</th><th>Harga</th></tr></thead><tbody>'.$rows.'</tbody></table>';
    }

    private function paymentTermsTable(Client $client): string
    {
        $rows = '';

        foreach ($client->paymentTerms as $term) {
            $rows .= sprintf(
                '<tr><td>%s</td><td>%s</td><td>%s</td></tr>',
                e($term->label),
                e($term->due_date?->locale('id')->isoFormat('D MMMM YYYY') ?? '-'),
                e(Rupiah::format($term->amount)),
            );
        }

        if ($rows === '') {
            $rows = '<tr><td colspan="3">Belum ada termin pembayaran.</td></tr>';
        }

        return '<table class="doc-table"><thead><tr><th>Termin</th><th>Jatuh Tempo</th><th>Nominal</th></tr></thead><tbody>'.$rows.'</tbody></table>';
    }
}
