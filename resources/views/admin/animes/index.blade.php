@extends('layouts.admin')

@section('title', 'الأعمال')

@section('content')
    <header class="page-head">
        <div class="page-head-text">
            <p class="kicker">إدارة المكتبة</p>
            <h1>الأعمال</h1>
        </div>
        <a class="button" href="{{ route('admin.animes.create') }}">
            <svg class="icon icon-sm" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12h14"/><path d="M12 5v14"/></svg>
            <span>إضافة عمل</span>
        </a>
    </header>

    <form class="filters" method="get">
        <input type="search" name="q" value="{{ request('q') }}" placeholder="بحث بالعنوان العربي أو الإنجليزي" aria-label="بحث بالعنوان">
        <select name="type" aria-label="النوع">
            <option value="">كل الأنواع</option>
            <option value="series" @selected(request('type') === 'series')>مسلسلات</option>
            <option value="movie" @selected(request('type') === 'movie')>أفلام</option>
        </select>
        <div class="filter-actions">
            <button class="button" type="submit">بحث</button>
            @if (request()->filled('q') || request()->filled('type'))
                <a class="button ghost" href="{{ route('admin.animes.index') }}">مسح</a>
            @endif
        </div>
    </form>

    <div class="panel">
        <div class="table-wrap">
            <table class="data-table">
                <thead>
                    <tr>
                        <th>العمل</th>
                        <th>النوع</th>
                        <th>الحلقات</th>
                        <th>النشر</th>
                        <th></th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($animes as $anime)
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
                            <td data-label="الحلقات"><span class="tabular">{{ $anime->episodes_count }}</span></td>
                            <td data-label="النشر">
                                <span @class(['status-pill', 'is-published' => $anime->is_published, 'is-draft' => ! $anime->is_published])>
                                    {{ $anime->is_published ? 'منشور' : 'مسودة' }}
                                </span>
                            </td>
                            <td class="cell-actions">
                                <div class="table-actions">
                                    <a class="button tiny" href="{{ route('admin.animes.episodes', $anime) }}">الحلقات</a>
                                    <a class="button tiny ghost" href="{{ route('admin.animes.edit', $anime) }}">تعديل</a>
                                    @if ($anime->is_published)
                                        <a class="button tiny ghost" href="{{ route('anime.show', $anime) }}" target="_blank" rel="noopener">عرض</a>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr><td class="cell-empty" colspan="5">لا توجد أعمال مطابقة.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    {{ $animes->links('partials.pagination') }}
@endsection
