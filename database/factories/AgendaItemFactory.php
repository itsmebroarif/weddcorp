<?php

namespace Database\Factories;

use App\Core\Enums\AgendaStatus;
use App\Modules\Clients\Models\AgendaItem;
use App\Modules\Clients\Models\Client;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<AgendaItem>
 */
class AgendaItemFactory extends Factory
{
    protected $model = AgendaItem::class;

    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'client_id' => Client::factory(),
            'title' => ucfirst(fake()->unique()->words(3, true)),
            'description' => fake()->optional()->sentence(),
            'scheduled_at' => fake()->dateTimeBetween('now', '+2 months'),
            'location' => fake()->optional()->city(),
            'assigned_to' => null,
            'status' => AgendaStatus::Registered,
            'sort_order' => fake()->numberBetween(0, 20),
        ];
    }

    public function inProgress(): static
    {
        return $this->state(['status' => AgendaStatus::InProgress]);
    }

    public function completed(): static
    {
        return $this->state(['status' => AgendaStatus::Completed]);
    }
}
