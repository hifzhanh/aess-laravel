@extends('layouts.app')
@section('title', 'Children')
@section('content')
    <div class="profile-head">
        <div>
            <h1>Children</h1>
            <p class="muted">Take on children registered by parents, then manage their profile and BPPOKU registration.</p>
        </div>
    </div>

    <nav class="tabs" aria-label="Which children">
        @foreach ($scopes as $key => $label)
            <a class="btn {{ $scope === $key ? '' : 'btn-ghost' }}" href="{{ route('ngo.children.index', ['scope' => $key]) }}"
               @if ($scope === $key) aria-current="page" @endif>{{ $label }} <span class="count-pill">{{ $counts[$key] }}</span></a>
        @endforeach
    </nav>

    <form class="filters" method="GET" action="{{ route('ngo.children.index') }}">
        <input type="hidden" name="scope" value="{{ $scope }}">
        <input type="search" name="q" value="{{ $q }}" placeholder="Search child, parent, MyKid or BPPOKU ref..." aria-label="Search">
        <select name="status" aria-label="Profile status"><option value="">All statuses</option>
            @foreach (App\Models\Child::PROFILE_STATUSES as $s)<option @selected($status === $s)>{{ $s }}</option>@endforeach</select>
        <button class="btn btn-sm">Filter</button>
    </form>

    <section class="panel table-wrap">
        <table class="kid-table">
            <thead><tr><th>Child</th><th>Age</th><th>Latest screening</th><th>Profile</th><th>BPPOKU</th><th>Managed by</th><th><span class="sr">Actions</span></th></tr></thead>
            <tbody>
            @foreach ($children as $child)
                <tr>
                    <td><a class="row-link" href="{{ route('ngo.children.show', $child) }}"><strong>{{ $child->name }}</strong></a><br>
                        <span class="muted">Parent: {{ $child->parent->name }}@if ($child->mykid_no) · MyKid {{ $child->mykid_no }}@endif</span></td>
                    <td>{{ $child->formatAge() }}</td>
                    <td><x-risk-chip :result="$child->latestResult()" />
                        @if ($child->latestResult())<br><span class="muted">{{ $child->latestResult()->screening_date->format('j M Y') }}</span>@endif</td>
                    <td><span class="chip st-{{ strtolower($child->profile_status) }}">{{ $child->profile_status }}</span></td>
                    <td><span class="chip bp-{{ Str::slug($child->bppoku_status) }}">{{ $child->bppoku_status }}</span>
                        @if ($child->bppoku_ref_no)<br><span class="muted">{{ $child->bppoku_ref_no }}</span>@endif</td>
                    <td>
                        @if ($child->ngo_id === null) <span class="muted">Nobody</span>
                        @elseif ($child->ngo_id === auth()->id()) <strong>You</strong>
                        @else {{ $child->ngo?->name ?? 'Nobody' }}
                        @endif
                    </td>
                    <td><div class="row-actions">
                        @can('takeOn', $child)
                            <form method="POST" action="{{ route('ngo.children.take-on', $child) }}">@csrf<button class="btn btn-sm">Take on</button></form>
                        @endcan
                        <a class="btn btn-ghost btn-sm" href="{{ route('ngo.children.show', $child) }}">{{ $child->ngo_id === auth()->id() ? 'Manage' : 'View' }}</a>
                    </div></td>
                </tr>
            @endforeach
            </tbody>
        </table>

        @if ($children->isEmpty())
            <div class="empty">
                @if ($scope === 'mine' && $q === '' && $status === '')
                    You are not managing any children yet. Open <a href="{{ route('ngo.children.index', ['scope' => 'unassigned']) }}">Not managed yet</a> to take on a case.
                @else
                    No children match.
                @endif
            </div>
        @endif

        {{ $children->links('pagination::bootstrap-4') }}
    </section>
@endsection
