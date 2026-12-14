@extends('layouts.app')
@section('title', 'Dashboard')
@section('content')
    <h1>Good {{ $greeting }}, {{ $user->firstName() }} 👋</h1>
    <p class="muted">Here's what's happening with your child today.</p>

    <div class="stats">
        @foreach ($cards as [$icon, $label, $value, $sub])
            <div class="panel stat"><span class="icon">{{ $icon }}</span>{{ $label }}<strong>{{ $value }}</strong>{{ $sub }}</div>
        @endforeach
    </div>

    @php
        $max = max(1, ...array_column($months, 0));
        $line = function (int $col) use ($months, $max) {
            $p = []; $x = 10;
            foreach ($months as $m) { $p[] = $x . ',' . round(130 - $m[$col] / $max * 120); $x += 76; }
            return implode(' ', $p);
        };
    @endphp
    <div class="split">
        <section class="panel"><h2>Screening Trends</h2><p class="muted">Total (green) vs. positive (orange), last 6 months</p>
            <svg viewBox="-30 0 460 150" width="100%" role="img" aria-label="Screening trend">
                <polyline points="{{ $line(0) }}" fill="none" stroke="#2a7d6f" stroke-width="3"/>
                <polyline points="{{ $line(1) }}" fill="none" stroke="#f97316" stroke-width="3"/>
                @php $x = 10; @endphp
                @foreach ($months as $m => $v)
                    <text x="{{ $x }}" y="147" font-size="11" text-anchor="middle">{{ $m }} ({{ $v[0] }}/{{ $v[1] }})</text>
                    @php $x += 76; @endphp
                @endforeach
            </svg>
        </section>
        <section class="panel"><h2>Upcoming</h2>
            @forelse (array_slice($due, 0, 4) as [$msg, $link])
                <p><a href="{{ $link }}">{{ $msg }}</a></p>
            @empty
                <p>Nothing due.</p>
            @endforelse
        </section>
    </div>

    <section class="panel"><h2>Recent Activity</h2><p><a href="{{ route('screening.index') }}">View all</a></p>
        @forelse ($recent as $r)
            @php $child = $r->screeningRecord->child; @endphp
            <div class="kid"><span class="kid-mark">{{ mb_substr($child->name, 0, 1) }}</span>
                <div class="kid-info"><strong>{{ $child->name }} · {{ $child->formatAge() }}</strong><span class="muted">Screening completed, {{ $r->screening_date->format('j M Y') }}</span></div>
                <span class="chip risk-{{ $r->cssClass() }}">{{ $r->label() }}</span></div>
        @empty
            <p>No activity yet.</p>
        @endforelse
    </section>

    <div class="stats">
        @foreach ([[route('screening.index'), '📋', 'New Screening', 'Start screening'], [route('bppoku.create'), '👶', 'Add Child', 'Register a child'], [route('report.index'), '📊', 'View Reports', 'Analysis and print']] as [$href, $icon, $label, $sub])
            <a class="panel stat quick" href="{{ $href }}"><span class="icon">{{ $icon }}</span><b>{{ $label }}</b><br>{{ $sub }}</a>
        @endforeach
    </div>
@endsection
