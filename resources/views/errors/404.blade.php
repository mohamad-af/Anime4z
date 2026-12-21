<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
    <meta name="theme-color" content="#0f0c0a">
    <meta name="robots" content="noindex, follow">
    <meta name="description" content="الصفحة المطلوبة غير موجودة على Anime4z.">
    <link rel="canonical" href="{{ url()->current() }}">
    <title>الصفحة غير موجودة — Anime4z</title>
    <link rel="icon" href="{{ asset('favicon.svg') }}" type="image/svg+xml">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=IBM+Plex+Sans+Arabic:wght@400;500;600;700&family=Syne:wght@700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/anime4z.css') }}?v={{ filemtime(public_path('css/anime4z.css')) }}">
</head>
<body class="login-body">
    <div class="atmosphere" aria-hidden="true"></div>
    <main class="login-card" style="text-align: center; justify-items: center;">
        <a class="logo-word" href="{{ url('/') }}">ANIME<span>4</span>Z</a>
        <div class="error-code" aria-hidden="true">404</div>
        <h1>هذه الصفحة غير موجودة</h1>
        <p>العمل أو الحلقة التي طلبتها لم تُنشر أو أن الرابط تغيّر.</p>
        <div class="hero-actions" style="justify-content: center; margin-top: 6px;">
            <a class="button" href="{{ url('/') }}">العودة للرئيسية</a>
            <a class="button ghost" href="{{ url('/browse') }}">تصفح المكتبة</a>
        </div>
    </main>
</body>
</html>
