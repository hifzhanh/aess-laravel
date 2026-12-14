{{-- Password input with the Show/Hide button from the old project (assets/js/app.js). --}}
@props(['name', 'label', 'autocomplete' => 'new-password', 'hint' => null])
<div class="field @error($name) has-error @enderror">
    <label for="{{ $name }}">{{ $label }}</label>
    <div class="pw">
        <input type="password" id="{{ $name }}" name="{{ $name }}" autocomplete="{{ $autocomplete }}" required
               @if ($hint) aria-describedby="{{ $name }}-hint" @endif @error($name) aria-invalid="true" @enderror>
        <button type="button" class="pw-toggle" aria-pressed="false" aria-label="Show or hide {{ strtolower($label) }}">Show</button>
    </div>
    @if ($hint)<p class="hint" id="{{ $name }}-hint">{{ $hint }}</p>@endif
    @error($name)<p class="field-error" role="alert">{{ $message }}</p>@enderror
</div>
