<?php

namespace Database\Factories;

use App\Core\Enums\PaymentTermStatus;
use App\Modules\Clients\Models\Client;
use App\Modules\Payments\Models\PaymentTerm;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<PaymentTerm>
 */
class PaymentTermFactory extends Factory
{
    protected $model = PaymentTerm::class;

    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'client_id' => Client::factory(),
            'label' => fake()->randomElement(['Booking Fee', 'DP', 'Termin 2', 'Pelunasan']),
            'sequence' => fake()->numberBetween(1, 4),
            'due_date' => fake()->boolean(70) ? fake()->dateTimeBetween('+1 week', '+6 months')->format('Y-m-d') : null,
            'amount' => fake()->numberBetween(5, 50) * 1_000_000,
            'paid_amount' => 0,
            'status' => PaymentTermStatus::Unpaid,
            'notes' => fake()->optional()->sentence(),
        ];
    }
}
