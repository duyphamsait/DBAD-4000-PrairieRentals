# Yard workspace update
Based on Fullscreen-Inspection-Draft and Return-Queue-Debug staff layout. Includes prior draft backend and tests so installation can also be made over the previous guided inspection version. Back up or commit local changes first.

- Standard Yard pages retain existing staff layout, account, mobile menu and footer; desktop sidebar collapses to 72px. Inspection uses a dedicated workspace branch of the same staff component. Both use the same persisted sidebar preference and 1024px mobile breakpoint.
- Each inspection area occupies its own visible screen in the same form (not separate HTTP routes). Existing draft save/restore and private evidence remain. Header Back to return queue saves before leaving during editing. Footer Previous step and Next step navigate between areas; Review is the existing server-rendered review page.
- Existing routes, PostgreSQL and checklist schema unchanged; prior draft installer adds demo routes and draft store creates its SQLite table.

Install: unzip over project, php install-inspection-drafts.php, php artisan optimize:clear, php artisan view:cache. Run php artisan test --filter=InspectionDraftTest and php artisan test --filter=GuidedInspectionTest. No npm build required for inline CSS/JS.

Verify on desktop/mobile: sidebar across pages, active navigation, keyboard, draft restore with photos, previous/next, review and submit, light/dark and WAVE. PHP lint and JS syntax checked; Laravel runtime and browser/WAVE not verified. Existing mobile navigation on standard pages is retained, inspection uses dialog drawer. Draft persistence depends on successful server save.
