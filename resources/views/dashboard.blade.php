@extends('layouts.app')
@section('title', 'Dashboard')
@section('content')
    <h1>Dashboard</h1>
    <p class="muted">Welcome back, {{ auth()->user()->name }}.</p>

    @if (auth()->user()->isNgo())
        <div class="row-2">
            <section class="panel"><h2>{{ $stats['mine'] }}</h2><p>Children you manage</p>
                <a href="{{ route('ngo.children.index') }}">Open my cases</a></section>
            <section class="panel"><h2>{{ $stats['unassigned'] }}</h2><p>Children waiting for an NGO</p>
                <a href="{{ route('ngo.children.index', ['scope' => 'unassigned']) }}">Take on a case</a></section>
        </div>
    @else
        <div class="row-2">
            <section class="panel"><h2>{{ $stats['children'] }}</h2><p>Children registered</p>
                <a href="{{ route('children.index') }}">My children</a></section>
            <section class="panel"><h2>{{ $stats['unread'] }}</h2><p>Unread notifications</p>
                <a href="{{ route('notifications.index') }}">Open notifications</a></section>
        </div>
    @endif
@endsection
