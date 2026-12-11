<?php

namespace Database\Factories;

use App\Core\Enums\ClientStatus;
use App\Core\Enums\LeadSource;
use App\Modules\Clients\Models\Client;
use App\Modules\Packages\Models\Package;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<Client>
 */
class ClientFactory extends Factory
{
    protected $model = Client::class;

    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'uuid' => (string) Str::uuid(),
            'groom_name' => fake()->firstNameMale(),
            'bride_name' => fake()->firstNameFemale(),
            'phone' => fake()->numerify('628##########'),
            'email' => fake()->unique()->safeEmail(),
            'wedding_date' => fake()->dateTimeBetween('+3 months', '+18 months')->format('Y-m-d'),
            'venue_name' => fake()->optional()->streetAddress(),
            'guest_count' => fake()->numberBetween(100, 1000),
            'package_id' => Package::factory(),
            'lead_source' => LeadSource::LandingPage,
            'status' => ClientStatus::Inquiry,
            'assigned_to' => null,
            'total_budget' => 0,
            'total_cost' => 0,
            'preferred_meeting_date' => fake()->optional()->dateTimeBetween('+1 day', '+14 days'),
            'google_calendar_event_id' => null,
            'deal_at' => null,
            'completed_at' => null,
            'notes' => fake()->optional()->sentence(),
        ];
    }

    public function status(ClientStatus $status): static
    {
        return $this->state(['status' => $status]);
    }

    public function deal(): static
    {
        return $this->state([
            'status' => ClientStatus::Deal,
            'deal_at' => now(),
        ]);
    }

    public function completed(): static
    {
        return $this->state([
            'status' => ClientStatus::Completed,
            'deal_at' => now()->subMonth(),
            'completed_at' => now(),
        ]);
    }

    public function assignedTo(int $userId): static
    {
        return $this->state(['assigned_to' => $userId]);
    }
}
