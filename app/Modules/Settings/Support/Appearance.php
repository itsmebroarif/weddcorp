<?php

namespace App\Modules\Settings\Support;

use App\Core\Enums\SettingType;
use App\Modules\Settings\Services\SettingService;

/**
 * Penampilan aplikasi: skin sidebar dan warna aksen (prd.md M6 — grup appearance).
 *
 * Semua nilai dinormalisasi terhadap whitelist sehingga kelas CSS yang
 * dirender di layout selalu valid (mencegah injeksi kelas sembarangan).
 */
class Appearance
{
    /** Kelas skin AdminLTE yang diizinkan (mode gelap). */
    public const SKINS_DARK = [
        'sidebar-dark-primary' => 'Gelap — Biru utama',
        'sidebar-dark-navy' => 'Gelap — Navy',
        'sidebar-dark-indigo' => 'Gelap — Indigo',
        'sidebar-dark-purple' => 'Gelap — Ungu',
        'sidebar-dark-teal' => 'Gelap — Teal',
        'sidebar-dark-blue' => 'Gelap — Biru',
        'sidebar-dark-orange' => 'Gelap — Oranye',
        'sidebar-dark-red' => 'Gelap — Merah',
        'sidebar-dark-gray' => 'Gelap — Abu-abu',
        'sidebar-dark-green' => 'Gelap — Hijau',
    ];

    /** Kelas skin AdminLTE yang diizinkan (mode terang). */
    public const SKINS_LIGHT = [
        'sidebar-light-primary' => 'Terang — Biru utama',
        'sidebar-light-navy' => 'Terang — Navy',
        'sidebar-light-indigo' => 'Terang — Indigo',
        'sidebar-light-purple' => 'Terang — Ungu',
        'sidebar-light-teal' => 'Terang — Teal',
        'sidebar-light-blue' => 'Terang — Biru',
        'sidebar-light-orange' => 'Terang — Oranye',
        'sidebar-light-red' => 'Terang — Merah',
        'sidebar-light-gray' => 'Terang — Abu-abu',
        'sidebar-light-green' => 'Terang — Hijau',
    ];

    public const DEFAULT_SKIN = 'sidebar-dark-primary';

    public const DEFAULT_ACCENT = '#007bff';

    public function __construct(private readonly SettingService $settings) {}

    /**
     * Daftar skin untuk dropdown pengaturan.
     *
     * @return array<string, string>
     */
    public static function skins(): array
    {
        return self::SKINS_DARK + self::SKINS_LIGHT;
    }

    /**
     * @return array<string, string>
     */
    public static function accents(): array
    {
        return [
            '#007bff' => 'Biru (default)',
            '#28a745' => 'Hijau',
            '#6f42c1' => 'Ungu',
            '#fd7e14' => 'Oranye',
            '#dc3545' => 'Merah',
            '#17a2b8' => 'Teal',
            '#e83e8c' => 'Pink',
            '#343a40' => 'Gelap',
        ];
    }

    /** Kelas skin sidebar yang aman dirender. */
    public function sidebarSkin(): string
    {
        $value = (string) $this->settings->get('sidebar_skin', self::DEFAULT_SKIN);

        return array_key_exists($value, self::skins()) ? $value : self::DEFAULT_SKIN;
    }

    /** Warna aksen (#RRGGBB) yang aman dirender. */
    public function accentColor(): string
    {
        $value = trim((string) $this->settings->get('accent_color', self::DEFAULT_ACCENT));

        return preg_match('/^#[0-9a-fA-F]{6}$/', $value) === 1 ? strtolower($value) : self::DEFAULT_ACCENT;
    }

    /** Simpan skin sidebar (divalidasi whitelist). */
    public function setSidebarSkin(?string $skin): void
    {
        $skin = (string) $skin;

        if (array_key_exists($skin, self::skins())) {
            $this->settings->set('sidebar_skin', $skin, SettingType::String, 'appearance');
        }
    }

    /** Simpan warna aksen (divalidasi format heksadesimal). */
    public function setAccentColor(?string $color): void
    {
        $color = strtolower(trim((string) $color));

        if (preg_match('/^#[0-9a-f]{6}$/', $color) === 1) {
            $this->settings->set('accent_color', $color, SettingType::String, 'appearance');
        }
    }

    /**
     * CSS override warna aksen (ditempel di layout bila bukan default).
     */
    public function accentCss(): string
    {
        $accent = $this->accentColor();
        $default = self::DEFAULT_ACCENT;

        if ($accent === $default) {
            return '';
        }

        return <<<CSS
:root { --crm-accent: {$accent}; }
.text-primary { color: var(--crm-accent) !important; }
.bg-primary { background-color: var(--crm-accent) !important; }
.border-primary { border-color: var(--crm-accent) !important; }
.btn-primary, .nav-link.active, .sidebar .nav-link.active,
.page-item.active .page-link, .main-header .navbar-nav .active .nav-link {
    background-color: var(--crm-accent) !important;
    border-color: var(--crm-accent) !important;
    color: #fff !important;
}
.btn-primary:hover, .btn-primary:focus, .btn-primary:active,
.sidebar .nav-link.active:hover, .sidebar .nav-link.active:focus {
    background-color: var(--crm-accent) !important;
    border-color: var(--crm-accent) !important;
    filter: brightness(0.85);
}
.btn-outline-primary:hover {
    background-color: var(--crm-accent) !important;
    border-color: var(--crm-accent) !important;
    color: #fff !important;
}
CSS;
    }
}
