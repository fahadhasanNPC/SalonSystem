@props(['rating' => 0, 'count' => null])
@php($rating = (float) $rating)
<span class="stars" @if ($rating) aria-label="{{ number_format($rating, 1) }} out of 5" @endif>
    <span class="stars__icons" style="--pct: {{ max(0, min(100, ($rating / 5) * 100)) }}%" aria-hidden="true">★★★★★</span>
    <span>{{ $rating ? number_format($rating, 1) : 'New' }}</span>
    @if ($count !== null && $rating)
        <span class="stars__count">({{ $count }})</span>
    @endif
</span>
