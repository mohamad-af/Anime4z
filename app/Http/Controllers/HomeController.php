<?php

namespace App\Http\Controllers;

use App\Models\Anime;
use App\Models\Episode;
use App\Models\Genre;
use Illuminate\View\View;

class HomeController extends Controller
{
    public function index(): View
    {
        $featured = Anime::query()
            ->published()
            ->with('genres')
            ->where('is_featured', true)
            ->latest()
            ->take(5)
            ->get();

        if ($featured->isEmpty()) {
            $featured = Anime::query()->published()->with('genres')->latest()->take(5)->get();
        }

        $latestEpisodes = Episode::query()
            ->whereHas('anime', fn ($query) => $query->published()->where('type', 'series'))
            ->with(['anime', 'season'])
            ->latest('id')
            ->take(10)
            ->get();

        $popular = Anime::query()
            ->published()
            ->with('genres')
            ->orderByDesc('views')
            ->take(12)
            ->get();

        $movies = Anime::query()
            ->published()
            ->with('genres')
            ->where('type', 'movie')
            ->latest()
            ->take(8)
            ->get();

        $genres = Genre::query()
            ->withCount(['animes' => fn ($query) => $query->published()])
            ->orderBy('name')
            ->get();

        return view('home', [
            'hero' => $featured->first(),
            'featuredSide' => $featured->skip(1)->values(),
            'latestEpisodes' => $latestEpisodes,
            'popular' => $popular,
            'movies' => $movies,
            'genres' => $genres,
        ]);
    }
}
