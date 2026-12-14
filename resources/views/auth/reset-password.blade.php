@extends('layouts.auth')
@section('title', 'Choose a new password')
@section('content')
    <h1>Choose a new password</h1>
    <p class="muted">After saving you will be logged out and asked to log in with the new password.</p>

    @error('email')
        <div class="notice notice-error" role="alert">{{ $message }}</div>
        <p><a class="btn btn-ghost" href="{{ auth()->check() ? route('profile.edit') : route('password.request') }}">Request a new link</a></p>
    @enderror

    <form method="POST" action="{{ route('password.update') }}" novalidate>
        @csrf
        <input type="hidden" name="token" value="{{ $token }}">
        <input type="hidden" name="email" value="{{ old('email', $email) }}">
        <x-password name="password" label="New password" hint="At least 8 characters, with a letter and a number." />
        <x-password name="password_confirmation" label="Confirm new password" />
        <button class="btn btn-block" type="submit">Save new password</button>
    </form>
@endsection
