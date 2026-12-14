@extends('layouts.app')
@section('title', 'Screening result')
@section('content')
    <h1>Screening Result</h1>
    <p class="muted">{{ $record->child->name }}'s M-CHAT-R screening is complete.</p>
    <section class="panel score-row">
        <div class="gauge">
            <svg viewBox="0 0 120 66" aria-hidden="true">
                <path d="M10 60A50 50 0 0 1 110 60" fill="none" stroke="#dcebea" stroke-width="12"/>
                <path d="M10 60A50 50 0 0 1 110 60" fill="none" stroke="#5bb98c" stroke-width="12" pathLength="20" stroke-dasharray="{{ $result->total_score }} 20"/>
            </svg>
            <strong>{{ $result->total_score }} / 20</strong><br>Total score
        </div>
        <div>Risk level<br><span class="risk risk-{{ $result->cssClass() }}">{{ $result->label() }}</span></div>
    </section>
    <section class="panel advice"><h2>Recommendation</h2><p>{{ $result->recommendation }}</p><p class="muted">This result is not a diagnosis. Talk to a doctor if you are worried.</p></section>

    @if ($details)
        <section class="panel"><h2>Your answers</h2><ol>
            @foreach ($questions as $q)
                @php $a = $answers[$q->question_number] ?? '-'; @endphp
                <li>{{ $q->question_text }}: <strong>{{ $a }}</strong>@if ($q->isRisk($a)) <span class="chip chip-sun">Counts towards score</span>@endif</li>
            @endforeach
        </ol></section>
    @endif

    @if ($domains)
        <section class="panel"><h2>Domain Breakdown</h2>
            @foreach ($domains as $d => [$failed, $total])
                <p>{{ $d }}: {{ $failed }}/{{ $total }} counted<br><meter min="0" max="{{ $total }}" value="{{ $failed }}"></meter></p>
            @endforeach
        </section>
    @endif

    <div class="actions">
        <a class="btn" href="{{ route('screening.index') }}">New Screening</a>
        <a class="btn" href="{{ route('report.index') }}">Generate Report</a>
        <a class="btn btn-ghost" href="{{ route('screening.result', [$record, 'details' => 1]) }}">View details</a>
        <a class="btn btn-ghost" href="{{ route('dashboard') }}">Back to dashboard</a>
    </div>
@endsection
