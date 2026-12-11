<?php

namespace Database\Factories;

use App\Modules\Packages\Models\Package;
use App\Modules\Packages\Models\PackageItem;
use App\Modules\Packages\Models\ServiceItem;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<PackageItem>
 */
class PackageItemFactory extends Factory
{
    protected $model = PackageItem::class;

    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'package_id' => Package::factory(),
            'service_item_id' => ServiceItem::factory(),
            'qty' => 1,
            'custom_price' => null,
            'sort_order' => fake()->numberBetween(1, 50),
        ];
    }
}
