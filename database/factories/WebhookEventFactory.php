<?php

namespace Database\Factories;

use App\Core\Enums\WebhookEventStatus;
use App\Modules\Clients\Models\Client;
use App\Modules\Leads\Models\WebhookEvent;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<WebhookEvent>
 */
class WebhookEventFactory extends Factory
{
    protected $model = WebhookEvent::class;

    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $phone = fake()->numerify('628##########');
        $weddingDate = fake()->dateTimeBetween('+3 months', '+18 months')->format('Y-m-d');

        return [
            'event_type' => 'lead.incoming',
            'dedupe_key' => WebhookEvent::dedupeKey($phone, $weddingDate).'-'.fake()->unique()->numberBetween(1, 999999),
            'payload' => [
                'groom_name' => fake()->firstNameMale(),
                'bride_name' => fake()->firstNameFemale(),
                'phone' => $phone,
                'wedding_date' => $weddingDate,
            ],
            'status' => WebhookEventStatus::Processed,
            'client_id' => Client::factory(),
            'ip_address' => fake()->ipv4(),
            'error_message' => null,
        ];
    }
}
