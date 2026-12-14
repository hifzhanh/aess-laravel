@extends('layouts.auth')
@section('title', 'Log in')
@section('content')
    <h1>Welcome back</h1>
    <p class="muted">Log in to continue.</p>

    <form method="POST" action="{{ route('login') }}" novalidate>
        @csrf
        <x-field name="email" label="Email address" type="email" autocomplete="username" required />
        <x-password name="password" label="Password" autocomplete="current-password" />
        <p><a href="{{ route('password.request') }}">Forgot your password?</a></p>
        <button class="btn btn-block" type="submit">Log in</button>
    </form>
    <p class="auth-alt">New to {{ config('app.name') }}? <a href="{{ route('register') }}">Create an account</a></p>
@endsection
