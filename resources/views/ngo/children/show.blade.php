@extends('layouts.app')
@section('title', 'Child')
@section('content')
    <p><a href="{{ route('ngo.children.index') }}">&larr; All children</a></p>
    <h1>Child {{ $childId }}</h1>
@endsection
