<?php

use App\Modules\Auth\Models\User;
use App\Modules\Clients\Models\Client;
use App\Modules\Clients\Models\ClientPackageItem;
use App\Modules\Packages\Models\Package;
use App\Modules\Packages\Models\PackageItem;
use App\Modules\Packages\Models\ServiceItem;

test('halaman index paket dapat dimuat', function () {
    $admin = User::factory()->admin()->create();

    $this->actingAs($admin)
        ->get(route('packages.index'))
        ->assertOk();
});

test('form create paket dapat dibuka', function () {
    $admin = User::factory()->admin()->create();

    $this->actingAs($admin)
        ->get(route('packages.create'))
        ->assertOk();
});

test('paket baru tersimpan melalui form create', function () {
    $admin = User::factory()->admin()->create();

    $this->actingAs($admin)
        ->post(route('packages.store'), [
            'name' => 'Paket Silver',
            'description' => 'Paket hemat',
            'cost_price' => 10000000,
            'selling_price' => 20000000,
            'is_active' => 1,
        ])
        ->assertRedirect(route('packages.edit', Package::query()->firstOrFail()));

    $this->assertDatabaseHas('packages', [
        'name' => 'Paket Silver',
        'description' => 'Paket hemat',
        'slug' => 'paket-silver',
    ]);

    $package = Package::query()->firstOrFail();

    expect($package->is_active)->toBeTrue()
        ->and($package->created_by)->toBe($admin->id);
});

test('form create paket menolak nama yang sudah dipakai', function () {
    $admin = User::factory()->admin()->create();
    Package::factory()->create(['name' => 'Paket Duplikat']);

    $this->actingAs($admin)
        ->from(route('packages.create'))
        ->post(route('packages.store'), ['name' => 'Paket Duplikat', 'is_active' => 1])
        ->assertRedirect(route('packages.create'))
        ->assertSessionHasErrors('name');

    expect(Package::count())->toBe(1);
});

test('halaman show paket dapat dimuat', function () {
    $admin = User::factory()->admin()->create();
    $package = Package::factory()->create();

    $this->actingAs($admin)
        ->get(route('packages.show', $package))
        ->assertOk();
});

test('form edit paket dapat dibuka', function () {
    $admin = User::factory()->admin()->create();
    $package = Package::factory()->create();

    $this->actingAs($admin)
        ->get(route('packages.edit', $package))
        ->assertOk();
});

test('update paket mengubah data yang tersimpan', function () {
    $admin = User::factory()->admin()->create();
    $package = Package::factory()->create(['name' => 'Paket Lama']);

    $this->actingAs($admin)
        ->put(route('packages.update', $package), [
            'name' => 'Paket Baru',
            'description' => 'Deskripsi baru',
            'cost_price' => 15000000,
            'selling_price' => 25000000,
            'is_active' => 1,
        ])
        ->assertRedirect(route('packages.edit', $package));

    $this->assertDatabaseHas('packages', [
        'id' => $package->id,
        'name' => 'Paket Baru',
        'description' => 'Deskripsi baru',
        'slug' => 'paket-baru',
    ]);
});

test('hapus paket menghapus record dari database', function () {
    $admin = User::factory()->admin()->create();
    $package = Package::factory()->create();

    $this->actingAs($admin)
        ->delete(route('packages.destroy', $package))
        ->assertRedirect(route('packages.index'));

    $this->assertSoftDeleted('packages', ['id' => $package->id]);
});

test('isi paket dapat disimpan ulang lewat package builder', function () {
    $admin = User::factory()->admin()->create();
    $package = Package::factory()->create(['cost_price' => 0, 'selling_price' => 0]);
    $serviceItem = ServiceItem::factory()->create([
        'cost_price' => 100000,
        'selling_price' => 250000,
    ]);

    $this->actingAs($admin)
        ->from(route('packages.edit', $package))
        ->put(route('packages.items.save', $package), [
            'rows' => [
                ['service_item_id' => $serviceItem->id, 'qty' => 2, 'custom_price' => null, 'sort_order' => 0],
            ],
        ])
        ->assertRedirect(route('packages.edit', $package));

    $this->assertDatabaseHas('package_items', [
        'package_id' => $package->id,
        'service_item_id' => $serviceItem->id,
        'sort_order' => 0,
    ]);

    $package->refresh();

    expect($package->items()->count())->toBe(1)
        ->and((float) $package->selling_price)->toBe(500000.0)
        ->and((float) $package->cost_price)->toBe(200000.0);
});

test('paket dapat diterapkan ke klien sehingga snapshot item tersimpan', function () {
    $admin = User::factory()->admin()->create();
    $serviceItem = ServiceItem::factory()->create([
        'cost_price' => 100000,
        'selling_price' => 300000,
    ]);
    $package = Package::factory()->create(['is_active' => true]);
    PackageItem::factory()->create([
        'package_id' => $package->id,
        'service_item_id' => $serviceItem->id,
        'qty' => 2,
        'custom_price' => null,
    ]);
    $client = Client::factory()->create([
        'package_id' => null,
        'total_budget' => 0,
        'total_cost' => 0,
    ]);

    $this->actingAs($admin)
        ->post(route('packages.apply-to-client', $client), ['package_id' => $package->id])
        ->assertRedirect(route('clients.show', $client));

    $this->assertDatabaseHas('client_package_items', [
        'client_id' => $client->id,
        'service_item_id' => $serviceItem->id,
        'type' => 'package',
    ]);

    $client->refresh();

    expect($client->packageItems()->count())->toBe(1)
        ->and((float) $client->total_budget)->toBe(600000.0)
        ->and((float) $client->total_cost)->toBe(200000.0);
});

test('item paket pada klien dapat diubah dan dihapus', function () {
    $admin = User::factory()->admin()->create();
    $serviceItem = ServiceItem::factory()->create([
        'cost_price' => 50000,
        'selling_price' => 100000,
    ]);
    $client = Client::factory()->create(['total_budget' => 0, 'total_cost' => 0]);
    $item = ClientPackageItem::factory()->create([
        'client_id' => $client->id,
        'service_item_id' => $serviceItem->id,
        'qty' => 1,
        'cost_price' => 50000,
        'selling_price' => 100000,
        'discount' => 0,
    ]);

    $this->actingAs($admin)
        ->from(route('clients.show', $client))
        ->put(route('packages.client-items.update', [$client, $item]), [
            'qty' => 3,
            'discount' => 10000,
        ])
        ->assertRedirect(route('clients.show', $client));

    $this->assertDatabaseHas('client_package_items', [
        'id' => $item->id,
        'qty' => 3,
        'discount' => 10000,
        'total_price' => 290000,
    ]);

    expect((float) $client->fresh()->total_budget)->toBe(290000.0);

    $this->actingAs($admin)
        ->from(route('clients.show', $client))
        ->delete(route('packages.client-items.destroy', [$client, $item]))
        ->assertRedirect(route('clients.show', $client));

    $this->assertDatabaseMissing('client_package_items', ['id' => $item->id]);
    expect((float) $client->fresh()->total_budget)->toBe(0.0);
});
