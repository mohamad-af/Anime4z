<?php

namespace App\Models;

use Database\Factories\AnimeFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Str;

#[Fillable([
    'title_ar',
    'title_en',
    'slug',
    'type',
    'synopsis',
    'poster_url',
    'cover_url',
    'release_year',
    'air_season',
    'status',
    'rating',
    'studio',
    'source',
    'country',
    'duration',
    'total_episodes',
    'age_rating',
    'trailer_url',
    'admin_note',
    'is_featured',
    'is_published',
    'views',
])]
class Anime extends Model
{
    /** @use HasFactory<AnimeFactory> */
    use HasFactory;

    protected function casts(): array
    {
        return [
            'release_year' => 'integer',
            'total_episodes' => 'integer',
            'rating' => 'decimal:1',
            'is_featured' => 'boolean',
            'is_published' => 'boolean',
            'views' => 'integer',
        ];
    }

    public function getRouteKeyName(): string
    {
        return 'slug';
    }

    public function genres(): BelongsToMany
    {
        return $this->belongsToMany(Genre::class);
    }

    public function seasons(): HasMany
    {
        return $this->hasMany(Season::class)->orderBy('number');
    }

    public function episodes(): HasMany
    {
        return $this->hasMany(Episode::class);
    }

    public function watchEvents(): HasMany
    {
        return $this->hasMany(WatchEvent::class);
    }

    public function scopePublished(Builder $query): Builder
    {
        return $query->where('is_published', true);
    }

    public function episodesTotal(): int
    {
        if ($this->total_episodes) {
            return (int) $this->total_episodes;
        }

        if ($this->relationLoaded('seasons')) {
            return (int) $this->seasons->sum(fn (Season $season) => $season->episodes->count());
        }

        return (int) $this->episodes()->count();
    }

    public function typeLabel(): string
    {
        return $this->type === 'movie' ? 'فيلم' : 'مسلسل';
    }

    public function statusLabel(): string
    {
        return match ($this->status) {
            'completed' => 'مكتمل',
            'upcoming' => 'قريباً',
            default => 'مستمر',
        };
    }

    public function ratingLabel(): string
    {
        return (float) $this->rating > 0 ? number_format((float) $this->rating, 1) : '—';
    }

    public function hue(): int
    {
        return ($this->id * 47) % 360;
    }

    public function firstEpisode(): ?Episode
    {
        return $this->episodes()
            ->with('season')
            ->get()
            ->sortBy(fn (Episode $episode) => sprintf('%04d-%04d', $episode->season?->number ?? 0, $episode->number))
            ->first();
    }

    public static function uniqueSlug(string $source, ?int $ignoreId = null): string
    {
        $base = Str::slug($source);
        if ($base === '') {
            $base = 'anime';
        }

        $slug = $base;
        $i = 2;

        while (static::query()
            ->where('slug', $slug)
            ->when($ignoreId, fn ($query) => $query->where('id', '!=', $ignoreId))
            ->exists()) {
            $slug = $base.'-'.$i;
            $i++;
        }

        return $slug;
    }
}
