<?php

use App\Modules\Auth\Models\User;
use App\Modules\Notifications\Models\NotificationLog;

test('navigasi bawah memuat menu utama dan tombol Lainnya', function () {
    $this->actingAs(User::factory()->admin()->create())
        ->get(route('dashboard.index'))
        ->assertOk()
        ->assertSee('Navigasi cepat')
        ->assertSee('Dashboard')
        ->assertSee('Klien')
        ->assertSee('Presentasi')
        ->assertSee('Notifikasi')
        ->assertSee('Lainnya');
});

test('panel Lainnya memuat menu lanjutan sesuai hak akses admin', function () {
    $this->actingAs(User::factory()->admin()->create())
        ->get(route('dashboard.index'))
        ->assertOk()
        ->assertSee(route('packages.index'), false)
        ->assertSee(route('vendors.index'), false)
        ->assertSee(route('payments.index'), false)
        ->assertSee(route('documents.index'), false)
        ->assertSee(route('spreadsheets.index'), false)
        ->assertSee(route('settings.index'), false)
        ->assertSee(route('settings.accounts.index'), false)
        ->assertDontSee('Reset Data');
});

test('panel Lainnya menyembunyikan menu terlarang untuk koordinator', function () {
    $this->actingAs(User::factory()->coordinator()->create())
        ->get(route('dashboard.index'))
        ->assertOk()
        ->assertSee(route('clients.index'), false)
        ->assertSee(route('documents.index'), false)
        ->assertDontSee(route('settings.index'), false)
        ->assertDontSee('Pengelolaan Akun')
        ->assertDontSee('Reset Data');
});

test('super admin melihat pintasan Reset Data di panel Lainnya', function () {
    $this->actingAs(User::factory()->superAdmin()->create())
        ->get(route('dashboard.index'))
        ->assertOk()
        ->assertSee(route('settings.index').'#group-reset', false)
        ->assertSee('Reset Data');
});

test('footer menampilkan copyright Kafeinarts dan panel Lainnya tertutup secara default', function () {
    $this->actingAs(User::factory()->admin()->create())
        ->get(route('dashboard.index'))
        ->assertOk()
        ->assertSee('© '.now()->year.' Kafeinarts. Hak cipta dilindungi.')
        ->assertSee('data-turbo-track="reload"', false)
        ->assertSee('.bottom-nav, .bottom-more-sheet, .bottom-more-backdrop { display: none; }', false)
        ->assertSee('.bottom-more-sheet.is-open { display: block;', false);
});

test('navbar atas fixed-top dengan tinggi app bar terpusat', function () {
    $this->actingAs(User::factory()->admin()->create())
        ->get(route('dashboard.index'))
        ->assertOk()
        ->assertSee('fixed-top md-appbar', false)
        ->assertSee('--appbar-height: 60px', false)
        ->assertSee('margin-top: var(--appbar-height)', false)
        ->assertSee('md-appbar__crumb-text', false);
});

test('konten dan sidebar sama-sama mengisi tinggi viewport', function () {
    $this->actingAs(User::factory()->admin()->create())
        ->get(route('dashboard.index'))
        ->assertOk()
        ->assertSee('.wrapper > .content-wrapper { flex: 1 0 auto; min-height: 0; }', false)
        ->assertSee('flex-direction: column', false);
});

test('mobile mendukung swipe kanan untuk membuka menu drawer', function () {
    $this->actingAs(User::factory()->admin()->create())
        ->get(route('dashboard.index'))
        ->assertOk()
        ->assertSee("matchMedia('(max-width: 991.98px)')", false)
        ->assertSee('setMobileDrawer(true)', false)
        ->assertSee('sidebar-open', false);
});

test('lonceng navigasi bawah menampilkan jumlah notifikasi belum dibaca', function () {
    NotificationLog::factory()->count(3)->unread()->create();

    $this->actingAs(User::factory()->admin()->create())
        ->get(route('dashboard.index'))
        ->assertOk()
        ->assertSee('bottom-nav__dot', false);
});
