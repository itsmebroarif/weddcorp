<?php

namespace App\Modules\Settings\Services;

use Illuminate\Support\Facades\DB;

/**
 * Mengosongkan data transaksi/demo tanpa menghilangkan fondasi aplikasi.
 *
 * Data yang dipertahankan: akun pengguna, tbl_role, settings, template surat,
 * dan template pesan. Data yang dihapus: seluruh turunan klien (pipeline,
 * paket, vendor, meeting, rundown, agenda, tamu), keuangan, dokumen hasil,
 * spreadsheet, notifikasi, event webhook, katalog paket/vendor, serta
 * penghitung nomor surat dan log audit.
 *
 * Penghapusan memakai query builder (bukan Eloquent) agar event model —
 * termasuk trait Auditable — tidak menulis log baru saat proses berjalan.
 */
class DataResetService
{
    /**
     * Urutan child-to-parent agar foreign key tidak melanggar constraint.
     *
     * @var list<string>
     */
    private const TRANSACTION_TABLES = [
        'agenda_items',
        'spreadsheet_revisions',
        'spreadsheets',
        'generated_documents',
        'document_sequences',
        'notification_logs',
        'webhook_events',
        'rundowns',
        'client_guests',
        'client_vendors',
        'client_package_items',
        'client_status_histories',
        'meetings',
        'payments',
        'payment_terms',
        'expenses',
        'clients',
        'package_items',
        'packages',
        'service_items',
        'vendors',
        'vendor_categories',
        'audit_logs',
    ];

    /**
     * Jalankan reset dan kembalikan jumlah baris yang dihapus per tabel.
     *
     * Tabel dengan nol baris tidak disertakan dalam hasil.
     *
     * @return array<string, int>
     */
    public function reset(): array
    {
        $removed = [];

        DB::transaction(function () use (&$removed): void {
            foreach (self::TRANSACTION_TABLES as $table) {
                $count = DB::table($table)->delete();

                if ($count > 0) {
                    $removed[$table] = $count;
                }
            }
        });

        return $removed;
    }
}
