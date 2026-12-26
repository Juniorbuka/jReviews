<style>
.jr-admin { max-width: 1240px; margin: 0 auto; padding: 20px; font-family: system-ui, -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif; color: #1f2937; }
.jr-heading { display: flex; align-items: center; gap: 14px; margin-bottom: 20px; }
.jr-heading__icon { width: 44px; height: 44px; border-radius: 12px; background: #e0f2fe; color: #0284c7; display: inline-flex; align-items: center; justify-content: center; flex-shrink: 0; }
.jr-heading h1 { margin: 0; font-size: 22px; font-weight: 700; line-height: 1.25; }
.jr-heading p { margin: 3px 0 0; font-size: 13px; color: #6b7280; }
.jr-notice { padding: 12px 16px; border-radius: 10px; background: #ecfdf5; border: 1px solid #a7f3d0; color: #065f46; font-size: 14px; font-weight: 500; margin-bottom: 16px; }
.jr-alert { padding: 12px 16px; border-radius: 10px; background: #fef2f2; border: 1px solid #fecaca; color: #991b1b; font-size: 14px; margin-bottom: 16px; }
.jr-tabs { display: flex; flex-wrap: wrap; gap: 8px; margin-bottom: 16px; }
.jr-tab { display: inline-flex; align-items: center; gap: 8px; padding: 7px 13px; border-radius: 9px; border: 1px solid #e5e7eb; background: #fff; color: #374151; text-decoration: none; font-size: 13px; font-weight: 600; transition: all .15s ease; }
.jr-tab:hover { border-color: #0284c7; color: #0284c7; }
.jr-tab.is-active { background: #0284c7; border-color: #0284c7; color: #fff; }
.jr-tab__badge { padding: 1px 7px; border-radius: 999px; background: rgba(0, 0, 0, .08); font-size: 12px; }
.jr-tab.is-active .jr-tab__badge { background: rgba(255, 255, 255, .22); }
.jr-toolbar { display: flex; flex-wrap: wrap; gap: 10px; align-items: center; justify-content: space-between; margin-bottom: 16px; padding: 12px 14px; background: #f9fafb; border: 1px solid #e5e7eb; border-radius: 12px; }
.jr-search { display: flex; flex-wrap: wrap; gap: 8px; align-items: center; flex: 1 1 320px; }
.jr-input, .jr-textarea { padding: 8px 12px; border: 1px solid #d1d5db; border-radius: 8px; font-size: 13.5px; background: #fff; color: #111827; box-sizing: border-box; }
.jr-select { appearance: none; -webkit-appearance: none; height: 36px; min-width: 190px; padding: 0 34px 0 12px; border: 1px solid #d1d5db; border-radius: 8px; background-color: #fff; background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='16' height='16' viewBox='0 0 24 24' fill='none' stroke='%236b7280' stroke-width='2' stroke-linecap='round' stroke-linejoin='round'%3E%3Cpath d='m6 9 6 6 6-6'/%3E%3C/svg%3E"); background-repeat: no-repeat; background-position: right 10px center; color: #111827; font-size: 13.5px; cursor: pointer; box-sizing: border-box; }
.jr-input:focus, .jr-select:focus, .jr-textarea:focus { outline: none; border-color: #0284c7; box-shadow: 0 0 0 3px rgba(2, 132, 199, .14); }
.jr-textarea { width: 100%; min-height: 110px; resize: vertical; font-family: inherit; }
.jr-btn { display: inline-flex; align-items: center; justify-content: center; gap: 6px; padding: 8px 14px; border-radius: 8px; border: 1px solid transparent; font-size: 13px; font-weight: 600; cursor: pointer; text-decoration: none; transition: all .15s ease; }
.jr-btn--primary { background: #0284c7; color: #fff; }
.jr-btn--primary:hover { background: #0369a1; }
.jr-btn--ghost { background: #fff; border-color: #d1d5db; color: #374151; }
.jr-btn--ghost:hover { border-color: #9ca3af; background: #f9fafb; }
.jr-btn--danger { background: #fff; border-color: #fecaca; color: #b91c1c; }
.jr-btn--danger:hover { background: #fef2f2; border-color: #f87171; }
.jr-btn--icon { width: 32px; height: 32px; padding: 0; }
.jr-card { background: #fff; border: 1px solid #e5e7eb; border-radius: 12px; overflow: visible; }
.jr-table-wrap { overflow-x: auto; overflow-y: visible; }
.jr-table { width: 100%; border-collapse: collapse; font-size: 13px; }
.jr-table th { text-align: left; padding: 10px 12px; background: #f9fafb; border-bottom: 1px solid #e5e7eb; font-weight: 600; color: #4b5563; white-space: nowrap; }
.jr-table td { padding: 9px 12px; border-bottom: 1px solid #f3f4f6; vertical-align: middle; }
.jr-table tr:last-child td { border-bottom: none; }
.jr-res-link { display: inline-flex; flex-direction: column; gap: 1px; color: #0284c7; font-weight: 600; text-decoration: none; line-height: 1.3; }
.jr-res-link:hover { text-decoration: underline; }
.jr-res-id { color: #6b7280; font-size: 11px; font-weight: 500; }
.jr-status { display: inline-flex; align-items: center; padding: 3px 9px; border-radius: 999px; font-size: 11px; font-weight: 700; white-space: nowrap; }
.jr-status--active { background: #dcfce7; color: #166534; }
.jr-status--pending { background: #fef3c7; color: #92400e; }
.jr-stars { display: inline-flex; align-items: center; gap: 2px; color: #f59e0b; white-space: nowrap; }
.jr-star--filled { fill: currentColor; }
.jr-stars__empty { color: #d1d5db; fill: none; }
.jr-preview { position: relative; display: inline-flex; align-items: center; gap: 7px; max-width: 240px; cursor: default; }
.jr-preview__icon { flex: none; color: #0284c7; display: inline-flex; }
.jr-preview__text { overflow: hidden; text-overflow: ellipsis; white-space: nowrap; color: #374151; }
.jr-tooltip { position: absolute; left: 0; bottom: calc(100% + 8px); z-index: 40; width: 320px; max-width: 70vw; padding: 10px 12px; border-radius: 10px; border: 1px solid #e5e7eb; background: #fff; color: #1f2937; box-shadow: 0 10px 28px rgba(0, 0, 0, .14); font-size: 12.5px; line-height: 1.45; white-space: normal; opacity: 0; visibility: hidden; pointer-events: none; transition: opacity .15s ease; }
.jr-preview:hover .jr-tooltip { opacity: 1; visibility: visible; }
.jr-actions { display: inline-flex; flex-wrap: nowrap; gap: 6px; align-items: center; }
.jr-empty { padding: 48px 20px; text-align: center; color: #6b7280; }
.jr-bulk { display: flex; flex-wrap: wrap; gap: 10px; align-items: center; padding: 12px 14px; background: #f9fafb; border-top: 1px solid #e5e7eb; border-radius: 0 0 12px 12px; }
.jr-pagination { margin-top: 16px; }
.jr-form-card { background: #fff; border: 1px solid #e5e7eb; border-radius: 12px; padding: 22px; max-width: 780px; }
.jr-field { margin-bottom: 16px; }
.jr-field label { display: block; margin-bottom: 6px; font-size: 13px; font-weight: 600; color: #374151; }
.jr-field-row { display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 14px; }
.jr-resource-box { display: flex; align-items: center; justify-content: space-between; gap: 10px; min-height: 36px; padding: 6px 12px; border: 1px solid #d1d5db; border-radius: 8px; background: #f9fafb; font-size: 13.5px; }
.jr-resource-box a { color: #0284c7; font-weight: 600; text-decoration: none; display: inline-flex; align-items: center; gap: 6px; }
.jr-resource-box a:hover { text-decoration: underline; }
.jr-check { display: inline-flex; align-items: center; gap: 8px; font-size: 14px; font-weight: 600; cursor: pointer; }
.jr-muted { color: #6b7280; font-size: 12px; }
.jr-pager { display: flex; flex-wrap: wrap; align-items: center; justify-content: space-between; gap: 12px; }
.jr-pager__info { font-size: 12.5px; color: #6b7280; font-weight: 500; }
.jr-pager__list { display: inline-flex; flex-wrap: wrap; align-items: center; gap: 4px; }
.jr-pager__item { display: inline-flex; align-items: center; justify-content: center; min-width: 32px; height: 32px; padding: 0 9px; border-radius: 6px; border: 1px solid #d1d5db; background: #fff; color: #111827; text-decoration: none; font-size: 13px; font-weight: 600; }
.jr-pager__item svg { width: 15px; height: 15px; flex: none; }
a.jr-pager__item:hover { border-color: #2563eb; color: #2563eb; }
.jr-pager__item.is-active { background: #2563eb; border-color: #2563eb; color: #fff; }
.jr-pager__item.is-disabled { opacity: .4; cursor: default; }
.jr-pager__dots { display: inline-flex; align-items: center; justify-content: center; min-width: 24px; height: 32px; color: #6b7280; font-size: 13px; }
@media (max-width: 640px) { .jr-field-row { grid-template-columns: 1fr; } }
</style>
