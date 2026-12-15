<?php

use App\Modules\Auth\Models\User;
use App\Modules\Settings\Models\Setting;

test('halaman index pengaturan dapat dimuat oleh admin', function () {
    $admin = User::factory()->admin()->create();

    $this->actingAs($admin)
        ->get(route('settings.index'))
        ->assertOk();
});

test('whatsapp dan webhook tampil sebagai satu tab API Connect', function () {
    $admin = User::factory()->admin()->create();

    $this->actingAs($admin)
        ->get(route('settings.index'))
        ->assertOk()
        ->assertSee('API Connect')
        ->assertSee('Endpoint Gateway')
        ->assertSee('API Key Webhook')
        ->assertDontSee('href="#group-whatsapp"', false)
        ->assertDontSee('href="#group-webhook"', false);
});

test('pengaturan identitas perusahaan tersimpan', function () {
    $admin = User::factory()->admin()->create();

    $this->actingAs($admin)
        ->from(route('settings.index'))
        ->put(route('settings.update'), [
            'company' => [
                'company_name' => 'WedFlow Nusantara',
                'company_email' => 'halo@wedflow.test',
                'company_phone' => '0215551234',
            ],
        ])
        ->assertRedirect(route('settings.index'));

    $this->assertDatabaseHas('settings', [
        'key' => 'company_name',
        'value' => 'WedFlow Nusantara',
        'group' => 'company',
        'updated_by' => $admin->id,
    ]);

    $this->assertDatabaseHas('settings', [
        'key' => 'company_email',
        'value' => 'halo@wedflow.test',
        'group' => 'company',
    ]);
});

test('pengaturan whatsapp tersimpan termasuk nilai boolean', function () {
    $admin = User::factory()->admin()->create();

    $this->actingAs($admin)
        ->from(route('settings.index'))
        ->put(route('settings.update'), [
            'whatsapp' => [
                'wa_enabled' => true,
                'wa_api_url' => 'https://gateway.example.test/send',
                'wa_admin_number' => '628111222333',
            ],
        ])
        ->assertRedirect(route('settings.index'));

    $this->assertDatabaseHas('settings', [
        'key' => 'wa_api_url',
        'value' => 'https://gateway.example.test/send',
        'group' => 'whatsapp',
    ]);

    $this->assertDatabaseHas('settings', [
        'key' => 'wa_admin_number',
        'value' => '628111222333',
        'group' => 'whatsapp',
    ]);

    $this->assertDatabaseHas('settings', [
        'key' => 'wa_enabled',
        'value' => '1',
        'group' => 'whatsapp',
    ]);
});

test('rotate api key membuat kunci baru dan menyimpannya terenkripsi', function () {
    $admin = User::factory()->admin()->create();

    $this->actingAs($admin)
        ->from(route('settings.index'))
        ->post(route('settings.api-key.rotate'))
        ->assertRedirect(route('settings.index'))
        ->assertSessionHas('success', fn (string $message): bool => str_contains($message, 'wf_live_'));

    $setting = Setting::query()->where('key', 'webhook_api_key')->first();

    expect($setting)->not->toBeNull()
        ->and($setting->group)->toBe('webhook')
        ->and($setting->value)->not->toContain('wf_live_');
});

test('api key tidak dapat diubah lewat form update biasa', function () {
    $admin = User::factory()->admin()->create();

    $this->actingAs($admin)
        ->from(route('settings.index'))
        ->put(route('settings.update'), ['webhook_api_key' => 'wf_live_hack123'])
        ->assertRedirect(route('settings.index'));

    $this->assertDatabaseMissing('settings', ['key' => 'webhook_api_key']);
});

test('tes whatsapp tanpa nomor admin menampilkan pesan error', function () {
    $admin = User::factory()->admin()->create();

    $this->actingAs($admin)
        ->from(route('settings.index'))
        ->post(route('settings.test.whatsapp'))
        ->assertRedirect(route('settings.index'))
        ->assertSessionHas('error');
});
