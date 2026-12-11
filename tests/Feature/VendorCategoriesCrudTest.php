<?php

use App\Modules\Auth\Models\User;
use App\Modules\Vendors\Models\Vendor;
use App\Modules\Vendors\Models\VendorCategory;

test('halaman index kategori vendor dapat dimuat', function () {
    $coordinator = User::factory()->coordinator()->create();

    $this->actingAs($coordinator)
        ->get(route('vendor-categories.index'))
        ->assertOk();
});

test('form create kategori vendor dapat dibuka', function () {
    $coordinator = User::factory()->coordinator()->create();

    $this->actingAs($coordinator)
        ->get(route('vendor-categories.create'))
        ->assertOk();
});

test('kategori vendor baru tersimpan melalui form create', function () {
    $coordinator = User::factory()->coordinator()->create();

    $this->actingAs($coordinator)
        ->post(route('vendor-categories.store'), [
            'name' => 'Dekorasi',
            'description' => 'Vendor dekorasi & styling',
            'sort_order' => 1,
        ])
        ->assertRedirect(route('vendor-categories.index'));

    $this->assertDatabaseHas('vendor_categories', [
        'name' => 'Dekorasi',
        'slug' => 'dekorasi',
        'description' => 'Vendor dekorasi & styling',
        'sort_order' => 1,
    ]);
});

test('form create kategori vendor menolak nama duplikat', function () {
    $coordinator = User::factory()->coordinator()->create();
    VendorCategory::factory()->create(['name' => 'Catering']);

    $this->actingAs($coordinator)
        ->from(route('vendor-categories.create'))
        ->post(route('vendor-categories.store'), ['name' => 'Catering'])
        ->assertRedirect(route('vendor-categories.create'))
        ->assertSessionHasErrors('name');

    expect(VendorCategory::count())->toBe(1);
});

test('form edit kategori vendor dapat dibuka', function () {
    $coordinator = User::factory()->coordinator()->create();
    $category = VendorCategory::factory()->create();

    $this->actingAs($coordinator)
        ->get(route('vendor-categories.edit', $category))
        ->assertOk();
});

test('update kategori vendor mengubah data yang tersimpan', function () {
    $coordinator = User::factory()->coordinator()->create();
    $category = VendorCategory::factory()->create(['name' => 'Kategori Lama']);

    $this->actingAs($coordinator)
        ->put(route('vendor-categories.update', $category), [
            'name' => 'Kategori Baru',
            'description' => 'Deskripsi diperbarui',
            'sort_order' => 9,
        ])
        ->assertRedirect(route('vendor-categories.index'));

    $this->assertDatabaseHas('vendor_categories', [
        'id' => $category->id,
        'name' => 'Kategori Baru',
        'slug' => 'kategori-baru',
        'sort_order' => 9,
    ]);
});

test('hapus kategori vendor menghapus record dari database', function () {
    $coordinator = User::factory()->coordinator()->create();
    $category = VendorCategory::factory()->create();

    $this->actingAs($coordinator)
        ->delete(route('vendor-categories.destroy', $category))
        ->assertRedirect(route('vendor-categories.index'));

    $this->assertDatabaseMissing('vendor_categories', ['id' => $category->id]);
});

test('kategori vendor yang masih dipakai vendor tidak dapat dihapus', function () {
    $coordinator = User::factory()->coordinator()->create();
    $category = VendorCategory::factory()->create();
    Vendor::factory()->create(['vendor_category_id' => $category->id]);

    $this->actingAs($coordinator)
        ->from(route('vendor-categories.index'))
        ->delete(route('vendor-categories.destroy', $category))
        ->assertRedirect(route('vendor-categories.index'))
        ->assertSessionHas('error');

    $this->assertDatabaseHas('vendor_categories', ['id' => $category->id]);
});
