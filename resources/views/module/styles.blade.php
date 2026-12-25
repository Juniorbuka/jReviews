<style>
.jr-admin { max-width: 1240px; margin: 0 auto; padding: 20px; font-family: system-ui, -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif; color: #1f2937; }
.jr-heading { display: flex; align-items: center; gap: 14px; margin-bottom: 20px; }
.jr-heading__icon { width: 46px; height: 46px; border-radius: 12px; background: #e0f2fe; color: #0284c7; display: inline-flex; align-items: center; justify-content: center; flex-shrink: 0; }
.jr-heading h1 { margin: 0; font-size: 22px; font-weight: 700; line-height: 1.25; }
.jr-heading p { margin: 3px 0 0; font-size: 13px; color: #6b7280; }
.jr-notice { padding: 12px 16px; border-radius: 10px; background: #ecfdf5; border: 1px solid #a7f3d0; color: #065f46; font-size: 14px; font-weight: 500; margin-bottom: 16px; }
.jr-alert { padding: 12px 16px; border-radius: 10px; background: #fef2f2; border: 1px solid #fecaca; color: #991b1b; font-size: 14px; margin-bottom: 16px; }
.jr-tabs { display: flex; flex-wrap: wrap; gap: 8px; margin-bottom: 16px; }
.jr-tab { display: inline-flex; align-items: center; gap: 8px; padding: 8px 14px; border-radius: 9px; border: 1px solid #e5e7eb; background: #fff; color: #374151; text-decoration: none; font-size: 13px; font-weight: 600; transition: all .15s ease; }
.jr-tab:hover { border-color: #0284c7; color: #0284c7; }
.jr-tab.is-active { background: #0284c7; border-color: #0284c7; color: #fff; }
.jr-tab__badge { padding: 1px 7px; border-radius: 999px; background: rgba(0, 0, 0, .08); font-size: 12px; }
.jr-tab.is-active .jr-tab__badge { background: rgba(255, 255, 255, .22); }
.jr-toolbar { display: flex; flex-wrap: wrap; gap: 10px; align-items: center; justify-content: space-between; margin-bottom: 16px; padding: 14px; background: #f9fafb; border: 1px solid #e5e7eb; border-radius: 12px; }
.jr-search { display: flex; flex-wrap: wrap; gap: 8px; align-items: center; flex: 1 1 320px; }
.jr-input, .jr-select, .jr-textarea { padding: 8px 12px; border: 1px solid #d1d5db; border-radius: 8px; font-size: 14px; background: #fff; color: #111827; box-sizing: border-box; }
.jr-input:focus, .jr-select:focus, .jr-textarea:focus { outline: none; border-color: #0284c7; box-shadow: 0 0 0 3px rgba(2, 132, 199, .14); }
.jr-textarea { width: 100%; min-height: 110px; resize: vertical; font-family: inherit; }
.jr-btn { display: inline-flex; align-items: center; justify-content: center; gap: 6px; padding: 8px 14px; border-radius: 8px; border: 1px solid transparent; font-size: 13px; font-weight: 600; cursor: pointer; text-decoration: none; transition: all .15s ease; }
.jr-btn--primary { background: #0284c7; color: #fff; }
.jr-btn--primary:hover { background: #0369a1; }
.jr-btn--ghost { background: #fff; border-color: #d1d5db; color: #374151; }
.jr-btn--ghost:hover { border-color: #9ca3af; background: #f9fafb; }
.jr-btn--danger { background: #fff; border-color: #fecaca; color: #b91c1c; }
.jr-btn--danger:hover { background: #fef2f2; border-color: #f87171; }
.jr-btn--sm { padding: 5px 10px; font-size: 12px; }
.jr-card { background: #fff; border: 1px solid #e5e7eb; border-radius: 12px; overflow: hidden; }
.jr-table-wrap { overflow-x: auto; }
.jr-table { width: 100%; border-collapse: collapse; font-size: 13px; }
.jr-table th { text-align: left; padding: 11px 12px; background: #f9fafb; border-bottom: 1px solid #e5e7eb; font-weight: 600; color: #4b5563; white-space: nowrap; }
.jr-table td { padding: 12px; border-bottom: 1px solid #f3f4f6; vertical-align: top; }
.jr-table tr:last-child td { border-bottom: none; }
.jr-status { display: inline-flex; align-items: center; padding: 3px 9px; border-radius: 999px; font-size: 11px; font-weight: 700; white-space: nowrap; }
.jr-status--active { background: #dcfce7; color: #166534; }
.jr-status--pending { background: #fef3c7; color: #92400e; }
.jr-stars { display: inline-flex; align-items: center; gap: 2px; color: #f59e0b; white-space: nowrap; }
.jr-stars__empty { color: #d1d5db; }
.jr-excerpt { max-width: 380px; color: #374151; line-height: 1.45; }
.jr-reply-badge { display: inline-block; margin-top: 6px; padding: 2px 8px; border-radius: 6px; background: #eff6ff; color: #1d4ed8; font-size: 11px; font-weight: 600; }
.jr-actions { display: flex; flex-wrap: wrap; gap: 6px; }
.jr-empty { padding: 48px 20px; text-align: center; color: #6b7280; }
.jr-bulk { display: flex; flex-wrap: wrap; gap: 8px; align-items: center; padding: 12px 14px; background: #f9fafb; border-top: 1px solid #e5e7eb; }
.jr-pagination { margin-top: 16px; }
.jr-form-card { background: #fff; border: 1px solid #e5e7eb; border-radius: 12px; padding: 22px; max-width: 780px; }
.jr-field { margin-bottom: 16px; }
.jr-field label { display: block; margin-bottom: 6px; font-size: 13px; font-weight: 600; color: #374151; }
.jr-field-row { display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 14px; }
.jr-check { display: inline-flex; align-items: center; gap: 8px; font-size: 14px; font-weight: 600; cursor: pointer; }
.jr-muted { color: #6b7280; font-size: 12px; }
@media (max-width: 640px) { .jr-field-row { grid-template-columns: 1fr; } }
</style>
