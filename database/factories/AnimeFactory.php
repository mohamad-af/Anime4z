<?php

namespace Database\Factories;

use App\Models\Anime;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<Anime>
 */
class AnimeFactory extends Factory
{
    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $titleEn = fake()->unique()->words(3, true);

        return [
            'title_ar' => 'عمل '.fake()->unique()->numerify('###'),
            'title_en' => Str::title($titleEn),
            'slug' => Str::slug($titleEn).'-'.fake()->unique()->numerify('###'),
            'type' => 'series',
            'synopsis' => fake()->sentence(16),
            'poster_url' => null,
            'cover_url' => null,
            'release_year' => 2024,
            'status' => 'ongoing',
            'rating' => 8.1,
            'studio' => 'استوديو تجريبي',
            'duration' => '24 د',
            'age_rating' => '+13',
            'is_featured' => false,
            'is_published' => true,
            'views' => 10,
        ];
    }

    public function movie(): static
    {
        return $this->state(fn (array $attributes) => [
            'type' => 'movie',
        ]);
    }

    public function unpublished(): static
    {
        return $this->state(fn (array $attributes) => [
            'is_published' => false,
        ]);
    }
}
