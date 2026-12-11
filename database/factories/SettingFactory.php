<?php

namespace Database\Factories;

use App\Core\Enums\SettingType;
use App\Modules\Auth\Models\User;
use App\Modules\Settings\Models\Setting;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Setting>
 */
class SettingFactory extends Factory
{
    protected $model = Setting::class;

    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'group' => 'general',
            'key' => 'setting_'.fake()->unique()->numberBetween(1, 999999),
            'value' => fake()->word(),
            'type' => SettingType::String,
            'description' => fake()->optional()->sentence(),
            'updated_by' => User::factory(),
        ];
    }
}
