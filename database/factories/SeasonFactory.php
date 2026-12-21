<?php

namespace Database\Factories;

use App\Models\Anime;
use App\Models\Season;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Season>
 */
class SeasonFactory extends Factory
{
    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'anime_id' => Anime::factory(),
            'number' => 1,
            'title' => 'الموسم 1',
        ];
    }
}
