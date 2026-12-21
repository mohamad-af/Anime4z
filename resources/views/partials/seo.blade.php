@php
    $pageTitle = trim($__env->yieldContent('title'));
    $fullTitle = $pageTitle !== '' ? $pageTitle.' — Anime4z' : 'Anime4z — مشاهدة أفلام ومسلسلات الأنمي';
    $description = trim($__env->yieldContent('description')) ?: \App\Support\Seo::defaultDescription();
    $canonical = trim($__env->yieldContent('canonical')) ?: url()->current();
    $robots = trim($__env->yieldContent('robots')) ?: 'index, follow';
    $ogImage = \App\Support\Seo::absoluteUrl(trim($__env->yieldContent('og_image')) ?: null);
    $ogType = trim($__env->yieldContent('og_type')) ?: 'website';
@endphp
    <title>{{ $fullTitle }}</title>
    <meta name="description" content="{{ $description }}">
    <meta name="robots" content="{{ $robots }}">
    <meta name="googlebot" content="{{ $robots }}">
    <link rel="canonical" href="{{ $canonical }}">
    <link rel="alternate" hreflang="ar" href="{{ $canonical }}">
    <link rel="alternate" hreflang="x-default" href="{{ $canonical }}">
    <link rel="sitemap" type="application/xml" title="Sitemap" href="{{ route('sitemap') }}">
    <meta property="og:site_name" content="Anime4z">
    <meta property="og:locale" content="ar_AR">
    <meta property="og:type" content="{{ $ogType }}">
    <meta property="og:title" content="{{ $fullTitle }}">
    <meta property="og:description" content="{{ $description }}">
    <meta property="og:url" content="{{ $canonical }}">
    <meta property="og:image" content="{{ $ogImage }}">
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="{{ $fullTitle }}">
    <meta name="twitter:description" content="{{ $description }}">
    <meta name="twitter:image" content="{{ $ogImage }}">
    <script type="application/ld+json">@json(\App\Support\Seo::websiteSchema())</script>
    @yield('jsonld')
