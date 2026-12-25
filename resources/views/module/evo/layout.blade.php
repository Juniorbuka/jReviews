<!doctype html>
<html class="evo-ui-page {{ $themeClasses }}" lang="{{ $uiLocale }}" data-theme="{{ $theme }}"
    data-theme-mode="{{ $themeMode }}" style="background-color: var(--evo-ui-bg, {{ $themeBackground }})">

<head>
    <meta charset="utf-8">
    <meta name="color-scheme" content="{{ $themeMode === 'dark' ? 'dark light' : 'light dark' }}">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="noindex,nofollow">
    <title>@yield('title', __('jReviews::module.title', [], $uiLocale))</title>
    @include('evo::partials.assets')
    <style>
        .evo-ui-jreviews {
            max-width: 1220px;
            margin: 0 auto;
            padding: 24px;
        }

        .evo-ui-jreviews__header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 16px;
            margin-bottom: 20px;
        }

        .evo-ui-jreviews__header h1 {
            margin: 0;
            font-size: 22px;
        }

        .evo-ui-jreviews__header p {
            margin: 5px 0 0;
            color: var(--evo-ui-muted);
            font-size: 13px;
        }

        .evo-ui-jreviews__header-icon {
            width: 40px;
            height: 40px;
            flex: none;
            color: var(--evo-ui-primary);
            display: inline-flex;
            align-items: center;
            justify-content: center;
            border-radius: var(--evo-ui-radius);
            background: var(--evo-ui-surface);
            border: 1px solid var(--evo-ui-border);
            font-size: 20px;
        }

        .evo-ui-jreviews__notice {
            margin: 0 0 16px;
            padding: 12px 14px;
            border: 1px solid var(--evo-ui-border);
            border-radius: var(--evo-ui-radius);
            background: var(--evo-ui-surface);
            font-size: 13px;
        }

        .evo-ui-jreviews__notice--error {
            border-color: var(--evo-ui-danger);
            color: var(--evo-ui-danger);
        }

        .evo-ui-jreviews__tabs {
            display: flex;
            flex-wrap: wrap;
            gap: 8px;
            margin-bottom: 16px;
        }

        .evo-ui-jreviews__tab {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 8px 14px;
            border-radius: var(--evo-ui-radius);
            border: 1px solid var(--evo-ui-border);
            background: var(--evo-ui-surface);
            color: inherit;
            text-decoration: none;
            font-size: 13px;
            font-weight: 600;
            transition: border-color .15s ease, background-color .15s ease;
        }

        .evo-ui-jreviews__tab:hover {
            border-color: var(--evo-ui-primary);
        }

        .evo-ui-jreviews__tab.is-active {
            background: var(--evo-ui-primary);
            border-color: var(--evo-ui-primary);
            color: #fff;
        }

        .evo-ui-jreviews__tab-badge {
            padding: 1px 7px;
            border-radius: 999px;
            background: rgba(127, 127, 127, .18);
            font-size: 12px;
        }

        .evo-ui-jreviews__tab.is-active .evo-ui-jreviews__tab-badge {
            background: rgba(255, 255, 255, .24);
        }

        .evo-ui-jreviews__filters {
            display: flex;
            flex-wrap: wrap;
            align-items: end;
            gap: 10px;
            margin-bottom: 16px;
            padding: 14px 16px;
            background: var(--evo-ui-surface);
            border: 1px solid var(--evo-ui-border);
            border-radius: var(--evo-ui-radius);
        }

        .evo-ui-jreviews__filters label {
            display: grid;
            gap: 5px;
            color: var(--evo-ui-muted);
            font-size: 12px;
            font-weight: 600;
        }

        .evo-ui-jreviews__search {
            flex: 1 1 240px;
        }

        .evo-ui-jreviews__search input {
            width: 100%;
        }

        .evo-ui-jreviews__surface {
            background: var(--evo-ui-surface);
            border: 1px solid var(--evo-ui-border);
            border-radius: var(--evo-ui-radius);
            overflow: hidden;
        }

        .evo-ui-jreviews__table-wrap {
            overflow-x: auto;
        }

        .evo-ui-jreviews__table {
            width: 100%;
            border-collapse: collapse;
            font-size: 13px;
        }

        .evo-ui-jreviews__table th {
            text-align: left;
            padding: 11px 14px;
            border-bottom: 1px solid var(--evo-ui-border);
            color: var(--evo-ui-muted);
            font-size: 12px;
            font-weight: 600;
            white-space: nowrap;
        }

        .evo-ui-jreviews__table td {
            padding: 12px 14px;
            border-bottom: 1px solid var(--evo-ui-border);
            vertical-align: top;
        }

        .evo-ui-jreviews__table tr:last-child td {
            border-bottom: 0;
        }

        .evo-ui-jreviews__table input[type="checkbox"] {
            accent-color: var(--evo-ui-primary);
        }

        .evo-ui-jreviews__muted {
            color: var(--evo-ui-muted);
            font-size: 12px;
        }

        .evo-ui-jreviews__stars {
            display: inline-flex;
            align-items: center;
            gap: 2px;
            color: #f59e0b;
            white-space: nowrap;
        }

        .evo-ui-jreviews__stars-empty {
            color: var(--evo-ui-muted);
            opacity: .35;
        }

        .evo-ui-jreviews__excerpt {
            max-width: 380px;
            line-height: 1.45;
            overflow-wrap: anywhere;
        }

        .evo-ui-jreviews__pill {
            display: inline-flex;
            align-items: center;
            padding: 3px 9px;
            border-radius: 999px;
            font-size: 11px;
            font-weight: 700;
            white-space: nowrap;
        }

        .evo-ui-jreviews__pill--active {
            background: rgba(16, 185, 129, .16);
            color: #10b981;
        }

        .evo-ui-jreviews__pill--pending {
            background: rgba(245, 158, 11, .16);
            color: #d97706;
        }

        .evo-ui-jreviews__reply-tag {
            display: inline-block;
            margin-top: 6px;
            padding: 2px 8px;
            border-radius: 6px;
            background: rgba(56, 173, 190, .14);
            color: var(--evo-ui-primary);
            font-size: 11px;
            font-weight: 600;
        }

        .evo-ui-jreviews__actions {
            display: flex;
            flex-wrap: wrap;
            gap: 6px;
            align-items: center;
        }

        .evo-ui-jreviews__bulk {
            display: flex;
            flex-wrap: wrap;
            gap: 10px;
            align-items: center;
            padding: 12px 14px;
            border-top: 1px solid var(--evo-ui-border);
            background: var(--evo-ui-bg);
        }

        .evo-ui-jreviews__empty {
            padding: 40px 20px;
            text-align: center;
            color: var(--evo-ui-muted);
        }

        .evo-ui-jreviews__pagination {
            margin-top: 16px;
            overflow-x: auto;
        }

        .evo-ui-jreviews__form-card {
            max-width: 820px;
            padding: 22px;
            background: var(--evo-ui-surface);
            border: 1px solid var(--evo-ui-border);
            border-radius: var(--evo-ui-radius);
        }

        .evo-ui-jreviews__field-row {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 14px;
        }

        .evo-ui-jreviews__field {
            margin-bottom: 16px;
            display: grid;
            gap: 6px;
        }

        .evo-ui-jreviews__field label {
            font-size: 13px;
            font-weight: 600;
            color: var(--evo-ui-muted);
        }

        .evo-ui-jreviews__field input[type="text"],
        .evo-ui-jreviews__field input[type="email"],
        .evo-ui-jreviews__field input[type="number"],
        .evo-ui-jreviews__field select,
        .evo-ui-jreviews__field textarea {
            width: 100%;
            box-sizing: border-box;
        }

        .evo-ui-jreviews__field textarea {
            min-height: 115px;
            resize: vertical;
        }

        .evo-ui-jreviews__check {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            font-size: 14px;
            font-weight: 600;
            cursor: pointer;
        }

        .evo-ui-jreviews__check input {
            accent-color: var(--evo-ui-primary);
        }

        .evo-ui-jreviews__back {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            margin-bottom: 14px;
            color: var(--evo-ui-primary);
            text-decoration: none;
            font-size: 13px;
            font-weight: 600;
        }

        .evo-ui-jreviews__back:hover {
            text-decoration: underline;
        }

        @media (max-width: 680px) {
            .evo-ui-jreviews {
                padding: 16px;
            }

            .evo-ui-jreviews__field-row {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>

<body class="evo-ui-page {{ $themeClasses }}" data-theme="{{ $theme }}" data-theme-mode="{{ $themeMode }}"
    style="background-color: var(--evo-ui-bg, {{ $themeBackground }})">
    <div class="evo-ui {{ $themeClasses }}" data-evo-ui-root data-theme="{{ $theme }}"
        data-theme-mode="{{ $themeMode }}">
        <main class="evo-ui-jreviews">@yield('content')</main>
    </div>
</body>

</html>