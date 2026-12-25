<?php

namespace App\Support;

use App\Models\Anime;
use App\Models\DailyAnalytic;
use App\Models\Episode;
use App\Models\Genre;
use App\Models\VideoLink;
use App\Models\WatchEvent;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\UniqueConstraintViolationException;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Str;

class SiteAnalytics
{
    public const PERIODS = ['today', 'week', 'month', 'all'];

    public function recordPageView(Request $request): void
    {
        $today = now()->toDateString();
        $sessionKey = 'analytics.visited_on';
        $isUniqueVisitor = $request->session()->get($sessionKey) !== $today;

        if ($isUniqueVisitor) {
            $request->session()->put($sessionKey, $today);
        }

        $daily = $this->dailyRecord($today);
        $daily->increment('page_views');

        if ($isUniqueVisitor) {
            $daily->increment('unique_visitors');
        }
    }

    public function recordWatch(Anime $anime, Episode $episode): void
    {
        $anime->increment('views');
        $episode->increment('views');

        WatchEvent::query()->create([
            'anime_id' => $anime->id,
            'episode_id' => $episode->id,
            'watched_on' => now()->toDateString(),
        ]);

        $this->dailyRecord(now()->toDateString())->increment('watches');
    }

    public function shouldRecordVisit(Request $request): bool
    {
        if (! $request->isMethod('GET') || $request->prefetch() || $request->ajax()) {
            return false;
        }

        if ($request->is('admin', 'admin/*', 'robots.txt', 'sitemap.xml', 'up')) {
            return false;
        }

        $userAgent = Str::lower((string) $request->userAgent());

        return $userAgent === '' || ! preg_match('/bot|crawl|spider|slurp|facebookexternalhit|preview/i', $userAgent);
    }

    public function normalizePeriod(?string $period): string
    {
        return in_array($period, self::PERIODS, true) ? $period : 'week';
    }

    /**
     * @return array<string, mixed>
     */
    public function dashboard(): array
    {
        $today = $this->dailyRow(now()->toDateString());

        return [
            'seriesCount' => Anime::query()->where('type', 'series')->count(),
            'movieCount' => Anime::query()->where('type', 'movie')->count(),
            'episodeCount' => Episode::query()->count(),
            'linkCount' => VideoLink::query()->count(),
            'views' => (int) Anime::query()->sum('views'),
            'todayVisits' => $today->page_views,
            'todayVisitors' => $today->unique_visitors,
            'todayWatches' => $today->watches,
            'weekVisits' => $this->sumDaily('page_views', now()->subDays(6)->startOfDay()),
            'topSeries' => $this->topTitles('series', 'all', 5),
            'topMovies' => $this->topTitles('movie', 'all', 5),
            'latest' => Anime::query()->latest()->take(6)->get(),
        ];
    }

    /**
     * @return array<string, mixed>
     */
    public function report(string $period): array
    {
        $period = $this->normalizePeriod($period);
        $from = $this->periodStart($period);
        $today = $this->dailyRow(now()->toDateString());

        return [
            'period' => $period,
            'periodLabel' => $this->periodLabel($period),
            'seriesCount' => Anime::query()->where('type', 'series')->count(),
            'movieCount' => Anime::query()->where('type', 'movie')->count(),
            'episodeCount' => Episode::query()->count(),
            'linkCount' => VideoLink::query()->count(),
            'publishedCount' => Anime::query()->where('is_published', true)->count(),
            'draftCount' => Anime::query()->where('is_published', false)->count(),
            'featuredCount' => Anime::query()->where('is_featured', true)->count(),
            'genreCount' => Genre::query()->count(),
            'lifetimeViews' => (int) Anime::query()->sum('views'),
            'todayVisits' => $today->page_views,
            'todayVisitors' => $today->unique_visitors,
            'todayWatches' => $today->watches,
            'periodVisits' => $this->sumDaily('page_views', $from),
            'periodVisitors' => $this->sumDaily('unique_visitors', $from),
            'periodWatches' => $this->sumDaily('watches', $from),
            'trackedWatches' => WatchEvent::query()->count(),
            'dailyRows' => $this->dailySeries(14),
            'topSeries' => $this->topTitles('series', $period, 8),
            'topMovies' => $this->topTitles('movie', $period, 8),
            'topEpisodes' => $this->topEpisodes($period, 8),
            'topGenres' => Genre::query()
                ->withCount('animes')
                ->withSum('animes as views_sum', 'views')
                ->orderByDesc('views_sum')
                ->orderBy('name')
                ->get(),
        ];
    }

