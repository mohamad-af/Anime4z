<?php

namespace App\Models;

use Database\Factories\EpisodeFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable([
    'anime_id',
    'season_id',
    'number',
    'title',
    'synopsis',
    'thumbnail_url',
    'duration',
    'released_on',
])]
class Episode extends Model
{
    /** @use HasFactory<EpisodeFactory> */
    use HasFactory;

    protected function casts(): array
    {
        return [
            'number' => 'integer',
            'released_on' => 'date',
            'views' => 'integer',
        ];
    }

    public function anime(): BelongsTo
    {
        return $this->belongsTo(Anime::class);
    }

    public function season(): BelongsTo
    {
        return $this->belongsTo(Season::class);
    }

    public function links(): HasMany
    {
        return $this->hasMany(VideoLink::class)->orderBy('sort_order')->orderBy('id');
    }

    public function streams(): HasMany
    {
        return $this->hasMany(VideoLink::class)
            ->where('purpose', 'stream')
            ->orderBy('sort_order')
            ->orderBy('id');
    }

    public function downloads(): HasMany
    {
        return $this->hasMany(VideoLink::class)
            ->where('purpose', 'download')
            ->orderBy('sort_order')
            ->orderBy('id');
    }

    public function watchEvents(): HasMany
    {
        return $this->hasMany(WatchEvent::class);
    }

    public function label(): string
    {
        $season = $this->season?->number;

        if ($this->anime?->type === 'movie') {
            return 'الفيلم';
        }

        return 'م'.($season ?: 1).' · ح'.$this->number;
    }
}
