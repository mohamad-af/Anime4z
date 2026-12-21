<?php

namespace App\Http\Controllers;

use App\Models\Anime;
use App\Models\Genre;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CatalogController extends Controller
{
    public function index(Request $request, ?Genre $genre = null): View
    {
        $type = match (true) {
            $request->routeIs('movies') => 'movie',
            $request->routeIs('series') => 'series',
            default => $request->string('type')->toString(),
        };

        $query = Anime::query()->published()->with('genres');

        if (in_array($type, ['movie', 'series'], true)) {
            $query->where('type', $type);
        }

        if ($genre) {
            $query->whereHas('genres', fn ($inner) => $inner->where('genres.id', $genre->id));
        } elseif ($request->filled('genre')) {
            $query->whereHas('genres', fn ($inner) => $inner->where('slug', $request->string('genre')));
        }

        if ($request->filled('status')) {
            $query->where('status', $request->string('status'));
        }

        if ($request->filled('year')) {
            $query->where('release_year', $request->integer('year'));
        }

        if ($request->filled('q')) {
            $term = $this->likeTerm($request->string('q')->trim()->toString());
            $query->where(function ($inner) use ($term) {
                $inner->where('title_ar', 'like', $term)
                    ->orWhere('title_en', 'like', $term);
            });
        }

        match ($request->string('sort')->toString()) {
            'rating' => $query->orderByDesc('rating'),
            'views' => $query->orderByDesc('views'),
            'year' => $query->orderByDesc('release_year'),
            'title' => $query->orderBy('title_ar'),
            default => $query->latest(),
        };

        $heading = match (true) {
            $genre !== null => $genre->name,
            $type === 'movie' => 'الأفلام',
            $type === 'series' => 'المسلسلات',
            default => 'كل الأعمال',
        };

        $animes = $query->paginate(24)->withQueryString();
        $sort = $request->string('sort')->toString();
        $hasFilters = $request->filled('q')
            || $request->filled('genre')
            || $request->filled('status')
            || $request->filled('year')
            || $request->filled('type')
            || ($sort !== '' && $sort !== 'latest');

        $canonical = match (true) {
            $genre !== null => route('genres.show', $genre),
            $request->routeIs('movies') => route('movies'),
            $request->routeIs('series') => route('series'),
            default => route('browse'),
        };

        if (! $hasFilters && $animes->currentPage() > 1) {
            $canonical .= '?page='.$animes->currentPage();
        }

        $description = match (true) {
            $genre !== null => 'شاهد أفلام ومسلسلات الأنمي في تصنيف '.$genre->name.' على Anime4z.',
            $type === 'movie' => 'تصفح أفلام الأنمي على Anime4z وافتح صفحة كل فيلم للمشاهدة.',
            $type === 'series' => 'تصفح مسلسلات الأنمي على Anime4z وافتح صفحة كل مسلسل وحلقاته.',
            default => 'تصفح مكتبة Anime4z الكاملة من أفلام ومسلسلات الأنمي.',
        };

        return view('catalog', [
            'animes' => $animes,
            'genres' => Genre::query()->orderBy('name')->get(),
            'years' => Anime::query()->published()->whereNotNull('release_year')->distinct()->orderByDesc('release_year')->pluck('release_year'),
            'heading' => $heading,
            'activeGenre' => $genre,
            'type' => $type,
            'seoDescription' => $description,
            'seoCanonical' => $canonical,
            'seoRobots' => $hasFilters ? 'noindex, follow' : 'index, follow',
        ]);
    }

    public function search(Request $request): View
    {
        $q = trim($request->string('q')->toString());

        $animes = Anime::query()
            ->published()
            ->with('genres')
            ->when($q !== '', function ($query) use ($q) {
                $term = $this->likeTerm($q);
                $query->where(function ($inner) use ($term) {
                    $inner->where('title_ar', 'like', $term)
                        ->orWhere('title_en', 'like', $term)
                        ->orWhere('synopsis', 'like', $term);
                });
            })
            ->latest()
            ->paginate(24)
            ->withQueryString();

        return view('search', [
            'animes' => $animes,
            'q' => $q,
            'seoCanonical' => $q !== '' ? route('search', ['q' => $q]) : route('search'),
        ]);
    }

    private function likeTerm(string $value): string
    {
        return '%'.addcslashes($value, '%_\\').'%';
    }
}
