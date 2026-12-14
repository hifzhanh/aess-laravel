@extends('layouts.app')
@section('title', 'My Children')
@section('content')
    <div class="profile-head">
        <div><h1>My Children</h1><p class="muted">Add your children, keep their details up to date and follow their BPPOKU registration.</p></div>
        <a class="btn" href="{{ route('children.create') }}">+ Add Child</a>
    </div>

    <section class="panel table-wrap">
        @if ($children->isEmpty())
            <p>No children added yet.</p>
        @else
        <table class="kid-table">
            <thead><tr><th>Child</th><th>Age</th><th>Risk level</th><th>Profile</th><th>BPPOKU</th><th>Managed by</th><th>Actions</th></tr></thead>
            <tbody>
            @foreach ($children as $child)
                <tr>
                    <td><strong>{{ $child->name }}</strong>@if ($child->mykid_no)<br><span class="muted">MyKid {{ $child->mykid_no }}</span>@endif</td>
                    <td>{{ $child->formatAge() }}</td>
                    <td><x-risk-chip :result="$child->latestResult()" /></td>
                    <td><span class="chip st-{{ strtolower($child->profile_status) }}">{{ $child->profile_status }}</span></td>
                    <td><span class="chip bp-{{ Str::slug($child->bppoku_status) }}">{{ $child->bppoku_status }}</span>
                        @if ($child->bppoku_ref_no)<br><span class="muted">{{ $child->bppoku_ref_no }}</span>@endif</td>
                    <td>{{ $child->ngo?->name ?? 'No NGO yet' }}</td>
                    <td><div class="row-actions">
                        <a class="btn btn-ghost btn-sm" href="{{ route('children.edit', $child) }}">Edit</a>
                        <details class="del"><summary>Delete</summary>
                            <form method="POST" action="{{ route('children.destroy', $child) }}" class="del-box">
                                @csrf
                                @method('DELETE')
                                <span>Delete <strong>{{ $child->name }}</strong> and all their records?</span>
                                <button class="btn btn-danger btn-sm">Yes, delete</button>
                            </form>
                        </details>
                    </div></td>
                </tr>
            @endforeach
            </tbody>
        </table>
        @endif
    </section>
@endsection
