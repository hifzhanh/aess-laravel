@extends('layouts.app')
@section('title', 'Dashboard')
@section('content')
    <h1>Good {{ $greeting }}, {{ $user->firstName() }}</h1>
    <p class="muted">{{ $user->ngoAdmin?->organisation }}@if ($user->ngoAdmin?->position) · {{ $user->ngoAdmin->position }}@endif</p>

    @unless ($user->isNgoProfileComplete())
        <div class="notice notice-info">Add your position and department so parents know who is handling their child. <a href="{{ route('profile.edit') }}">Complete your profile</a></div>
    @endunless

    <div class="stats">
        @foreach ($cards as [$icon, $label, $value, $sub, $href])
            <a class="panel stat quick" href="{{ $href }}"><span class="icon">{{ $icon }}</span>{{ $label }}<strong>{{ $value }}</strong>{{ $sub }}</a>
        @endforeach
    </div>

    <div class="split">
        <section class="panel" aria-labelledby="att-h">
            <div class="panel-head"><h2 id="att-h">Needs your attention</h2><a href="{{ route('ngo.children.index', ['scope' => 'mine']) }}">All my cases</a></div>
            @forelse ($attention as $c)
                @php
                    $why = [];
                    if ($c->profile_status === 'Pending') { $why[] = 'Profile pending'; }
                    if (in_array($c->bppoku_status, ['Submitted', 'Under Review'], true)) { $why[] = 'BPPOKU ' . strtolower($c->bppoku_status); }
                    if ($c->latestResult()?->isPositive()) { $why[] = $c->latestResult()->label(); }
                @endphp
                <a class="kid" href="{{ route('ngo.children.show', $c) }}"><span class="kid-mark" aria-hidden="true">{{ mb_strtoupper(mb_substr($c->name, 0, 1)) }}</span>
                    <span class="kid-info"><strong>{{ $c->name }} · {{ $c->formatAge() }}</strong><span class="muted">{{ implode(' · ', $why) }}</span></span>
                    <span class="btn btn-ghost btn-sm">Manage</span></a>
            @empty
                <p class="muted">{{ $mine->isNotEmpty() ? 'Nothing waiting. All your cases are up to date.' : 'You are not managing any children yet.' }}</p>
            @endforelse
        </section>

        <section class="panel" aria-labelledby="new-h">
            <div class="panel-head"><h2 id="new-h">Newly registered</h2><a href="{{ route('ngo.children.index', ['scope' => 'unassigned']) }}">See all</a></div>
            @forelse ($newRows as $c)
                <div class="kid">
                    <span class="kid-info"><a href="{{ route('ngo.children.show', $c) }}"><strong>{{ $c->name }}</strong></a><span class="muted">{{ $c->formatAge() }} · registered {{ $c->created_at->format('j M') }}</span></span>
                    <form method="POST" action="{{ route('ngo.children.take-on', $c) }}">@csrf<button class="btn btn-sm">Take on</button></form>
                </div>
            @empty
                <p class="muted">Every registered child has an NGO admin.</p>
            @endforelse
        </section>
    </div>
@endsection
