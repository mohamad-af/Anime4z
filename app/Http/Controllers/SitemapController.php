<?php

namespace App\Http\Controllers;

use App\Models\Anime;
use App\Models\Episode;
use App\Models\Genre;
use Illuminate\Http\Response;

class SitemapController extends Controller
{
    public function __invoke(): Response
    {
        $urls = [
            ['loc' => route('home'), 'changefreq' => 'daily', 'priority' => '1.0'],
            ['loc' => route('series'), 'changefreq' => 'daily', 'priority' => '0.9'],
            ['loc' => route('movies'), 'changefreq' => 'daily', 'priority' => '0.9'],
            ['loc' => route('browse'), 'changefreq' => 'daily', 'priority' => '0.8'],
        ];

        Genre::query()
            ->orderBy('name')
            ->get(['id', 'slug', 'updated_at'])
            ->each(function (Genre $genre) use (&$urls): void {
                $urls[] = [
                    'loc' => route('genres.show', $genre),
                    'lastmod' => $genre->updated_at?->toAtomString(),
                    'changefreq' => 'weekly',
                    'priority' => '0.7',
                ];
            });

        Anime::query()
            ->published()
            ->orderBy('id')
            ->get(['id', 'slug', 'updated_at'])
            ->each(function (Anime $anime) use (&$urls): void {
                $urls[] = [
                    'loc' => route('anime.show', $anime),
                    'lastmod' => $anime->updated_at?->toAtomString(),
                    'changefreq' => 'weekly',
                    'priority' => '0.8',
                ];
            });

        Episode::query()
            ->whereHas('anime', fn ($query) => $query->published())
            ->with(['anime:id,slug,is_published'])
            ->orderBy('id')
            ->get(['id', 'anime_id', 'updated_at'])
            ->each(function (Episode $episode) use (&$urls): void {
                if (! $episode->anime) {
                    return;
                }

                $urls[] = [
                    'loc' => route('watch', [$episode->anime, $episode]),
                    'lastmod' => $episode->updated_at?->toAtomString(),
                    'changefreq' => 'weekly',
                    'priority' => '0.6',
                ];
            });

        return response()
            ->view('sitemap', ['urls' => $urls])
            ->header('Content-Type', 'application/xml; charset=UTF-8');
    }
}
