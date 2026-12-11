<?php

use App\Modules\Auth\Models\User;
use App\Modules\Clients\Models\Client;
use App\Modules\Spreadsheets\Models\Spreadsheet;

test('halaman index spreadsheet dapat dimuat', function () {
    $finance = User::factory()->finance()->create();

    $this->actingAs($finance)
        ->get(route('spreadsheets.index'))
        ->assertOk();
});

test('form create spreadsheet dapat dibuka', function () {
    $finance = User::factory()->finance()->create();

    $this->actingAs($finance)
        ->get(route('spreadsheets.create'))
        ->assertOk();
});

test('spreadsheet baru tersimpan melalui form create', function () {
    $finance = User::factory()->finance()->create();
    $client = Client::factory()->create();

    $this->actingAs($finance)
        ->post(route('spreadsheets.store'), [
            'type' => 'rab',
            'name' => 'RAB Acara Andi',
            'client_id' => $client->id,
            'grid_data' => ['data' => []],
        ])
        ->assertRedirect(route('spreadsheets.show', Spreadsheet::query()->firstOrFail()));

    $this->assertDatabaseHas('spreadsheets', [
        'name' => 'RAB Acara Andi',
        'type' => 'rab',
        'client_id' => $client->id,
        'created_by' => $finance->id,
        'version' => 1,
    ]);
});

test('form create spreadsheet menolak data yang tidak valid', function () {
    $finance = User::factory()->finance()->create();

    $this->actingAs($finance)
        ->from(route('spreadsheets.create'))
        ->post(route('spreadsheets.store'), ['type' => 'bukan-jenis', 'name' => ''])
        ->assertRedirect(route('spreadsheets.create'))
        ->assertSessionHasErrors(['type', 'name']);

    expect(Spreadsheet::count())->toBe(0);
});

test('halaman show spreadsheet dapat dimuat', function () {
    $finance = User::factory()->finance()->create();
    $spreadsheet = Spreadsheet::factory()->create();

    $this->actingAs($finance)
        ->get(route('spreadsheets.show', $spreadsheet))
        ->assertOk();
});

test('data grid disimpan dengan versi baru dan mencatat revisi', function () {
    $finance = User::factory()->finance()->create();
    $spreadsheet = Spreadsheet::factory()->create(['version' => 1]);

    $this->actingAs($finance)
        ->put(route('spreadsheets.data', $spreadsheet), [
            'grid' => ['data' => [[['value' => 'Item Baru']]]],
            'version' => 1,
        ])
        ->assertOk()
        ->assertJson(['version' => 2]);

    $this->assertDatabaseHas('spreadsheets', [
        'id' => $spreadsheet->id,
        'version' => 2,
    ]);

    expect($spreadsheet->revisions()->count())->toBe(1)
        ->and($spreadsheet->fresh()->grid_data['data'][0][0]['value'])->toBe('Item Baru');
});

test('penyimpanan data dengan versi usang ditolak', function () {
    $finance = User::factory()->finance()->create();
    $spreadsheet = Spreadsheet::factory()->create(['version' => 5]);

    $this->actingAs($finance)
        ->put(route('spreadsheets.data', $spreadsheet), [
            'grid' => ['data' => []],
            'version' => 2,
        ])
        ->assertStatus(409)
        ->assertJson(['current_version' => 5]);

    $this->assertDatabaseHas('spreadsheets', [
        'id' => $spreadsheet->id,
        'version' => 5,
    ]);

    expect($spreadsheet->revisions()->count())->toBe(0);
});

test('hapus spreadsheet menghapus record dari database', function () {
    $finance = User::factory()->finance()->create();
    $spreadsheet = Spreadsheet::factory()->create();

    $this->actingAs($finance)
        ->delete(route('spreadsheets.destroy', $spreadsheet))
        ->assertRedirect(route('spreadsheets.index'));

    $this->assertDatabaseMissing('spreadsheets', ['id' => $spreadsheet->id]);
});
