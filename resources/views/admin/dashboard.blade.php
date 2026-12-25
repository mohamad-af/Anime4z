@extends('layouts.admin')

@section('title', 'نظرة عامة')

@section('content')
    <header class="page-head">
        <div class="page-head-text">
            <p class="kicker">Anime4z</p>
            <h1>لوحة التحكم</h1>
        </div>
        <div class="page-head-actions">
            <a class="button ghost" href="{{ route('admin.analytics') }}">
                <svg class="icon icon-sm" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M3 3v18h18"/><path d="m7 14 4-4 4 4 5-6"/></svg>
                <span>تحليل الإحصائيات</span>
            </a>
            <a class="button" href="{{ route('admin.animes.create') }}">
                <svg class="icon icon-sm" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12h14"/><path d="M12 5v14"/></svg>
                <span>إضافة عمل</span>
            </a>
        </div>
    </header>

    <div class="section-mini-head">
        <h2>أداء اليوم والأسبوع</h2>
        <a href="{{ route('admin.analytics') }}">التفاصيل الكاملة ←</a>
    </div>
    <div class="stat-grid stat-grid-4">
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
            <span class="stat-label">زيارات آخر 7 أيام</span>
            <strong class="stat-value">{{ number_format($weekVisits) }}</strong>
        </article>
    </div>

    <div class="section-mini-head">
        <h2>ملخص المكتبة</h2>
        <span class="muted-note tabular">إجمالي المشاهدات: {{ number_format($views) }}</span>
    </div>
    <div class="stat-grid stat-grid-4">
        <article class="stat-card is-subtle">
            <span class="stat-label">مسلسلات</span>
            <strong class="stat-value">{{ number_format($seriesCount) }}</strong>
        </article>
        <article class="stat-card is-subtle">
            <span class="stat-label">أفلام</span>
            <strong class="stat-value">{{ number_format($movieCount) }}</strong>
        </article>
        <article class="stat-card is-subtle">
            <span class="stat-label">حلقات</span>
            <strong class="stat-value">{{ number_format($episodeCount) }}</strong>
        </article>
        <article class="stat-card is-subtle">
            <span class="stat-label">روابط</span>
            <strong class="stat-value">{{ number_format($linkCount) }}</strong>
        </article>
    </div>

    <div class="analytics-split">
        <section class="panel">
            <div class="panel-head">
                <h2>أكثر المسلسلات مشاهدة</h2>
                <a class="button tiny ghost" href="{{ route('admin.analytics', ['period' => 'all']) }}">كل الإحصائيات</a>
            </div>
            @include('admin.partials.analytics-rank', ['items' => $topSeries, 'period' => 'all', 'empty' => 'لا توجد مسلسلات بعد.'])
        </section>
        <section class="panel">
            <div class="panel-head">
                <h2>أكثر الأفلام مشاهدة</h2>
                <a class="button tiny ghost" href="{{ route('admin.analytics', ['period' => 'all']) }}">كل الإحصائيات</a>
            </div>
            @include('admin.partials.analytics-rank', ['items' => $topMovies, 'period' => 'all', 'empty' => 'لا توجد أفلام بعد.'])
        </section>
    </div>

    <details class="panel guide-panel">
        <summary>
            <span>كيف تضيف حلقة وروابط من موقع آخر؟</span>
            <svg class="icon icon-sm chevron" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m6 9 6 6 6-6"/></svg>
        </summary>
        <div class="guide-body">
            <ol class="steps">
                <li>أنشئ العمل من «إضافة عمل» واحفظ العنوان والقصة والملصق.</li>
                <li>من صفحة الحلقات أضف الحلقات واحدة واحدة، أو دفعة واحدة للموسم.</li>
                <li>داخل الحلقة الصق رابط المشاهدة: رابط https أو كود iframe. رابط ميجا يبدأ بـ https://mega.nz وليس blob.</li>
                <li>للتحميل الصق رابط الملف المباشر واختر الغرض «تحميل».</li>
            </ol>
        </div>
    </details>

    <section class="panel">
        <div class="panel-head">
            <h2>آخر الأعمال المضافة</h2>
            <a class="button tiny ghost" href="{{ route('admin.animes.index') }}">عرض كل الأعمال</a>
        </div>
        <div class="table-wrap">
            <table class="data-table">
                <thead>
                    <tr>
                        <th>العمل</th>
                        <th>النوع</th>
                        <th>الحالة</th>
                        <th></th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($latest as $anime)
                        <tr>
                            <td class="cell-primary">
                                <div class="table-title">
                                    <div class="table-thumb" style="--hue: {{ $anime->hue() }}">
                                        @if ($anime->poster_url)
                                            <img src="{{ $anime->poster_url }}" alt="{{ $anime->title_ar }}" loading="lazy">
                                        @else
                                            <span>{{ mb_substr($anime->title_ar, 0, 1) }}</span>
                                        @endif
                                    </div>
                                    <div class="table-title-text">
                                        <strong>{{ $anime->title_ar }}</strong>
                                        @if ($anime->title_en)<small>{{ $anime->title_en }}</small>@endif
                                    </div>
                                </div>
                            </td>
                            <td data-label="النوع"><span class="type-pill">{{ $anime->typeLabel() }}</span></td>
                            <td data-label="الحالة">
                                <span @class(['status-pill', 'is-published' => $anime->is_published, 'is-draft' => ! $anime->is_published])>
                                    {{ $anime->is_published ? 'منشور' : 'مسودة' }}
                                </span>
                            </td>
                            <td class="cell-actions">
                                <div class="table-actions">
                                    <a class="button tiny" href="{{ route('admin.animes.episodes', $anime) }}">الحلقات</a>
                                    <a class="button tiny ghost" href="{{ route('admin.animes.edit', $anime) }}">تعديل</a>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr><td class="cell-empty" colspan="4">لا توجد أعمال بعد.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>
@endsection
