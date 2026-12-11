<?php

use App\Modules\Auth\Models\User;
use App\Modules\Clients\Models\Client;
use App\Modules\Payments\Models\Expense;
use App\Modules\Vendors\Models\Vendor;

test('halaman index pengeluaran dapat dimuat', function () {
    $finance = User::factory()->finance()->create();

    $this->actingAs($finance)
        ->get(route('expenses.index'))
        ->assertOk();
});

test('form create pengeluaran dapat dibuka', function () {
    $finance = User::factory()->finance()->create();

    $this->actingAs($finance)
        ->get(route('expenses.create'))
        ->assertOk();
});

test('pengeluaran baru tersimpan melalui form create', function () {
    $finance = User::factory()->finance()->create();
    $client = Client::factory()->create();
    $vendor = Vendor::factory()->create();

    $this->actingAs($finance)
        ->post(route('expenses.store'), [
            'client_id' => $client->id,
            'vendor_id' => $vendor->id,
            'category' => 'Transportasi',
            'description' => 'Transport dekorasi',
            'amount' => 1500000,
            'incurred_at' => '2026-12-05',
        ])
        ->assertRedirect(route('expenses.index'));

    $this->assertDatabaseHas('expenses', [
        'client_id' => $client->id,
        'vendor_id' => $vendor->id,
        'category' => 'Transportasi',
        'description' => 'Transport dekorasi',
        'amount' => 1500000,
        'incurred_at' => '2026-12-05 00:00:00',
        'recorded_by' => $finance->id,
    ]);

    expect(Expense::query()->firstOrFail()->incurred_at->toDateString())->toBe('2026-12-05');
});

test('form create pengeluaran menolak data yang tidak lengkap', function () {
    $finance = User::factory()->finance()->create();

    $this->actingAs($finance)
        ->from(route('expenses.create'))
        ->post(route('expenses.store'), ['description' => 'Tanpa lainnya'])
        ->assertRedirect(route('expenses.create'))
        ->assertSessionHasErrors(['category', 'amount', 'incurred_at']);

    expect(Expense::count())->toBe(0);
});

test('form edit pengeluaran dapat dibuka', function () {
    $finance = User::factory()->finance()->create();
    $expense = Expense::factory()->create();

    $this->actingAs($finance)
        ->get(route('expenses.edit', $expense))
        ->assertOk();
});

test('update pengeluaran mengubah data yang tersimpan', function () {
    $finance = User::factory()->finance()->create();
    $expense = Expense::factory()->create(['category' => 'Sewa']);

    $this->actingAs($finance)
        ->put(route('expenses.update', $expense), [
            'client_id' => $expense->client_id,
            'vendor_id' => $expense->vendor_id,
            'category' => 'Marketing',
            'description' => 'Iklan Instagram',
            'amount' => 2500000,
            'incurred_at' => '2026-12-10',
        ])
        ->assertRedirect(route('expenses.index'));

    $this->assertDatabaseHas('expenses', [
        'id' => $expense->id,
        'category' => 'Marketing',
        'description' => 'Iklan Instagram',
        'amount' => 2500000,
    ]);
});

test('hapus pengeluaran menghapus record dari database', function () {
    $finance = User::factory()->finance()->create();
    $expense = Expense::factory()->create();

    $this->actingAs($finance)
        ->delete(route('expenses.destroy', $expense))
        ->assertRedirect(route('expenses.index'));

    $this->assertDatabaseMissing('expenses', ['id' => $expense->id]);
});
