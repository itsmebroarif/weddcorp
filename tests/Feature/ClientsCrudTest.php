<?php

use App\Modules\Auth\Models\User;
use App\Modules\Clients\Models\Client;
use App\Modules\Clients\Models\ClientGuest;
use App\Modules\Clients\Models\ClientVendor;
use App\Modules\Clients\Models\Meeting;
use App\Modules\Clients\Models\Rundown;
use App\Modules\Vendors\Models\Vendor;

test('halaman index klien dapat dimuat', function () {
    $coordinator = User::factory()->coordinator()->create();

    $this->actingAs($coordinator)
        ->get(route('clients.index'))
        ->assertOk();
});

test('form create klien dapat dibuka', function () {
    $coordinator = User::factory()->coordinator()->create();

    $this->actingAs($coordinator)
        ->get(route('clients.create'))
        ->assertOk();
});

test('klien baru tersimpan melalui form create', function () {
    $coordinator = User::factory()->coordinator()->create();

    $payload = [
        'groom_name' => 'Andi Pratama',
        'bride_name' => 'Sari Wulandari',
        'phone' => '0812-3456-7890',
        'email' => 'andi@example.com',
        'wedding_date' => '2027-06-12',
        'venue_name' => 'Gedung Utama',
        'guest_count' => 400,
        'lead_source' => 'instagram',
        'notes' => 'Klien hasil follow up',
    ];

    $this->actingAs($coordinator)
        ->post(route('clients.store'), $payload)
        ->assertRedirect(route('clients.show', Client::query()->firstOrFail()));

    $this->assertDatabaseHas('clients', [
        'groom_name' => 'Andi Pratama',
        'bride_name' => 'Sari Wulandari',
        'phone' => '6281234567890',
        'lead_source' => 'instagram',
        'status' => 'inquiry',
    ]);

    $client = Client::query()->firstOrFail();

    expect((float) $client->total_budget)->toBe(0.0);

    $this->assertDatabaseHas('client_status_histories', [
        'client_id' => $client->id,
        'to_status' => 'inquiry',
    ]);
});

test('form create klien menolak data yang tidak valid', function () {
    $coordinator = User::factory()->coordinator()->create();

    $this->actingAs($coordinator)
        ->from(route('clients.create'))
        ->post(route('clients.store'), ['groom_name' => 'Tanpa Lainnya'])
        ->assertRedirect(route('clients.create'))
        ->assertSessionHasErrors(['bride_name', 'phone', 'wedding_date']);

    expect(Client::count())->toBe(0);
});

test('halaman show klien dapat dimuat', function () {
    $coordinator = User::factory()->coordinator()->create();
    $client = Client::factory()->create();

    $this->actingAs($coordinator)
        ->get(route('clients.show', $client))
        ->assertOk();
});

test('form edit klien dapat dibuka', function () {
    $coordinator = User::factory()->coordinator()->create();
    $client = Client::factory()->create();

    $this->actingAs($coordinator)
        ->get(route('clients.edit', $client))
        ->assertOk();
});

test('update klien mengubah data yang tersimpan', function () {
    $coordinator = User::factory()->coordinator()->create();
    $client = Client::factory()->create();

    $this->actingAs($coordinator)
        ->put(route('clients.update', $client), [
            'groom_name' => 'Budi Santoso',
            'bride_name' => $client->bride_name,
            'phone' => $client->phone,
            'email' => $client->email,
            'wedding_date' => $client->wedding_date->toDateString(),
            'venue_name' => 'Ballroom Hotel Baru',
            'guest_count' => 750,
            'notes' => 'Sudah update venue',
        ])
        ->assertRedirect(route('clients.show', $client));

    $this->assertDatabaseHas('clients', [
        'id' => $client->id,
        'groom_name' => 'Budi Santoso',
        'venue_name' => 'Ballroom Hotel Baru',
        'guest_count' => 750,
    ]);
});

test('hapus klien menghapus record dari database', function () {
    $coordinator = User::factory()->coordinator()->create();
    $client = Client::factory()->create();

    $this->actingAs($coordinator)
        ->delete(route('clients.destroy', $client))
        ->assertRedirect(route('clients.index'));

    $this->assertSoftDeleted('clients', ['id' => $client->id]);
});

test('tamu klien dapat ditambahkan, diubah, dan dihapus', function () {
    $coordinator = User::factory()->coordinator()->create();
    $client = Client::factory()->create();

    $this->actingAs($coordinator)
        ->from(route('clients.show', $client))
        ->post(route('clients.guests.store', $client), [
            'name' => 'Tamu Satu',
            'category' => 'VIP',
            'table_number' => 'A-1',
        ])
        ->assertRedirect(route('clients.show', $client));

    $this->assertDatabaseHas('client_guests', [
        'client_id' => $client->id,
        'name' => 'Tamu Satu',
        'category' => 'VIP',
    ]);

    $guest = ClientGuest::query()->firstOrFail();

    $this->actingAs($coordinator)
        ->from(route('clients.show', $client))
        ->put(route('clients.guests.update', $guest), [
            'name' => 'Tamu Diubah',
            'category' => 'Keluarga',
            'table_number' => 'B-7',
        ])
        ->assertRedirect(route('clients.show', $client));

    $this->assertDatabaseHas('client_guests', [
        'id' => $guest->id,
        'name' => 'Tamu Diubah',
        'category' => 'Keluarga',
    ]);

    $this->actingAs($coordinator)
        ->from(route('clients.show', $client))
        ->delete(route('clients.guests.destroy', $guest))
        ->assertRedirect(route('clients.show', $client));

    $this->assertDatabaseMissing('client_guests', ['id' => $guest->id]);
});

