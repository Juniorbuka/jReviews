@php
    $jrRating = isset($rating) ? (float) $rating : 0.0;
    $jrMax = max(1, (int) config('jevo.jreviews.max_rate', 5));
    $jrPercent = isset($relrating)
        ? (float) $relrating
        : round(min(100.0, max(0.0, ($jrRating / $jrMax) * 100.0)), 2);
@endphp
<span class="jreviews-stars" role="img" aria-label="{{ number_format($jrRating, 1) }} / {{ $jrMax }}">
    <span class="jreviews-stars__base" aria-hidden="true">
        @for ($i = 1; $i <= $jrMax; $i++)
            @svg('tabler-star', 'jreviews-stars__svg', ['width' => 18, 'height' => 18])
        @endfor
    </span>
    <span class="jreviews-stars__fill" style="width: {{ $jrPercent }}%;" aria-hidden="true">
        @for ($i = 1; $i <= $jrMax; $i++)
            @svg('tabler-star-filled', 'jreviews-stars__svg', ['width' => 18, 'height' => 18])
        @endfor
    </span>
</span>
