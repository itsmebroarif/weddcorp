<?php

namespace Database\Factories;

use App\Modules\Auth\Models\User;
use App\Modules\Spreadsheets\Models\Spreadsheet;
use App\Modules\Spreadsheets\Models\SpreadsheetRevision;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<SpreadsheetRevision>
 */
class SpreadsheetRevisionFactory extends Factory
{
    protected $model = SpreadsheetRevision::class;

    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'spreadsheet_id' => Spreadsheet::factory(),
            'version' => 1,
            'grid_data' => ['data' => []],
            'changed_by' => User::factory(),
            'change_summary' => fake()->optional()->sentence(),
        ];
    }
}