test('meeting klien dapat ditambahkan, diubah, dan dihapus', function () {
    $coordinator = User::factory()->coordinator()->create();
    $client = Client::factory()->create();

    $this->actingAs($coordinator)
        ->from(route('clients.show', $client))
        ->post(route('clients.meetings.store', $client), [
            'type' => 'initial',
            'meeting_date' => '2026-12-20 10:00:00',
            'duration_minutes' => 60,
            'location' => 'Kantor WO',
            'agenda' => 'Konsultasi paket',
        ])
        ->assertRedirect(route('clients.show', $client));

    $this->assertDatabaseHas('meetings', [
        'client_id' => $client->id,
        'type' => 'initial',
        'location' => 'Kantor WO',
        'agenda' => 'Konsultasi paket',
    ]);

    $meeting = Meeting::query()->firstOrFail();

    $this->actingAs($coordinator)
        ->from(route('clients.show', $client))
        ->put(route('clients.meetings.update', $meeting), [
            'type' => 'follow_up',
            'meeting_date' => '2026-12-27 14:00:00',
            'duration_minutes' => 90,
            'location' => 'Rumah Klien',
            'agenda' => 'Finalisasi konsep',
            'result' => 'Sepakat lanjut',
        ])
        ->assertRedirect(route('clients.show', $client));

    $this->assertDatabaseHas('meetings', [
        'id' => $meeting->id,
        'type' => 'follow_up',
        'location' => 'Rumah Klien',
        'result' => 'Sepakat lanjut',
    ]);

    $this->actingAs($coordinator)
        ->from(route('clients.show', $client))
        ->delete(route('clients.meetings.destroy', $meeting))
        ->assertRedirect(route('clients.show', $client));

    $this->assertDatabaseMissing('meetings', ['id' => $meeting->id]);
});

test('rundown klien dapat ditambahkan, diubah, dan dihapus', function () {
    $coordinator = User::factory()->coordinator()->create();
    $client = Client::factory()->create();

    $this->actingAs($coordinator)
        ->from(route('clients.show', $client))
        ->post(route('clients.rundowns.store', $client), [
            'title' => 'Akad Nikah',
            'start_time' => '2027-06-12 08:00:00',
            'end_time' => '2027-06-12 10:00:00',
            'location' => 'Masjid Raya',
            'sort_order' => 1,
        ])
        ->assertRedirect(route('clients.show', $client));

    $this->assertDatabaseHas('rundowns', [
        'client_id' => $client->id,
        'title' => 'Akad Nikah',
        'location' => 'Masjid Raya',
    ]);

    $rundown = Rundown::query()->firstOrFail();

    $this->actingAs($coordinator)
        ->from(route('clients.show', $client))
        ->put(route('clients.rundowns.update', $rundown), [
            'title' => 'Akad Nikah Pindah',
            'start_time' => '2027-06-12 09:00:00',
            'end_time' => '2027-06-12 11:00:00',
            'location' => 'Masjid Lain',
            'status' => 'done',
            'sort_order' => 2,
        ])
        ->assertRedirect(route('clients.show', $client));

    $this->assertDatabaseHas('rundowns', [
        'id' => $rundown->id,
        'title' => 'Akad Nikah Pindah',
        'location' => 'Masjid Lain',
        'status' => 'done',
    ]);

    $this->actingAs($coordinator)
        ->from(route('clients.show', $client))
        ->delete(route('clients.rundowns.destroy', $rundown))
        ->assertRedirect(route('clients.show', $client));

    $this->assertDatabaseMissing('rundowns', ['id' => $rundown->id]);
});

test('penugasan vendor klien dapat ditambahkan, diubah, dan dihapus', function () {
    $coordinator = User::factory()->coordinator()->create();
    $client = Client::factory()->create();
    $vendor = Vendor::factory()->create();

    $this->actingAs($coordinator)
        ->from(route('clients.show', $client))
        ->post(route('clients.vendors.store', $client), [
            'vendor_id' => $vendor->id,
            'title' => 'Dekorasi Pelaminan',
            'agreed_price' => 7500000,
            'status' => 'pending',
        ])
        ->assertRedirect(route('clients.show', $client));

    $this->assertDatabaseHas('client_vendors', [
        'client_id' => $client->id,
        'vendor_id' => $vendor->id,
        'title' => 'Dekorasi Pelaminan',
        'agreed_price' => 7500000,
    ]);

    $assignment = ClientVendor::query()->firstOrFail();

    $this->actingAs($coordinator)
        ->from(route('clients.show', $client))
        ->put(route('clients.vendors.update', $assignment), [
            'vendor_id' => $vendor->id,
            'title' => 'Dekorasi Pelaminan Premium',
            'agreed_price' => 9000000,
            'status' => 'confirmed',
        ])
        ->assertRedirect(route('clients.show', $client));

    $this->assertDatabaseHas('client_vendors', [
        'id' => $assignment->id,
        'title' => 'Dekorasi Pelaminan Premium',
        'agreed_price' => 9000000,
        'status' => 'confirmed',
    ]);

    $this->actingAs($coordinator)
        ->from(route('clients.show', $client))
        ->delete(route('clients.vendors.destroy', $assignment))
        ->assertRedirect(route('clients.show', $client));

    $this->assertDatabaseMissing('client_vendors', ['id' => $assignment->id]);
});

test('factory ClientVendor selalu dapat membuat record tanpa error', function () {
    foreach (range(1, 20) as $index) {
        ClientVendor::factory()->create(['due_date' => '2027-0'.($index % 9 + 1).'-15']);
    }

    expect(ClientVendor::count())->toBe(20);
});
