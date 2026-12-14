{{-- Coloured chips for a child's profile and BPPOKU status (classes from style.css). --}}
@props(['child', 'labels' => false])
<span class="chip st-{{ strtolower($child->profile_status) }}">{{ $labels ? 'Profile: ' : '' }}{{ $child->profile_status }}</span>
<span class="chip bp-{{ Str::slug($child->bppoku_status) }}">{{ $labels ? 'BPPOKU: ' : '' }}{{ $child->bppoku_status }}</span>
