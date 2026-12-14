{{-- Select with label and validation error. :options is a list, or value => text pairs. --}}
@props(['name', 'label', 'options' => [], 'value' => null, 'placeholder' => null])
@php
    $selected = (string) old($name, $value);
    $pairs = array_is_list($options) ? array_combine($options, $options) : $options;
@endphp
<div class="field @error($name) has-error @enderror">
    <label for="{{ $name }}">{{ $label }}</label>
    <select id="{{ $name }}" name="{{ $name }}" {{ $attributes }}>
        @if ($placeholder)<option value="">{{ $placeholder }}</option>@endif
        @foreach ($pairs as $val => $text)
            <option value="{{ $val }}" @selected($selected === (string) $val)>{{ $text }}</option>
        @endforeach
    </select>
    @error($name)<p class="field-error" role="alert">{{ $message }}</p>@enderror
</div>
