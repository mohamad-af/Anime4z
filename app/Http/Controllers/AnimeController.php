<?php

namespace App\Http\Controllers;

use App\Models\Anime;
use Illuminate\View\View;

class AnimeController extends Controller
{
    public function show(Anime $anime): View
    {
        abort_unless($anime->is_published, 404);

        $anime->load([
            'genres',
            'seasons.episodes.streams',
            'seasons.episodes.downloads',
        ]);

        foreach ($anime->seasons as $season) {
            foreach ($season->episodes as $episode) {
                $episode->setRelation('anime', $anime);
                $episode->setRelation('season', $season);
            }
        }

        $related = Anime::query()
            ->published()
            ->with('genres')
            ->where('id', '!=', $anime->id)
            ->where('type', $anime->type)
            ->when($anime->genres->isNotEmpty(), function ($query) use ($anime) {
                $query->whereHas('genres', fn ($inner) => $inner->whereIn('genres.id', $anime->genres->pluck('id')));
            })
            ->latest()
            ->take(6)
            ->get();

        return view('anime.show', [
            'anime' => $anime,
            'related' => $related,
            'playable' => $anime->firstEpisode(),
        ]);
    }
}
