@extends('layouts.app')
@section('title', 'Reporting & Analysis')
@push('head')<style>@media print{.side,.userbar,.btn,.actions,.filters{display:none}.shell,.split{display:block}}</style>@endpush
@section('content')
    @php $colors = ['High Risk' => '#f43f5e', 'Medium Risk' => '#f97316', 'Low Risk' => '#22c55e']; $total = $rows->count(); @endphp
    <h1>Reporting &amp; Analysis</h1>
    <p class="muted">{{ $parent ? "Your children's screening data and reports" : 'Anonymous screening totals' }}</p>
    <p class="muted">Demo questions: figures are for testing only.</p>
    <div class="actions">
        @foreach ($ranges as $v => $l)
            <a class="btn btn-sm {{ $v === $range ? '' : 'btn-ghost' }}" href="{{ route('report.index', ['range' => $v]) }}">{{ $l }}</a>
        @endforeach
        <button type="button" class="btn btn-sm" onclick="window.print()">Export PDF</button>
    </div>

    <div class="stats">
        @foreach ($stats as [$l, $v, $sub])<div class="panel stat">{{ $l }}<strong>{{ $v }}</strong>{{ $sub }}</div>@endforeach
    </div>

    <div class="split">
        <section class="panel"><h2>Monthly Screening Activity</h2>
            <p class="muted">Screenings (green), positive (red), follow-up (purple)</p>
            @php $max = max(1, ...array_column(array_values($months), 1)); $w = 400 / count($months); $i = 0; @endphp
            <svg viewBox="0 0 400 180" width="100%" role="img" aria-label="Monthly activity">
                @foreach ($months as [$label, $a, $b, $c])
                    @foreach ([[$a, '#2a7d6f'], [$b, '#f43f5e'], [$c, '#a17bff']] as $j => [$v, $col])
                        @php $h = $v / $max * 140; $bw = min(18, $w / 4); @endphp
                        <rect x="{{ $i * $w + $w / 8 + $j * $bw }}" y="{{ 155 - $h }}" width="{{ $bw - 2 }}" height="{{ $h }}" rx="3" fill="{{ $col }}"><title>{{ "$label: $v" }}</title></rect>
                    @endforeach
                    <text x="{{ $i * $w + $w / 2 }}" y="173" font-size="11" text-anchor="middle">{{ $label }} ({{ $a }})</text>
                    @php $i++; @endphp
                @endforeach
            </svg>
        </section>
        <section class="panel"><h2>Risk Distribution</h2>
            <svg viewBox="0 0 42 42" width="160" role="img" aria-label="Risk distribution">
                <circle cx="21" cy="21" r="15.9" fill="none" stroke="#e2e8f0" stroke-width="7"/>
                @php $offset = 25; @endphp
                @foreach ($risk as $k => $v)
                    @php $pct = $total ? $v / $total * 100 : 0; @endphp
                    @if ($pct)
                        <circle cx="21" cy="21" r="15.9" fill="none" stroke="{{ $colors[$k] }}" stroke-width="7" pathLength="100" stroke-dasharray="{{ $pct }} {{ 100 - $pct }}" stroke-dashoffset="{{ $offset }}"/>
                        @php $offset -= $pct; @endphp
                    @endif
                @endforeach
            </svg>
            @foreach ($risk as $k => $v)<p><span style="color:{{ $colors[$k] }}">&#9679;</span> {{ $k }}: <b>{{ $v }}</b></p>@endforeach
        </section>
    </div>

    <div class="split">
        <section class="panel"><h2>Screening by Age Group</h2>
            <p class="muted">Total (green) and positive (red)</p>
            @php $max = max(1, ...array_column(array_values($ages), 0)); @endphp
            <svg viewBox="0 0 400 170" width="100%" role="img" aria-label="Age groups">
                @foreach ([0 => '#2a7d6f', 1 => '#f43f5e'] as $col => $c)
                    @php $pts = []; $x = 30; foreach ($ages as $v) { $pts[] = [$x, 140 - $v[$col] / $max * 125]; $x += 170; } @endphp
                    <polyline points="{{ implode(' ', array_map(fn ($p) => "$p[0],$p[1]", $pts)) }}" fill="none" stroke="{{ $c }}" stroke-width="3"/>
                    @foreach ($pts as [$px, $py])<circle cx="{{ $px }}" cy="{{ $py }}" r="4" fill="{{ $c }}"/>@endforeach
                @endforeach
                @php $x = 30; @endphp
                @foreach ($ages as $g => $v)
                    <text x="{{ $x }}" y="163" font-size="10" text-anchor="middle">{{ $g }} ({{ $v[0] }}/{{ $v[1] }})</text>
                    @php $x += 170; @endphp
                @endforeach
            </svg>
        </section>
        <section class="panel"><h2>Domain Failure Rates</h2>
            @forelse ($domainRates as $d => $rate)
                <p>{{ $d }}: <b>{{ $rate }}%</b><br><meter min="0" max="100" value="{{ $rate }}"></meter></p>
            @empty
                <p>No domain mapping for these questions.</p>
            @endforelse
        </section>
    </div>

    @if ($parent)
        <section class="panel table-wrap"><h2>Individual Reports</h2>
            <form class="filters"><input type="hidden" name="range" value="{{ $range }}">
                <select name="risk" aria-label="Risk level"><option value="">All risk levels</option>
                    @foreach ($risk as $k => $v)<option @selected($filter === $k)>{{ $k }}</option>@endforeach</select>
                <button class="btn btn-sm">Filter</button></form>
            <table class="kid-table"><thead><tr><th>Child</th><th>Date</th><th>Screening type</th><th>Risk level</th><th>Actions</th></tr></thead><tbody>
                @foreach ($rows as $s)
                    @continue($filter !== '' && $filter !== $s->label())
                    <tr><td>{{ $s->screeningRecord->child->name }}</td><td>{{ $s->screening_date->format('j M Y') }}</td><td>Demo</td>
                        <td><span class="chip risk-{{ $s->cssClass() }}">{{ $s->label() }}</span></td>
                        <td><a href="{{ route('screening.result', $s->screening_record_id) }}">View</a> · <a href="{{ route('report.download', $s) }}">Download</a></td></tr>
                @endforeach
            </tbody></table>
            @if ($rows->isEmpty())<p class="muted">No screenings in this period.</p>@endif
        </section>
    @endif
@endsection
