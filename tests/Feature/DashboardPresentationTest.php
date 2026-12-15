<?php

use App\Core\Enums\SettingType;
use App\Modules\Auth\Models\User;
use App\Modules\Clients\Models\Client;
use App\Modules\Payments\Models\Payment;
use App\Modules\Settings\Services\SettingService;

test('presentasi bisnis dapat dimuat dan mengganti rentang bulan', function () {
    $this->actingAs(User::factory()->admin()->create());

    $client = Client::factory()->deal()->create();
    Payment::factory()->create([
        'client_id' => $client->id,
        'amount' => 12_500_000,
        'status' => 'paid',
        'paid_at' => now(),
    ]);

    $this->get(route('dashboard.presentation'))
        ->assertOk()
        ->assertSee('Presentasi Perkembangan Bisnis')
        ->assertSee('Ringkasan Eksekutif');

    $this->get(route('dashboard.presentation', ['bulan' => 12]))
        ->assertOk()
        ->assertSee('12 bulan');
});

test('presentasi memakai identitas perusahaan dan menyediakan cetak PDF', function () {
    app(SettingService::class)->set('company_name', 'Vivace Wedding Planner', SettingType::String, 'company');

    $this->actingAs(User::factory()->admin()->create())
        ->get(route('dashboard.presentation'))
        ->assertOk()
        ->assertSee('Vivace Wedding Planner')
        ->assertSee('Unduh PDF')
        ->assertSee('deck-print-footer', false);
});

test('aset PWA tersedia dan manifest dapat diinstal', function () {
    foreach (['manifest.webmanifest', 'sw.js', 'offline.html', 'icons/icon-192.png', 'icons/icon-512.png'] as $file) {
        expect(file_exists(public_path($file)))->toBeTrue();
    }

    $manifest = json_decode((string) file_get_contents(public_path('manifest.webmanifest')), true);

    expect($manifest['display'])->toBe('standalone')
        ->and($manifest['start_url'])->toBe('/')
        ->and($manifest['icons'])->toHaveCount(2);
});

test('laporan hanya memuat bagian yang dipilih', function () {
    $this->actingAs(User::factory()->admin()->create());

    $this->get(route('dashboard.report', ['sections' => ['ringkasan']]))
        ->assertOk()
        ->assertSee('data-section="ringkasan"', false)
        ->assertDontSee('data-section="pipeline"', false)
        ->assertDontSee('data-section="pembayaran"', false);
});

test('laporan tanpa pilihan memuat semua bagian', function () {
    $this->actingAs(User::factory()->admin()->create());

    $this->get(route('dashboard.report'))
        ->assertOk()
        ->assertSee('data-section="ringkasan"', false)
        ->assertSee('data-section="pipeline"', false)
        ->assertSee('data-section="klien"', false);
});
