<?php

namespace Database\Factories;

use App\Modules\Auth\Models\User;
use App\Modules\Packages\Models\Package;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<Package>
 */
class PackageFactory extends Factory
{
    protected $model = Package::class;

    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $name = ucfirst(fake()->unique()->words(3, true)).' Package';

        return [
            'name' => $name,
            'slug' => Str::slug($name),
            'description' => fake()->paragraph(),
            'cost_price' => fake()->numberBetween(10, 80) * 1_000_000,
            'selling_price' => fake()->numberBetween(20, 150) * 1_000_000,
            'thumbnail' => null,
            'is_active' => true,
            'created_by' => User::factory(),
        ];
    }

    public function inactive(): static
    {
        return $this->state(['is_active' => false]);
    }
}
