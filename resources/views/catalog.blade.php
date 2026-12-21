@extends('layouts.site')

@section('title', $heading)
@section('description', $seoDescription)
@section('canonical', $seoCanonical)
@section('robots', $seoRobots)

@section('jsonld')
    @php
        $catalogSchema = [
            '@context' => 'https://schema.org',
            '@type' => 'CollectionPage',
            'name' => $heading,
            'url' => $seoCanonical,
            'inLanguage' => 'ar',
            'description' => $seoDescription,
        ];
    @endphp
    <script type="application/ld+json">@json($catalogSchema)</script>
@endsection

@section('content')
    @php
        $resetUrl = request()->routeIs('genres.show') ? route('browse') : url()->current();
        $hasFilters = request()->filled('q') || request()->filled('genre') || request()->filled('status') || request()->filled('year') || request()->filled('type') || request('sort', 'latest') !== 'latest';
    @endphp

    <section class="page-head">
        <div class="page-head-text">
            <p class="kicker">المكتبة</p>
            <h1>{{ $heading }}</h1>
            <p class="lede tabular">{{ $animes->total() }} عمل متاح</p>
        </div>
    </section>

    <form class="filters" method="get" action="{{ $resetUrl }}">
        <input type="search" name="q" value="{{ request('q') }}" placeholder="ابحث داخل هذه القائمة..." aria-label="بحث داخل القائمة">
        <select name="genre" aria-label="التصنيف">
            <option value="">كل التصنيفات</option>
            @foreach ($genres as $genre)
                <option value="{{ $genre->slug }}" @selected($activeGenre?->id === $genre->id || request('genre') === $genre->slug)>{{ $genre->name }}</option>
            @endforeach
        </select>
        <select name="status" aria-label="الحالة">
            <option value="">كل الحالات</option>
            <option value="ongoing" @selected(request('status') === 'ongoing')>مستمر</option>
            <option value="completed" @selected(request('status') === 'completed')>مكتمل</option>
            <option value="upcoming" @selected(request('status') === 'upcoming')>قريباً</option>
        </select>
        <select name="year" aria-label="سنة الإصدار">
            <option value="">كل السنوات</option>
            @foreach ($years as $year)
                <option value="{{ $year }}" @selected((string) request('year') === (string) $year)>{{ $year }}</option>
            @endforeach
        </select>
        <select name="sort" aria-label="الترتيب">
            <option value="latest" @selected(request('sort', 'latest') === 'latest')>الأحدث</option>
            <option value="rating" @selected(request('sort') === 'rating')>الأعلى تقييماً</option>
            <option value="views" @selected(request('sort') === 'views')>الأكثر مشاهدة</option>
            <option value="year" @selected(request('sort') === 'year')>السنة</option>
            <option value="title" @selected(request('sort') === 'title')>الاسم</option>
        </select>
        @if (! request()->routeIs('series') && ! request()->routeIs('movies'))
            <select name="type" aria-label="النوع">
                <option value="">كل الأنواع</option>
                <option value="series" @selected($type === 'series')>مسلسلات</option>
                <option value="movie" @selected($type === 'movie')>أفلام</option>
            </select>
        @endif
        <div class="filter-actions">
            <button class="button" type="submit">تصفية</button>
            @if ($hasFilters)
                <a class="button ghost" href="{{ $resetUrl }}">مسح</a>
            @endif
        </div>
    </form>

    <div class="catalog-grid-wrap">
        <div class="grid">
            @forelse ($animes as $anime)
                @include('partials.card', ['anime' => $anime])
            @empty
                <div class="empty-state">
                    <svg class="icon icon-lg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="11" cy="11" r="8"/><path d="m21 21-4.3-4.3"/></svg>
                    <strong>لا توجد أعمال مطابقة</strong>
                    <p>جرّب تعديل خيارات التصفية أو البحث بعنوان آخر.</p>
                    <a class="button tiny ghost" href="{{ $resetUrl }}">عرض الكل</a>
                </div>
            @endforelse
        </div>
    </div>

    {{ $animes->links('partials.pagination') }}
@endsection
