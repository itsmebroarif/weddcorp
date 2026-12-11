<?php

namespace Database\Factories;

use App\Core\Enums\PaymentMethod;
use App\Core\Enums\PaymentStatus;
use App\Modules\Auth\Models\User;
use App\Modules\Clients\Models\Client;
use App\Modules\Payments\Models\Payment;
use App\Modules\Payments\Models\PaymentTerm;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Payment>
 */
class PaymentFactory extends Factory
{
    protected $model = Payment::class;

    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'client_id' => Client::factory(),
            'payment_term_id' => PaymentTerm::factory(),
            'invoice_number' => 'INV/'.fake()->unique()->numberBetween(1, 999999),
            'amount' => fake()->numberBetween(1, 50) * 1_000_000,
            'method' => PaymentMethod::Transfer,
            'bank_account' => fake()->randomElement(['BCA - 1234567890', 'Mandiri - 0987654321']),
            'paid_at' => fake()->dateTimeBetween('-3 months', 'now'),
            'received_by' => User::factory(),
            'status' => PaymentStatus::Paid,
            'notes' => fake()->optional()->sentence(),
        ];
    }

    public function status(PaymentStatus $status): static
    {
        return $this->state(['status' => $status]);
    }
}
