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
<script src="{{ asset('assets/js/app.js') }}" defer></script>
</head>
<body class="is-app">
<a class="skip" href="#content">Skip to content</a>
<div class="shell">
    <nav class="side" aria-label="Main">
        <a class="brand" href="{{ route('dashboard') }}">
            <img class="logo" src="{{ asset('assets/img/logo.png') }}" alt="">
            {{ config('app.name') }}
            <small>Autism Early Screening Support System</small>
        </a>

        <a href="{{ route('dashboard') }}" @if (request()->routeIs('dashboard')) aria-current="page" @endif>Dashboard</a>
        <a href="{{ route('profile.edit') }}" @if (request()->routeIs('profile.*')) aria-current="page" @endif>Profile Management</a>

        {{-- Parent links (shown only to parents after Lesson 8) --}}
        <a href="{{ route('children.index') }}" @if (request()->routeIs('children.*')) aria-current="page" @endif>My Children</a>

        {{-- NGO links (shown only to NGO admins after Lesson 8) --}}
        <a href="{{ route('ngo.children.index') }}" @if (request()->routeIs('ngo.*')) aria-current="page" @endif>Children (NGO)</a>
    </nav>

    <div>
        <main class="wrap" id="content">
            @if (session('success'))
                <div class="notice notice-success" role="status">{{ session('success') }}</div>
            @endif
            @if (session('error'))
                <div class="notice notice-error" role="alert">{{ session('error') }}</div>
            @endif

            @yield('content')
        </main>
        <footer class="foot">&copy; {{ date('Y') }} {{ config('app.name') }}. This system supports early screening and is not a medical diagnosis.</footer>
    </div>
</div>
</body>
</html>