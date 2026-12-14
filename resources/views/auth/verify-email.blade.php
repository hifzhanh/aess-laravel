@extends('layouts.auth')
@section('title', 'Verify your email')
@section('content')
    <h1>Verify your email</h1>
    <p class="muted">Children's records are only shown once your email address is verified. Open the link we sent to
        <strong>{{ auth()->user()->email }}</strong>.</p>
    <form method="POST" action="{{ route('verification.send') }}">
        @csrf
        <button class="btn btn-block">Send the link again</button>
    </form>
    <form method="POST" action="{{ route('logout') }}">
        @csrf
        <p class="auth-alt"><button class="btn btn-ghost" type="submit">Log out</button></p>
    </form>
@endsection
