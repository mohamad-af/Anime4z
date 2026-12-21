<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
    <meta name="theme-color" content="#0f0c0a">
    <meta name="robots" content="noindex, nofollow">
    <title>دخول الإدارة — Anime4z</title>
    <link rel="icon" href="{{ asset('favicon.svg') }}" type="image/svg+xml">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=IBM+Plex+Sans+Arabic:wght@400;500;600;700&family=Syne:wght@700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/anime4z.css') }}?v={{ filemtime(public_path('css/anime4z.css')) }}">
</head>
<body class="login-body">
    <div class="atmosphere" aria-hidden="true"></div>
    <form class="login-card" method="post" action="{{ route('admin.login.submit') }}">
        @csrf
        <a class="logo-word" href="{{ route('home') }}">ANIME<span>4</span>Z</a>
        <div>
            <h1>لوحة التحكم</h1>
            <p>أضف الأفلام والمسلسلات، ثم الصق روابط السيرفرات والتحميل بسهولة.</p>
        </div>
        @if ($errors->any())
            <div class="alert" role="alert">
                <span>{{ $errors->first() }}</span>
            </div>
        @endif
        <label class="login-field">البريد الإلكتروني
            <input type="email" name="email" value="{{ old('email') }}" autocomplete="email" placeholder="admin@example.com" required autofocus>
        </label>
        <label class="login-field">كلمة المرور
            <input type="password" name="password" autocomplete="current-password" placeholder="••••••••" required>
        </label>
        <label class="check" style="width: fit-content;">
            <input type="checkbox" name="remember" value="1">
            <span>تذكر هذا الجهاز</span>
        </label>
        <button class="button" type="submit" style="width: 100%;">دخول للوحة التحكم</button>
        <a class="login-back" href="{{ route('home') }}">
            <svg class="icon icon-sm" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m9 18 6-6-6-6"/></svg>
            <span>العودة إلى الموقع</span>
        </a>
    </form>
    @include('partials.monetag-admin-block')
</body>
</html>
