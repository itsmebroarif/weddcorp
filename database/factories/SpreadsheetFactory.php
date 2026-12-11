<?php

namespace Database\Factories;

use App\Core\Enums\SpreadsheetType;
use App\Modules\Auth\Models\User;
use App\Modules\Clients\Models\Client;
use App\Modules\Spreadsheets\Models\Spreadsheet;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Spreadsheet>
 */
class SpreadsheetFactory extends Factory
{
    protected $model = Spreadsheet::class;

    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'client_id' => Client::factory(),
            'type' => SpreadsheetType::Rab,
            'name' => ucfirst(fake()->words(3, true)),
            'grid_data' => [
                'data' => [
                    [['value' => 'Item'], ['value' => 'Qty'], ['value' => 'Harga']],
                ],
            ],
            'version' => 1,
            'created_by' => User::factory(),
        ];
    }
}
