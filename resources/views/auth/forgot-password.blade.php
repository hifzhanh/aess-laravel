@extends('layouts.auth')
@section('title', 'Forgot password')
@section('content')
    <h1>Reset your password</h1>
    @unless (session('success'))
        <p class="muted">Enter the email address you registered with and we will send you a reset link. The link works once and expires after 30 minutes.</p>
        <form method="POST" action="{{ route('password.email') }}" novalidate>
            @csrf
            <x-field name="email" label="Email address" type="email" autocomplete="email" required />
            <button class="btn btn-block" type="submit">Send reset link</button>
        </form>
    @endunless
    <p class="auth-alt"><a href="{{ route('login') }}">Back to log in</a></p>
@endsection
