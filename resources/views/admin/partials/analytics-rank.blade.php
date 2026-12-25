@php
    $maxItemViews = max(1, (int) ($items->max(fn ($item) => $period === 'all' ? (int) $item->views : (int) $item->period_views) ?? 0));
@endphp

<ol class="rank-list">
    @forelse ($items as $anime)
        @php
            $count = $period === 'all' ? (int) $anime->views : (int) $anime->period_views;
            $share = $count > 0 ? max(4, (int) round(($count / $maxItemViews) * 100)) : 0;
        @endphp
        <li>
            <a class="rank-item-link" href="{{ route('admin.animes.episodes', $anime) }}">
                <span @class(['rank-pos', 'is-top-1' => $loop->iteration === 1, 'is-top-2' => $loop->iteration === 2, 'is-top-3' => $loop->iteration === 3])>
                    {{ $loop->iteration }}
                </span>
                <div class="table-thumb" style="--hue: {{ $anime->hue() }}">
                    @if ($anime->poster_url)
                        <img src="{{ $anime->poster_url }}" alt="{{ $anime->title_ar }}" loading="lazy">
                    @else
                        <span>{{ mb_substr($anime->title_ar, 0, 1) }}</span>
                    @endif
                </div>
                <div class="rank-copy">
                    <div class="rank-title-row">
                        <strong>{{ $anime->title_ar }}</strong>
                        <span class="rank-views">{{ number_format($count) }}</span>
                    </div>
                    @if ($anime->title_en)
                        <small>{{ $anime->title_en }}</small>
                    @endif
                    <div class="rank-bar-track" aria-hidden="true">
                        <span class="rank-bar-fill" style="--w: {{ $share }}%"></span>
                    </div>
                </div>
            </a>
        </li>
    @empty
        <li class="rank-empty">{{ $empty }}</li>
    @endforelse
</ol>
