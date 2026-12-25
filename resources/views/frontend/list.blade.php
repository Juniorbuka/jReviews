@php
    $jrSummary = $summary ?? ['total' => 0, 'rating' => 0.0, 'relrating' => 0.0];
@endphp
<div class="jreviews-list-wrap" data-jreviews-list>
    <div class="jreviews-summary">
        @include('jReviews::frontend.stars', [
            'rating' => $jrSummary['rating'] ?? 0,
            'relrating' => $jrSummary['relrating'] ?? 0,
        ])
        <strong class="jreviews-summary__score">{{ number_format((float) ($jrSummary['rating'] ?? 0), 1) }}</strong>
        <span class="jreviews-summary__count">
            ({{ (int) ($jrSummary['total'] ?? 0) }} {{ __('jReviews::frontend.reviews_count') }})
        </span>
    </div>

    @if ($reviews->isEmpty())
        <p class="jreviews-empty">{{ __('jReviews::frontend.empty') }}</p>
    @else
        <div class="jreviews-items">
            @foreach ($reviews as $review)
                <article class="jreviews-card">
                    <header class="jreviews-card__head">
                        <strong class="jreviews-card__author">{{ $review->name }}</strong>
                        <time class="jreviews-card__date" datetime="{{ $review->created_at?->toIso8601String() }}">
                            {{ $review->created_at?->format('d.m.Y') }}
                        </time>
                    </header>
                    <div class="jreviews-card__rating">
                        @include('jReviews::frontend.stars', [
                            'rating' => $review->rate,
                            'relrating' => $review->relrating,
                        ])
                    </div>
                    <p class="jreviews-card__text">{!! nl2br(e($review->review)) !!}</p>
                    @if (!empty($review->reply))
                        <div class="jreviews-card__reply">
                            <strong>{{ __('jReviews::frontend.official_reply') }}</strong>
                            <p>{!! nl2br(e($review->reply)) !!}</p>
                        </div>
                    @endif
                </article>
            @endforeach
        </div>

        @if (method_exists($reviews, 'hasPages') && $reviews->hasPages())
            <div class="jreviews-pagination">{{ $reviews->links() }}</div>
        @endif
    @endif
</div>
