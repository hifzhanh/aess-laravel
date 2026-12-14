@extends('layouts.app')
@section('title', 'Screening')
@section('content')
    <h1>Autism Screening</h1>
    <p class="muted">M-CHAT-R format screening for toddlers.</p>
    <div class="split">
        <section class="panel"><h2>Start New Screening</h2>
            <form method="POST" action="{{ route('screening.start') }}">
                @csrf
                <div class="field"><label for="kid">Select child</label>
                    <select id="kid" name="child_id" required><option value="">Choose a child</option>
                        @foreach ($children as $c)
                            <option value="{{ $c->id }}" @disabled(! $c->isMchatEligible())>{{ $c->name }} ({{ $c->formatAge() }})</option>
                        @endforeach
                    </select></div>
                <div class="panel advice"><b>About M-CHAT-R</b><p>The Modified Checklist for Autism in Toddlers, Revised, is a screening tool validated for ages 16 to 30 months. AESS offers screening at 18 to 24 months. It is not a diagnosis.</p></div>
                <button class="btn">Begin Screening</button>
            </form>
        </section>
        <section class="panel"><h2>Screening Domains</h2>
            @forelse ($domains as $d => $n)
                <p><b>{{ $d }}</b><br>{{ $n }} questions</p>
            @empty
                <p>20 questions.</p>
            @endforelse
        </section>
    </div>
    <section class="panel"><h2>Recent Screenings</h2>
        @forelse ($history as $h)
            <a class="kid" href="{{ route('screening.result', $h->screening_record_id) }}">
                <span class="kid-info"><strong>{{ $h->screeningRecord->child->name }}</strong><span class="muted">{{ $h->screening_date->format('j M Y') }} · score {{ $h->total_score }}/20</span></span>
                <span class="chip risk-{{ $h->cssClass() }}">{{ $h->label() }}</span></a>
        @empty
            <p>No screenings yet.</p>
        @endforelse
    </section>
@endsection
