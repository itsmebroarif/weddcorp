<?php

namespace Database\Factories;

use App\Core\Enums\RundownStatus;
use App\Modules\Clients\Models\Client;
use App\Modules\Clients\Models\Rundown;
use App\Modules\Vendors\Models\Vendor;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Rundown>
 */
class RundownFactory extends Factory
{
    protected $model = Rundown::class;

    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $start = fake()->dateTimeBetween('+1 month', '+6 months');

        return [
            'client_id' => Client::factory(),
            'vendor_id' => Vendor::factory(),
            'title' => ucfirst(fake()->words(3, true)),
            'description' => fake()->optional()->sentence(),
            'start_time' => $start,
            'end_time' => (clone $start)->modify('+'.fake()->numberBetween(30, 180).' minutes'),
            'location' => fake()->optional()->streetAddress(),
            'responsible_person' => fake()->optional()->name(),
            'sort_order' => fake()->numberBetween(1, 30),
            'status' => RundownStatus::Pending,
        ];
    }
}
