<?php

use App\Modules\Auth\Models\User;
use App\Modules\Vendors\Models\Vendor;
use App\Modules\Vendors\Models\VendorCategory;

test('halaman index vendor dapat dimuat', function () {
    $coordinator = User::factory()->coordinator()->create();

    $this->actingAs($coordinator)
        ->get(route('vendors.index'))
        ->assertOk();
});

test('form create vendor dapat dibuka', function () {
    $coordinator = User::factory()->coordinator()->create();

    $this->actingAs($coordinator)
        ->get(route('vendors.create'))
        ->assertOk();
});

test('vendor baru tersimpan melalui form create', function () {
    $coordinator = User::factory()->coordinator()->create();
    $category = VendorCategory::factory()->create();

    $this->actingAs($coordinator)
        ->post(route('vendors.store'), [
            'vendor_category_id' => $category->id,
            'name' => 'Vendor Dekorasi Jaya',
            'contact_person' => 'Pak Budi',
            'phone' => '081299988877',
            'email' => 'dekorasi@example.com',
            'city' => 'Jakarta',
            'rating' => 4,
            'is_active' => 1,
        ])
        ->assertRedirect(route('vendors.index'));

    $this->assertDatabaseHas('vendors', [
        'name' => 'Vendor Dekorasi Jaya',
        'contact_person' => 'Pak Budi',
        'vendor_category_id' => $category->id,
        'city' => 'Jakarta',
        'rating' => 4,
    ]);

    expect(Vendor::query()->firstOrFail()->is_active)->toBeTrue();
});

test('form create vendor menolak nama tanpa kategori yang valid', function () {
    $coordinator = User::factory()->coordinator()->create();

    $this->actingAs($coordinator)
        ->from(route('vendors.create'))
        ->post(route('vendors.store'), [
            'name' => '',
            'vendor_category_id' => 999999,
        ])
        ->assertRedirect(route('vendors.create'))
        ->assertSessionHasErrors(['name', 'vendor_category_id']);

    expect(Vendor::count())->toBe(0);
});

test('form edit vendor dapat dibuka', function () {
    $coordinator = User::factory()->coordinator()->create();
    $vendor = Vendor::factory()->create();

    $this->actingAs($coordinator)
        ->get(route('vendors.edit', $vendor))
        ->assertOk();
});

test('update vendor mengubah data yang tersimpan', function () {
    $coordinator = User::factory()->coordinator()->create();
    $vendor = Vendor::factory()->create(['name' => 'Vendor Lama']);

    $this->actingAs($coordinator)
        ->put(route('vendors.update', $vendor), [
            'name' => 'Vendor Baru',
            'contact_person' => 'Ibu Rina',
            'phone' => $vendor->phone,
            'email' => $vendor->email,
            'city' => 'Bandung',
            'rating' => 5,
            'is_active' => 1,
        ])
        ->assertRedirect(route('vendors.index'));

    $this->assertDatabaseHas('vendors', [
        'id' => $vendor->id,
        'name' => 'Vendor Baru',
        'contact_person' => 'Ibu Rina',
        'city' => 'Bandung',
        'rating' => 5,
    ]);
});

test('vendor dengan kategori Yang Lainnya membuat kategori baru', function () {
    $coordinator = User::factory()->coordinator()->create();

    $this->actingAs($coordinator)
        ->post(route('vendors.store'), [
            'vendor_category_id' => '__new__',
            'new_category_name' => 'Transportasi',
            'name' => 'Sewa Alphard Jakarta',
            'rating' => 5,
            'is_active' => 1,
        ])
        ->assertRedirect(route('vendors.index'));

    $this->assertDatabaseHas('vendor_categories', ['name' => 'Transportasi', 'slug' => 'transportasi']);
    $this->assertDatabaseHas('vendors', [
        'name' => 'Sewa Alphard Jakarta',
        'vendor_category_id' => VendorCategory::query()->where('slug', 'transportasi')->value('id'),
    ]);
});

test('kategori Yang Lainnya tanpa nama ditolak', function () {
    $coordinator = User::factory()->coordinator()->create();

    $this->actingAs($coordinator)
        ->from(route('vendors.create'))
        ->post(route('vendors.store'), [
            'vendor_category_id' => '__new__',
            'name' => 'Vendor Tanpa Nama Kategori',
            'rating' => 5,
        ])
        ->assertRedirect(route('vendors.create'))
        ->assertSessionHasErrors(['new_category_name']);

    expect(Vendor::count())->toBe(0);
});

test('update vendor ke kategori Yang Lainnya memakai kategori yang sama bila slug sudah ada', function () {
    $coordinator = User::factory()->coordinator()->create();
    $existing = VendorCategory::factory()->create(['name' => 'Hiburan', 'slug' => 'hiburan']);
    $vendor = Vendor::factory()->create(['name' => 'Vendor Lama']);

    $this->actingAs($coordinator)
        ->put(route('vendors.update', $vendor), [
            'vendor_category_id' => '__new__',
            'new_category_name' => 'Hiburan',
            'name' => 'Vendor Lama',
            'contact_person' => $vendor->contact_person,
            'phone' => $vendor->phone,
            'email' => $vendor->email,
            'rating' => 5,
            'is_active' => 1,
        ])
        ->assertRedirect(route('vendors.index'));

    expect(VendorCategory::query()->where('slug', 'hiburan')->count())->toBe(1)
        ->and($vendor->fresh()->vendor_category_id)->toBe($existing->id);
});

test('hapus vendor menghapus record dari database', function () {
    $coordinator = User::factory()->coordinator()->create();
    $vendor = Vendor::factory()->create();

    $this->actingAs($coordinator)
        ->delete(route('vendors.destroy', $vendor))
        ->assertRedirect(route('vendors.index'));

    $this->assertSoftDeleted('vendors', ['id' => $vendor->id]);
});
