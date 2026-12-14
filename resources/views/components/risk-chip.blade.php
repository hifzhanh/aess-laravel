@props(['result'])
@if ($result)
    <span class="chip risk-{{ strtolower($result->risk_level) }}">{{ $result->risk_level }} Risk</span>
@else
    <span class="muted">None yet</span>
@endif
