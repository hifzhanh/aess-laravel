@extends('layouts.app')
@section('title', 'Profile')
@section('content')
    <div class="profile-head">
        <div><h1>Profile Management</h1><p class="muted">Manage your account details.</p></div>
    </div>

    <section class="panel" aria-labelledby="acc-h">
        <div class="panel-head"><h2 id="acc-h">Account details</h2></div>
        <dl class="facts" style="margin-bottom:1.25rem">
            <dt>Email</dt>
            <dd>{{ $user->email }}
                @if ($user->hasVerifiedEmail())<span class="chip chip-ok">Verified</span>
                @else<span class="chip chip-sun">Not verified yet</span>@endif</dd>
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
        <form method="POST" action="{{ route('password.link') }}">
            @csrf
            <p>We will email a one-time link to {{ auth()->user()->email }}. Open it to choose a new password.
               The link works once and expires after 30 minutes.</p>
            <button class="btn">Email me a password change link</button>
        </form>
    </section>
@endsection
