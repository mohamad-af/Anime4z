<ol class="rank-list">
    @forelse ($items as $anime)
        <li>
            <span class="rank-pos">{{ $loop->iteration }}</span>
            <div class="table-thumb" style="--hue: {{ $anime->hue() }}">
                @if ($anime->poster_url)
                    <img src="{{ $anime->poster_url }}" alt="{{ $anime->title_ar }}" loading="lazy">
                @else
                    <span>{{ mb_substr($anime->title_ar, 0, 1) }}</span>
                @endif
            </div>
            <div class="rank-copy">
                <strong>{{ $anime->title_ar }}</strong>
                @if ($anime->title_en)<small>{{ $anime->title_en }}</small>@endif
            </div>
            <span class="rank-views">{{ number_format($period === 'all' ? $anime->views : $anime->period_views) }}</span>
        </li>
    @empty
        <li class="rank-empty">{{ $empty }}</li>
    @endforelse
</ol>
