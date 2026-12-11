<?php

namespace Database\Factories;

use App\Core\Enums\DocumentStatus;
use App\Core\Enums\DocumentType;
use App\Modules\Auth\Models\User;
use App\Modules\Clients\Models\Client;
use App\Modules\Documents\Models\DocumentTemplate;
use App\Modules\Documents\Models\GeneratedDocument;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<GeneratedDocument>
 */
class GeneratedDocumentFactory extends Factory
{
    protected $model = GeneratedDocument::class;

    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'document_template_id' => DocumentTemplate::factory(),
            'client_id' => Client::factory(),
            'created_by' => User::factory(),
            'document_number' => fake()->unique()->numberBetween(1, 9999).'/SPK-WO/XII/2026',
            'type' => DocumentType::Spk,
            'title' => ucfirst(fake()->words(4, true)),
            'content' => '<p>Isi dokumen {{nama_pria}} &amp; {{nama_wanita}}</p>',
            'data' => [],
            'status' => DocumentStatus::Draft,
            'finalized_at' => null,
        ];
    }

    public function final(): static
    {
        return $this->state([
            'status' => DocumentStatus::Final,
            'finalized_at' => now(),
        ]);
    }
}
