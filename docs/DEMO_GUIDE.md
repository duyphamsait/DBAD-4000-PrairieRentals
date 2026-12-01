# Demo guide

## Local setup

Install dependencies with `composer install` and `npm ci`, copy `.env.example` to `.env`, run `php artisan key:generate`, and build with `npm run build`. Keep `DATA_MODE=demo` for the academic demo, then run `php artisan serve` and visit `/`.

## Public and client flow

Browse and filter vehicles without signing in, compare selections, open vehicle details and continue to booking. The demo booking preserves dates and vehicle selection through sign-in. Demo credentials appear on the sign-in page and can be overridden by `DEMO_CLIENT_EMAIL` and `DEMO_CLIENT_PASSWORD`. Demo reservations live only in the current server session. No email, password, payment card, or reservation is written to PostgreSQL.

The profile, reservations, active rentals, history, returns and payments pages are available from the Client portal. Some information is a clearly labeled placeholder until its later workflow is implemented.

## PostgreSQL mode

Set `DATA_MODE=postgres` to read existing fleet data and authenticate against the existing `auth.user_account` schema. No account, reservation, payment or password-reset writes are implemented in this mode. Do not run migrations, seeders, reset commands or imports against `prairierentals_dev`. See `docs/DATABASE_MAPPING.md` for the distinction between user-verified connectivity and the selected table definitions inspected so far.

Missing vehicle profiles or date-matched rates do not hide vehicles or produce invented rates. The UI displays fallback detail text or “Rate unavailable.”

## Verification

Run `php artisan test --compact`, `npm run tokens:check`, `npm run build`, `npm run lint:php`, `npm run lint:js` and `npm run test:e2e`. Axe accessibility checks use `AXE_CORE_PATH=/path/to/axe.min.js BASE_URL=http://127.0.0.1:8000 python tests/e2e/axe_phase2.py` after the app server is running.

Manual native 200% zoom, assistive-technology, and unresolved non-text contrast checks remain explicitly deferred to Phase 5; see `docs/ACCESSIBILITY.md`.
