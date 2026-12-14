@extends('layouts.app')
@section('title', 'Add Child')
@section('content')
    <p><a href="{{ route('children.index') }}">&larr; My children</a></p>
    <h1>Add Child</h1>
    <section class="panel edit-card">
        <form method="POST" action="{{ route('children.store') }}" novalidate>
            @csrf
            @include('children._form')
            <div class="edit-buttons">
                <a class="btn btn-ghost" href="{{ route('children.index') }}">Cancel</a>
                <button class="btn">Add child</button>
            </div>
        </form>
    </section>
@endsection
