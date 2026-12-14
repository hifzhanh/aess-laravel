<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>@yield('title', 'AESS') | {{ config('app.name') }}</title>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Nunito:wght@400;600;700;800&display=swap" rel="stylesheet">
<link rel="stylesheet" href="{{ asset('assets/css/style.css') }}">
<link rel="stylesheet" href="{{ asset('assets/css/theme.css') }}">
<link rel="stylesheet" href="{{ asset('assets/css/laravel.css') }}">
<script src="{{ asset('assets/js/app.js') }}" defer></script>
</head>
<body class="is-auth">
<a class="skip" href="#content">Skip to content</a>
<div class="auth">
    <aside class="auth-side" aria-hidden="true">
        <div class="brand brand-light"><img class="logo" src="{{ asset('assets/img/logo.png') }}" alt="">{{ config('app.name') }}</div>
        <div class="auth-copy">
            <h2>Early screening support for families.</h2>
            <p>Keep your child's profile, screening and daily routine together in one calm place.</p>
        </div>
        <svg class="blocks" viewBox="0 0 320 150" role="presentation">
            <rect x="0"   y="70" width="64" height="80" rx="10" fill="#f0b44c"/>
            <rect x="76"  y="30" width="64" height="120" rx="10" fill="#7fc4c9"/>
            <rect x="152" y="90" width="64" height="60" rx="10" fill="#ffffff" fill-opacity=".9"/>
            <rect x="228" y="0"  width="64" height="150" rx="10" fill="#2d8f98"/>
            <circle cx="106" cy="12" r="12" fill="#f0b44c"/>
        </svg>
        @if (request()->routeIs('login', 'register'))
            <img class="side-puzzle" src="{{ asset('assets/img/puzzle.png') }}" alt="">
        @endif
    </aside>
    <main class="auth-main" id="content">
        <div class="auth-box">
            @include('layouts.flashes')
            @yield('content')
        </div>
    </main>
</div>
</body>
</html>
