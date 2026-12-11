<?php

namespace Database\Factories;

use App\Core\Enums\DocumentType;
use App\Modules\Auth\Models\User;
use App\Modules\Documents\Models\DocumentTemplate;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<DocumentTemplate>
 */
class DocumentTemplateFactory extends Factory
{
    protected $model = DocumentTemplate::class;

    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $type = fake()->randomElement(DocumentType::cases());
        $name = ucfirst(fake()->unique()->words(3, true)).' Template';

        return [
            'name' => $name,
            'slug' => Str::slug($name),
            'type' => $type,
            'prefix' => $type->defaultPrefix(),
            'body' => '<p>Yth. {{nama_pria}} &amp; {{nama_wanita}},</p><p>Tanggal nikah: {{tanggal_nikah}}</p><p>Total: {{total_biaya}} ({{terbilang_biaya}})</p>',
            'description' => fake()->optional()->sentence(),
            'is_active' => true,
            'created_by' => User::factory(),
        ];
    }
}
