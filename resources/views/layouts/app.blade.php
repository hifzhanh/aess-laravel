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
<script src="{{ asset('assets/js/popup.js') }}" defer></script>
<script src="{{ asset('assets/js/app.js') }}" defer></script>
@stack('head')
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

        @auth
            @php $u = auth()->user(); @endphp
            <a href="{{ route('dashboard') }}" @if (request()->routeIs('dashboard')) aria-current="page" @endif>@include('layouts.icon', ['name' => 'dashboard'])Dashboard</a>
            <a href="{{ route('profile.edit') }}" @if (request()->routeIs('profile.*', 'children.*')) aria-current="page" @endif>@include('layouts.icon', ['name' => 'profile'])Profile Management</a>
            @if ($u->isNgo())
                <a href="{{ route('ngo.children.index') }}" @if (request()->routeIs('ngo.*')) aria-current="page" @endif>@include('layouts.icon', ['name' => 'children'])Children</a>
            @endif
            @if ($u->isParent())
                <a href="{{ route('bppoku.create') }}" @if (request()->routeIs('bppoku.*')) aria-current="page" @endif>@include('layouts.icon', ['name' => 'bppoku'])BPPOKU</a>
                <a href="{{ route('screening.index') }}" @if (request()->routeIs('screening.*')) aria-current="page" @endif>@include('layouts.icon', ['name' => 'screening'])Autism Screening</a>
            @endif
            <a href="{{ route('report.index') }}" @if (request()->routeIs('report.*')) aria-current="page" @endif>@include('layouts.icon', ['name' => 'report'])Reporting &amp; Analysis</a>
            @if ($u->isParent())
                <a href="{{ route('notifications.index') }}" @if (request()->routeIs('notifications.*')) aria-current="page" @endif>@include('layouts.icon', ['name' => 'notifications'])Notifications ({{ App\Services\ParentNotices::unread($u) }})</a>
                <a href="{{ route('behaviour.index') }}" @if (request()->routeIs('behaviour.*')) aria-current="page" @endif>@include('layouts.icon', ['name' => 'behaviour'])Behaviour Monitoring</a>
            @endif
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit">@include('layouts.icon', ['name' => 'logout'])Logout</button>
            </form>
        @endauth
    </nav>

    <div>
        @auth
            <div class="userbar">{{ auth()->user()->name }} ({{ auth()->user()->roleLabel() }})</div>
        @endauth
        <main class="wrap" id="content">
            @include('layouts.flashes')
            @if (request()->routeIs('screening.*'))
                <div class="notice notice-info">Demo questions, not the M-CHAT-R. Results are for testing only.</div>
            @endif
            @yield('content')
        </main>
        <footer class="foot">&copy; {{ date('Y') }} {{ config('app.name') }}. This system supports early screening and is not a medical diagnosis.</footer>
    </div>
</div>
</body>
</html>
