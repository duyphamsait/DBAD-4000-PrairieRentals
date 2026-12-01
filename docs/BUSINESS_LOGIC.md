# Business logic constraints

## Phase 2 behavior

- Public search validates dates and filters the fleet by selected location/class/search term. PostgreSQL mode checks read-only overlap against inspected `Confirmed`/`Pending` reservation values, respects assigned vehicles and unassigned reservations of the same type, and uses date-matched rates.
- Vehicle profile and rate joins are optional. Missing profile data does not hide base vehicle details; a missing matching rate produces “Rate unavailable.”
- Demo sign-in, registration and reservations are explicitly simulated and stored only in the server session. Demo reservation confirmation rechecks current availability. No payment, email, customer account, reservation or password reset is written to PostgreSQL.
- PostgreSQL Client reads require an active customer-linked account and scope reservations by its server-side `customer_id`. Employee accounts cannot enter the Client portal.

## Later workflow constraints

- The static SQL procedure `sp_update_return_status` permits only Received → Inspection → Completed; a same-status request is a no-op. Review and reinspection belong in related assessment/request records or demo state, not invented live return statuses.
- The supplied static dump describes a reinspection status check of Requested, InProgress, Submitted, Closed, Cancelled, and a damage-assessment trigger that rejects a positive recommended charge when `CustomerResponsible` is false. Verify these against the current runtime schema before later workflows.
- Monetary, date, mileage, seat, payload, fuel and capacity constraints also require runtime definition checks before implementing forms or state transitions.

## Verification limits

The user manually verified PostgreSQL connectivity/counts. Selected auth/customer/fleet/location/reservation/rental definitions and the public catalog SELECT path were read without writes; this is not a full runtime schema audit. The static dump has 46 tables while the live DB has 48 and omits existing auth tables. Exact verification boundaries and future table-inspection work are in `docs/DATABASE_MAPPING.md`.
