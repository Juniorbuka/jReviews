@php
    $jrRid = (int) ($rid ?? 0);
    $jrToken = $token ?? app(\Jevo\JReviews\JReviewsService::class)->issueToken($jrRid);
    $jrHoneypot = (string) config('jevo.jreviews.honeypot', 'website');
    $jrRequireEmail = (bool) config('jevo.jreviews.require_email', false);
    $jrTurnstileKey = trim((string) config('jevo.jreviews.turnstile.site_key', ''));
@endphp
<form method="post"
      action="{{ route('jReviews.submit', ['rid' => $jrRid]) }}"
      class="jreviews-form"
      data-jreviews-form
      data-jreviews-token-url="{{ route('jReviews.token', ['rid' => $jrRid]) }}"
      novalidate>
    @csrf
    <input type="hidden" name="_jreviews_token" value="{{ $jrToken }}">

    <div class="jreviews-form__status" data-jreviews-status role="status" aria-live="polite" hidden></div>

    <div class="jreviews-form__row">
        <div class="jreviews-form__field">
            <label for="jreviews-name-{{ $jrRid }}">{{ __('jReviews::frontend.label_name') }} *</label>
            <input type="text" id="jreviews-name-{{ $jrRid }}" name="name" maxlength="120" required
                   autocomplete="name" placeholder="{{ __('jReviews::frontend.placeholder_name') }}">
        </div>
        <div class="jreviews-form__field">
            <label for="jreviews-email-{{ $jrRid }}">
                {{ __('jReviews::frontend.label_email') }}@if ($jrRequireEmail) *@endif
            </label>
            <input type="email" id="jreviews-email-{{ $jrRid }}" name="email" maxlength="160"
                   @if ($jrRequireEmail) required @endif
                   autocomplete="email" placeholder="{{ __('jReviews::frontend.placeholder_email') }}">
        </div>
    </div>

    <div class="jreviews-form__field">
        <span class="jreviews-form__label">{{ __('jReviews::frontend.label_rate') }} *</span>
        <div class="jreviews-star-picker" role="radiogroup" aria-label="{{ __('jReviews::frontend.label_rate') }}">
            @for ($i = 5; $i >= 1; $i--)
                <input type="radio" id="jreviews-rate-{{ $jrRid }}-{{ $i }}" name="rate" value="{{ $i }}" aria-label="{{ $i }} / 5" @checked($i === 5)>
                <label for="jreviews-rate-{{ $jrRid }}-{{ $i }}" title="{{ $i }} / 5">
                    <span class="visually-hidden" style="position:absolute;width:1px;height:1px;overflow:hidden;clip:rect(0,0,0,0);white-space:nowrap;">{{ $i }} / 5</span>
                    @svg('tabler-star-filled', 'jreviews-star-picker__svg', ['width' => 26, 'height' => 26, 'aria-hidden' => 'true'])
                </label>
            @endfor
        </div>
    </div>

    <div class="jreviews-form__field">
        <label for="jreviews-text-{{ $jrRid }}">{{ __('jReviews::frontend.label_review') }} *</label>
        <textarea id="jreviews-text-{{ $jrRid }}" name="review" rows="5" maxlength="5000" required
                  placeholder="{{ __('jReviews::frontend.placeholder_review') }}"></textarea>
    </div>

    @if ($jrHoneypot !== '')
        <div style="position:absolute;left:-9999px;width:1px;height:1px;overflow:hidden;" aria-hidden="true">
            <label for="jreviews-hp-{{ $jrRid }}">Website</label>
            <input type="text" id="jreviews-hp-{{ $jrRid }}" name="{{ $jrHoneypot }}" tabindex="-1" autocomplete="off">
        </div>
    @endif

    @if ($jrTurnstileKey !== '')
        <div class="cf-turnstile" data-sitekey="{{ $jrTurnstileKey }}"></div>
        @once
            <script src="https://challenges.cloudflare.com/turnstile/v0/api.js" async defer></script>
        @endonce
    @endif

    <button type="submit" class="jreviews-form__submit">{{ __('jReviews::frontend.btn_submit') }}</button>
</form>
