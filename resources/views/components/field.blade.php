{{-- Text input with label, hint and validation error. Usage: <x-field name="name" label="Full name" :value="$user->name" /> --}}
@props(['name', 'label', 'type' => 'text', 'value' => null, 'hint' => null])
<div class="field @error($name) has-error @enderror">
    <label for="{{ $name }}">{{ $label }}</label>
    <input type="{{ $type }}" id="{{ $name }}" name="{{ $name }}" value="{{ old($name, $value) }}"
           @if ($hint) aria-describedby="{{ $name }}-hint" @endif @error($name) aria-invalid="true" @enderror
           {{ $attributes }}>
    @if ($hint)<p class="hint" id="{{ $name }}-hint">{{ $hint }}</p>@endif
    @error($name)<p class="field-error" role="alert">{{ $message }}</p>@enderror
</div>
