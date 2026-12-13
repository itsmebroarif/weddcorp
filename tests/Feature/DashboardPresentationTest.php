<?php

use App\Modules\Auth\Models\User;
use App\Modules\Clients\Models\Client;
use App\Modules\Payments\Models\Payment;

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
