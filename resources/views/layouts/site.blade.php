<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    @include('partials.monetag')
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
    <meta name="theme-color" content="#0f0c0a">
    <meta name="format-detection" content="telephone=no">
    <meta name="author" content="Anime4z">
    @include('partials.seo')
    <link rel="icon" href="{{ asset('favicon.svg') }}" type="image/svg+xml">
    <link rel="apple-touch-icon" href="{{ asset('favicon.svg') }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=IBM+Plex+Sans+Arabic:wght@400;500;600;700&family=Syne:wght@700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/anime4z.css') }}?v={{ filemtime(public_path('css/anime4z.css')) }}">
</head>
<body>
    <a class="skip-link" href="#content">تخطي إلى المحتوى</a>
    <div class="atmosphere" aria-hidden="true"></div>
    <header class="site-header">
        <div class="header-inner">
            <input type="checkbox" id="nav-toggle" class="nav-toggle-input" tabindex="-1">
            <a class="logo" href="{{ route('home') }}" aria-label="Anime4z الرئيسية">
                <span class="logo-word">ANIME<span>4</span>Z</span>
            </a>
            <label for="nav-toggle" class="nav-toggle" aria-label="فتح القائمة">
                <span class="nav-toggle-bars" aria-hidden="true"></span>
                <span class="sr-only">القائمة</span>
            </label>
            <form class="search" action="{{ route('search') }}" method="get" role="search">
                <svg class="icon icon-sm search-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="11" cy="11" r="8"/><path d="m21 21-4.3-4.3"/></svg>
                <input type="search" name="q" value="{{ request('q') }}" placeholder="ابحث عن أنمي أو فيلم" aria-label="بحث" enterkeyhint="search" required>
                <button type="submit">بحث</button>
            </form>
            <label for="nav-toggle" class="nav-backdrop" aria-hidden="true"></label>
            <div class="header-drawer">
                <nav class="main-nav" aria-label="التنقل الرئيسي">
                    <a href="{{ route('home') }}" @class(['is-active' => request()->routeIs('home')])>الرئيسية</a>
                    <a href="{{ route('series') }}" @class(['is-active' => request()->routeIs('series')])>المسلسلات</a>
                    <a href="{{ route('movies') }}" @class(['is-active' => request()->routeIs('movies')])>الأفلام</a>
                    <a href="{{ route('browse') }}" @class(['is-active' => request()->routeIs('browse') || request()->routeIs('genres.show')])>التصفح</a>
                </nav>
                @if ($navGenres->isNotEmpty())
                    <details class="genre-menu">
                        <summary>
                            <span>التصنيفات</span>
                            <svg class="icon icon-sm chevron" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m6 9 6 6 6-6"/></svg>
                        </summary>
                        <div class="genre-menu-panel">
                            @foreach ($navGenres as $genre)
                                <a href="{{ route('genres.show', $genre) }}">{{ $genre->name }}</a>
                            @endforeach
                        </div>
                    </details>
                @endif
            </div>
        </div>
    </header>

    <main id="content">
        @yield('content')
    </main>

    <footer class="site-footer">
        <div class="site-footer-inner">
            <div class="footer-brand">
                <strong class="logo-word">ANIME<span>4</span>Z</strong>
                <p>مكتبة أفلام ومسلسلات أنمي. روابط المشاهدة والتحميل تُدار مباشرة من لوحة التحكم.</p>
            </div>
            <div class="footer-links">
                <a href="{{ route('series') }}">المسلسلات</a>
                <a href="{{ route('movies') }}">الأفلام</a>
                <a href="{{ route('browse') }}">كل الأعمال</a>
                @if (config('monetag.enabled'))
                    <a href="{{ config('monetag.direct_link') }}" target="_blank" rel="noopener noreferrer sponsored">عروض</a>
                @endif
                <a href="{{ route('admin.login') }}">لوحة التحكم</a>
            </div>
        </div>
    </footer>

    <script>
        (function () {
            const toggle = document.getElementById('nav-toggle');
            const genreMenu = document.querySelector('.genre-menu');

            document.addEventListener('keydown', function (event) {
                if (event.key !== 'Escape') return;
                if (toggle && toggle.checked) toggle.checked = false;
                if (genreMenu && genreMenu.open) genreMenu.open = false;
            });

            document.addEventListener('click', function (event) {
                if (genreMenu && genreMenu.open && !genreMenu.contains(event.target)) {
                    genreMenu.open = false;
                }
            });
        })();
    </script>
</body>
</html>
