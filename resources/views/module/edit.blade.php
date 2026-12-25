@include('jReviews::module.styles')
@php($mgrUrl = defined('MODX_MANAGER_URL') ? MODX_MANAGER_URL : '/manager/')
<main class="jr-admin">
    <header class="jr-heading">
        <span class="jr-heading__icon" aria-hidden="true">@svg('tabler-star', '', ['width' => 24, 'height' => 24])</span>
        <div>
            <h1>{{ __('jReviews::module.edit_title', ['id' => $item->id]) }}</h1>
            <p>
                @if ($item->resource)
                    {{ $item->resource->pagetitle }} (#{{ $item->rid }})
                @else
                    #{{ $item->rid }}
                @endif
            </p>
        </div>
    </header>

    @if ($errors->any())
        <div class="jr-alert">
            @foreach ($errors->all() as $err)
                <div>{{ $err }}</div>
            @endforeach
        </div>
    @endif

    <div class="jr-form-card">
        <form method="post" action="{{ route('jReviews.manager.update', ['review' => $item->id]) }}">
            @csrf
            <input type="hidden" name="rid" value="{{ old('rid', $item->rid) }}">

            <div class="jr-field-row">
                <div class="jr-field">
                    <label>{{ __('jReviews::module.col_resource') }}</label>
                    <div class="jr-resource-box">
                        <a href="{{ $mgrUrl }}index.php?a=27&id={{ $item->rid }}" target="main">
                            @svg('tabler-file-text', '', ['width' => 16, 'height' => 16, 'aria-hidden' => 'true'])
                            <span>{{ $item->resource ? $item->resource->pagetitle : ('#' . $item->rid) }}</span>
                        </a>
                        <span class="jr-muted">#{{ $item->rid }}</span>
                    </div>
                </div>
                <div class="jr-field">
                    <label for="jr-rate">{{ __('jReviews::module.field_rate') }}</label>
                    <select id="jr-rate" name="rate" class="jr-select" style="width: 100%;" required>
                        @for ($i = 5; $i >= 1; $i--)
                            <option value="{{ $i }}" @selected((int) old('rate', $item->rate) === $i)>
                                {{ $i }} / 5 {{ str_repeat('★', $i) }}
                            </option>
                        @endfor
                    </select>
                </div>
            </div>

            <div class="jr-field-row">
                <div class="jr-field">
                    <label for="jr-name">{{ __('jReviews::module.field_name') }}</label>
                    <input type="text" id="jr-name" name="name" class="jr-input" style="width: 100%;" maxlength="120"
                           value="{{ old('name', $item->name) }}" required>
                </div>
                <div class="jr-field">
                    <label for="jr-email">{{ __('jReviews::module.field_email') }}</label>
                    <input type="email" id="jr-email" name="email" class="jr-input" style="width: 100%;" maxlength="160"
                           value="{{ old('email', $item->email) }}">
                </div>
            </div>

            <div class="jr-field">
                <label for="jr-review">{{ __('jReviews::module.field_review') }}</label>
                <textarea id="jr-review" name="review" class="jr-textarea" maxlength="5000" required>{{ old('review', $item->review) }}</textarea>
            </div>

            <div class="jr-field">
                <label for="jr-reply">{{ __('jReviews::module.field_reply') }}</label>
                <textarea id="jr-reply" name="reply" class="jr-textarea" maxlength="5000"
                          placeholder="{{ __('jReviews::module.field_reply_placeholder') }}">{{ old('reply', $item->reply) }}</textarea>
            </div>

            <div class="jr-field">
                <label class="jr-check">
                    <input type="checkbox" name="active" value="1" @checked((bool) old('active', $item->active))>
                    <span>{{ __('jReviews::module.field_active') }}</span>
                </label>
            </div>

            <div class="jr-actions" style="margin-top: 20px;">
                <button type="submit" class="jr-btn jr-btn--primary">
                    @svg('tabler-device-floppy', '', ['width' => 16, 'height' => 16, 'aria-hidden' => 'true'])
                    <span>{{ __('jReviews::module.btn_save') }}</span>
                </button>
                <a href="{{ route('jReviews.manager.index') }}" class="jr-btn jr-btn--ghost">
                    @svg('tabler-arrow-left', '', ['width' => 16, 'height' => 16, 'aria-hidden' => 'true'])
                    <span>{{ __('jReviews::module.btn_back') }}</span>
                </a>
            </div>
        </form>
    </div>
</main>
