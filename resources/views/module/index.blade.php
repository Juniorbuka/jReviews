@include('jReviews::module.styles')
@php($mgrUrl = defined('MODX_MANAGER_URL') ? MODX_MANAGER_URL : '/manager/')
<main class="jr-admin">
    <header class="jr-heading">
        <span class="jr-heading__icon" aria-hidden="true">@svg('tabler-star', '', ['width' => 24, 'height' => 24])</span>
        <div>
            <h1>{{ __('jReviews::module.title') }}</h1>
            <p>{{ __('jReviews::module.subtitle') }}</p>
        </div>
    </header>

    @if (session('status'))
        <div class="jr-notice">{{ session('status') }}</div>
    @endif

    <nav class="jr-tabs" aria-label="{{ __('jReviews::module.filter_status') }}">
        <a class="jr-tab {{ $filters['status'] === 'all' ? 'is-active' : '' }}"
           href="{{ route('jReviews.manager.index', array_filter(['q' => $filters['q'], 'rid' => $filters['rid']])) }}">
            <span>{{ __('jReviews::module.tab_all') }}</span>
            <span class="jr-tab__badge">{{ $counts['all'] }}</span>
        </a>
        <a class="jr-tab {{ $filters['status'] === 'pending' ? 'is-active' : '' }}"
           href="{{ route('jReviews.manager.index', array_filter(['status' => 'pending', 'q' => $filters['q'], 'rid' => $filters['rid']])) }}">
            <span>{{ __('jReviews::module.tab_pending') }}</span>
            <span class="jr-tab__badge">{{ $counts['pending'] }}</span>
        </a>
        <a class="jr-tab {{ $filters['status'] === 'active' ? 'is-active' : '' }}"
           href="{{ route('jReviews.manager.index', array_filter(['status' => 'active', 'q' => $filters['q'], 'rid' => $filters['rid']])) }}">
            <span>{{ __('jReviews::module.tab_active') }}</span>
            <span class="jr-tab__badge">{{ $counts['active'] }}</span>
        </a>
    </nav>

    <div class="jr-toolbar">
        <form method="get" action="{{ route('jReviews.manager.index') }}" class="jr-search">
            @if ($filters['status'] !== 'all')
                <input type="hidden" name="status" value="{{ $filters['status'] }}">
            @endif
            <input type="search" name="q" class="jr-input" style="min-width: 240px; flex: 1 1 220px;"
                   value="{{ $filters['q'] }}" placeholder="{{ __('jReviews::module.search_placeholder') }}">
            <input type="number" name="rid" class="jr-input" style="width: 130px;" min="1"
                   value="{{ $filters['rid'] ?? '' }}" placeholder="{{ __('jReviews::module.resource_id_placeholder') }}">
            <button type="submit" class="jr-btn jr-btn--primary">{{ __('jReviews::module.filter_apply') }}</button>
            @if ($filters['q'] !== '' || !empty($filters['rid']) || $filters['status'] !== 'all')
                <a href="{{ route('jReviews.manager.index') }}" class="jr-btn jr-btn--ghost">{{ __('jReviews::module.filter_reset') }}</a>
            @endif
        </form>
    </div>

    <div class="jr-card">
        @if ($items->isEmpty())
            <div class="jr-empty">{{ __('jReviews::module.empty') }}</div>
        @else
            <form method="post" action="{{ route('jReviews.manager.bulk') }}" id="jr-bulk-form">
                @csrf
                <div class="jr-table-wrap">
                    <table class="jr-table">
                        <thead>
                            <tr>
                                <th style="width: 34px;"><input type="checkbox" id="jr-select-all" aria-label="{{ __('jReviews::module.select_all') }}"></th>
                                <th>{{ __('jReviews::module.col_resource') }}</th>
                                <th>{{ __('jReviews::module.col_author') }}</th>
                                <th>{{ __('jReviews::module.col_rate') }}</th>
                                <th>{{ __('jReviews::module.col_review') }}</th>
                                <th>{{ __('jReviews::module.col_status') }}</th>
                                <th>{{ __('jReviews::module.col_date') }}</th>
                                <th style="width: 120px;">{{ __('jReviews::module.col_actions') }}</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($items as $item)
                                <tr>
                                    <td><input type="checkbox" name="ids[]" value="{{ $item->id }}" class="jr-row-check"></td>
                                    <td>
                                        <a href="{{ $mgrUrl }}index.php?a=27&id={{ $item->rid }}"
                                           target="main"
                                           class="jr-res-link"
                                           title="#{{ $item->rid }}">
                                            <span>{{ $item->resource ? $item->resource->pagetitle : ('#' . $item->rid) }}</span>
                                            <span class="jr-res-id">#{{ $item->rid }}</span>
                                        </a>
                                    </td>
                                    <td>
                                        <strong>{{ $item->name }}</strong>
                                        @if ($item->email)
                                            <div class="jr-muted">{{ $item->email }}</div>
                                        @endif
                                    </td>
                                    <td>
                                        <span class="jr-stars" title="{{ $item->rate }}/5" aria-label="{{ $item->rate }}/5">
                                            @for ($s = 1; $s <= 5; $s++)
                                                @if ($s <= (int) $item->rate)
                                                    @svg('tabler-star-filled', 'jr-star--filled', ['width' => 15, 'height' => 15, 'aria-hidden' => 'true'])
                                                @else
                                                    @svg('tabler-star', 'jr-stars__empty', ['width' => 15, 'height' => 15, 'aria-hidden' => 'true'])
                                                @endif
                                            @endfor
                                        </span>
                                    </td>
                                    <td>
                                        <div class="jr-preview" title="{{ $item->review }}">
                                            <span class="jr-preview__icon" aria-hidden="true">
                                                @svg('tabler-message-2', '', ['width' => 16, 'height' => 16])
                                            </span>
                                            <span class="jr-preview__text">{{ \Illuminate\Support\Str::limit($item->review, 24) }}</span>
                                            @if (!empty($item->reply))
                                                <span class="jr-preview__icon" title="{{ __('jReviews::module.has_reply') }}">
                                                    @svg('tabler-corner-down-right', '', ['width' => 15, 'height' => 15, 'aria-hidden' => 'true'])
                                                </span>
                                            @endif
                                            <div class="jr-tooltip" role="tooltip">{{ $item->review }}</div>
                                        </div>
                                    </td>
                                    <td>
                                        <span class="jr-status {{ $item->active ? 'jr-status--active' : 'jr-status--pending' }}">
                                            {{ $item->active ? __('jReviews::module.status_active') : __('jReviews::module.status_pending') }}
                                        </span>
                                    </td>
                                    <td class="jr-muted" style="white-space: nowrap;">
                                        {{ $item->created_at?->format('d.m.Y H:i') }}
                                    </td>
                                    <td>
                                        <div class="jr-actions">
                                            <a href="{{ route('jReviews.manager.edit', ['review' => $item->id]) }}"
                                               class="jr-btn jr-btn--ghost jr-btn--icon"
                                               title="{{ __('jReviews::module.btn_edit') }}"
                                               aria-label="{{ __('jReviews::module.btn_edit') }}">
                                                @svg('tabler-edit', '', ['width' => 16, 'height' => 16, 'aria-hidden' => 'true'])
                                            </a>
                                            <button type="submit" form="jr-toggle-{{ $item->id }}"
                                                    class="jr-btn jr-btn--ghost jr-btn--icon"
                                                    title="{{ $item->active ? __('jReviews::module.btn_unpublish') : __('jReviews::module.btn_publish') }}"
                                                    aria-label="{{ $item->active ? __('jReviews::module.btn_unpublish') : __('jReviews::module.btn_publish') }}">
                                                @if ($item->active)
                                                    @svg('tabler-eye-off', '', ['width' => 16, 'height' => 16, 'aria-hidden' => 'true'])
                                                @else
                                                    @svg('tabler-check', '', ['width' => 16, 'height' => 16, 'aria-hidden' => 'true'])
                                                @endif
                                            </button>
                                            <button type="submit" form="jr-delete-{{ $item->id }}"
                                                    class="jr-btn jr-btn--danger jr-btn--icon"
                                                    title="{{ __('jReviews::module.btn_delete') }}"
                                                    aria-label="{{ __('jReviews::module.btn_delete') }}"
                                                    onclick="return confirm(@js(__('jReviews::module.confirm_delete')))">
                                                @svg('tabler-trash', '', ['width' => 16, 'height' => 16, 'aria-hidden' => 'true'])
                                            </button>
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                <div class="jr-bulk">
                    <select name="action" class="jr-select" required>
                        <option value="">{{ __('jReviews::module.bulk_choose') }}</option>
                        <option value="publish">{{ __('jReviews::module.bulk_publish') }}</option>
                        <option value="unpublish">{{ __('jReviews::module.bulk_unpublish') }}</option>
                        <option value="delete">{{ __('jReviews::module.bulk_delete') }}</option>
                    </select>
                    <button type="submit" class="jr-btn jr-btn--primary"
                            onclick="return confirm(@js(__('jReviews::module.confirm_bulk')))">
                        {{ __('jReviews::module.bulk_apply') }}
                    </button>
                </div>
            </form>

            @foreach ($items as $item)
                <form method="post" action="{{ route('jReviews.manager.toggle', ['review' => $item->id]) }}" id="jr-toggle-{{ $item->id }}" hidden>@csrf</form>
                <form method="post" action="{{ route('jReviews.manager.destroy', ['review' => $item->id]) }}" id="jr-delete-{{ $item->id }}" hidden>@csrf</form>
            @endforeach
        @endif
    </div>

    @if ($items->hasPages())
        <div class="jr-pagination">{{ $items->links('jReviews::module.pagination') }}</div>
    @endif
</main>
<script>
(function () {
    var all = document.getElementById('jr-select-all');
    if (!all) return;
    all.addEventListener('change', function () {
        document.querySelectorAll('.jr-row-check').forEach(function (cb) {
            cb.checked = all.checked;
        });
    });
})();
</script>
