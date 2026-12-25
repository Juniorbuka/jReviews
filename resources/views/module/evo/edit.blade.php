@extends('jReviews::module.evo.layout')

@php
    $t = static fn (string $key, array $replace = []): string => __('jReviews::module.' . $key, $replace, $uiLocale);
    $mgrUrl = defined('MODX_MANAGER_URL') ? MODX_MANAGER_URL : '/manager/';
@endphp

@section('title', $t('edit_title', ['id' => $item->id]))

@section('content')
    <a href="{{ route('jReviews.manager.index') }}" class="evo-ui-jreviews__back">
        @svg('tabler-arrow-left', '', ['width' => 16, 'height' => 16, 'aria-hidden' => 'true'])
        <span>{{ $t('btn_back') }}</span>
    </a>

    <header class="evo-ui-jreviews__header">
        <div>
            <h1>{{ $t('edit_title', ['id' => $item->id]) }}</h1>
            <p>
                @if ($item->resource)
                    {{ $item->resource->pagetitle }} (#{{ $item->rid }})
                @else
                    #{{ $item->rid }}
                @endif
            </p>
        </div>
        <span class="evo-ui-jreviews__header-icon" aria-hidden="true">@svg('tabler-star', '', ['width' => 22, 'height' => 22])</span>
    </header>

    @if ($errors->any())
        <div class="evo-ui-jreviews__notice evo-ui-jreviews__notice--error" role="alert">
            @foreach ($errors->all() as $err)
                <div>{{ $err }}</div>
            @endforeach
        </div>
    @endif

    <div class="evo-ui-jreviews__form-card">
        <form method="post" action="{{ route('jReviews.manager.update', ['review' => $item->id]) }}">
            @csrf
            <input type="hidden" name="rid" value="{{ old('rid', $item->rid) }}">

            <div class="evo-ui-jreviews__field-row">
                <div class="evo-ui-jreviews__field">
                    <label>{{ $t('col_resource') }}</label>
                    <div class="evo-ui-jreviews__resource-box">
                        <a href="{{ $mgrUrl }}index.php?a=27&id={{ $item->rid }}" target="main">
                            @svg('tabler-file-text', '', ['width' => 16, 'height' => 16, 'aria-hidden' => 'true'])
                            <span>{{ $item->resource ? $item->resource->pagetitle : ('#' . $item->rid) }}</span>
                        </a>
                        <span class="evo-ui-jreviews__muted">#{{ $item->rid }}</span>
                    </div>
                </div>
                <div class="evo-ui-jreviews__field">
                    <label for="jr-evo-rate">{{ $t('field_rate') }}</label>
                    <select id="jr-evo-rate" name="rate" class="evo-ui-jreviews__select" required>
                        @for ($i = 5; $i >= 1; $i--)
                            <option value="{{ $i }}" @selected((int) old('rate', $item->rate) === $i)>
                                {{ $i }} / 5 {{ str_repeat('★', $i) }}
                            </option>
                        @endfor
                    </select>
                </div>
            </div>

            <div class="evo-ui-jreviews__field-row">
                <div class="evo-ui-jreviews__field">
                    <label for="jr-evo-name">{{ $t('field_name') }}</label>
                    <input type="text" id="jr-evo-name" name="name" class="evo-ui-input" maxlength="120"
                           value="{{ old('name', $item->name) }}" required>
                </div>
                <div class="evo-ui-jreviews__field">
                    <label for="jr-evo-email">{{ $t('field_email') }}</label>
                    <input type="email" id="jr-evo-email" name="email" class="evo-ui-input" maxlength="160"
                           value="{{ old('email', $item->email) }}">
                </div>
            </div>

            <div class="evo-ui-jreviews__field">
                <label for="jr-evo-review">{{ $t('field_review') }}</label>
                <textarea id="jr-evo-review" name="review" class="evo-ui-textarea" maxlength="5000" required>{{ old('review', $item->review) }}</textarea>
            </div>

            <div class="evo-ui-jreviews__field">
                <label for="jr-evo-reply">{{ $t('field_reply') }}</label>
                <textarea id="jr-evo-reply" name="reply" class="evo-ui-textarea" maxlength="5000"
                          placeholder="{{ $t('field_reply_placeholder') }}">{{ old('reply', $item->reply) }}</textarea>
            </div>

            <div class="evo-ui-jreviews__field">
                <label class="evo-ui-jreviews__check">
                    <input type="checkbox" name="active" value="1" @checked((bool) old('active', $item->active))>
                    <span>{{ $t('field_active') }}</span>
                </label>
            </div>

            <div class="evo-ui-jreviews__actions" style="margin-top: 18px;">
                <button type="submit" class="evo-ui-btn evo-ui-btn--primary">
                    @svg('tabler-device-floppy', '', ['width' => 16, 'height' => 16, 'aria-hidden' => 'true'])
                    <span>{{ $t('btn_save') }}</span>
                </button>
                <a href="{{ route('jReviews.manager.index') }}" class="evo-ui-btn">
                    @svg('tabler-arrow-left', '', ['width' => 16, 'height' => 16, 'aria-hidden' => 'true'])
                    <span>{{ $t('btn_back') }}</span>
                </a>
            </div>
        </form>
    </div>
@endsection
