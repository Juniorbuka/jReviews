<!doctype html>
<html class="evo-ui-page {{ $themeClasses }}"
      lang="{{ $uiLocale }}"
      data-theme="{{ $theme }}"
      data-theme-mode="{{ $themeMode }}"
      style="background-color: var(--evo-ui-bg, {{ $themeBackground }})">
<head>
    <meta charset="utf-8">
    <meta name="color-scheme" content="{{ $themeMode === 'dark' ? 'dark light' : 'light dark' }}">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="noindex,nofollow">
    <title>@yield('title', __('jReviews::module.title', [], $uiLocale))</title>
    @include('evo::partials.assets')
    <style>
        .evo-ui-jreviews { max-width: 1240px; margin: 0 auto; padding: 24px; }
        .evo-ui-jreviews__header { display: flex; align-items: center; justify-content: space-between; gap: 16px; margin-bottom: 20px; }
        .evo-ui-jreviews__header h1 { margin: 0; font-size: 22px; }
        .evo-ui-jreviews__header p { margin: 5px 0 0; color: var(--evo-ui-muted); font-size: 13px; }
        .evo-ui-jreviews__header-icon { width: 40px; height: 40px; flex: none; color: var(--evo-ui-primary); display: inline-flex; align-items: center; justify-content: center; border-radius: var(--evo-ui-radius); background: var(--evo-ui-surface); border: 1px solid var(--evo-ui-border); }
        .evo-ui-jreviews__notice { margin: 0 0 16px; padding: 12px 14px; border: 1px solid var(--evo-ui-border); border-radius: var(--evo-ui-radius); background: var(--evo-ui-surface); font-size: 13px; }
        .evo-ui-jreviews__notice--error { border-color: var(--evo-ui-danger); color: var(--evo-ui-danger); }
        .evo-ui-jreviews__tabs { display: flex; flex-wrap: wrap; gap: 8px; margin-bottom: 16px; }
        .evo-ui-jreviews__tab { display: inline-flex; align-items: center; gap: 8px; padding: 7px 13px; border-radius: var(--evo-ui-radius); border: 1px solid var(--evo-ui-border); background: var(--evo-ui-surface); color: inherit; text-decoration: none; font-size: 13px; font-weight: 600; transition: border-color .15s ease, background-color .15s ease; }
        .evo-ui-jreviews__tab:hover { border-color: var(--evo-ui-primary); }
        .evo-ui-jreviews__tab.is-active { background: var(--evo-ui-primary); border-color: var(--evo-ui-primary); color: #fff; }
        .evo-ui-jreviews__tab-badge { padding: 1px 7px; border-radius: 999px; background: rgba(127, 127, 127, .18); font-size: 12px; }
        .evo-ui-jreviews__tab.is-active .evo-ui-jreviews__tab-badge { background: rgba(255, 255, 255, .24); }
        .evo-ui-jreviews__filters { display: flex; flex-wrap: wrap; align-items: end; gap: 10px; margin-bottom: 16px; padding: 12px 14px; background: var(--evo-ui-surface); border: 1px solid var(--evo-ui-border); border-radius: var(--evo-ui-radius); }
        .evo-ui-jreviews__filters label { display: grid; gap: 5px; color: var(--evo-ui-muted); font-size: 12px; font-weight: 600; }
        .evo-ui-jreviews__search { flex: 1 1 240px; }
        .evo-ui-jreviews__search input { width: 100%; }
        .evo-ui-jreviews__surface { background: var(--evo-ui-surface); border: 1px solid var(--evo-ui-border); border-radius: var(--evo-ui-radius); overflow: visible; }
        .evo-ui-jreviews__table-wrap { overflow-x: auto; overflow-y: visible; }
        .evo-ui-jreviews__table { width: 100%; border-collapse: collapse; font-size: 13px; }
        .evo-ui-jreviews__table th { text-align: left; padding: 10px 12px; border-bottom: 1px solid var(--evo-ui-border); color: var(--evo-ui-muted); font-size: 12px; font-weight: 600; white-space: nowrap; }
        .evo-ui-jreviews__table td { padding: 9px 12px; border-bottom: 1px solid var(--evo-ui-border); vertical-align: middle; }
        .evo-ui-jreviews__table tr:last-child td { border-bottom: 0; }
        .evo-ui-jreviews__table input[type="checkbox"] { accent-color: var(--evo-ui-primary); }
        .evo-ui-jreviews__res-link { display: inline-flex; flex-direction: column; gap: 1px; color: var(--evo-ui-primary); text-decoration: none; font-weight: 600; line-height: 1.3; }
        .evo-ui-jreviews__res-link:hover { text-decoration: underline; }
        .evo-ui-jreviews__res-id { color: var(--evo-ui-muted); font-size: 11px; font-weight: 500; }
        .evo-ui-jreviews__muted { color: var(--evo-ui-muted); font-size: 12px; }
        .evo-ui-jreviews__stars { display: inline-flex; align-items: center; gap: 2px; color: #f59e0b; white-space: nowrap; }
        .evo-ui-jreviews__star--filled { fill: currentColor; }
        .evo-ui-jreviews__stars-empty { color: var(--evo-ui-muted); opacity: .35; fill: none; }
        .evo-ui-jreviews__preview { position: relative; display: inline-flex; align-items: center; gap: 7px; max-width: 240px; cursor: default; }
        .evo-ui-jreviews__preview-icon { flex: none; color: var(--evo-ui-primary); display: inline-flex; }
        .evo-ui-jreviews__preview-text { overflow: hidden; text-overflow: ellipsis; white-space: nowrap; font-size: 13px; }
        .evo-ui-jreviews__tooltip { position: absolute; left: 0; bottom: calc(100% + 8px); z-index: 40; width: 320px; max-width: 70vw; padding: 10px 12px; border-radius: var(--evo-ui-radius); border: 1px solid var(--evo-ui-border); background: var(--evo-ui-surface); color: inherit; box-shadow: 0 10px 28px rgba(0, 0, 0, .18); font-size: 12.5px; line-height: 1.45; white-space: normal; opacity: 0; visibility: hidden; pointer-events: none; transition: opacity .15s ease; }
        .evo-ui-jreviews__preview:hover .evo-ui-jreviews__tooltip { opacity: 1; visibility: visible; }
        .evo-ui-jreviews__pill { display: inline-flex; align-items: center; padding: 3px 9px; border-radius: 999px; font-size: 11px; font-weight: 700; white-space: nowrap; }
        .evo-ui-jreviews__pill--active { background: rgba(16, 185, 129, .16); color: #10b981; }
        .evo-ui-jreviews__pill--pending { background: rgba(245, 158, 11, .16); color: #d97706; }
        .evo-ui-jreviews__reply-icon { flex: none; color: var(--evo-ui-primary); display: inline-flex; }
        .evo-ui-jreviews__actions { display: inline-flex; flex-wrap: nowrap; gap: 6px; align-items: center; }
        .evo-ui-jreviews__icon-btn { display: inline-flex !important; align-items: center; justify-content: center; width: 32px; height: 32px; min-height: 32px; padding: 0 !important; }
        .evo-ui-jreviews__icon-btn svg { width: 16px; height: 16px; }
        .evo-ui-jreviews__bulk { display: flex; flex-wrap: wrap; gap: 10px; align-items: center; padding: 12px 14px; border-top: 1px solid var(--evo-ui-border); background: var(--evo-ui-bg); border-radius: 0 0 var(--evo-ui-radius) var(--evo-ui-radius); }
        .evo-ui-jreviews__select { appearance: none; -webkit-appearance: none; height: 36px; min-width: 190px; padding: 0 34px 0 12px; border: 1px solid var(--evo-ui-border); border-radius: var(--evo-ui-radius); background-color: var(--evo-ui-surface); background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='16' height='16' viewBox='0 0 24 24' fill='none' stroke='%236b7280' stroke-width='2' stroke-linecap='round' stroke-linejoin='round'%3E%3Cpath d='m6 9 6 6 6-6'/%3E%3C/svg%3E"); background-repeat: no-repeat; background-position: right 10px center; color: inherit; font-size: 13px; font-weight: 500; cursor: pointer; transition: border-color .15s ease, box-shadow .15s ease; }
        .evo-ui-jreviews__select:focus { outline: none; border-color: var(--evo-ui-primary); box-shadow: 0 0 0 3px rgba(56, 173, 190, .18); }
        .evo-ui-jreviews__empty { padding: 40px 20px; text-align: center; color: var(--evo-ui-muted); }
        .evo-ui-jreviews__pagination { margin-top: 16px; }
        .jr-pager { display: flex; flex-wrap: wrap; align-items: center; justify-content: space-between; gap: 12px; }
        .jr-pager__info { font-size: 12.5px; color: var(--evo-ui-muted); font-weight: 500; }
        .jr-pager__list { display: inline-flex; flex-wrap: wrap; align-items: center; gap: 4px; }
        .jr-pager__item { display: inline-flex; align-items: center; justify-content: center; min-width: 32px; height: 32px; padding: 0 9px; border-radius: var(--evo-ui-radius); border: 1px solid var(--evo-ui-border); background: var(--evo-ui-surface); color: inherit; text-decoration: none; font-size: 13px; font-weight: 600; transition: border-color .15s ease, background-color .15s ease; }
        .jr-pager__item svg { width: 15px; height: 15px; flex: none; }
        a.jr-pager__item:hover { border-color: var(--evo-ui-primary); color: var(--evo-ui-primary); }
        .jr-pager__item.is-active { background: var(--evo-ui-primary); border-color: var(--evo-ui-primary); color: #fff; }
        .jr-pager__item.is-disabled { opacity: .4; cursor: default; }
        .jr-pager__dots { display: inline-flex; align-items: center; justify-content: center; min-width: 24px; height: 32px; color: var(--evo-ui-muted); font-size: 13px; }
        .evo-ui-jreviews__form-card { max-width: 820px; padding: 22px; background: var(--evo-ui-surface); border: 1px solid var(--evo-ui-border); border-radius: var(--evo-ui-radius); }
        .evo-ui-jreviews__field-row { display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 14px; }
        .evo-ui-jreviews__field { margin-bottom: 16px; display: grid; gap: 6px; }
        .evo-ui-jreviews__field label { font-size: 13px; font-weight: 600; color: var(--evo-ui-muted); }
        .evo-ui-jreviews__field input[type="text"],
        .evo-ui-jreviews__field input[type="email"],
        .evo-ui-jreviews__field select,
        .evo-ui-jreviews__field textarea { width: 100%; box-sizing: border-box; }
        .evo-ui-jreviews__field textarea { min-height: 115px; resize: vertical; }
        .evo-ui-jreviews__resource-box { display: flex; align-items: center; justify-content: space-between; gap: 10px; min-height: 36px; padding: 6px 12px; border: 1px solid var(--evo-ui-border); border-radius: var(--evo-ui-radius); background: var(--evo-ui-bg); font-size: 13px; }
        .evo-ui-jreviews__resource-box a { color: var(--evo-ui-primary); font-weight: 600; text-decoration: none; display: inline-flex; align-items: center; gap: 6px; min-width: 0; }
        .evo-ui-jreviews__resource-box a:hover { text-decoration: underline; }
        .evo-ui-jreviews__check { display: inline-flex; align-items: center; gap: 8px; font-size: 14px; font-weight: 600; cursor: pointer; }
        .evo-ui-jreviews__check input { accent-color: var(--evo-ui-primary); }
        .evo-ui-jreviews__back { display: inline-flex; align-items: center; gap: 6px; margin-bottom: 14px; color: var(--evo-ui-primary); text-decoration: none; font-size: 13px; font-weight: 600; }
        .evo-ui-jreviews__back:hover { text-decoration: underline; }
        @media (max-width: 680px) {
            .evo-ui-jreviews { padding: 16px; }
            .evo-ui-jreviews__field-row { grid-template-columns: 1fr; }
        }
    </style>
</head>
<body class="evo-ui-page {{ $themeClasses }}"
      data-theme="{{ $theme }}"
      data-theme-mode="{{ $themeMode }}"
      style="background-color: var(--evo-ui-bg, {{ $themeBackground }})">
    <div class="evo-ui {{ $themeClasses }}" data-evo-ui-root data-theme="{{ $theme }}" data-theme-mode="{{ $themeMode }}">
        <main class="evo-ui-jreviews">@yield('content')</main>
    </div>
</body>
</html>
