@extends('layouts.site')

@section('title', $anime->title_ar.' — '.$episode->label())
@section('description', \App\Support\Seo::description($episode->synopsis ?: $anime->synopsis))
@section('canonical', route('watch', [$anime, $episode]))
@section('og_image', $episode->thumbnail_url ?: $anime->poster_url ?: $anime->cover_url)
@section('og_type', 'video.episode')

@section('jsonld')
    @php
        $watchSchema = [
            '@context' => 'https://schema.org',
            '@type' => $anime->type === 'movie' ? 'Movie' : 'TVEpisode',
            'name' => $episode->title,
            'description' => $episode->synopsis ?: $anime->synopsis,
            'url' => route('watch', [$anime, $episode]),
            'inLanguage' => 'ar',
            'image' => \App\Support\Seo::absoluteUrl($episode->thumbnail_url ?: $anime->poster_url ?: $anime->cover_url),
            'episodeNumber' => $episode->number,
        ];

        if ($anime->type !== 'movie') {
            $watchSchema['partOfSeries'] = [
                '@type' => 'TVSeries',
                'name' => $anime->title_ar,
                'url' => route('anime.show', $anime),
            ];
            $watchSchema['partOfSeason'] = [
                '@type' => 'TVSeason',
                'seasonNumber' => $episode->season?->number ?: 1,
            ];
        }

        $breadcrumbSchema = [
            '@context' => 'https://schema.org',
            '@type' => 'BreadcrumbList',
            'itemListElement' => [
                ['@type' => 'ListItem', 'position' => 1, 'name' => 'الرئيسية', 'item' => route('home')],
                ['@type' => 'ListItem', 'position' => 2, 'name' => $anime->title_ar, 'item' => route('anime.show', $anime)],
                ['@type' => 'ListItem', 'position' => 3, 'name' => $episode->label(), 'item' => route('watch', [$anime, $episode])],
            ],
        ];
    @endphp
    <script type="application/ld+json">@json($watchSchema)</script>
    <script type="application/ld+json">@json($breadcrumbSchema)</script>
@endsection

