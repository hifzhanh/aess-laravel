@extends('layouts.app')
@section('title', 'Screening')
@section('content')
    <h1>M-CHAT-R Screening</h1>
    <p class="muted">Answer about {{ $child->name }}'s usual behaviour.</p>
    <p class="count">{{ $number }} / 20</p>
    <progress max="20" value="{{ $number }}"></progress>
    <form method="POST" action="{{ route('screening.answer', [$record, $number]) }}">
        @csrf
        <fieldset class="panel">
            <legend class="chip">Question {{ $number }}</legend>
            @if ($question->domain)<span class="chip">{{ $question->domain }}</span>@endif
            <p class="question">{{ $question->question_text }}</p>
            <div class="segmented {{ $number < 20 ? 'auto-next' : '' }}">
                <input type="radio" id="y" name="answer" value="Yes" required @checked($previous === 'Yes')><label for="y">Yes</label>
                <input type="radio" id="n" name="answer" value="No" @checked($previous === 'No')><label for="n">No</label>
            </div>
        </fieldset>
        <div class="actions">
            <a class="btn btn-ghost" href="{{ route('screening.index') }}">Cancel</a>
            @if ($number > 1)<a class="btn btn-ghost" href="{{ route('screening.question', [$record, $number - 1]) }}">Previous</a>@endif
            <button class="btn">{{ $number < 20 ? 'Next question' : 'See result' }}</button>
        </div>
    </form>
    <nav class="numbers">
        @for ($n = 1; $n <= min(20, $answered + 1); $n++)
            <a class="{{ $n === $number ? 'on' : '' }}" href="{{ route('screening.question', [$record, $n]) }}">{{ $n }}</a>
        @endfor
    </nav>
@endsection
