<?php

use App\Core\Enums\AgendaStatus;
use App\Modules\Auth\Models\User;
use App\Modules\Clients\Models\AgendaItem;
use App\Modules\Clients\Models\Client;

test('papan kanban agenda dapat dibuka untuk sebuah project', function () {
    $client = Client::factory()->create();
    AgendaItem::factory()->state(['client_id' => $client->id])->count(2)->create();
    AgendaItem::factory()->state(['client_id' => $client->id])->inProgress()->create();

    $this->actingAs(User::factory()->admin()->create())
        ->get(route('clients.agenda.index', $client))
        ->assertOk()
        ->assertSee('Terdaftar')
        ->assertSee('Sedang Dilaksanakan')
        ->assertSee('Selesai Dilaksanakan');
});

test('agenda baru masuk kolom terdaftar', function () {
    $client = Client::factory()->create();

    $this->actingAs(User::factory()->admin()->create())
        ->post(route('clients.agenda.store', $client), [
            'title' => 'Akad Nikah',
            'description' => 'Rundown akad nikah',
            'scheduled_at' => now()->addDays(5)->format('Y-m-d\TH:i'),
            'location' => 'Gedung Sasana',
        ])
        ->assertRedirect(route('clients.agenda.index', $client));

    $this->assertDatabaseHas('agenda_items', [
        'client_id' => $client->id,
        'title' => 'Akad Nikah',
        'status' => AgendaStatus::Registered->value,
    ]);
});

test('agenda dapat dipindah antar kolom tanpa mengubah status klien', function () {
    $client = Client::factory()->create();
    $item = AgendaItem::factory()->state(['client_id' => $client->id])->create();
    $clientStatus = $client->status;

    $this->actingAs(User::factory()->admin()->create())
        ->post(route('clients.agenda.status', [$client, $item]), [
            'status' => AgendaStatus::InProgress->value,
        ])
        ->assertRedirect();

    expect($item->fresh()->status)->toBe(AgendaStatus::InProgress)
        ->and($client->fresh()->status)->toBe($clientStatus);

    $this->post(route('clients.agenda.status', [$client, $item]), [
        'status' => AgendaStatus::Completed->value,
    ]);

    expect($item->fresh()->status)->toBe(AgendaStatus::Completed);
});

test('agenda dari project lain tidak dapat diakses', function () {
    $client = Client::factory()->create();
    $otherClient = Client::factory()->create();
    $item = AgendaItem::factory()->for($otherClient)->create();

    $this->actingAs(User::factory()->admin()->create())
        ->get(route('clients.agenda.edit', [$client, $item]))
        ->assertNotFound();
});

test('koordinator dapat mengelola agenda', function () {
    $client = Client::factory()->create();

    $this->actingAs(User::factory()->coordinator()->create())
        ->get(route('clients.agenda.create', $client))
        ->assertOk();
});

test('akun nonaktif tidak dapat membuka kanban', function () {
    $client = Client::factory()->create();
    $user = User::factory()->admin()->create(['is_active' => false]);

    $this->actingAs($user)
        ->get(route('clients.agenda.index', $client))
        ->assertRedirect(route('login'));
});
