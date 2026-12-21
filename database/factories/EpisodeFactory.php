<?php

namespace Database\Factories;

use App\Models\Anime;
use App\Models\Episode;
use App\Models\Season;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Episode>
 */
class EpisodeFactory extends Factory
{
    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'anime_id' => Anime::factory(),
            'season_id' => fn (array $attributes) => Season::factory()->create([
                'anime_id' => $attributes['anime_id'],
            ])->id,
            'number' => 1,
            'title' => 'الحلقة 1',
            'synopsis' => 'ملخص تجريبي للحلقة.',
            'duration' => '24 د',
        ];
    }
}
