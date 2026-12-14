@extends('layouts.app')
@section('title', 'Edit child')
@section('content')
    @php $d = $child->details; @endphp
    <h1>Edit child profile</h1>
    <section class="panel edit-card">
        <form method="POST" action="{{ route('children.update', $child) }}" novalidate>
            @csrf
            @method('PUT')
            @foreach ([
                'name' => ['Full name', 'text', "Child's full name", $child->name],
                'date_of_birth' => ['Date of birth', 'date', '', $child->date_of_birth->toDateString()],
                'guardian_name' => ['Guardian name', 'text', 'Parent/guardian name', $d?->guardian_name ?? $child->parent->name],
                'phone' => ['Phone number', 'tel', '+60 12-345 6789', $d?->phone ?? $child->parent->phone],
                'address' => ['Address', 'text', 'Street, City, State', $d?->address ?? $child->parent->fullAddress()],
            ] as $k => [$label, $type, $hint, $value])
                <div class="field @error($k) has-error @enderror">
                    <label for="{{ $k }}">{{ $label }}</label>
                    <input class="edit-input" id="{{ $k }}" name="{{ $k }}" type="{{ $type }}" placeholder="{{ $hint }}" value="{{ old($k, $value) }}">
                    @error($k)<p class="field-error" role="alert">{{ $message }}</p>@enderror
                </div>
            @endforeach
            <div class="field @error('gender') has-error @enderror">
                <label for="gender">Gender</label>
                <select class="edit-input" id="gender" name="gender">
                    <option value="male" @selected(old('gender', $child->gender) === 'male')>Male</option>
                    <option value="female" @selected(old('gender', $child->gender) === 'female')>Female</option>
                </select>
                @error('gender')<p class="field-error" role="alert">{{ $message }}</p>@enderror
            </div>
            <div class="edit-buttons">
                <a class="btn btn-ghost" href="{{ route('profile.edit') }}">Cancel</a>
                <button class="btn">Save changes</button>
            </div>
        </form>
    </section>

    @include('children.kin')
    @include('children.documents')
@endsection
