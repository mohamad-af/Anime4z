<a class="card" href="{{ route('anime.show', $anime) }}">
    <div class="poster" style="--hue: {{ $anime->hue() }}">
        @if ($anime->poster_url)
            <img src="{{ $anime->poster_url }}" alt="{{ $anime->title_ar }}" loading="lazy" decoding="async">
        @else
            <span class="poster-fallback">{{ mb_substr($anime->title_ar, 0, 1) }}</span>
        @endif
        <span @class(['badge', 'is-movie' => $anime->type === 'movie'])>{{ $anime->typeLabel() }}</span>
        <span class="rate">
            <svg class="icon-sm" width="12" height="12" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z"/></svg>
            {{ $anime->ratingLabel() }}
        </span>
    </div>
    <div class="card-body">
        <h3>{{ $anime->title_ar }}</h3>
        @if ($anime->title_en)
            <p>{{ $anime->title_en }}</p>
        @endif
        <small>{{ $anime->release_year ?: '—' }} · {{ $anime->statusLabel() }}</small>
    </div>
</a>
