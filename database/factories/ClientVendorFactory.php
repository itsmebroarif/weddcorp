<?php

namespace Database\Factories;

use App\Core\Enums\VendorAssignmentStatus;
use App\Modules\Auth\Models\User;
use App\Modules\Clients\Models\Client;
use App\Modules\Clients\Models\ClientVendor;
use App\Modules\Vendors\Models\Vendor;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<ClientVendor>
 */
class ClientVendorFactory extends Factory
{
    protected $model = ClientVendor::class;

    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $agreed = fake()->numberBetween(2, 30) * 1_000_000;

        return [
            'client_id' => Client::factory(),
            'vendor_id' => Vendor::factory(),
            'service_item_id' => null,
            'title' => ucfirst(fake()->words(4, true)),
            'agreed_price' => $agreed,
            'paid_amount' => 0,
            'status' => VendorAssignmentStatus::Pending,
            'due_date' => fake()->boolean(70) ? fake()->dateTimeBetween('+1 week', '+2 months')->format('Y-m-d') : null,
            'assigned_by' => User::factory(),
            'notes' => fake()->optional()->sentence(),
        ];
    }

    public function status(VendorAssignmentStatus $status): static
    {
        return $this->state(['status' => $status]);
    }
}
