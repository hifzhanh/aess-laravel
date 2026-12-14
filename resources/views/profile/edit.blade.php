@extends('layouts.app')
@section('title', 'Profile')
@section('content')
    <h1>Profile Management</h1>
    <section class="panel">
        <form method="POST" action="{{ route('profile.update') }}">
            @csrf
            @method('PUT')
            <div class="field">
                <label for="name">Full name</label>
                <input type="text" id="name" name="name">
            </div>
            <button class="btn">Save changes</button>
        </form>
    </section>
@endsection
