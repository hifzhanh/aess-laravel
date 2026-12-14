@extends('layouts.app')
@section('title', 'My Children')
@section('content')
    <div class="profile-head">
        <h1>My Children</h1>
        <a class="btn" href="{{ route('children.create') }}">+ Add Child</a>
    </div>
    <section class="panel"><p>No children yet.</p></section>
@endsection
