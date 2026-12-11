<?php

use App\Core\Enums\ClientStatus;
use App\Modules\Auth\Models\User;
use App\Modules\Clients\Models\Client;

test('pipeline hanya mengizinkan transisi valid', function () {
    $coordinator = User::factory()->coordinator()->create();
    $client = Client::factory()->status(ClientStatus::Inquiry)->create();

    $this->actingAs($coordinator)
        ->post(route('clients.status', $client), ['status' => ClientStatus::Meeting->value])
        ->assertRedirect();

    expect($client->fresh()->status)->toBe(ClientStatus::Meeting)
        ->and($client->statusHistories()->count())->toBe(1);
});

test('transisi melompat status ditolak dengan flash error', function () {
    $coordinator = User::factory()->coordinator()->create();
    $client = Client::factory()->status(ClientStatus::Inquiry)->create();

    $this->actingAs($coordinator)
        ->from(route('clients.show', $client))
        ->post(route('clients.status', $client), ['status' => ClientStatus::Completed->value])
        ->assertRedirect(route('clients.show', $client));

    expect($client->fresh()->status)->toBe(ClientStatus::Inquiry);
});

test('role finance tidak boleh mengelola klien', function () {
    $finance = User::factory()->finance()->create();

    $this->actingAs($finance)
        ->get(route('clients.create'))
        ->assertForbidden();
});

test('role coordinator dapat mengelola klien', function () {
    $coordinator = User::factory()->coordinator()->create();

    $this->actingAs($coordinator)
        ->get(route('clients.create'))
        ->assertOk();
});

test('hanya admin yang dapat membuka pengaturan', function () {
    $coordinator = User::factory()->coordinator()->create();

    $this->actingAs($coordinator)
        ->get(route('settings.index'))
        ->assertForbidden();

    $admin = User::factory()->admin()->create();

    $this->actingAs($admin)
        ->get(route('settings.index'))
        ->assertOk();
});

test('finance dapat mengelola pembayaran', function () {
    $finance = User::factory()->finance()->create();

    $this->actingAs($finance)
        ->get(route('payments.index'))
        ->assertOk();
});
