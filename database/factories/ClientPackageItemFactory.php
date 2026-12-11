<?php

namespace Database\Factories;

use App\Core\Enums\ClientPackageItemType;
use App\Modules\Clients\Models\Client;
use App\Modules\Clients\Models\ClientPackageItem;
use App\Modules\Packages\Models\ServiceItem;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<ClientPackageItem>
 */
class ClientPackageItemFactory extends Factory
{
    protected $model = ClientPackageItem::class;

    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $cost = fake()->numberBetween(5, 50) * 100_000;
        $selling = $cost * 2;
        $qty = fake()->numberBetween(1, 5);

        return [
            'client_id' => Client::factory(),
            'service_item_id' => ServiceItem::factory(),
            'package_item_id' => null,
            'name' => ucfirst(fake()->words(3, true)),
            'category' => fake()->randomElement(['Venue', 'Catering', 'Decoration', 'Dokumentasi']),
            'unit' => fake()->randomElement(['pax', 'paket', 'hari']),
            'type' => ClientPackageItemType::Package,
            'qty' => $qty,
            'cost_price' => $cost,
            'selling_price' => $selling,
            'discount' => 0,
            'total_price' => $selling * $qty,
            'total_cost' => $cost * $qty,
            'sort_order' => fake()->numberBetween(1, 50),
        ];
    }

    public function type(ClientPackageItemType $type): static
    {
        return $this->state(['type' => $type]);
    }
}
