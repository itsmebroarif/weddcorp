<?php

namespace Database\Factories;

use App\Modules\Vendors\Models\Vendor;
use App\Modules\Vendors\Models\VendorCategory;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Vendor>
 */
class VendorFactory extends Factory
{
    protected $model = Vendor::class;

    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'vendor_category_id' => VendorCategory::factory(),
            'name' => ucfirst(fake()->unique()->words(3, true)).' Vendor',
            'contact_person' => fake()->name(),
            'phone' => fake()->numerify('628##########'),
            'email' => fake()->unique()->companyEmail(),
            'address' => fake()->address(),
            'city' => fake()->city(),
            'bank_name' => fake()->randomElement(['BCA', 'Mandiri', 'BNI', 'BRI']),
            'bank_account' => fake()->numerify('############'),
            'bank_holder' => fake()->name(),
            'website' => fake()->url(),
            'rating' => fake()->numberBetween(3, 5),
            'notes' => fake()->optional()->sentence(),
            'is_active' => true,
        ];
    }

    public function inactive(): static
    {
        return $this->state(['is_active' => false]);
    }
}
