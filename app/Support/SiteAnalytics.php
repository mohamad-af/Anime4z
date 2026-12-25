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
        $weekStart = now()->subDays(6)->startOfDay();

        return [
            'seriesCount' => Anime::query()->where('type', 'series')->count(),
            'movieCount' => Anime::query()->where('type', 'movie')->count(),
            'episodeCount' => Episode::query()->count(),
            'linkCount' => VideoLink::query()->count(),
            'views' => (int) Anime::query()->sum('views'),
            'todayVisits' => (int) $today->page_views,
            'todayVisitors' => (int) $today->unique_visitors,
            'todayWatches' => (int) $today->watches,
            'weekVisits' => $this->sumDaily('page_views', $weekStart),
            'weekWatches' => $this->sumDaily('watches', $weekStart),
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

        $seriesCount = Anime::query()->where('type', 'series')->count();
        $movieCount = Anime::query()->where('type', 'movie')->count();
        $episodeCount = Episode::query()->count();
        $linkCount = VideoLink::query()->count();
        $publishedCount = Anime::query()->where('is_published', true)->count();
        $draftCount = Anime::query()->where('is_published', false)->count();
        $featuredCount = Anime::query()->where('is_featured', true)->count();
        $genreCount = Genre::query()->count();
        $seriesViews = (int) Anime::query()->where('type', 'series')->sum('views');
        $movieViews = (int) Anime::query()->where('type', 'movie')->sum('views');
        $lifetimeViews = $seriesViews + $movieViews;

        $periodVisits = $this->sumDaily('page_views', $from);
        $periodVisitors = $this->sumDaily('unique_visitors', $from);
        $periodWatches = $this->sumDaily('watches', $from);
        $effectiveWatches = $period === 'all' ? $lifetimeViews : $periodWatches;

        $previousRange = $this->previousPeriodRange($period);
        $previousVisits = $previousRange ? $this->sumDailyBetween('page_views', $previousRange[0], $previousRange[1]) : null;
        $previousVisitors = $previousRange ? $this->sumDailyBetween('unique_visitors', $previousRange[0], $previousRange[1]) : null;
        $previousWatches = $previousRange ? $this->sumDailyBetween('watches', $previousRange[0], $previousRange[1]) : null;

        $chart = $this->dailySeries(14);
        $totalAnimes = max(1, $seriesCount + $movieCount);
        $totalViewsMix = max(1, $lifetimeViews);

        $topGenres = Genre::query()
            ->withCount('animes')
            ->withSum('animes as views_sum', 'views')
            ->orderByDesc('views_sum')
            ->orderBy('name')
            ->get();

        $maxGenreViews = max(1, (int) ($topGenres->max('views_sum') ?? 0));

        return [
            'period' => $period,
            'periodLabel' => $this->periodLabel($period),
            'periodCompareLabel' => $this->periodCompareLabel($period),
            'seriesCount' => $seriesCount,
            'movieCount' => $movieCount,
            'episodeCount' => $episodeCount,
            'linkCount' => $linkCount,
            'publishedCount' => $publishedCount,
            'draftCount' => $draftCount,
            'featuredCount' => $featuredCount,
            'genreCount' => $genreCount,
            'publishedPercent' => (int) round(($publishedCount / $totalAnimes) * 100),
            'draftPercent' => (int) round(($draftCount / $totalAnimes) * 100),
            'seriesPercent' => (int) round(($seriesCount / $totalAnimes) * 100),
            'moviePercent' => (int) round(($movieCount / $totalAnimes) * 100),
            'seriesViews' => $seriesViews,
            'movieViews' => $movieViews,
            'seriesViewsPercent' => $lifetimeViews > 0 ? (int) round(($seriesViews / $totalViewsMix) * 100) : 0,
            'movieViewsPercent' => $lifetimeViews > 0 ? (int) round(($movieViews / $totalViewsMix) * 100) : 0,
            'lifetimeViews' => $lifetimeViews,
            'todayVisits' => (int) $today->page_views,
            'todayVisitors' => (int) $today->unique_visitors,
            'todayWatches' => (int) $today->watches,
            'periodVisits' => $periodVisits,
            'periodVisitors' => $periodVisitors,
            'periodWatches' => $effectiveWatches,
            'rawPeriodWatches' => $periodWatches,
            'visitsDelta' => $previousVisits !== null ? $this->calculateDelta($periodVisits, $previousVisits) : null,
            'visitorsDelta' => $previousVisitors !== null ? $this->calculateDelta($periodVisitors, $previousVisitors) : null,
            'watchesDelta' => $previousWatches !== null ? $this->calculateDelta($periodWatches, $previousWatches) : null,
            'pagesPerVisitor' => $periodVisitors > 0 ? round($periodVisits / $periodVisitors, 1) : 0.0,
            'watchRate' => $periodVisits > 0 ? min(100, (int) round(($periodWatches / $periodVisits) * 100)) : 0,
            'trackedWatches' => WatchEvent::query()->count(),
            'dailyRows' => $chart['rows'],
            'chartMaxValue' => $chart['max'],
            'chartMidValue' => $chart['mid'],
            'chartTotalVisits' => $chart['total_visits'],
            'chartTotalVisitors' => $chart['total_visitors'],
            'chartTotalWatches' => $chart['total_watches'],
            'peakDay' => $chart['peak_day'],
            'topSeries' => $this->topTitles('series', $period, 8),
            'topMovies' => $this->topTitles('movie', $period, 8),
            'topEpisodes' => $this->topEpisodes($period, 8),
            'topGenres' => $topGenres,
            'maxGenreViews' => $maxGenreViews,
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

    private function periodCompareLabel(string $period): ?string
    {
        return match ($period) {
            'today' => 'مقارنة بأمس',
            'week' => 'مقارنة بالأسبوع السابق',
            'month' => 'مقارنة بالشهر السابق',
            default => null,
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

    private function sumDailyBetween(string $column, Carbon $from, Carbon $to): int
    {
        return (int) DailyAnalytic::query()
            ->whereDate('date', '>=', $from->toDateString())
            ->whereDate('date', '<=', $to->toDateString())
            ->sum($column);
    }

    /**
     * @return array{0: Carbon, 1: Carbon}|null
     */
    private function previousPeriodRange(string $period): ?array
    {
        return match ($period) {
            'today' => [now()->subDay()->startOfDay(), now()->subDay()->endOfDay()],
            'week' => [now()->subDays(13)->startOfDay(), now()->subDays(7)->endOfDay()],
            'month' => [now()->subDays(59)->startOfDay(), now()->subDays(30)->endOfDay()],
            default => null,
        };
    }

    /**
     * @return array{percent: int|null, direction: string, label: string}
     */
    private function calculateDelta(int $current, int $previous): array
    {
        if ($previous === 0) {
            if ($current === 0) {
                return ['percent' => 0, 'direction' => 'flat', 'label' => 'لا تغيير'];
            }

            return ['percent' => null, 'direction' => 'up', 'label' => 'نشاط جديد'];
        }

        $percent = (int) round((($current - $previous) / $previous) * 100);

        if ($percent > 0) {
            return ['percent' => $percent, 'direction' => 'up', 'label' => '+'.$percent.'%'];
        }

        if ($percent < 0) {
            return ['percent' => $percent, 'direction' => 'down', 'label' => $percent.'%'];
        }

        return ['percent' => 0, 'direction' => 'flat', 'label' => '0%'];
    }

    /**
     * Build a daily series normalized on one shared scale so visits and watches are visually truthful.
     *
     * @return array{
     *     rows: list<array{date: string, label: string, full_label: string, is_today: bool, page_views: int, unique_visitors: int, watches: int, watch_rate: int, visit_height: int, watch_height: int}>,
     *     max: int,
     *     mid: int,
     *     total_visits: int,
     *     total_visitors: int,
     *     total_watches: int,
     *     peak_day: array{date: string, label: string, full_label: string, page_views: int, watches: int}|null
     * }
     */
    private function dailySeries(int $days): array
    {
        $todayDate = now()->toDateString();
        $from = now()->subDays($days - 1)->startOfDay();
        $rows = DailyAnalytic::query()
            ->whereDate('date', '>=', $from->toDateString())
            ->get()
            ->keyBy(fn (DailyAnalytic $row) => $row->date->toDateString());

        $series = [];
        $maxMetric = 1;
        $totalVisits = 0;
        $totalVisitors = 0;
        $totalWatches = 0;
        $peakDay = null;

        for ($offset = $days - 1; $offset >= 0; $offset--) {
            $day = now()->subDays($offset);
            $dateString = $day->toDateString();
            $row = $rows->get($dateString);
            $visits = (int) ($row?->page_views ?? 0);
            $visitors = (int) ($row?->unique_visitors ?? 0);
            $watches = (int) ($row?->watches ?? 0);

            $maxMetric = max($maxMetric, $visits, $watches);
            $totalVisits += $visits;
            $totalVisitors += $visitors;
            $totalWatches += $watches;

            $arabicDay = $day->locale('ar');
            $entry = [
                'date' => $dateString,
                'label' => $dateString === $todayDate ? 'اليوم' : $arabicDay->translatedFormat('j M'),
                'full_label' => $arabicDay->translatedFormat('l j F'),
                'is_today' => $dateString === $todayDate,
                'page_views' => $visits,
                'unique_visitors' => $visitors,
                'watches' => $watches,
                'watch_rate' => $visits > 0 ? min(100, (int) round(($watches / $visits) * 100)) : 0,
                'visit_height' => 0,
                'watch_height' => 0,
            ];

            if ($visits > 0 || $watches > 0) {
                if ($peakDay === null || $visits > $peakDay['page_views'] || ($visits === $peakDay['page_views'] && $watches > $peakDay['watches'])) {
                    $peakDay = [
                        'date' => $entry['date'],
                        'label' => $entry['label'],
                        'full_label' => $entry['full_label'],
                        'page_views' => $visits,
                        'watches' => $watches,
                    ];
                }
            }

            $series[] = $entry;
        }

        foreach ($series as $index => $day) {
            $series[$index]['visit_height'] = $day['page_views'] > 0
                ? max(4, (int) round(($day['page_views'] / $maxMetric) * 100))
                : 0;
            $series[$index]['watch_height'] = $day['watches'] > 0
                ? max(4, (int) round(($day['watches'] / $maxMetric) * 100))
                : 0;
        }

        $displayMax = ($totalVisits === 0 && $totalWatches === 0) ? 0 : $maxMetric;

        return [
            'rows' => $series,
            'max' => $displayMax,
            'mid' => $displayMax > 0 ? (int) ceil($displayMax / 2) : 0,
            'total_visits' => $totalVisits,
            'total_visitors' => $totalVisitors,
            'total_watches' => $totalWatches,
            'peak_day' => $peakDay,
        ];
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
