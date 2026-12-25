@extends('layouts.admin')

@section('title', 'الإحصائيات')

@section('content')
    <header class="page-head">
        <div class="page-head-text">
            <p class="kicker">تحليل الأداء</p>
            <h1>الإحصائيات</h1>
            <p class="lede">عرض واضح للزيارات، الزوار الفريدين، والمشاهدات خلال <strong class="accent-inline">{{ $periodLabel }}</strong>.</p>
        </div>
        <nav class="period-tabs" aria-label="فترة الإحصائيات">
            @foreach (['today' => 'اليوم', 'week' => '7 أيام', 'month' => '30 يوماً', 'all' => 'كل الوقت'] as $value => $label)
                <a href="{{ route('admin.analytics', ['period' => $value]) }}" @class(['is-active' => $period === $value])>{{ $label }}</a>
            @endforeach
        </nav>
    </header>

    {{-- Live Today Summary Strip --}}
    <section class="live-strip" aria-label="ملخص اليوم المباشر">
        <div class="live-strip-label">
            <span class="live-dot" aria-hidden="true"></span>
            <strong>ملخص اليوم</strong>
        </div>
        <div class="live-strip-metrics">
            <div class="live-metric">
                <span>زيارات اليوم</span>
                <strong class="tabular">{{ number_format($todayVisits) }}</strong>
            </div>
            <div class="live-metric">
                <span>زوار اليوم</span>
                <strong class="tabular">{{ number_format($todayVisitors) }}</strong>
            </div>
            <div class="live-metric">
                <span>مشاهدات اليوم</span>
                <strong class="tabular">{{ number_format($todayWatches) }}</strong>
            </div>
        </div>
    </section>

    {{-- Primary Period KPIs (balanced 3-column grid) --}}
    <section class="analytics-kpis" aria-label="مؤشرات {{ $periodLabel }}">
        <article class="kpi-card is-gold">
            <div class="kpi-head">
                <span class="kpi-label">زيارات {{ $periodLabel }}</span>
                <span class="kpi-icon" aria-hidden="true">
                    <svg class="icon icon-sm" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M2 12s3-7 10-7 10 7 10 7-3 7-10 7-10-7-10-7Z"/><circle cx="12" cy="12" r="3"/></svg>
                </span>
            </div>
            <strong class="kpi-value tabular">{{ number_format($periodVisits) }}</strong>
            <div class="kpi-foot">
                <small>إجمالي مرات فتح الصفحات</small>
                @if ($visitsDelta)
                    <span @class(['delta-badge', 'is-'.$visitsDelta['direction']]) title="{{ $periodCompareLabel }}">{{ $visitsDelta['label'] }}</span>
                @else
                    <span class="delta-badge is-flat">إجمالي مسجّل</span>
                @endif
            </div>
        </article>

        <article class="kpi-card is-neutral">
            <div class="kpi-head">
                <span class="kpi-label">زوار {{ $periodLabel }}</span>
                <span class="kpi-icon" aria-hidden="true">
                    <svg class="icon icon-sm" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M22 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/></svg>
                </span>
            </div>
            <strong class="kpi-value tabular">{{ number_format($periodVisitors) }}</strong>
            <div class="kpi-foot">
                <small>جلسات فريدة يومياً</small>
                @if ($visitorsDelta)
                    <span @class(['delta-badge', 'is-'.$visitorsDelta['direction']]) title="{{ $periodCompareLabel }}">{{ $visitorsDelta['label'] }}</span>
                @else
                    <span class="delta-badge is-flat">إجمالي مسجّل</span>
                @endif
            </div>
        </article>

        <article class="kpi-card is-red">
            <div class="kpi-head">
                <span class="kpi-label">مشاهدات {{ $periodLabel }}</span>
                <span class="kpi-icon" aria-hidden="true">
                    <svg class="icon icon-sm" viewBox="0 0 24 24" fill="currentColor"><path d="M8 5v14l11-7z"/></svg>
                </span>
            </div>
            <strong class="kpi-value tabular">{{ number_format($periodWatches) }}</strong>
            <div class="kpi-foot">
                <small>{{ $period === 'all' ? 'إجمالي مشاهدات الأعمال' : 'مرات فتح صفحات المشاهدة' }}</small>
                @if ($watchesDelta)
                    <span @class(['delta-badge', 'is-'.$watchesDelta['direction']]) title="{{ $periodCompareLabel }}">{{ $watchesDelta['label'] }}</span>
                @else
                    <span class="delta-badge is-flat">كل الوقت</span>
                @endif
            </div>
        </article>
    </section>

    {{-- Derived Insight Micro-Cards --}}
    <div class="insight-grid">
        <article class="insight-card">
            <span class="insight-label">متوسط الصفحات لكل زائر</span>
            <strong class="insight-value tabular">{{ number_format($pagesPerVisitor, 1) }}</strong>
            <small>كلما ارتفع الرقم زاد تصفح الزائر للموقع</small>
        </article>
        <article class="insight-card">
            <span class="insight-label">معدل التحويل للمشاهدة</span>
            <strong class="insight-value tabular">{{ $watchRate }}%</strong>
            <small>نسبة الزيارات التي تتحول لفتح حلقة أو فيلم</small>
        </article>
        <article class="insight-card">
            <span class="insight-label">أعلى يوم (آخر 14 يوماً)</span>
            @if ($peakDay)
                <strong class="insight-value">{{ $peakDay['label'] }}</strong>
                <small class="tabular">{{ number_format($peakDay['page_views']) }} زيارة · {{ number_format($peakDay['watches']) }} مشاهدة</small>
            @else
                <strong class="insight-value">—</strong>
                <small>لم يُسجَّل نشاط بعد</small>
            @endif
        </article>
    </div>

    {{-- Honest Shared-Scale 14-Day Chart --}}
    <section class="panel chart-panel">
        <div class="panel-head">
            <div>
                <h2>حركة الموقع خلال آخر 14 يوماً</h2>
                <p class="muted-note">الأعمدة مرسومة على مقياس واحد موحّد لتكون المقارنة بين الزيارات والمشاهدات دقيقة.</p>
            </div>
            <div class="chart-summary-pills">
                <span class="chart-pill is-visits">زيارات: <strong class="tabular">{{ number_format($chartTotalVisits) }}</strong></span>
                <span class="chart-pill is-watches">مشاهدات: <strong class="tabular">{{ number_format($chartTotalWatches) }}</strong></span>
            </div>
        </div>

        <div class="chart-readout" id="chart-readout" aria-live="polite">
            مرّر أو اضغط على أي يوم في المخطط لعرض التفاصيل الكاملة.
        </div>

        <div class="chart-frame">
            <div class="chart-axis" aria-hidden="true">
                <span>{{ number_format($chartMaxValue) }}</span>
                <span>{{ number_format($chartMidValue) }}</span>
                <span>0</span>
            </div>
            <div class="chart-scroll">
                <div class="visit-chart" role="img" aria-label="مخطط الزيارات والمشاهدات خلال 14 يوماً">
                    @foreach ($dailyRows as $day)
                        <button
                            type="button"
                            @class(['visit-day', 'is-today' => $day['is_today']])
                            data-label="{{ $day['full_label'] }}"
                            data-visits="{{ number_format($day['page_views']) }}"
                            data-visitors="{{ number_format($day['unique_visitors']) }}"
                            data-watches="{{ number_format($day['watches']) }}"
                            data-rate="{{ $day['watch_rate'] }}%"
                            aria-label="{{ $day['full_label'] }}: {{ $day['page_views'] }} زيارة، {{ $day['unique_visitors'] }} زائر، {{ $day['watches'] }} مشاهدة"
                        >
                            <div class="visit-bars">
                                <span class="visit-bar is-visits" style="--h: {{ $day['visit_height'] }}%"></span>
                                <span class="visit-bar is-watches" style="--h: {{ $day['watch_height'] }}%"></span>
                            </div>
                            <strong class="tabular">{{ number_format($day['page_views']) }}</strong>
                            <small>{{ $day['label'] }}</small>
                        </button>
                    @endforeach
                </div>
            </div>
        </div>

        <div class="chart-legend">
            <span><i class="is-visits"></i> زيارات الصفحات</span>
            <span><i class="is-watches"></i> مشاهدات الحلقات</span>
            <span class="legend-hint">الإجمالي الكلّي للزوار (14 يوماً): <strong class="tabular">{{ number_format($chartTotalVisitors) }}</strong></span>
        </div>

        <details class="analytics-table-details">
            <summary>
                <span>عرض الجدول اليومي التفصيلي (14 يوماً)</span>
                <svg class="icon icon-sm chevron" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m6 9 6 6 6-6"/></svg>
            </summary>
            <div class="table-wrap" style="margin-top: 12px;">
                <table class="data-table">
                    <thead>
                        <tr>
                            <th>اليوم</th>
                            <th>الزيارات</th>
                            <th>الزوار</th>
                            <th>المشاهدات</th>
                            <th>معدل المشاهدة</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach (array_reverse($dailyRows) as $day)
                            <tr @class(['is-today-row' => $day['is_today']])>
                                <td class="cell-primary" data-label="اليوم">
                                    <strong>{{ $day['full_label'] }}</strong>
                                    @if ($day['is_today'])
                                        <span class="today-chip">اليوم</span>
                                    @endif
                                </td>
                                <td data-label="الزيارات" class="tabular">{{ number_format($day['page_views']) }}</td>
                                <td data-label="الزوار" class="tabular">{{ number_format($day['unique_visitors']) }}</td>
                                <td data-label="المشاهدات" class="tabular">{{ number_format($day['watches']) }}</td>
                                <td data-label="معدل المشاهدة" class="tabular">{{ $day['watch_rate'] }}%</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </details>
    </section>

    {{-- Top Series & Movies --}}
    <div class="analytics-split">
        <section class="panel">
            <div class="panel-head">
                <h2>أكثر المسلسلات مشاهدة</h2>
                <span class="server-count">{{ $periodLabel }}</span>
            </div>
            @include('admin.partials.analytics-rank', ['items' => $topSeries, 'period' => $period, 'empty' => 'لا توجد مشاهدات مسلسلات في هذه الفترة.'])
        </section>

        <section class="panel">
            <div class="panel-head">
                <h2>أكثر الأفلام مشاهدة</h2>
                <span class="server-count">{{ $periodLabel }}</span>
            </div>
            @include('admin.partials.analytics-rank', ['items' => $topMovies, 'period' => $period, 'empty' => 'لا توجد مشاهدات أفلام في هذه الفترة.'])
        </section>
    </div>

    {{-- Top Episodes (fixed grid + poster thumbnail + share bar) --}}
    @php
        $maxEpisodeViews = max(1, (int) ($topEpisodes->max(fn ($ep) => $period === 'all' ? (int) $ep->views : (int) $ep->period_views) ?? 0));
    @endphp
    <section class="panel">
        <div class="panel-head">
            <h2>أكثر الحلقات مشاهدة</h2>
            <span class="server-count">{{ $periodLabel }}</span>
        </div>
        <ol class="rank-list">
            @forelse ($topEpisodes as $episode)
                @php
                    $epCount = $period === 'all' ? (int) $episode->views : (int) $episode->period_views;
                    $epShare = $epCount > 0 ? max(4, (int) round(($epCount / $maxEpisodeViews) * 100)) : 0;
                    $epAnime = $episode->anime;
                @endphp
                <li>
                    @if ($epAnime)
                        <a class="rank-item-link" href="{{ route('admin.animes.episodes', $epAnime) }}#episode-{{ $episode->id }}">
                    @else
                        <div class="rank-item-link">
                    @endif
                        <span @class(['rank-pos', 'is-top-1' => $loop->iteration === 1, 'is-top-2' => $loop->iteration === 2, 'is-top-3' => $loop->iteration === 3])>
                            {{ $loop->iteration }}
                        </span>
                        <div class="table-thumb" style="--hue: {{ $epAnime?->hue() ?? 20 }}">
                            @if ($epAnime?->poster_url)
                                <img src="{{ $epAnime->poster_url }}" alt="{{ $epAnime->title_ar }}" loading="lazy">
                            @else
                                <span>{{ $epAnime ? mb_substr($epAnime->title_ar, 0, 1) : 'ح' }}</span>
                            @endif
                        </div>
                        <div class="rank-copy">
                            <div class="rank-title-row">
                                <strong>{{ $epAnime?->title_ar ?? 'عمل محذوف' }}</strong>
                                <span class="rank-views">{{ number_format($epCount) }}</span>
                            </div>
                            <small>{{ $episode->label() }} · {{ $episode->title }}</small>
                            <div class="rank-bar-track" aria-hidden="true">
                                <span class="rank-bar-fill is-red" style="--w: {{ $epShare }}%"></span>
                            </div>
                        </div>
                    @if ($epAnime)
                        </a>
                    @else
                        </div>
                    @endif
                </li>
            @empty
                <li class="rank-empty">لا توجد مشاهدات حلقات مسجّلة في هذه الفترة.</li>
            @endforelse
        </ol>
    </section>

    {{-- Genres & Library Health --}}
    <div class="analytics-split">
        <section class="panel">
            <div class="panel-head">
                <h2>التصنيفات حسب المشاهدات</h2>
                <span class="server-count">{{ number_format($genreCount) }} تصنيف</span>
            </div>
            <div class="genre-perf-list">
                @forelse ($topGenres as $genre)
                    @php
                        $gViews = (int) $genre->views_sum;
                        $gShare = $gViews > 0 ? max(3, (int) round(($gViews / $maxGenreViews) * 100)) : 0;
                    @endphp
                    <div class="genre-perf-row">
                        <div class="genre-perf-top">
                            <strong>{{ $genre->name }}</strong>
                            <span class="genre-perf-meta">
                                <small>{{ number_format($genre->animes_count) }} عمل</small>
                                <strong class="tabular gold">{{ number_format($gViews) }}</strong>
                            </span>
                        </div>
                        <div class="rank-bar-track" aria-hidden="true">
                            <span class="rank-bar-fill" style="--w: {{ $gShare }}%"></span>
                        </div>
                    </div>
                @empty
                    <p class="empty">لا توجد تصنيفات بعد.</p>
                @endforelse
            </div>
        </section>

        <section class="panel">
            <div class="panel-head">
                <h2>صحة ومحتوى المكتبة</h2>
                <span class="server-count">{{ number_format($seriesCount + $movieCount) }} عمل</span>
            </div>

            <div class="mix-block">
                <div class="mix-head">
                    <span>حالة النشر</span>
                    <small class="tabular">{{ $publishedPercent }}% منشور</small>
                </div>
                <div class="stacked-bar" aria-hidden="true">
                    <span class="is-green" style="width: {{ $publishedPercent }}%"></span>
                    <span class="is-muted" style="width: {{ $draftPercent }}%"></span>
                </div>
                <div class="mix-legend">
                    <span><i class="is-green"></i> منشور: <strong class="tabular">{{ number_format($publishedCount) }}</strong></span>
                    <span><i class="is-muted"></i> مسودات: <strong class="tabular">{{ number_format($draftCount) }}</strong></span>
                </div>
            </div>

            <div class="mix-block">
                <div class="mix-head">
                    <span>توزيع المشاهدات حسب النوع</span>
                    <small class="tabular">{{ number_format($lifetimeViews) }} إجمالي</small>
                </div>
                <div class="stacked-bar" aria-hidden="true">
                    <span class="is-gold" style="width: {{ $seriesViewsPercent }}%"></span>
                    <span class="is-red" style="width: {{ $movieViewsPercent }}%"></span>
                </div>
                <div class="mix-legend">
                    <span><i class="is-gold"></i> مسلسلات ({{ number_format($seriesCount) }}): <strong class="tabular">{{ $seriesViewsPercent }}%</strong></span>
                    <span><i class="is-red"></i> أفلام ({{ number_format($movieCount) }}): <strong class="tabular">{{ $movieViewsPercent }}%</strong></span>
                </div>
            </div>

            <div class="mini-stat-grid">
                <div class="mini-stat">
                    <span>حلقات</span>
                    <strong class="tabular">{{ number_format($episodeCount) }}</strong>
                </div>
                <div class="mini-stat">
                    <span>روابط</span>
                    <strong class="tabular">{{ number_format($linkCount) }}</strong>
                </div>
                <div class="mini-stat">
                    <span>مميز بالرئيسية</span>
                    <strong class="tabular">{{ number_format($featuredCount) }}</strong>
                </div>
                <div class="mini-stat">
                    <span>أحداث مشاهدة مسجّلة</span>
                    <strong class="tabular">{{ number_format($trackedWatches) }}</strong>
                </div>
            </div>
        </section>
    </div>

    <script>
        (function () {
            const readout = document.getElementById('chart-readout');
            const days = document.querySelectorAll('.visit-day[data-label]');
            const scroller = document.querySelector('.chart-scroll');
            const today = document.querySelector('.visit-day.is-today');

            if (scroller && today && scroller.scrollWidth > scroller.clientWidth) {
                scroller.scrollLeft = today.offsetLeft - scroller.offsetLeft - (scroller.clientWidth / 2) + (today.offsetWidth / 2);
            }

            if (!readout || !days.length) return;

            function show(el) {
                days.forEach((d) => d.classList.remove('is-selected'));
                el.classList.add('is-selected');
                readout.innerHTML =
                    '<strong>' + el.dataset.label + '</strong>' +
                    ' · زيارات: <strong class="gold tabular">' + el.dataset.visits + '</strong>' +
                    ' · زوار: <strong class="tabular">' + el.dataset.visitors + '</strong>' +
                    ' · مشاهدات: <strong class="red-text tabular">' + el.dataset.watches + '</strong>' +
                    ' · معدل المشاهدة: <strong class="tabular">' + el.dataset.rate + '</strong>';
            }

            days.forEach((day) => {
                day.addEventListener('mouseenter', function () { show(day); });
                day.addEventListener('focus', function () { show(day); });
                day.addEventListener('click', function () { show(day); });
            });

            if (today) {
                show(today);
            }
        })();
    </script>
@endsection