@section('content')
    <section class="watch-layout">
        <div class="watch-main">
            <nav class="breadcrumbs" aria-label="مسار الصفحة">
                <a href="{{ route('home') }}">الرئيسية</a>
                <span class="sep" aria-hidden="true">/</span>
                <a href="{{ route('anime.show', $anime) }}">{{ $anime->title_ar }}</a>
                <span class="sep" aria-hidden="true">/</span>
                <span class="current">{{ $episode->label() }}</span>
            </nav>

            <h1>{{ $episode->title }}</h1>

            <div class="player-shell">
                @php $current = $streams->first(); @endphp
                @if ($current)
                    <iframe
                        id="player-frame"
                        src="{{ $current->isEmbed() ? $current->url : 'about:blank' }}"
                        title="مشغّل {{ $episode->title }}"
                        allow="autoplay; fullscreen; picture-in-picture"
                        allowfullscreen
                        @if (! $current->isEmbed()) hidden @endif
                    ></iframe>
                    <video
                        id="player-video"
                        controls
                        playsinline
                        webkit-playsinline
                        preload="metadata"
                        @if (! $current->isFile()) hidden @endif
                        @if ($current->isFile()) src="{{ $current->url }}" @endif
                    ></video>
                @else
                    <div class="player-empty">
                        <svg class="icon icon-lg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect width="20" height="14" x="2" y="5" rx="3"/><path d="m10 9 5 3-5 3z"/></svg>
                        <strong>لا يوجد سيرفر مشاهدة متاح لهذه الحلقة بعد</strong>
                        <p>يمكنك إضافة رابط المشاهدة أو التضمين iframe من لوحة التحكم.</p>
                    </div>
                @endif
            </div>

            @if ($streams->isNotEmpty())
                <div class="server-card">
                    <div class="server-card-label">
                        <svg class="icon icon-sm" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect width="20" height="8" x="2" y="2" rx="2" ry="2"/><rect width="20" height="8" x="2" y="14" rx="2" ry="2"/><line x1="6" x2="6.01" y1="6" y2="6"/><line x1="6" x2="6.01" y1="18" y2="18"/></svg>
                        <span>اختر سيرفر المشاهدة</span>
                    </div>
                    <div class="server-bar" role="tablist" aria-label="السيرفرات">
                        @foreach ($streams as $stream)
                            <button
                                type="button"
                                role="tab"
                                aria-selected="{{ $loop->first ? 'true' : 'false' }}"
                                class="server-btn @if ($loop->first) is-active @endif"
                                data-url="{{ $stream->url }}"
                                data-mode="{{ $stream->isEmbed() ? 'embed' : 'file' }}"
                            >
                                <span class="server-dot" aria-hidden="true"></span>
                                <span>{{ $stream->server_name }}</span>
                                @if ($stream->quality)<small>{{ $stream->quality }}</small>@endif
                            </button>
                        @endforeach
                    </div>
                </div>
            @endif

            @if ($previous || $next)
                <div class="watch-nav">
                    @if ($previous)
                        <a href="{{ route('watch', [$anime, $previous]) }}">
                            <svg class="icon icon-sm" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m9 18 6-6-6-6"/></svg>
                            <span>السابقة · {{ $previous->label() }}</span>
                        </a>
                    @else
                        <span></span>
                    @endif
                    @if ($next)
                        <a href="{{ route('watch', [$anime, $next]) }}">
                            <span>التالية · {{ $next->label() }}</span>
                            <svg class="icon icon-sm" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m15 18-6-6 6-6"/></svg>
                        </a>
                    @endif
                </div>
            @endif

            @if ($episode->synopsis)
                <p class="lede">{{ $episode->synopsis }}</p>
            @endif

            <section id="downloads" class="downloads">
                <h2>
                    <svg class="icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/><polyline points="7 10 12 15 17 10"/><line x1="12" x2="12" y1="15" y2="3"/></svg>
                    <span>روابط التحميل</span>
                </h2>
                @forelse ($downloads as $download)
                    <a class="download-row" href="{{ $download->url }}" target="_blank" rel="noopener noreferrer">
                        <span class="download-icon" aria-hidden="true">
                            <svg class="icon icon-sm" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/><polyline points="7 10 12 15 17 10"/><line x1="12" x2="12" y1="15" y2="3"/></svg>
                        </span>
                        <div class="download-info">
                            <strong>{{ $download->server_name }}</strong>
                        </div>
                        <div class="download-meta">
                            <span>{{ $download->quality ?: 'جودة غير محددة' }}</span>
                            <span>{{ $download->size_label ?: 'رابط مباشر' }}</span>
                        </div>
                    </a>
                @empty
                    <p class="empty">لا توجد روابط تحميل لهذه الحلقة حالياً.</p>
                @endforelse
            </section>
        </div>

        <aside class="watch-side" aria-label="قائمة الحلقات">
            <div class="watch-side-head">
                <h2>الحلقات</h2>
                <span class="server-count">{{ $episodes->count() }}</span>
            </div>
            <div class="watch-side-list">
                @foreach ($episodes->groupBy(fn ($item) => $item->season_id) as $group)
                    <p class="watch-season-label">{{ $group->first()->season?->label() ?? 'الحلقات' }}</p>
                    @foreach ($group as $item)
                        <a href="{{ route('watch', [$anime, $item]) }}" @class(['watch-ep-link', 'is-current' => $item->id === $episode->id])>
                            <strong>{{ $item->label() }}</strong>
                            <span>{{ $item->title }}</span>
                        </a>
                    @endforeach
                @endforeach
            </div>
        </aside>
    </section>

    @if ($streams->contains(fn ($stream) => str_contains(strtolower($stream->url), '.m3u8')))
        <script src="https://cdn.jsdelivr.net/npm/hls.js@1.6.15/dist/hls.min.js"></script>
    @endif
    <script src="{{ asset('js/player.js') }}?v={{ filemtime(public_path('js/player.js')) }}"></script>
@endsection
