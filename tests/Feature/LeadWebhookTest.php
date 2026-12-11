<?php

use App\Core\Enums\ClientStatus;
use App\Modules\Clients\Models\Client;
use App\Modules\Leads\Models\WebhookEvent;
use App\Modules\Settings\Models\Setting;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Str;

beforeEach(function () {
    $this->apiKey = 'wf_live_test_'.Str::random(12);

    Setting::firstOrCreate(
        ['key' => 'webhook_api_key'],
        [
            'group' => 'webhook',
            'value' => Crypt::encryptString($this->apiKey),
            'type' => 'encrypted',
            'description' => 'API key uji',
        ],
    );
});

function validPayload(array $overrides = []): array
{
    return array_merge([
        'groom_name' => 'Rizky Pratama',
        'bride_name' => 'Nadia Putri',
        'phone' => '081234567890',
        'email' => 'rizky@example.com',
        'wedding_date' => now()->addYear()->toDateString(),
        'guest_count' => 500,
        'lead_source' => 'landing_page',
    ], $overrides);
}

test('webhook menolak tanpa api key (401)', function () {
    $this->postJson('/api/v1/leads/incoming', validPayload())
        ->assertStatus(401);
});

test('webhook menolak api key salah (401)', function () {
    $this->withHeader('X-CRM-API-KEY', 'salah-banget')
        ->postJson('/api/v1/leads/incoming', validPayload())
        ->assertStatus(401);
});

test('webhook valid membuat klien inquiry dan merespons 201', function () {
    $response = $this->withHeader('X-CRM-API-KEY', $this->apiKey)
        ->postJson('/api/v1/leads/incoming', validPayload());

    $response->assertStatus(201)
        ->assertJsonPath('success', true)
        ->assertJsonPath('data.status', 'inquiry')
        ->assertJsonStructure(['data' => ['client_uuid', 'status', 'portal_url', 'calendar_url', 'automation']]);

    $client = Client::where('uuid', $response->json('data.client_uuid'))->firstOrFail();

    expect($client->status)->toBe(ClientStatus::Inquiry)
        ->and($client->groom_name)->toBe('Rizky Pratama')
        ->and($client->phone)->toBe('6281234567890');

    $this->assertDatabaseHas('client_status_histories', [
        'client_id' => $client->id,
        'to_status' => ClientStatus::Inquiry->value,
    ]);

    $this->assertDatabaseHas('webhook_events', [
        'client_id' => $client->id,
        'status' => 'processed',
    ]);
});

test('webhook menolak payload tidak valid (422)', function () {
    $this->withHeader('X-CRM-API-KEY', $this->apiKey)
        ->postJson('/api/v1/leads/incoming', ['groom_name' => ''])
        ->assertStatus(422)
        ->assertJsonValidationErrors(['groom_name', 'bride_name', 'phone', 'wedding_date']);
});

test('webhook mendeteksi duplikat dalam 10 menit', function () {
    $payload = validPayload();

    $this->withHeader('X-CRM-API-KEY', $this->apiKey)
        ->postJson('/api/v1/leads/incoming', $payload)
        ->assertStatus(201);

    $second = $this->withHeader('X-CRM-API-KEY', $this->apiKey)
        ->postJson('/api/v1/leads/incoming', $payload);

    expect($second->status())->toBe(200)
        ->and($second->json('data.duplicate'))->toBeTrue()
        ->and(Client::count())->toBe(1)
        ->and(WebhookEvent::count())->toBe(1);
});

test('webhook dinormalisasi nomornya ke format 62', function () {
    $response = $this->withHeader('X-CRM-API-KEY', $this->apiKey)
        ->postJson('/api/v1/leads/incoming', validPayload(['phone' => '+62 811-2222-3333']));

    $response->assertStatus(201);

    expect(Client::first()->phone)->toBe('6281122223333');
});

test('rate limit webhook aktif (429 setelah 30 request)', function () {
    foreach (range(1, 30) as $i) {
        $this->withHeader('X-CRM-API-KEY', $this->apiKey)
            ->postJson('/api/v1/leads/incoming', validPayload(['phone' => '0812345678'.$i]))
            ->assertStatus(201);
    }

    $this->withHeader('X-CRM-API-KEY', $this->apiKey)
        ->postJson('/api/v1/leads/incoming', validPayload(['phone' => '081234567899']))
        ->assertStatus(429);
});

test('portal klien tampil tanpa login', function () {
    $client = Client::factory()->create();

    $this->get('/client-portal/'.$client->uuid)
        ->assertOk()
        ->assertSee($client->groom_name)
        ->assertDontSee('total_cost', false);
});

test('portal klien dengan uuid salah menghasilkan 404', function () {
    $this->get('/client-portal/'.Str::uuid())
        ->assertNotFound();
});
