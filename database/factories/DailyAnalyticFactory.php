<?php

namespace Database\Factories;

use App\Models\DailyAnalytic;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<DailyAnalytic>
 */
class DailyAnalyticFactory extends Factory
{
    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'date' => now()->toDateString(),
            'page_views' => 12,
            'unique_visitors' => 5,
            'watches' => 3,
        ];
    }
}
