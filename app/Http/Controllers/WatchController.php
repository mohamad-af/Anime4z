<?php

namespace App\Http\Controllers;

use App\Models\Anime;
use App\Models\Episode;
use App\Support\SiteAnalytics;
use Illuminate\View\View;

class WatchController extends Controller
{
    public function show(Anime $anime, Episode $episode, SiteAnalytics $analytics): View
    {
        abort_unless($anime->is_published, 404);
        abort_unless($episode->anime_id === $anime->id, 404);

        $episode->load(['season', 'streams', 'downloads']);

        $ordered = $anime->episodes()
            ->with('season')
            ->get()
            ->sortBy(fn (Episode $item) => sprintf('%04d-%04d', $item->season?->number ?? 0, $item->number))
            ->values();

        $ordered->each(fn (Episode $item) => $item->setRelation('anime', $anime));

        $index = $ordered->search(fn (Episode $item) => $item->id === $episode->id);
        $sessionKey = 'viewed-episode-'.$episode->id;

        if (! session()->has($sessionKey)) {
            $analytics->recordWatch($anime, $episode);
            session([$sessionKey => true]);
        }

        return view('watch', [
            'anime' => $anime->load('genres'),
            'episode' => $episode,
            'episodes' => $ordered,
            'previous' => $index > 0 ? $ordered[$index - 1] : null,
            'next' => $index !== false && $index < $ordered->count() - 1 ? $ordered[$index + 1] : null,
            'streams' => $episode->streams,
            'downloads' => $episode->downloads,
        ]);
    }
}
