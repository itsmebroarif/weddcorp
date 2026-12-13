<?php

namespace App\Core\Support;

/**
 * Daftar izin yang disimpan sebagai kolom 1/0 di tabel tbl_role.
 *
 * Nama izin memakai notasi gate ("clients.view") agar dapat dipakai langsung
 * pada @can / Gate::authorize. Kolom database memakai snake_case.
 */
final class Permissions
{
    public const CLIENTS_VIEW = 'clients.view';

    public const CLIENTS_MANAGE = 'clients.manage';

    public const PACKAGES_VIEW = 'packages.view';

    public const PACKAGES_MANAGE = 'packages.manage';

    public const VENDORS_VIEW = 'vendors.view';

    public const VENDORS_MANAGE = 'vendors.manage';

    public const PAYMENTS_VIEW = 'payments.view';

    public const PAYMENTS_MANAGE = 'payments.manage';

    public const SPREADSHEETS_VIEW = 'spreadsheets.view';

    public const SPREADSHEETS_MANAGE = 'spreadsheets.manage';

    public const RUNDOWNS_VIEW = 'rundowns.view';

    public const RUNDOWNS_MANAGE = 'rundowns.manage';

    public const DOCUMENTS_MANAGE = 'documents.manage';

    public const SETTINGS_MANAGE = 'settings.manage';

    public const WEBHOOK_TESTER = 'webhook_tester';

    public const ACCOUNTS_MANAGE = 'accounts.manage';

    /** @var list<string> */
    public const ALL = [
        self::CLIENTS_VIEW,
        self::CLIENTS_MANAGE,
        self::PACKAGES_VIEW,
        self::PACKAGES_MANAGE,
        self::VENDORS_VIEW,
        self::VENDORS_MANAGE,
        self::PAYMENTS_VIEW,
        self::PAYMENTS_MANAGE,
        self::SPREADSHEETS_VIEW,
        self::SPREADSHEETS_MANAGE,
        self::RUNDOWNS_VIEW,
        self::RUNDOWNS_MANAGE,
        self::DOCUMENTS_MANAGE,
        self::SETTINGS_MANAGE,
        self::WEBHOOK_TESTER,
        self::ACCOUNTS_MANAGE,
    ];

    /** @var array<string, string> */
    public const LABELS = [
        self::CLIENTS_VIEW => 'Lihat Klien',
        self::CLIENTS_MANAGE => 'Kelola Klien',
        self::PACKAGES_VIEW => 'Lihat Paket',
        self::PACKAGES_MANAGE => 'Kelola Paket',
        self::VENDORS_VIEW => 'Lihat Vendor',
        self::VENDORS_MANAGE => 'Kelola Vendor',
        self::PAYMENTS_VIEW => 'Lihat Pembayaran',
        self::PAYMENTS_MANAGE => 'Kelola Pembayaran',
        self::SPREADSHEETS_VIEW => 'Lihat Spreadsheet',
        self::SPREADSHEETS_MANAGE => 'Kelola Spreadsheet',
        self::RUNDOWNS_VIEW => 'Lihat Rundown',
        self::RUNDOWNS_MANAGE => 'Kelola Rundown',
        self::DOCUMENTS_MANAGE => 'Kelola Surat',
        self::SETTINGS_MANAGE => 'Pengaturan',
        self::WEBHOOK_TESTER => 'Webhook Tester',
        self::ACCOUNTS_MANAGE => 'Pengelolaan Akun',
    ];

    public static function column(string $permission): string
    {
        return str_replace('.', '_', $permission);
    }

    /** @return list<string> */
    public static function columns(): array
    {
        return array_map(static fn (string $permission): string => self::column($permission), self::ALL);
    }
}
