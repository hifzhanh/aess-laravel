@extends('layouts.app')
@section('title', 'Edit Child')
@section('content')
    <p><a href="{{ route('children.index') }}">&larr; My children</a></p>
    <div class="profile-head">
        <div>
            <h1>Edit {{ $child->name }}</h1>
            <p><x-status-chips :child="$child" :labels="true" /></p>
        </div>
    </div>

    <section class="panel edit-card">
        <form method="POST" action="{{ route('children.update', $child) }}" novalidate>
            @csrf
            @method('PUT')
            @include('children._form')
            <div class="edit-buttons">
                <a class="btn btn-ghost" href="{{ route('children.index') }}">Cancel</a>
                <button class="btn">Save changes</button>
            </div>
        </form>
    </section>

    @include('children.kin')
    @include('children.documents')
@endsection
