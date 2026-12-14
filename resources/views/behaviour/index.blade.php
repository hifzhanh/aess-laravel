@extends('layouts.app')
@section('title', 'Behaviour Monitoring')
@section('content')
    @php $err = $errors->log; @endphp
    <div class="profile-head">
        <div><h1>Behaviour Monitoring</h1><p class="muted">Track and analyse your child's behavioural observations</p></div>
        <button type="button" class="btn" onclick="document.getElementById('logbox').showModal()">+ Log Behaviour</button>
    </div>

    <div class="two">
        @foreach ($stats as [$label, $value, $change])
            <div class="panel stat">{{ $label }}<strong>{{ $value }}</strong>{{ $change === null ? '' : "+$change this week" }}</div>
        @endforeach
    </div>

    <section class="panel"><h2>Weekly Behaviour Frequency</h2><p class="muted">Observation counts by category this week</p>
        <svg viewBox="0 0 640 190" width="100%" role="img" aria-label="Weekly frequency">
            @for ($g = 0; $g <= 4; $g++)
                @php $y = 160 - $g * 37; @endphp
                <line x1="35" x2="630" y1="{{ $y }}" y2="{{ $y }}" stroke="#e2e8f0" stroke-dasharray="3"/><text x="5" y="{{ $y + 4 }}" font-size="11">{{ round($max * $g / 4, 1) }}</text>
            @endfor
            @foreach ($series as $cat => $vals)
                @php $p = []; foreach ($vals as $i => $v) { $p[] = (40 + $i * 97) . ',' . round(160 - $v / $max * 148, 1); } @endphp
                <polyline points="{{ implode(' ', $p) }}" fill="none" stroke="{{ $colors[$cat] }}" stroke-width="2.5"/>
            @endforeach
            @foreach ($days as $i => $day)
                <text x="{{ 40 + $i * 97 }}" y="182" font-size="11" text-anchor="middle">{{ \Illuminate\Support\Carbon::parse($day)->format('D') }}</text>
            @endforeach
        </svg>
        <p>@foreach ($colors as $cat => $col)<span style="color:{{ $col }}">&#9679;</span> {{ $cat }} &nbsp; @endforeach</p>
    </section>

    <section class="panel"><h2>By Category</h2><p class="muted">Total logged observations</p>
        @php $catMax = max(1, $byCat->max() ?? 1); @endphp
        @foreach (App\Models\BehaviourRecord::CATEGORIES as $c)
            <div class="bar cat"><span>{{ $c }}</span><meter min="0" max="{{ $catMax }}" value="{{ $byCat[$c] ?? 0 }}"></meter><b>{{ $byCat[$c] ?? 0 }}</b></div>
        @endforeach
    </section>

    <form class="actions filters-row">
        <select name="child" aria-label="Child" onchange="this.form.submit()">
            <option value="0">All Children</option>
            @foreach ($kids as $id => $name)<option value="{{ $id }}" @selected($fKid === $id)>{{ $name }}</option>@endforeach
        </select>
        <select name="cat" aria-label="Category" onchange="this.form.submit()">
            <option value="">All Categories</option>
            @foreach (App\Models\BehaviourRecord::CATEGORIES as $c)<option @selected($fCat === $c)>{{ $c }}</option>@endforeach
        </select>
    </form>

    @forelse ($shown as $l)
        <article class="panel">
            <div class="kid"><span class="kid-mark">{{ mb_substr($l->child->name, 0, 1) }}</span>
                <div class="kid-info"><strong>{{ $l->child->name }}</strong><span class="muted">{{ $l->observation_date->toDateString() }}@if ($l->observation_time) · {{ \Illuminate\Support\Carbon::parse($l->observation_time)->format('g:i A') }}@endif</span></div>
                <span class="chip">{{ $l->behaviour_category }}</span><span class="chip sev-{{ $l->severity }}">{{ $l->severity }}</span></div>
            <p>{{ $l->notes }}</p>
            <div class="meta">
                <div><b>Trigger</b><br>{{ $l->what_happened_before ?: '-' }}</div>
                <div><b>Duration</b><br>{{ $l->duration ?: '-' }}</div>
                <div><b>Observer</b><br>{{ $l->observer ?: '-' }}</div>
            </div>
            <form method="POST" action="{{ route('behaviour.destroy', $l) }}" onsubmit="return confirm('Delete this observation?')">
                @csrf @method('DELETE')<button class="btn btn-danger btn-sm">Delete</button>
            </form>
        </article>
    @empty
        <section class="panel"><p>No observations to show.</p></section>
    @endforelse

    <dialog class="pop wide" id="logbox">
        <div class="pop-head"><h2>Log Behaviour Observation</h2><button type="button" class="pop-x" aria-label="Close" onclick="this.closest('dialog').close()">&times;</button></div>
        @foreach ($err->all() as $e)<div class="notice notice-error">{{ $e }}</div>@endforeach
        <form method="POST" action="{{ route('behaviour.store') }}">
            @csrf
            <div class="two">
                <label>Child<select name="child_id" required><option value="">Select child</option>
                    @foreach ($kids as $id => $name)<option value="{{ $id }}" @selected((int) old('child_id') === $id)>{{ $name }}</option>@endforeach</select></label>
                <label>Category<select name="category">
                    @foreach (App\Models\BehaviourRecord::CATEGORIES as $c)<option @selected(old('category') === $c)>{{ $c }}</option>@endforeach</select></label>
                <label>Date<input type="date" name="log_date" max="{{ now()->toDateString() }}" value="{{ old('log_date', now()->toDateString()) }}" required></label>
                <label>Time<input type="time" name="log_time" value="{{ old('log_time', now()->format('H:i')) }}" required></label>
            </div>
            <p><b>Severity</b></p>
            <div class="segmented">
                @foreach (App\Models\BehaviourRecord::SEVERITIES as $s)
                    <input type="radio" id="s-{{ $s }}" name="severity" value="{{ $s }}" @checked(old('severity', 'Mild') === $s)><label for="s-{{ $s }}">{{ $s }}</label>
                @endforeach
            </div>
            <label>Observation Notes<textarea name="note" rows="3" maxlength="500" placeholder="Describe the observed behaviour in detail..." required>{{ old('note') }}</textarea></label>
            <div class="three">
                <label>Trigger<input name="trigger_note" maxlength="150" placeholder="What preceded it?" value="{{ old('trigger_note') }}"></label>
                <label>Duration<input name="duration" maxlength="30" placeholder="e.g. 5 min" value="{{ old('duration') }}"></label>
                <label>Observer<input name="observer" maxlength="100" placeholder="Your name/role" value="{{ old('observer', auth()->user()->name) }}"></label>
            </div>
            <div class="edit-buttons"><button type="button" class="btn btn-ghost" onclick="this.closest('dialog').close()">Cancel</button><button class="btn">Save Observation</button></div>
        </form>
    </dialog>
    @if ($err->any())<script>document.getElementById('logbox').showModal();</script>@endif
@endsection
