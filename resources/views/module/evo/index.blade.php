@extends('jReviews::module.evo.layout')

@php
    $t = static fn (string $key, array $replace = []): string => __('jReviews::module.' . $key, $replace, $uiLocale);
    $mgrUrl = defined('MODX_MANAGER_URL') ? MODX_MANAGER_URL : '/manager/';
@endphp

@section('title', $t('title'))

@section('content')
    <header class="evo-ui-jreviews__header">
        <div>
            <h1>{{ $t('title') }}</h1>
            <p>{{ $t('subtitle') }}</p>
        </div>
        <span class="evo-ui-jreviews__header-icon" aria-hidden="true">@svg('tabler-star', '', ['width' => 22, 'height' => 22])</span>
    </header>

    @if (session('status'))
        <div class="evo-ui-jreviews__notice" role="status">{{ session('status') }}</div>
    @endif

    <nav class="evo-ui-jreviews__tabs" aria-label="{{ $t('filter_status') }}">
        <a class="evo-ui-jreviews__tab {{ $filters['status'] === 'all' ? 'is-active' : '' }}"
           href="{{ route('jReviews.manager.index', array_filter(['q' => $filters['q'], 'rid' => $filters['rid']])) }}">
            <span>{{ $t('tab_all') }}</span>
            <span class="evo-ui-jreviews__tab-badge">{{ $counts['all'] }}</span>
        </a>
        <a class="evo-ui-jreviews__tab {{ $filters['status'] === 'pending' ? 'is-active' : '' }}"
           href="{{ route('jReviews.manager.index', array_filter(['status' => 'pending', 'q' => $filters['q'], 'rid' => $filters['rid']])) }}">
            <span>{{ $t('tab_pending') }}</span>
            <span class="evo-ui-jreviews__tab-badge">{{ $counts['pending'] }}</span>
        </a>
        <a class="evo-ui-jreviews__tab {{ $filters['status'] === 'active' ? 'is-active' : '' }}"
           href="{{ route('jReviews.manager.index', array_filter(['status' => 'active', 'q' => $filters['q'], 'rid' => $filters['rid']])) }}">
            <span>{{ $t('tab_active') }}</span>
            <span class="evo-ui-jreviews__tab-badge">{{ $counts['active'] }}</span>
        </a>
    </nav>

    <form method="get" action="{{ route('jReviews.manager.index') }}" class="evo-ui-jreviews__filters">
        @if ($filters['status'] !== 'all')
            <input type="hidden" name="status" value="{{ $filters['status'] }}">
        @endif
        <label class="evo-ui-jreviews__search">
            <span>{{ $t('col_review') }}</span>
            <input type="search" name="q" class="evo-ui-input" value="{{ $filters['q'] }}"
                   placeholder="{{ $t('search_placeholder') }}">
        </label>
        <label style="width: 130px;">
            <span>{{ $t('resource_id_placeholder') }}</span>
            <input type="number" name="rid" class="evo-ui-input" min="1" value="{{ $filters['rid'] ?? '' }}"
                   placeholder="#ID">
        </label>
        <button type="submit" class="evo-ui-btn evo-ui-btn--primary">{{ $t('filter_apply') }}</button>
        @if ($filters['q'] !== '' || !empty($filters['rid']) || $filters['status'] !== 'all')
            <a href="{{ route('jReviews.manager.index') }}" class="evo-ui-btn">{{ $t('filter_reset') }}</a>
        @endif
    </form>

    <div class="evo-ui-jreviews__surface">
        @if ($items->isEmpty())
            <div class="evo-ui-jreviews__empty">{{ $t('empty') }}</div>
        @else
            <form method="post" action="{{ route('jReviews.manager.bulk') }}">
                @csrf
                <div class="evo-ui-jreviews__table-wrap">
                    <table class="evo-ui-jreviews__table">
                        <thead>
                            <tr>
                                <th style="width: 34px;"><input type="checkbox" id="jr-evo-select-all" aria-label="{{ $t('select_all') }}"></th>
                                <th>{{ $t('col_resource') }}</th>
                                <th>{{ $t('col_author') }}</th>
                                <th>{{ $t('col_rate') }}</th>
                                <th>{{ $t('col_review') }}</th>
                                <th>{{ $t('col_status') }}</th>
                                <th>{{ $t('col_date') }}</th>
                                <th style="width: 120px;">{{ $t('col_actions') }}</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($items as $item)
                                <tr>
                                    <td><input type="checkbox" name="ids[]" value="{{ $item->id }}" class="jr-evo-row-check"></td>
                                    <td>
                                        <a href="{{ $mgrUrl }}index.php?a=27&id={{ $item->rid }}"
                                           target="main"
                                           class="evo-ui-jreviews__res-link"
                                           title="#{{ $item->rid }}">
                                            <span>{{ $item->resource ? $item->resource->pagetitle : ('#' . $item->rid) }}</span>
                                            <span class="evo-ui-jreviews__res-id">#{{ $item->rid }}</span>
                                        </a>
                                    </td>
                                    <td>
                                        <strong>{{ $item->name }}</strong>
                                        @if ($item->email)
                                            <div class="evo-ui-jreviews__muted">{{ $item->email }}</div>
                                        @endif
                                    </td>
                                    <td>
                                        <span class="evo-ui-jreviews__stars" title="{{ $item->rate }}/5" aria-label="{{ $item->rate }}/5">
                                            @for ($s = 1; $s <= 5; $s++)
                                                @if ($s <= (int) $item->rate)
                                                    @svg('tabler-star-filled', 'evo-ui-jreviews__star--filled', ['width' => 15, 'height' => 15, 'aria-hidden' => 'true'])
                                                @else
                                                    @svg('tabler-star', 'evo-ui-jreviews__stars-empty', ['width' => 15, 'height' => 15, 'aria-hidden' => 'true'])
                                                @endif
                                            @endfor
                                        </span>
                                    </td>
                                    <td>
                                        <div class="evo-ui-jreviews__preview" title="{{ $item->review }}">
                                            <span class="evo-ui-jreviews__preview-icon" aria-hidden="true">
                                                @svg('tabler-message-2', '', ['width' => 16, 'height' => 16])
                                            </span>
                                            <span class="evo-ui-jreviews__preview-text">{{ \Illuminate\Support\Str::limit($item->review, 24) }}</span>
                                            @if (!empty($item->reply))
                                                <span class="evo-ui-jreviews__reply-icon" title="{{ $t('has_reply') }}">
                                                    @svg('tabler-corner-down-right', '', ['width' => 15, 'height' => 15, 'aria-hidden' => 'true'])
                                                </span>
                                            @endif
                                            <div class="evo-ui-jreviews__tooltip" role="tooltip">
                                                {{ $item->review }}
                                            </div>
                                        </div>
                                    </td>
                                    <td>
                                        <span class="evo-ui-jreviews__pill {{ $item->active ? 'evo-ui-jreviews__pill--active' : 'evo-ui-jreviews__pill--pending' }}">
                                            {{ $item->active ? $t('status_active') : $t('status_pending') }}
                                        </span>
                                    </td>
                                    <td class="evo-ui-jreviews__muted" style="white-space: nowrap;">
                                        {{ $item->created_at?->format('d.m.Y H:i') }}
                                    </td>
                                    <td>
                                        <div class="evo-ui-jreviews__actions">
                                            <a href="{{ route('jReviews.manager.edit', ['review' => $item->id]) }}"
                                               class="evo-ui-btn evo-ui-jreviews__icon-btn"
                                               title="{{ $t('btn_edit') }}"
                                               aria-label="{{ $t('btn_edit') }}">
                                                @svg('tabler-edit', '', ['width' => 16, 'height' => 16, 'aria-hidden' => 'true'])
                                            </a>
                                            <button type="submit" form="jr-evo-toggle-{{ $item->id }}"
                                                    class="evo-ui-btn evo-ui-jreviews__icon-btn"
                                                    title="{{ $item->active ? $t('btn_unpublish') : $t('btn_publish') }}"
                                                    aria-label="{{ $item->active ? $t('btn_unpublish') : $t('btn_publish') }}">
                                                @if ($item->active)
                                                    @svg('tabler-eye-off', '', ['width' => 16, 'height' => 16, 'aria-hidden' => 'true'])
                                                @else
                                                    @svg('tabler-check', '', ['width' => 16, 'height' => 16, 'aria-hidden' => 'true'])
                                                @endif
                                            </button>
                                            <button type="submit" form="jr-evo-delete-{{ $item->id }}"
                                                    class="evo-ui-btn evo-ui-btn--danger evo-ui-jreviews__icon-btn"
                                                    title="{{ $t('btn_delete') }}"
                                                    aria-label="{{ $t('btn_delete') }}"
                                                    onclick="return confirm(@js($t('confirm_delete')))">
                                                @svg('tabler-trash', '', ['width' => 16, 'height' => 16, 'aria-hidden' => 'true'])
                                            </button>
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                <div class="evo-ui-jreviews__bulk">
                    <select name="action" class="evo-ui-jreviews__select" required>
                        <option value="">{{ $t('bulk_choose') }}</option>
                        <option value="publish">{{ $t('bulk_publish') }}</option>
                        <option value="unpublish">{{ $t('bulk_unpublish') }}</option>
                        <option value="delete">{{ $t('bulk_delete') }}</option>
                    </select>
                    <button type="submit" class="evo-ui-btn evo-ui-btn--primary"
                            onclick="return confirm(@js($t('confirm_bulk')))">
                        {{ $t('bulk_apply') }}
                    </button>
                </div>
            </form>

            @foreach ($items as $item)
                <form method="post" action="{{ route('jReviews.manager.toggle', ['review' => $item->id]) }}" id="jr-evo-toggle-{{ $item->id }}" hidden>@csrf</form>
                <form method="post" action="{{ route('jReviews.manager.destroy', ['review' => $item->id]) }}" id="jr-evo-delete-{{ $item->id }}" hidden>@csrf</form>
            @endforeach
        @endif
    </div>

    @if ($items->hasPages())
        <div class="evo-ui-jreviews__pagination">{{ $items->links('jReviews::module.pagination') }}</div>
    @endif

    <script>
    (function () {
        var all = document.getElementById('jr-evo-select-all');
        if (!all) return;
        all.addEventListener('change', function () {
            document.querySelectorAll('.jr-evo-row-check').forEach(function (cb) {
                cb.checked = all.checked;
            });
        });
    })();
    </script>
@endsection
