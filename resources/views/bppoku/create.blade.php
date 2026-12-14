@extends('layouts.app')
@section('title', 'BPPOKU Registration')
@section('content')
    @php
        $options = [
            'relationship' => App\Models\BppokuRegistration::RELATIONSHIPS,
            'state' => App\Models\User::STATES,
            'gender' => ['male', 'female'],
            'oku_category' => App\Models\BppokuRegistration::OKU_CATEGORIES,
        ];
        $val = fn ($k) => old($k, $data[$k] ?? '');
    @endphp
    <h1>BPPOKU Registration</h1>
    <div class="notice notice-info">Prototype form: details are saved in AESS only and are not sent to any ministry or JKM.</div>
    <ol class="steps">
        @foreach ($steps as $i => $s)<li class="{{ $i < $step ? 'on' : '' }}"><span>{{ $i + 1 }}</span>{{ $s }}</li>@endforeach
    </ol>
    @foreach ($errors->all() as $err)<div class="notice notice-error">{{ $err }}</div>@endforeach

    <section class="panel">
    @if ($step === 4)
        <h2>Saved</h2><p>Your child has been added. Status: saved in AESS, not submitted to the government.</p>
        <a class="btn" href="{{ route('profile.edit') }}">Back to My Children</a>
    @else
        <form method="POST" action="{{ route('bppoku.store', ['step' => $step]) }}" novalidate>
            @csrf
            @if ($step === 1)
                <h2>Parent / Caregiver Information</h2>
                <div class="row-2">
                @foreach ($labels as $k => $label)
                    @if ($k === 'name')
                        </div>
                        <h2>Next of Kin Information</h2><p class="muted">Someone other than you whom we can contact about your child.</p>
                        <div class="row-2">
                            <div class="field"><label for="kin_name">{{ $kinLabels['kin_name'] }}</label>
                                <input id="kin_name" name="kin_name" type="text" maxlength="100" value="{{ $val('kin_name') }}" required></div>
                            <div class="field"><label for="kin_relationship">{{ $kinLabels['kin_relationship'] }}</label>
                                <select id="kin_relationship" name="kin_relationship" required><option value="">Select</option>
                                @foreach (App\Models\NextOfKin::RELATIONSHIPS as $r)<option @selected($val('kin_relationship') === $r)>{{ $r }}</option>@endforeach</select></div>
                            <div class="field"><label for="kin_ic">{{ $kinLabels['kin_ic'] }}</label>
                                <input id="kin_ic" name="kin_ic" type="text" maxlength="20" value="{{ $val('kin_ic') }}" required></div>
                            <div class="field"><label for="kin_phone">{{ $kinLabels['kin_phone'] }}</label>
                                <input id="kin_phone" name="kin_phone" type="tel" maxlength="20" placeholder="012-3456789" value="{{ $val('kin_phone') }}" required></div>
                        </div>
                        <div class="field"><label for="kin_address">{{ $kinLabels['kin_address'] }}</label>
                            <textarea id="kin_address" name="kin_address" rows="2" maxlength="255" required>{{ $val('kin_address') }}</textarea></div>
                        <h2>Child Information</h2><p class="muted">Age must be 18 to 24 months.</p><div class="row-2">
                    @endif
                    <div class="field @error($k) has-error @enderror"><label for="{{ $k }}">{{ $label }}</label>
                    @if (isset($options[$k]))
                        <select id="{{ $k }}" name="{{ $k }}" required><option value="">Select</option>
                        @foreach ($options[$k] as $o)<option value="{{ $o }}" @selected($val($k) === $o)>{{ ucfirst($o) }}</option>@endforeach</select>
                    @else
                        <input id="{{ $k }}" name="{{ $k }}" type="{{ $k === 'date_of_birth' ? 'date' : ($k === 'email' ? 'email' : 'text') }}" value="{{ $val($k) }}" required>
                    @endif</div>
                @endforeach
                </div>
            @elseif ($step === 2)
                <h2>Documents</h2><p class="muted">Tick the documents you have ready. You can upload copies later from the child's profile.</p>
                @foreach (App\Models\BppokuRegistration::DOCUMENTS as $d)
                    <p><label><input type="checkbox" name="documents[]" value="{{ $d }}" @checked(in_array($d, $data['documents'] ?? [], true))> {{ $d }}</label></p>
                @endforeach
            @else
                <h2>Review</h2>
                <dl class="facts">
                    @foreach ($labels as $k => $label)<dt>{{ $label }}</dt><dd>{{ $k === 'gender' ? ucfirst($data[$k]) : $data[$k] }}</dd>@endforeach
                    @foreach ($kinLabels as $k => $label)<dt>Next of kin: {{ lcfirst($label) }}</dt><dd>{{ $data[$k] ?? '' }}</dd>@endforeach
                    <dt>Documents ready</dt><dd>{{ implode(', ', $data['documents']) ?: 'None' }}</dd>
                </dl>
            @endif
            <div class="actions">
                <a class="btn btn-ghost" href="{{ $step === 1 ? route('profile.edit') : route('bppoku.create', ['step' => $step - 1]) }}">{{ $step === 1 ? 'Cancel' : 'Back' }}</a>
                <button class="btn">{{ $step === 3 ? 'Save registration' : 'Continue' }}</button>
            </div>
        </form>
    @endif
    </section>
@endsection
