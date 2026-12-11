<?php

namespace Database\Factories;

use App\Core\Enums\ClientStatus;
use App\Modules\Auth\Models\User;
use App\Modules\Clients\Models\Client;
use App\Modules\Clients\Models\ClientStatusHistory;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<ClientStatusHistory>
 */
class ClientStatusHistoryFactory extends Factory
{
    protected $model = ClientStatusHistory::class;

    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'client_id' => Client::factory(),
            'from_status' => null,
            'to_status' => ClientStatus::Inquiry,
            'changed_by' => User::factory(),
            'notes' => fake()->optional()->sentence(),
        ];
    }
}
