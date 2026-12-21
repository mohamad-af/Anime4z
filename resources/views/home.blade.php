@extends('layouts.site')

@section('description', 'Anime4z مكتبة عربية لأفلام ومسلسلات الأنمي. تصفح الأعمال، شاهد الحلقات، وافتح صفحات الأفلام والمسلسلات.')
@section('canonical', route('home'))
@section('og_image', $hero?->cover_url ?: $hero?->poster_url)

@section('jsonld')
    @php
        $homeSchema = [
            '@context' => 'https://schema.org',
            '@type' => 'CollectionPage',
            'name' => 'Anime4z',
            'url' => route('home'),
            'inLanguage' => 'ar',
            'description' => 'مكتبة أفلام ومسلسلات الأنمي',
        ];
    @endphp
    <script type="application/ld+json">@json($homeSchema)</script>
@endsection

@section('content')
    @unless ($hero)
        <section class="page-head">
            <div class="page-head-text">
                <p class="kicker">Anime4z</p>
                <h1>أفلام ومسلسلات الأنمي</h1>
                <p class="lede">تصفح المكتبة وابدأ المشاهدة من صفحات الأعمال.</p>
            </div>
        </section>
    @endunless

    @if ($hero)
        <section class="hero">
            <div class="hero-card">
                @if ($hero->cover_url || $hero->poster_url)
                    <div class="hero-bg" aria-hidden="true">
                        <img src="{{ $hero->cover_url ?: $hero->poster_url }}" alt="">
                    </div>
                @endif

                <div class="hero-copy">
                    <p class="kicker">
                        <span class="kicker-dot" aria-hidden="true"></span>
                        اختيار الليلة
                    </p>
                    <h1>{{ $hero->title_ar }}</h1>
                    @if ($hero->title_en)
                        <p class="hero-en">{{ $hero->title_en }}</p>
                    @endif
                    <p class="lede">{{ $hero->synopsis }}</p>
                    <div class="meta-row">
                        <span class="gold">
                            <svg class="icon-sm" width="13" height="13" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z"/></svg>
                            {{ $hero->ratingLabel() }}
                        </span>
                        <span>{{ $hero->typeLabel() }}</span>
                        @if ($hero->release_year)
                            <span>{{ $hero->release_year }}</span>
                        @endif
                        <span>{{ $hero->statusLabel() }}</span>
                    </div>
                    <div class="hero-actions">
                        @if ($episode = $hero->firstEpisode())
                            <a class="button" href="{{ route('watch', [$hero, $episode]) }}">
                                <svg class="icon icon-sm" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M8 5v14l11-7z"/></svg>
                                <span>ابدأ المشاهدة</span>
                            </a>
                        @endif
                        <a class="button ghost" href="{{ route('anime.show', $hero) }}">صفحة العمل</a>
                    </div>
                </div>

                <div class="hero-stage">
                    <a class="hero-poster" href="{{ route('anime.show', $hero) }}" style="--hue: {{ $hero->hue() }}">
                        @if ($hero->cover_url || $hero->poster_url)
                            <img src="{{ $hero->cover_url ?: $hero->poster_url }}" alt="{{ $hero->title_ar }}">
                        @else
                            <span class="poster-fallback">{{ mb_substr($hero->title_ar, 0, 1) }}</span>
                        @endif
                    </a>

                    @if ($featuredSide->isNotEmpty())
                        <div class="hero-side">
                            @foreach ($featuredSide as $anime)
                                <a class="hero-side-item" href="{{ route('anime.show', $anime) }}">
                                    <div class="hero-side-thumb" style="--hue: {{ $anime->hue() }}">
                                        @if ($anime->poster_url)
                                            <img src="{{ $anime->poster_url }}" alt="{{ $anime->title_ar }}" loading="lazy">
                                        @else
                                            <span>{{ mb_substr($anime->title_ar, 0, 1) }}</span>
                                        @endif
                                    </div>
                                    <div class="hero-side-info">
                                        <strong>{{ $anime->title_ar }}</strong>
                                        <span>
                                            {{ $anime->typeLabel() }} ·
                                            <svg width="11" height="11" viewBox="0 0 24 24" fill="#ebb760" aria-hidden="true"><path d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z"/></svg>
                                            {{ $anime->ratingLabel() }}
                                        </span>
                                    </div>
                                </a>
                            @endforeach
                        </div>
                    @endif
                </div>
            </div>
        </section>
    @endif

    <section class="section">
        <div class="section-head">
            <h2>أحدث الحلقات</h2>
            <a href="{{ route('series') }}">
                <span>كل المسلسلات</span>
                <svg class="icon icon-sm" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m15 18-6-6 6-6"/></svg>
            </a>
        </div>
        <div class="episode-rail">
            @forelse ($latestEpisodes as $episode)
                <a class="ep-tile" href="{{ route('watch', [$episode->anime, $episode]) }}">
                    <div class="ep-tile-thumb" style="--hue: {{ $episode->anime->hue() }}">
                        @if ($episode->anime->poster_url)
                            <img src="{{ $episode->anime->poster_url }}" alt="{{ $episode->anime->title_ar }}" loading="lazy">
                        @else
                            <span>{{ mb_substr($episode->anime->title_ar, 0, 1) }}</span>
                        @endif
                    </div>
                    <div class="ep-tile-body">
                        <span class="ep-tile-title">{{ $episode->anime->title_ar }}</span>
                        <span class="ep-badge">{{ $episode->label() }}</span>
                        <small class="ep-tile-sub">{{ $episode->title }}</small>
                    </div>
                </a>
            @empty
                <p class="empty">لا توجد حلقات مضافة بعد.</p>
            @endforelse
        </div>
    </section>

    <section class="section">
        <div class="section-head">
            <h2>الأكثر مشاهدة</h2>
            <a href="{{ route('browse', ['sort' => 'views']) }}">
                <span>عرض الكل</span>
                <svg class="icon icon-sm" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m15 18-6-6 6-6"/></svg>
            </a>
        </div>
        <div class="grid">
            @forelse ($popular as $anime)
                @include('partials.card', ['anime' => $anime])
            @empty
                <p class="empty">لا توجد أعمال بعد.</p>
            @endforelse
        </div>
    </section>

    @if ($movies->isNotEmpty())
        <section class="section">
            <div class="section-head">
                <h2>أفلام مختارة</h2>
                <a href="{{ route('movies') }}">
                    <span>كل الأفلام</span>
                    <svg class="icon icon-sm" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m15 18-6-6 6-6"/></svg>
                </a>
            </div>
            <div class="grid">
                @foreach ($movies as $anime)
                    @include('partials.card', ['anime' => $anime])
                @endforeach
            </div>
        </section>
    @endif

    @if ($genres->isNotEmpty())
        <section class="section">
            <div class="section-head">
                <h2>التصنيفات</h2>
                <a href="{{ route('browse') }}">
                    <span>تصفح المكتبة</span>
                    <svg class="icon icon-sm" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m15 18-6-6 6-6"/></svg>
                </a>
            </div>
            <div class="genre-cloud">
                @foreach ($genres as $genre)
                    <a href="{{ route('genres.show', $genre) }}">
                        <span>{{ $genre->name }}</span>
                        <small>{{ $genre->animes_count }}</small>
                    </a>
                @endforeach
            </div>
        </section>
    @endif
@endsection
