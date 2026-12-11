<?php

namespace Database\Factories;

use App\Modules\Auth\Models\User;
use App\Modules\Clients\Models\Client;
use App\Modules\Payments\Models\Expense;
use App\Modules\Vendors\Models\Vendor;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Expense>
 */
class ExpenseFactory extends Factory
{
    protected $model = Expense::class;

    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'client_id' => Client::factory(),
            'vendor_id' => Vendor::factory(),
            'category' => fake()->randomElement(['Sewa', 'Catering', 'Transportasi', 'Gaji Tim', 'Marketing', 'Lainnya']),
            'description' => fake()->sentence(),
            'amount' => fake()->numberBetween(1, 20) * 1_000_000,
            'incurred_at' => fake()->dateTimeBetween('-2 months', 'now')->format('Y-m-d'),
            'recorded_by' => User::factory(),
        ];
    }
}
