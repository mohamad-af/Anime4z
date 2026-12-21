@extends('layouts.site')

@section('title', $anime->title_ar)
@section('description', \App\Support\Seo::description($anime->synopsis))
@section('canonical', route('anime.show', $anime))
@section('og_image', $anime->poster_url ?: $anime->cover_url)
@section('og_type', $anime->type === 'movie' ? 'video.movie' : 'video.tv_show')

@section('jsonld')
    @php
        $animeSchema = [
            '@context' => 'https://schema.org',
            '@type' => $anime->type === 'movie' ? 'Movie' : 'TVSeries',
            'name' => $anime->title_ar,
            'alternateName' => $anime->title_en,
            'description' => $anime->synopsis,
            'url' => route('anime.show', $anime),
            'inLanguage' => 'ar',
            'image' => \App\Support\Seo::absoluteUrl($anime->poster_url ?: $anime->cover_url),
            'genre' => $anime->genres->pluck('name')->values()->all(),
            'datePublished' => $anime->release_year ? (string) $anime->release_year : null,
        ];

        if ($anime->type !== 'movie') {
            $animeSchema['numberOfEpisodes'] = $anime->episodesTotal();
        }

        if ((float) $anime->rating > 0) {
            $animeSchema['aggregateRating'] = [
                '@type' => 'AggregateRating',
                'ratingValue' => (float) $anime->rating,
                'bestRating' => 10,
                'ratingCount' => max(1, (int) $anime->views),
            ];
        }

        $animeSchema = array_filter($animeSchema, fn ($value) => $value !== null && $value !== '');

        $breadcrumbSchema = [
            '@context' => 'https://schema.org',
            '@type' => 'BreadcrumbList',
            'itemListElement' => [
                ['@type' => 'ListItem', 'position' => 1, 'name' => 'الرئيسية', 'item' => route('home')],
                ['@type' => 'ListItem', 'position' => 2, 'name' => $anime->type === 'movie' ? 'الأفلام' : 'المسلسلات', 'item' => $anime->type === 'movie' ? route('movies') : route('series')],
                ['@type' => 'ListItem', 'position' => 3, 'name' => $anime->title_ar, 'item' => route('anime.show', $anime)],
            ],
        ];
    @endphp
    <script type="application/ld+json">@json($animeSchema)</script>
    <script type="application/ld+json">@json($breadcrumbSchema)</script>
@endsection

