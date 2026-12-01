# Architecture

Single Laravel 13 app using Blade, Vite, Tailwind CSS 4, Alpine.js, Lucide Vanilla JS, PostgreSQL connection configuration and ordinary web routes/forms. No SPA, REST layer or Livewire. Vite compiles CSS and JavaScript assets.

Design source: `design/tokens.json` → `scripts/generate-design-tokens.py` → generated CSS variables, JS metadata, PHP metadata and compatibility JSON. Shared Blade components live in `resources/views/components`; views compose them through layouts. Theme preference belongs to one Alpine store, with an early head initialization script to prevent a flash. Theme preference is browser-local.

`DATA_MODE=demo|postgres` is selected server-side. Demo uses fictional catalog data and session-only client reservations. PostgreSQL mode performs read-only fleet, active customer authentication, customer profile and owned reservation queries against the selected runtime schema documented in `docs/DATABASE_MAPPING.md`. Existing `auth.user_account` and `auth.refresh_token` are used; no duplicate auth tables are created. PostgreSQL account registration, reservations, payments and reset emails are disabled. Existing schema remains unchanged. Automated tests use in-memory SQLite or session fixtures via `phpunit.xml`; no test depends on the user's PostgreSQL database.
