@extends('layouts.app')
@section('title', 'Profile')
@section('content')
    <div class="profile-head">
        <div><h1>Profile Management</h1><p class="muted">Manage your details{{ $user->isParent() ? ' and your children' : '' }}.</p></div>
        @if ($tab === 'children')<a class="btn" href="{{ route('bppoku.create') }}">+ Add Child</a>@endif
    </div>

    @if ($user->isParent())
        <nav class="tabs">
            <a class="btn {{ $tab === 'children' ? '' : 'btn-ghost' }}" href="{{ route('profile.edit') }}">My Children</a>
            <a class="btn {{ $tab === 'account' ? '' : 'btn-ghost' }}" href="{{ route('profile.edit', ['tab' => 'account']) }}">My Account</a>
        </nav>
    @endif

    @if ($tab === 'children')
        <div class="filters">
            <input type="search" id="kid-search" placeholder="Search children or guardians..." aria-label="Search">
            <select id="kid-filter" aria-label="Risk level"><option value="">All</option><option>Low</option><option>Moderate</option><option>High</option><option>Pending</option></select>
        </div>
        <section class="panel table-wrap" id="children">
            <table class="kid-table">
                <thead><tr><th>Child</th><th>Age</th><th>Risk level</th><th>Last screening</th><th>Profile</th><th>BPPOKU</th><th>Actions</th></tr></thead>
                <tbody>
                @foreach ($children as $c)
                    @php
                        $s = $c->latestResult();
                        $guardian = $c->details?->guardian_name ?? $user->name;
                        $risk = $s ? ($s->risk_level === 'Medium' ? 'Moderate' : $s->risk_level) : 'Pending';
                    @endphp
                    <tr data-risk="{{ $risk }}" data-search="{{ mb_strtolower($c->name . ' ' . $guardian) }}">
                        <td><strong>{{ $c->name }}</strong><br><span class="muted">{{ $guardian }}</span></td>
                        <td>{{ $c->formatAge() }}</td>
                        <td>@if ($s)<span class="risk-{{ $s->cssClass() }} chip">{{ $risk }}</span>@else Pending @endif</td>
                        <td>{{ $s ? $s->screening_date->format('Y-m-d') : '-' }}</td>
                        <td><span class="chip st-{{ strtolower($c->profile_status) }}">{{ $c->profile_status }}</span></td>
                        <td><span class="chip bp-{{ Str::slug($c->bppoku_status) }}">{{ $c->bppoku_status }}</span>
                            @if ($c->bppoku_ref_no)<br><span class="muted">{{ $c->bppoku_ref_no }}</span>@endif</td>
                        <td><div class="row-actions"><a class="btn btn-ghost btn-sm" href="{{ route('children.edit', $c) }}">Edit</a>
                            <details class="del"><summary>Delete</summary>
                                <form method="POST" action="{{ route('children.destroy', $c) }}" class="del-box">
                                    @csrf
                                    @method('DELETE')
                                    <span>Delete <strong>{{ $c->name }}</strong> and all their records?</span>
                                    <button class="btn btn-danger btn-sm">Yes, delete</button>
                                </form>
                            </details></div></td>
                    </tr>
                @endforeach
                </tbody>
            </table>
            @if ($children->isEmpty())<p>No children added yet.</p>@endif
        </section>
    @else
        <section class="panel" aria-labelledby="acc-h">
            <div class="panel-head"><h2 id="acc-h">Account details</h2></div>
            <dl class="facts" style="margin-bottom:1.25rem">
                <dt>Email</dt>
                <dd>{{ $user->email }}
                    @if ($user->hasVerifiedEmail())<span class="chip chip-ok">Verified</span>
                    @else<span class="chip chip-sun" title="Verified the first time you use a link from your inbox">Not verified yet</span>@endif</dd>
                <dt>Role</dt><dd>{{ $user->roleLabel() }}</dd>
            </dl>

            <form method="POST" action="{{ route('profile.update') }}" novalidate>
                @csrf
                @method('PUT')
                <div class="row-2">
                    <x-field name="name" label="Full name" :value="$user->name" autocomplete="name" maxlength="100" required />
                    <x-field name="phone" label="Phone number" type="tel" :value="$user->phone" autocomplete="tel" required />
                </div>

                @if ($user->isNgo())
                    <h3>NGO details</h3>
                    <x-field name="organisation" label="Organisation name" :value="$user->ngoAdmin?->organisation" maxlength="150" required />
                    <div class="row-2">
                        <x-field name="position" label="Position" :value="$user->ngoAdmin?->position" maxlength="80" placeholder="e.g. Case Officer" />
                        <x-field name="department" label="Department" :value="$user->ngoAdmin?->department" maxlength="80" placeholder="e.g. Early Intervention" />
                        <x-field name="ngo_email" label="NGO email" type="email" :value="$user->ngoAdmin?->ngo_email" maxlength="150" placeholder="office@your-ngo.org" />
                        <x-field name="ngo_phone" label="NGO phone number" type="tel" :value="$user->ngoAdmin?->ngo_phone" maxlength="20" placeholder="03-1234 5678" />
                    </div>
                @else
                    <h3>Address</h3>
                    <x-field name="address" label="Street address" :value="$user->address" autocomplete="street-address" maxlength="255" />
                    <div class="three">
                        <x-field name="city" label="City" :value="$user->city" autocomplete="address-level2" maxlength="60" />
                        <x-field name="postcode" label="Postcode" :value="$user->postcode" autocomplete="postal-code" inputmode="numeric" maxlength="5" />
                        <x-select name="state" label="State" :options="App\Models\User::STATES" :value="$user->state" placeholder="Select" />
                    </div>
                @endif
                <button class="btn" type="submit">Save changes</button>
            </form>
        </section>

        <section class="panel" aria-labelledby="pw-h">
            <div class="panel-head"><h2 id="pw-h">Password</h2></div>
            <p>To change your password we email a secure link to <strong>{{ $user->maskedEmail() }}</strong>. Open it to choose a new password.
               The link works once and expires after 30 minutes.</p>
            <form method="POST" action="{{ route('password.link') }}">
                @csrf
                <button class="btn" type="submit">Email me a password change link</button>
            </form>
        </section>
    @endif
@endsection