    public function periodLabel(string $period): string
    {
        return match ($period) {
            'today' => 'اليوم',
            'week' => 'آخر 7 أيام',
            'month' => 'آخر 30 يوماً',
            default => 'كل الوقت',
        };
    }

    private function dailyRow(string $date): DailyAnalytic
    {
        return DailyAnalytic::query()->whereDate('date', $date)->first()
            ?? new DailyAnalytic([
                'date' => $date,
                'page_views' => 0,
                'unique_visitors' => 0,
                'watches' => 0,
            ]);
    }

    private function dailyRecord(string $date): DailyAnalytic
    {
        $daily = DailyAnalytic::query()->whereDate('date', $date)->first();

        if ($daily) {
            return $daily;
        }

        try {
            return DailyAnalytic::query()->create([
                'date' => $date,
                'page_views' => 0,
                'unique_visitors' => 0,
                'watches' => 0,
            ]);
        } catch (UniqueConstraintViolationException) {
            return DailyAnalytic::query()->whereDate('date', $date)->firstOrFail();
        }
    }

    private function sumDaily(string $column, ?Carbon $from): int
    {
        return (int) DailyAnalytic::query()
            ->when($from, fn ($query) => $query->whereDate('date', '>=', $from->toDateString()))
            ->sum($column);
    }

    /**
     * @return list<array{date: string, label: string, page_views: int, unique_visitors: int, watches: int, visit_height: int, watch_height: int}>
     */
    private function dailySeries(int $days): array
    {
        $from = now()->subDays($days - 1)->startOfDay();
        $rows = DailyAnalytic::query()
            ->whereDate('date', '>=', $from->toDateString())
            ->get()
            ->keyBy(fn (DailyAnalytic $row) => $row->date->toDateString());

        $series = [];
        $maxVisits = 1;
        $maxWatches = 1;

        for ($offset = $days - 1; $offset >= 0; $offset--) {
            $day = now()->subDays($offset);
            $row = $rows->get($day->toDateString());
            $visits = (int) ($row?->page_views ?? 0);
            $watches = (int) ($row?->watches ?? 0);
            $maxVisits = max($maxVisits, $visits);
            $maxWatches = max($maxWatches, $watches);

            $series[] = [
                'date' => $day->toDateString(),
                'label' => $day->locale('ar')->translatedFormat('j M'),
                'page_views' => $visits,
                'unique_visitors' => (int) ($row?->unique_visitors ?? 0),
                'watches' => $watches,
                'visit_height' => 0,
                'watch_height' => 0,
            ];
        }

        foreach ($series as $index => $day) {
            $series[$index]['visit_height'] = (int) round(($day['page_views'] / $maxVisits) * 100);
            $series[$index]['watch_height'] = (int) round(($day['watches'] / $maxWatches) * 100);
        }

        return $series;
    }

    /**
     * @return Collection<int, Anime>
     */
    private function topTitles(string $type, string $period, int $limit): Collection
    {
        $query = Anime::query()->where('type', $type);

        if ($period === 'all') {
            return $query
                ->orderByDesc('views')
                ->orderByDesc('id')
                ->take($limit)
                ->get();
        }

        $from = $this->periodStart($period)?->toDateString();

        return $query
            ->withCount([
                'watchEvents as period_views' => fn ($events) => $events->whereDate('watched_on', '>=', $from),
            ])
            ->orderByDesc('period_views')
            ->orderByDesc('views')
            ->orderByDesc('id')
            ->take($limit)
            ->get()
            ->filter(fn (Anime $anime) => (int) $anime->period_views > 0)
            ->values();
    }

    /**
     * @return Collection<int, Episode>
     */
    private function topEpisodes(string $period, int $limit): Collection
    {
        $query = Episode::query()->with(['anime', 'season']);

        if ($period === 'all') {
            return $query
                ->orderByDesc('views')
                ->orderByDesc('id')
                ->take($limit)
                ->get()
                ->filter(fn (Episode $episode) => (int) $episode->views > 0)
                ->values();
        }

        $from = $this->periodStart($period)?->toDateString();

        return $query
            ->withCount([
                'watchEvents as period_views' => fn ($events) => $events->whereDate('watched_on', '>=', $from),
            ])
            ->orderByDesc('period_views')
            ->orderByDesc('views')
            ->orderByDesc('id')
            ->take($limit)
            ->get()
            ->filter(fn (Episode $episode) => (int) $episode->period_views > 0)
            ->values();
    }

    private function periodStart(string $period): ?Carbon
    {
        return match ($period) {
            'today' => now()->startOfDay(),
            'week' => now()->subDays(6)->startOfDay(),
            'month' => now()->subDays(29)->startOfDay(),
            default => null,
        };
    }
}
