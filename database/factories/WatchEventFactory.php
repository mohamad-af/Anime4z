<?php

namespace Database\Factories;

use App\Models\Anime;
use App\Models\Episode;
use App\Models\Season;
use App\Models\WatchEvent;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<WatchEvent>
 */
class WatchEventFactory extends Factory
{
    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'anime_id' => Anime::factory(),
            'episode_id' => function (array $attributes) {
                $season = Season::factory()->create([
                    'anime_id' => $attributes['anime_id'],
                ]);

                return Episode::factory()->create([
                    'anime_id' => $attributes['anime_id'],
                    'season_id' => $season->id,
                ])->id;
            },
            'watched_on' => now()->toDateString(),
        ];
    }
}
