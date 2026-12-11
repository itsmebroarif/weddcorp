<?php

namespace Database\Factories;

use App\Core\Enums\NotificationChannel;
use App\Core\Enums\NotificationStatus;
use App\Modules\Clients\Models\Client;
use App\Modules\Notifications\Models\NotificationLog;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<NotificationLog>
 */
class NotificationLogFactory extends Factory
{
    protected $model = NotificationLog::class;

    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'client_id' => Client::factory(),
            'channel' => NotificationChannel::CrmInternal,
            'event' => 'lead.created',
            'recipient' => 'admin',
            'subject' => 'Prospek baru',
            'body' => fake()->sentence(),
            'status' => NotificationStatus::Sent,
            'payload' => [],
            'error_message' => null,
            'external_id' => null,
            'retry_count' => 0,
            'sent_at' => now(),
            'read_at' => null,
        ];
    }

    public function unread(): static
    {
        return $this->state(['read_at' => null, 'status' => NotificationStatus::Sent]);
    }

    public function read(): static
    {
        return $this->state(['read_at' => now(), 'status' => NotificationStatus::Read]);
    }
}
