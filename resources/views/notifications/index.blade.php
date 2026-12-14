@extends('layouts.app')
@section('title', 'Notifications')
@section('content')
    @php
        $icons = App\Http\Controllers\NotificationController::ICONS;
        $rErr = $errors->reminder;
        $selectRow = function ($name, $label, $list, $sel) {
            $o = "<label>{$label}<select name=\"{$name}\" required>";
            foreach ($list as $v => $t) { $o .= '<option value="' . e($v) . '"' . ((string) $v === (string) $sel ? ' selected' : '') . '>' . e($t) . '</option>'; }
            return $o . '</select></label>';
        };
    @endphp
    <div class="profile-head">
        <div><h1>Notifications &amp; Reminders</h1><p class="muted">Stay updated on your child's activity and scheduled appointments</p></div>
        @if ($tab === 'reminders')<button type="button" class="btn" onclick="document.getElementById('rem').showModal()">+ Add Reminder</button>@endif
    </div>
    <nav class="actions">
        <a class="btn {{ $tab === 'notices' ? '' : 'btn-ghost' }}" href="{{ route('notifications.index') }}">🔔 Notifications <span class="badge">{{ $unread }}</span></a>
        <a class="btn {{ $tab === 'reminders' ? '' : 'btn-ghost' }}" href="{{ route('notifications.index', ['tab' => 'reminders']) }}">📅 Reminders</a>
    </nav>

    @if ($tab === 'notices')
        <div class="profile-head">
            <nav class="actions">
                @foreach (App\Http\Controllers\NotificationController::TYPES as $t)
                    <a class="btn btn-sm {{ $filter === $t ? '' : 'btn-ghost' }}" href="{{ route('notifications.index', ['type' => $t]) }}">{{ $t }}</a>
                @endforeach
            </nav>
            <form method="POST" action="{{ route('notifications.read-all') }}">@csrf<button class="icon-btn" title="Mark all read" aria-label="Mark all read">✓✓ Mark all read</button></form>
        </div>
        @php $shown = 0; @endphp
        @foreach ($notices as $key => [$type, $title, $msg, $link, $read])
            @continue($filter !== 'All' && $filter !== $type)
            @php $shown++; @endphp
            <article class="panel notice-card {{ $read ? 'read' : '' }}">
                <span class="kid-mark">{{ $icons[$type] }}</span>
                <div class="kid-info"><strong><a href="{{ $link }}">{{ $title }}</a>@unless ($read) <span class="dot dot-{{ $type }}"></span>@endunless</strong><span class="muted">{{ $msg }}</span></div>
                <form method="POST" action="{{ route('notifications.dismiss') }}">@csrf<input type="hidden" name="key" value="{{ $key }}"><button class="icon-btn" title="Delete" aria-label="Delete">🗑</button></form>
            </article>
        @endforeach
        @if (! $shown)<section class="panel"><p>No notifications.</p></section>@endif
    @else
        @foreach ($reminders as $r)
            <article class="panel notice-card {{ $r->done ? 'read' : '' }}">
                <span class="kid-mark">📅</span>
                <div class="kid-info"><strong>{{ $r->child->name }}</strong><span>{{ $r->type }}</span>
                    <span class="muted">{{ $r->remind_date->toDateString() }} · {{ substr($r->remind_time, 0, 5) }}</span>
                    <span><span class="chip">Alert {{ App\Models\Reminder::ALERT_BEFORE[$r->alert_before] ?? '' }} before</span>
                        <span class="chip">{{ $r->repeat_count }}×{{ $r->repeat_count > 1 ? ' every ' . $r->repeat_every . ' min' : '' }}</span></span></div>
                <span class="chip">{{ $r->done ? 'Done' : 'Active' }}</span>
                <a class="icon-btn" href="{{ route('notifications.index', ['tab' => 'reminders', 'edit' => $r->id]) }}" title="Settings">⚙</a>
                <form method="POST" action="{{ route('reminders.done', $r) }}">@csrf<button class="icon-btn" title="Mark done" aria-label="Mark done">✔</button></form>
                <form method="POST" action="{{ route('reminders.destroy', $r) }}">@csrf @method('DELETE')<button class="icon-btn" title="Delete" aria-label="Delete">🗑</button></form>
            </article>
        @endforeach
        @if ($reminders->isEmpty())<section class="panel"><p>No reminders yet.</p></section>@endif

        <dialog class="pop wide" id="rem">
            <div class="pop-head"><h2>{{ $edit ? 'Edit' : 'Add' }} Reminder</h2><a class="pop-x" href="{{ route('notifications.index', ['tab' => 'reminders']) }}" aria-label="Close">&times;</a></div>
            @foreach ($rErr->all() as $e)<div class="notice notice-error">{{ $e }}</div>@endforeach
            <form method="POST" action="{{ $edit ? route('reminders.update', $edit) : route('reminders.store') }}">
                @csrf
                @if ($edit) @method('PUT') @endif
                {!! $selectRow('child_id', 'Child', $kids, old('child_id', $edit?->child_id)) !!}
                {!! $selectRow('type', 'Type', array_combine(App\Models\Reminder::TYPES, App\Models\Reminder::TYPES), old('type', $edit?->type)) !!}
                <div class="two">
                    <label>Date<input type="date" name="remind_date" value="{{ old('remind_date', $edit?->remind_date?->toDateString()) }}" required></label>
                    <label>Time<input type="time" name="remind_time" value="{{ old('remind_time', $edit ? substr($edit->remind_time, 0, 5) : '') }}" required></label>
                </div>
                {!! $selectRow('alert_before', 'Alert before', App\Models\Reminder::ALERT_BEFORE, old('alert_before', $edit?->alert_before ?? 30)) !!}
                {!! $selectRow('repeat_count', 'Repeat', App\Models\Reminder::REPEAT_COUNT, old('repeat_count', $edit?->repeat_count ?? 1)) !!}
                {!! $selectRow('repeat_every', 'Every', App\Models\Reminder::REPEAT_EVERY, old('repeat_every', $edit?->repeat_every ?? 10)) !!}
                <button class="btn">Save Reminder</button>
            </form>
        </dialog>
        @if ($edit || $rErr->any())<script>document.getElementById('rem').showModal();</script>@endif
    @endif
@endsection
