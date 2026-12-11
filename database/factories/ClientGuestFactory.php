<?php

namespace Database\Factories;

use App\Modules\Clients\Models\Client;
use App\Modules\Clients\Models\ClientGuest;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<ClientGuest>
 */
class ClientGuestFactory extends Factory
{
    protected $model = ClientGuest::class;

    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'client_id' => Client::factory(),
            'name' => fake()->name(),
            'category' => fake()->randomElement(['VIP', 'Keluarga Pria', 'Keluarga Wanita', 'Teman', 'Rekanan', 'Umum']),
            'phone' => fake()->optional()->numerify('628##########'),
            'table_number' => fake()->optional()->numerify('#'),
            'group_name' => fake()->optional()->word(),
            'notes' => fake()->optional()->sentence(),
        ];
    }
}
