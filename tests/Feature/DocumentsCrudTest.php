<?php

use App\Core\Enums\DocumentStatus;
use App\Modules\Auth\Models\User;
use App\Modules\Clients\Models\Client;
use App\Modules\Documents\Models\DocumentTemplate;
use App\Modules\Documents\Models\GeneratedDocument;

test('halaman index dokumen dapat dimuat', function () {
    $admin = User::factory()->admin()->create();

    $this->actingAs($admin)
        ->get(route('documents.index'))
        ->assertOk();
});

test('dokumen baru dibuat dari template dan tersimpan', function () {
    $admin = User::factory()->admin()->create();
    $template = DocumentTemplate::factory()->create([
        'type' => 'spk',
        'prefix' => 'SPK-WO',
        'body' => '<p>Untuk {{nama_pria}} &amp; {{nama_wanita}}</p>',
    ]);
    $client = Client::factory()->create();

    $this->actingAs($admin)
        ->post(route('documents.store'), [
            'template_id' => $template->id,
            'client_id' => $client->id,
            'title' => 'SPK Acara Andi',
        ])
        ->assertRedirect(route('documents.show', GeneratedDocument::query()->firstOrFail()));

    $document = GeneratedDocument::query()->firstOrFail();

    expect($document->title)->toBe('SPK Acara Andi')
        ->and($document->status)->toBe(DocumentStatus::Draft)
        ->and($document->document_number)->toContain('SPK-WO');

    $this->assertDatabaseHas('generated_documents', [
        'id' => $document->id,
        'client_id' => $client->id,
        'document_template_id' => $template->id,
        'status' => 'draft',
    ]);
});

test('pembuatan dokumen ditolak bila template tidak aktif', function () {
    $admin = User::factory()->admin()->create();
    $template = DocumentTemplate::factory()->create(['is_active' => false]);
    $client = Client::factory()->create();

    $this->actingAs($admin)
        ->post(route('documents.store'), [
            'template_id' => $template->id,
            'client_id' => $client->id,
        ])
        ->assertStatus(422);

    expect(GeneratedDocument::count())->toBe(0);
});

test('halaman show dokumen dapat dimuat', function () {
    $admin = User::factory()->admin()->create();
    $document = GeneratedDocument::factory()->create();

    $this->actingAs($admin)
        ->get(route('documents.show', $document))
        ->assertOk();
});

test('update dokumen mengubah judul dan isi', function () {
    $admin = User::factory()->admin()->create();
    $document = GeneratedDocument::factory()->create(['title' => 'Judul Lama']);

    $this->actingAs($admin)
        ->put(route('documents.update', $document), [
            'title' => 'Judul Baru',
            'content' => '<p>Isi dokumen baru</p>',
        ])
        ->assertRedirect(route('documents.show', $document));

    $this->assertDatabaseHas('generated_documents', [
        'id' => $document->id,
        'title' => 'Judul Baru',
        'content' => '<p>Isi dokumen baru</p>',
    ]);
});

test('finalisasi dokumen mengubah status menjadi final', function () {
    $admin = User::factory()->admin()->create();
    $document = GeneratedDocument::factory()->create();

    $this->actingAs($admin)
        ->post(route('documents.finalize', $document))
        ->assertRedirect(route('documents.show', $document));

    $document->refresh();

    expect($document->status)->toBe(DocumentStatus::Final)
        ->and($document->finalized_at)->not->toBeNull();
});

test('dokumen final tidak dapat diedit', function () {
    $admin = User::factory()->admin()->create();
    $document = GeneratedDocument::factory()->final()->create();

    $this->actingAs($admin)
        ->put(route('documents.update', $document), ['title' => 'Dicoba Diedit'])
        ->assertStatus(422);

    $this->assertDatabaseHas('generated_documents', [
        'id' => $document->id,
        'title' => $document->title,
    ]);
});

test('dokumen final dapat dicetak', function () {
    $admin = User::factory()->admin()->create();
    $document = GeneratedDocument::factory()->final()->create();

    $this->actingAs($admin)
        ->get(route('documents.print', $document))
        ->assertOk();
});
