<?php

use App\Core\Enums\SettingType;
use App\Modules\Auth\Models\User;
use App\Modules\Clients\Models\Client;
use App\Modules\Documents\Models\DocumentTemplate;
use App\Modules\Notifications\Models\MessageTemplate;
use App\Modules\Payments\Models\PaymentTerm;
use App\Modules\Settings\Models\Setting;
use App\Modules\Vendors\Models\Vendor;
use Illuminate\Support\Facades\DB;

test('super admin dapat mereset data transaksi tanpa menghapus data fondasi', function () {
    $superAdmin = User::factory()->superAdmin()->create();
    $client = Client::factory()->create(['assigned_to' => $superAdmin->id]);
    PaymentTerm::factory()->create(['client_id' => $client->id]);
    Vendor::factory()->create();
    DocumentTemplate::factory()->create(['created_by' => $superAdmin->id]);
    MessageTemplate::factory()->create();
    Setting::create([
        'group' => 'company',
        'key' => 'company_name',
        'value' => 'Vivace Wedding Planner',
        'type' => SettingType::String,
        'updated_by' => $superAdmin->id,
    ]);

    $this->actingAs($superAdmin)
        ->from(route('settings.index'))
        ->post(route('settings.reset-data'))
        ->assertRedirect(route('settings.index'))
        ->assertSessionHas('success', fn (string $message): bool => str_contains($message, 'Reset data selesai'));

    $this->assertDatabaseEmpty('clients');
    $this->assertDatabaseEmpty('payment_terms');
    $this->assertDatabaseEmpty('vendors');
    $this->assertDatabaseEmpty('vendor_categories');
    $this->assertDatabaseEmpty('packages');
    $this->assertDatabaseEmpty('document_sequences');
    $this->assertDatabaseEmpty('audit_logs');

    expect(User::query()->find($superAdmin->id))->not->toBeNull()
        ->and(DB::table('tbl_role')->count())->toBeGreaterThan(0)
        ->and(DocumentTemplate::query()->count())->toBe(1)
        ->and(MessageTemplate::query()->count())->toBe(1)
        ->and(Setting::query()->where('key', 'company_name')->value('value'))->toBe('Vivace Wedding Planner');
});

test('admin biasa tidak dapat mereset data', function () {
    $admin = User::factory()->admin()->create();
    $client = Client::factory()->create();

    $this->actingAs($admin)
        ->post(route('settings.reset-data'))
        ->assertForbidden();

    expect(Client::query()->count())->toBe(1);
});

test('tombol reset data hanya tampil untuk super admin', function () {
    $superAdmin = User::factory()->superAdmin()->create();

    $this->actingAs($superAdmin)
        ->get(route('settings.index'))
        ->assertOk()
        ->assertSee('Reset Data')
        ->assertSee('Reset Data Transaksi');

    $admin = User::factory()->admin()->create();

    $this->actingAs($admin)
        ->get(route('settings.index'))
        ->assertOk()
        ->assertDontSee('Reset Data Transaksi');
});
