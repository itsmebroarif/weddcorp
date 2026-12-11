<?php

use App\Modules\Auth\Models\User;
use App\Modules\Documents\Models\DocumentTemplate;

test('halaman index template dokumen dapat dimuat', function () {
    $admin = User::factory()->admin()->create();

    $this->actingAs($admin)
        ->get(route('document-templates.index'))
        ->assertOk();
});

test('form create template dokumen dapat dibuka', function () {
    $admin = User::factory()->admin()->create();

    $this->actingAs($admin)
        ->get(route('document-templates.create'))
        ->assertOk();
});

test('template dokumen baru tersimpan melalui form create', function () {
    $admin = User::factory()->admin()->create();

    $this->actingAs($admin)
        ->post(route('document-templates.store'), [
            'name' => 'Template SPK Baru',
            'type' => 'spk',
            'prefix' => 'SPK-BARU',
            'body' => '<p>Halo {{nama_pria}}</p>',
            'description' => 'Template percobaan',
            'is_active' => 1,
        ])
        ->assertRedirect(route('document-templates.index'));

    $this->assertDatabaseHas('document_templates', [
        'name' => 'Template SPK Baru',
        'slug' => 'template-spk-baru',
        'type' => 'spk',
        'prefix' => 'SPK-BARU',
        'created_by' => $admin->id,
    ]);

    expect(DocumentTemplate::query()->firstOrFail()->is_active)->toBeTrue();
});

test('form create template dokumen menolak nama duplikat', function () {
    $admin = User::factory()->admin()->create();
    DocumentTemplate::factory()->create(['name' => 'Template Unik']);

    $this->actingAs($admin)
        ->from(route('document-templates.create'))
        ->post(route('document-templates.store'), [
            'name' => 'Template Unik',
            'type' => 'invoice',
            'body' => '<p>Isi</p>',
        ])
        ->assertRedirect(route('document-templates.create'))
        ->assertSessionHasErrors('name');

    expect(DocumentTemplate::count())->toBe(1);
});

test('form edit template dokumen dapat dibuka', function () {
    $admin = User::factory()->admin()->create();
    $template = DocumentTemplate::factory()->create();

    $this->actingAs($admin)
        ->get(route('document-templates.edit', $template))
        ->assertOk();
});

test('update template dokumen mengubah data yang tersimpan', function () {
    $admin = User::factory()->admin()->create();
    $template = DocumentTemplate::factory()->create(['name' => 'Template Lama']);

    $this->actingAs($admin)
        ->put(route('document-templates.update', $template), [
            'name' => 'Template Baru',
            'type' => 'quotation',
            'prefix' => 'QT-BARU',
            'body' => '<p>Isi terbaru</p>',
            'description' => 'Deskripsi terbaru',
            'is_active' => 1,
        ])
        ->assertRedirect(route('document-templates.index'));

    $this->assertDatabaseHas('document_templates', [
        'id' => $template->id,
        'name' => 'Template Baru',
        'slug' => 'template-baru',
        'type' => 'quotation',
        'body' => '<p>Isi terbaru</p>',
    ]);
});

test('hapus template dokumen menghapus record dari database', function () {
    $admin = User::factory()->admin()->create();
    $template = DocumentTemplate::factory()->create();

    $this->actingAs($admin)
        ->delete(route('document-templates.destroy', $template))
        ->assertRedirect(route('document-templates.index'));

    $this->assertDatabaseMissing('document_templates', ['id' => $template->id]);
});
