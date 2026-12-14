@extends('layouts.app')
@section('title', 'Notifications')
@section('content')
    <div class="profile-head">
        <div><h1>Notifications</h1><p class="muted">Updates from the NGO handling your child's case.</p></div>
        @if ($notifications->contains('status', 'unread'))
            <form method="POST" action="{{ route('notifications.read-all') }}">@csrf<button class="btn btn-ghost">✓✓ Mark all read</button></form>
        @endif
    </div>

    @forelse ($notifications as $note)
        <article class="panel notice-card {{ $note->status === 'read' ? 'read' : '' }}">
            <span class="kid-mark">ℹ️</span>
            <div class="kid-info">
                <strong>{{ $note->notification_title }}@if ($note->status === 'unread') <span class="dot dot-Info"></span>@endif</strong>
                <span class="muted">{{ $note->notification_type }} · {{ $note->time_sent->format('j M Y, g:i A') }}</span>
                <span>{{ $note->notification_message }}</span>
                @if ($note->update_comment)<q>{{ $note->update_comment }}</q>@endif
            </div>
        </article>
    @empty
        <section class="panel"><p>No notifications.</p></section>
    @endforelse
@endsection
