@extends('layouts.admin')

@section('title', 'الإحصائيات')

@section('content')
    <header class="page-head">
        <div class="page-head-text">
            <p class="kicker">تحليل الموقع</p>
            <h1>الإحصائيات</h1>
            <p class="lede">الزيارات والمشاهدات اليومية، وأكثر الأفلام والمسلسلات مشاهدة.</p>
        </div>
        <nav class="period-tabs" aria-label="فترة الإحصائيات">
            @foreach (['today' => 'اليوم', 'week' => '7 أيام', 'month' => '30 يوماً', 'all' => 'كل الوقت'] as $value => $label)
                <a href="{{ route('admin.analytics', ['period' => $value]) }}" @class(['is-active' => $period === $value])>{{ $label }}</a>
            @endforeach
        </nav>
    </header>

    <div class="stat-grid">
        <article class="stat-card">
            <span class="stat-label">زيارات اليوم</span>
            <strong class="stat-value">{{ number_format($todayVisits) }}</strong>
        </article>
        <article class="stat-card">
            <span class="stat-label">زوار اليوم</span>
            <strong class="stat-value">{{ number_format($todayVisitors) }}</strong>
        </article>
        <article class="stat-card">
            <span class="stat-label">مشاهدات اليوم</span>
            <strong class="stat-value">{{ number_format($todayWatches) }}</strong>
        </article>
        <article class="stat-card">
            <span class="stat-label">زيارات {{ $periodLabel }}</span>
            <strong class="stat-value">{{ number_format($periodVisits) }}</strong>
        </article>
        <article class="stat-card">
            <span class="stat-label">زوار {{ $periodLabel }}</span>
            <strong class="stat-value">{{ number_format($periodVisitors) }}</strong>
        </article>
        <article class="stat-card">
            <span class="stat-label">مشاهدات {{ $periodLabel }}</span>
            <strong class="stat-value">{{ number_format($period === 'all' ? $lifetimeViews : $periodWatches) }}</strong>
        </article>
    </div>

    <div class="stat-grid stat-grid-4">
        <article class="stat-card">
            <span class="stat-label">مسلسلات</span>
            <strong class="stat-value">{{ number_format($seriesCount) }}</strong>
        </article>
        <article class="stat-card">
            <span class="stat-label">أفلام</span>
            <strong class="stat-value">{{ number_format($movieCount) }}</strong>
        </article>
        <article class="stat-card">
            <span class="stat-label">حلقات</span>
            <strong class="stat-value">{{ number_format($episodeCount) }}</strong>
        </article>
        <article class="stat-card">
            <span class="stat-label">روابط</span>
            <strong class="stat-value">{{ number_format($linkCount) }}</strong>
        </article>
        <article class="stat-card">
            <span class="stat-label">منشور</span>
            <strong class="stat-value">{{ number_format($publishedCount) }}</strong>
        </article>
        <article class="stat-card">
            <span class="stat-label">مسودات</span>
            <strong class="stat-value">{{ number_format($draftCount) }}</strong>
        </article>
        <article class="stat-card">
            <span class="stat-label">مميز</span>
            <strong class="stat-value">{{ number_format($featuredCount) }}</strong>
        </article>
        <article class="stat-card">
            <span class="stat-label">تصنيفات</span>
            <strong class="stat-value">{{ number_format($genreCount) }}</strong>
        </article>
    </div>

    <section class="panel">
        <div class="panel-head">
            <h2>الزيارات والمشاهدات خلال 14 يوماً</h2>
            <p class="muted-note">يبدأ تسجيل الزيارات اليومية من لحظة تفعيل الإحصائيات.</p>
        </div>
        <div class="visit-chart" role="img" aria-label="مخطط الزيارات والمشاهدات اليومية">
            @foreach ($dailyRows as $day)
                <div class="visit-day">
                    <div class="visit-bars">
                        <span class="visit-bar is-visits" style="--h: {{ max($day['page_views'] > 0 ? 8 : 0, $day['visit_height']) }}%" title="زيارات: {{ $day['page_views'] }}"></span>
                        <span class="visit-bar is-watches" style="--h: {{ max($day['watches'] > 0 ? 8 : 0, $day['watch_height']) }}%" title="مشاهدات: {{ $day['watches'] }}"></span>
                    </div>
                    <strong>{{ number_format($day['page_views']) }}</strong>
                    <small>{{ $day['label'] }}</small>
                </div>
            @endforeach
        </div>
        <div class="chart-legend">
            <span><i class="is-visits"></i> زيارات الصفحات</span>
            <span><i class="is-watches"></i> مشاهدات الحلقات</span>
        </div>
        <div class="table-wrap">
            <table class="data-table">
                <thead>
                    <tr>
                        <th>اليوم</th>
                        <th>الزيارات</th>
                        <th>الزوار</th>
                        <th>المشاهدات</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach (array_reverse($dailyRows) as $day)
                        <tr>
                            <td class="cell-primary" data-label="اليوم">{{ $day['date'] }}</td>
                            <td data-label="الزيارات">{{ number_format($day['page_views']) }}</td>
                            <td data-label="الزوار">{{ number_format($day['unique_visitors']) }}</td>
                            <td data-label="المشاهدات">{{ number_format($day['watches']) }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </section>

    <div class="analytics-split">
        <section class="panel">
            <div class="panel-head">
                <h2>أكثر المسلسلات مشاهدة</h2>
                <span class="muted-note">{{ $periodLabel }}</span>
            </div>
            @include('admin.partials.analytics-rank', ['items' => $topSeries, 'period' => $period, 'empty' => 'لا توجد مشاهدات مسلسلات في هذه الفترة.'])
        </section>
        <section class="panel">
            <div class="panel-head">
                <h2>أكثر الأفلام مشاهدة</h2>
                <span class="muted-note">{{ $periodLabel }}</span>
            </div>
            @include('admin.partials.analytics-rank', ['items' => $topMovies, 'period' => $period, 'empty' => 'لا توجد مشاهدات أفلام في هذه الفترة.'])
        </section>
    </div>

    <section class="panel">
        <div class="panel-head">
            <h2>أكثر الحلقات مشاهدة</h2>
            <span class="muted-note">{{ $periodLabel }}</span>
        </div>
        <ol class="rank-list">
            @forelse ($topEpisodes as $episode)
                <li>
                    <span class="rank-pos">{{ $loop->iteration }}</span>
                    <div class="rank-copy">
                        <strong>{{ $episode->anime?->title_ar }}</strong>
                        <small>{{ $episode->label() }} · {{ $episode->title }}</small>
                    </div>
                    <span class="rank-views">{{ number_format($period === 'all' ? $episode->views : $episode->period_views) }}</span>
                </li>
            @empty
                <li class="rank-empty">لا توجد مشاهدات حلقات مسجّلة في هذه الفترة.</li>
            @endforelse
        </ol>
    </section>

    <section class="panel">
        <div class="panel-head">
            <h2>التصنيفات حسب المشاهدات</h2>
        </div>
        <div class="table-wrap">
            <table class="data-table">
                <thead>
                    <tr>
                        <th>التصنيف</th>
                        <th>الأعمال</th>
                        <th>المشاهدات</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($topGenres as $genre)
                        <tr>
                            <td class="cell-primary">{{ $genre->name }}</td>
                            <td data-label="الأعمال">{{ number_format($genre->animes_count) }}</td>
                            <td data-label="المشاهدات">{{ number_format((int) $genre->views_sum) }}</td>
                        </tr>
                    @empty
                        <tr><td class="cell-empty" colspan="3">لا توجد تصنيفات بعد.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>
@endsection
