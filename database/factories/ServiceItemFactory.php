<?php

namespace Database\Factories;

use App\Core\Enums\ServiceUnit;
use App\Modules\Packages\Models\ServiceItem;
use App\Modules\Vendors\Models\Vendor;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<ServiceItem>
 */
class ServiceItemFactory extends Factory
{
    protected $model = ServiceItem::class;

    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $name = ucfirst(fake()->unique()->words(3, true));

        return [
            'vendor_id' => Vendor::factory(),
            'name' => $name,
            'sku' => 'SKU-'.fake()->unique()->numberBetween(1000, 99999),
            'category' => fake()->randomElement([
                'Venue', 'Catering', 'Decoration', 'Dokumentasi', 'MC',
                'Entertainment', 'Transportasi', 'Attire', 'Souvenir', 'Lainnya',
            ]),
            'unit' => fake()->randomElement([
                ServiceUnit::Pax, ServiceUnit::Paket, ServiceUnit::Hari,
                ServiceUnit::Unit, ServiceUnit::Jam,
            ]),
            'cost_price' => fake()->numberBetween(5, 200) * 100_000,
            'selling_price' => fake()->numberBetween(25, 400) * 100_000,
            'description' => fake()->optional()->sentence(),
            'is_active' => true,
        ];
    }

    public function inactive(): static
    {
        return $this->state(['is_active' => false]);
    }
}