@section('content')
    <nav class="breadcrumbs section-breadcrumbs" aria-label="مسار الصفحة">
        <a href="{{ route('home') }}">الرئيسية</a>
        <span class="sep" aria-hidden="true">/</span>
        <a href="{{ $anime->type === 'movie' ? route('movies') : route('series') }}">{{ $anime->type === 'movie' ? 'الأفلام' : 'المسلسلات' }}</a>
        <span class="sep" aria-hidden="true">/</span>
        <span class="current">{{ $anime->title_ar }}</span>
    </nav>

    <div class="detail-hero">
        @if ($anime->cover_url || $anime->poster_url)
            <div class="detail-bg" aria-hidden="true">
                <img src="{{ $anime->cover_url ?: $anime->poster_url }}" alt="">
            </div>
        @endif

        <article class="detail">
            <div class="detail-poster poster" style="--hue: {{ $anime->hue() }}">
                @if ($anime->poster_url)
                    <img src="{{ $anime->poster_url }}" alt="{{ $anime->title_ar }}">
                @else
                    <span class="poster-fallback">{{ mb_substr($anime->title_ar, 0, 1) }}</span>
                @endif
            </div>
            <div class="detail-copy">
                <p class="kicker">
                    <span class="kicker-dot" aria-hidden="true"></span>
                    {{ $anime->typeLabel() }} · {{ $anime->statusLabel() }}
                </p>
                <h1>{{ $anime->title_ar }}</h1>
                @if ($anime->title_en)
                    <p class="hero-en">{{ $anime->title_en }}</p>
                @endif
                <div class="meta-row">
                    <span class="gold">
                        <svg class="icon-sm" width="13" height="13" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z"/></svg>
                        {{ $anime->ratingLabel() }}
                    </span>
                    <span>{{ $anime->release_year ?: '—' }}</span>
                    @if ($anime->duration)<span>{{ $anime->duration }}</span>@endif
                    @if ($anime->age_rating)<span>{{ $anime->age_rating }}</span>@endif
                    @if ($anime->studio)<span>{{ $anime->studio }}</span>@endif
                    <span>
                        <svg class="icon icon-sm" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M2 12s3-7 10-7 10 7 10 7-3 7-10 7-10-7-10-7Z"/><circle cx="12" cy="12" r="3"/></svg>
                        {{ number_format($anime->views) }}
                    </span>
                </div>
                @if ($anime->genres->isNotEmpty())
                    <div class="genre-cloud compact">
                        @foreach ($anime->genres as $genre)
                            <a href="{{ route('genres.show', $genre) }}">{{ $genre->name }}</a>
                        @endforeach
                    </div>
                @endif
                <p class="lede">{{ $anime->synopsis }}</p>
                <div class="hero-actions">
                    @if ($playable)
                        <a class="button" href="{{ route('watch', [$anime, $playable]) }}">
                            <svg class="icon icon-sm" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M8 5v14l11-7z"/></svg>
                            <span>{{ $anime->type === 'movie' ? 'شاهد الفيلم' : 'ابدأ من أول حلقة' }}</span>
                        </a>
                    @endif
                    @if ($anime->trailer_url)
                        <a class="button ghost" href="{{ $anime->trailer_url }}" target="_blank" rel="noopener noreferrer">
                            <svg class="icon icon-sm" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect width="20" height="14" x="2" y="5" rx="3"/><path d="m10 9 5 3-5 3z"/></svg>
                            <span>الإعلان</span>
                        </a>
                    @endif
                </div>
            </div>
        </article>

        <dl class="fact-grid">
            <div><dt>الاستوديو</dt><dd>{{ $anime->studio ?: '—' }}</dd></div>
            <div><dt>السنة</dt><dd>{{ $anime->release_year ?: '—' }}</dd></div>
            <div><dt>الموسم</dt><dd>{{ $anime->air_season ?: '—' }}</dd></div>
            <div><dt>المدة</dt><dd>{{ $anime->duration ?: '—' }}</dd></div>
            <div><dt>المصدر</dt><dd>{{ $anime->source ?: '—' }}</dd></div>
            <div><dt>البلد</dt><dd>{{ $anime->country ?: '—' }}</dd></div>
            <div><dt>الحلقات</dt><dd>{{ number_format($anime->episodesTotal()) }}</dd></div>
            <div><dt>التصنيف العمري</dt><dd>{{ $anime->age_rating ?: '—' }}</dd></div>
        </dl>
    </div>

    @foreach ($anime->seasons as $season)
        <section class="section">
            <div class="section-head">
                <h2>{{ $anime->type === 'movie' ? 'العرض والتحميل' : $season->label() }}</h2>
                <span class="server-count">{{ $season->episodes->count() }} {{ $anime->type === 'movie' ? 'عرض' : 'حلقة' }}</span>
            </div>
            <div class="episode-list">
                @forelse ($season->episodes as $episode)
                    <div class="episode-row">
                        <a class="episode-main" href="{{ route('watch', [$anime, $episode]) }}">
                            <span class="episode-index">{{ $anime->type === 'movie' ? 'HD' : str_pad((string) $episode->number, 2, '0', STR_PAD_LEFT) }}</span>
                            <div>
                                <strong>{{ $episode->title }}</strong>
                                <span>{{ $episode->label() }}@if ($episode->duration) · {{ $episode->duration }}@endif</span>
                            </div>
                        </a>
                        <div class="row-actions">
                            <span class="server-count">{{ $episode->streams->count() }} سيرفر</span>
                            <a class="button tiny" href="{{ route('watch', [$anime, $episode]) }}">مشاهدة</a>
                            @if ($episode->downloads->isNotEmpty())
                                <a class="button tiny ghost" href="{{ route('watch', [$anime, $episode]) }}#downloads">تحميل</a>
                            @endif
                        </div>
                    </div>
                @empty
                    <p class="empty">لا توجد حلقات مضافة في هذا الموسم بعد.</p>
                @endforelse
            </div>
        </section>
    @endforeach

    @if ($related->isNotEmpty())
        <section class="section">
            <div class="section-head">
                <h2>أعمال مشابهة</h2>
            </div>
            <div class="grid">
                @foreach ($related as $item)
                    @include('partials.card', ['anime' => $item])
                @endforeach
            </div>
        </section>
    @endif
@endsection
