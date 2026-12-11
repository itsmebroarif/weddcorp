<?php

use App\Modules\Auth\Models\User;
use App\Modules\Packages\Models\ServiceItem;
use App\Modules\Vendors\Models\Vendor;

test('halaman index service item dapat dimuat', function () {
    $admin = User::factory()->admin()->create();

    $this->actingAs($admin)
        ->get(route('service-items.index'))
        ->assertOk();
});

test('form create service item dapat dibuka', function () {
    $admin = User::factory()->admin()->create();

    $this->actingAs($admin)
        ->get(route('service-items.create'))
        ->assertOk();
});

test('service item baru tersimpan melalui form create', function () {
    $admin = User::factory()->admin()->create();
    $vendor = Vendor::factory()->create();

    $this->actingAs($admin)
        ->post(route('service-items.store'), [
            'vendor_id' => $vendor->id,
            'name' => 'Photography Premium',
            'sku' => 'SKU-PHOTO-1',
            'category' => 'Dokumentasi',
            'unit' => 'paket',
            'cost_price' => 5000000,
            'selling_price' => 12000000,
            'description' => 'Full day coverage',
            'is_active' => 1,
        ])
        ->assertRedirect(route('service-items.index'));

    $this->assertDatabaseHas('service_items', [
        'name' => 'Photography Premium',
        'sku' => 'SKU-PHOTO-1',
        'category' => 'Dokumentasi',
        'unit' => 'paket',
        'vendor_id' => $vendor->id,
        'cost_price' => 5000000,
        'selling_price' => 12000000,
    ]);

    expect(ServiceItem::query()->firstOrFail()->is_active)->toBeTrue();
});

test('form create service item menolak SKU yang sudah dipakai', function () {
    $admin = User::factory()->admin()->create();
    ServiceItem::factory()->create(['sku' => 'SKU-DUP']);

    $this->actingAs($admin)
        ->from(route('service-items.create'))
        ->post(route('service-items.store'), [
            'name' => 'Item Baru',
            'sku' => 'SKU-DUP',
            'category' => 'Catering',
            'unit' => 'pax',
        ])
        ->assertRedirect(route('service-items.create'))
        ->assertSessionHasErrors('sku');

    expect(ServiceItem::count())->toBe(1);
});

test('form edit service item dapat dibuka', function () {
    $admin = User::factory()->admin()->create();
    $serviceItem = ServiceItem::factory()->create();

    $this->actingAs($admin)
        ->get(route('service-items.edit', $serviceItem))
        ->assertOk();
});

test('update service item mengubah data yang tersimpan', function () {
    $admin = User::factory()->admin()->create();
    $serviceItem = ServiceItem::factory()->create(['name' => 'Catering Lama']);

    $this->actingAs($admin)
        ->put(route('service-items.update', $serviceItem), [
            'name' => 'Catering Baru',
            'sku' => $serviceItem->sku,
            'category' => 'Catering',
            'unit' => 'pax',
            'cost_price' => 75000,
            'selling_price' => 150000,
            'is_active' => 1,
        ])
        ->assertRedirect(route('service-items.index'));

    $this->assertDatabaseHas('service_items', [
        'id' => $serviceItem->id,
        'name' => 'Catering Baru',
        'category' => 'Catering',
        'cost_price' => 75000,
        'selling_price' => 150000,
    ]);
});

test('hapus service item menghapus record dari database', function () {
    $admin = User::factory()->admin()->create();
    $serviceItem = ServiceItem::factory()->create();

    $this->actingAs($admin)
        ->delete(route('service-items.destroy', $serviceItem))
        ->assertRedirect(route('service-items.index'));

    $this->assertSoftDeleted('service_items', ['id' => $serviceItem->id]);
});
