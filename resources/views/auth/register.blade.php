@extends('layouts.auth')
@section('title', 'Create account')
@section('content')
    <h1>Create your account</h1>
    <p class="muted">It only takes a minute.</p>

    <form method="POST" action="{{ route('register') }}" novalidate>
        @csrf
        <fieldset>
            <legend>I am registering as</legend>
            <div class="segmented">
                <input type="radio" id="role-parent" name="role" value="parent" @checked(old('role', 'parent') !== 'ngo')>
                <label for="role-parent">Parent</label>
                <input type="radio" id="role-ngo" name="role" value="ngo" @checked(old('role') === 'ngo')>
                <label for="role-ngo">NGO</label>
            </div>
            @error('role')<p class="field-error" role="alert">{{ $message }}</p>@enderror
        </fieldset>

        <x-field name="name" label="Full name" autocomplete="name" maxlength="100" required />
        <div id="org-field" @if (old('role') !== 'ngo') hidden @endif>
            <x-field name="organisation" label="Organisation name" maxlength="150" />
            <x-field name="ngo_code" label="NGO access code" maxlength="60" autocomplete="off"
                     hint="NGO admins can see children's records, so this code is given only to NGO staff." />
        </div>
        <div class="row-2">
            <x-field name="email" label="Email address" type="email" autocomplete="email" maxlength="150" required />
            <x-field name="phone" label="Phone number" type="tel" autocomplete="tel" placeholder="012-3456789" required />
        </div>
        <x-password name="password" label="Password" hint="At least 8 characters, with a letter and a number." />
        <x-password name="password_confirmation" label="Confirm password" />

        <button class="btn btn-block" type="submit">Create account</button>
    </form>
    <p class="auth-alt">Already have an account? <a href="{{ route('login') }}">Log in</a></p>
@endsection
