@extends('layouts.site')

@section('title', $q !== '' ? 'بحث: '.$q : 'بحث')
@section('description', $q !== '' ? 'نتائج البحث عن '.$q.' في مكتبة Anime4z.' : 'ابحث في مكتبة Anime4z عن أفلام ومسلسلات الأنمي.')
@section('canonical', $seoCanonical)
@section('robots', 'noindex, follow')

@section('content')
    <section class="page-head" style="margin-bottom: 18px;">
        <div class="page-head-text">
            <p class="kicker">نتائج البحث</p>
            <h1>{{ $q !== '' ? $q : 'ابحث عن عمل' }}</h1>
            <p class="lede tabular">{{ $animes->total() }} نتيجة</p>
        </div>
        <a class="button ghost" href="{{ route('browse') }}">تصفح المكتبة</a>
    </section>

    <div class="catalog-grid-wrap">
        <div class="grid">
            @forelse ($animes as $anime)
                @include('partials.card', ['anime' => $anime])
            @empty
                <div class="empty-state">
                    <svg class="icon icon-lg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="11" cy="11" r="8"/><path d="m21 21-4.3-4.3"/></svg>
                    <strong>لا توجد نتائج</strong>
                    <p>جرّب البحث بعنوان عربي أو إنجليزي مختلف.</p>
                    <a class="button tiny ghost" href="{{ route('browse') }}">عرض كل الأعمال</a>
                </div>
            @endforelse
        </div>
    </div>

    {{ $animes->links('partials.pagination') }}
@endsection
