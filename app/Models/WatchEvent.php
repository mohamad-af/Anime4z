<?php

namespace App\Models;

use Database\Factories\WatchEventFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable([
    'anime_id',
    'episode_id',
    'watched_on',
])]
class WatchEvent extends Model
{
    /** @use HasFactory<WatchEventFactory> */
    use HasFactory;

    protected function casts(): array
    {
        return [
            'watched_on' => 'date',
        ];
    }

    public function anime(): BelongsTo
    {
        return $this->belongsTo(Anime::class);
    }

    public function episode(): BelongsTo
    {
        return $this->belongsTo(Episode::class);
    }
}
