# Database mapping and verification status

## Connection and inventory

- **Connectivity:** manually verified by the user outside the sandbox with `php artisan db:show --counts` on PostgreSQL 18.6 (Postgres.app), database `prairierentals_dev`, host `127.0.0.1`, port `5432`.
- **User-reported counts:** 48 tables; total size 14.76 MB; `auth.user_account` 4 records; `auth.refresh_token` 198; `public.vehicle` 25; `public.vehicle_profile` 20; `public.vehicle_rates` 20; `public.vehicle_search_document` 2,200.
- **Verification distinction:** the user-reported connection and counts verify connectivity and selected table counts, not the entire runtime schema. Read-only `php artisan db:table` inspection from this task verified only the auth/customer/fleet/location/reservation/rental tables listed below. Other live tables, constraints, and seed values remain to be checked before their implementation.
- **Static dump:** local `references/database/database_schema.sql` parser found 46 tables, 64 FK declarations and 46 PK declarations. It is stale/different from the current live inventory and omitted the current `auth` schema. Its procedure `sp_update_return_status` permits Received → Inspection → Completed; do not invent other live return statuses. Static dump details are not proof of current runtime definitions.

## Existing authentication definitions — read-only inspection

`php artisan db:table auth.user_account` confirmed 7 columns: `account_id uuid` (generated UUID, primary key), `login_email text` (unique), `password_hash text`, nullable `customer_id int4`, nullable `employee_id int4`, `is_active bool`, and `created_at timestamptz`. Unique indexes exist for login email and separately for non-null customer and employee account links. Foreign keys point to `public.customer(customerid)` and `public.employee(employeeid)`.

`php artisan db:table auth.refresh_token` confirmed 6 columns: `token_id uuid`, `account_id uuid`, `token_hash text` (unique), `created_at timestamptz`, `expires_at timestamptz`, nullable `revoked_at timestamptz`; `account_id` references `auth.user_account(account_id)`. Do not create duplicate authentication tables. Use the existing account and password hash, and do not repurpose refresh tokens.

## Phase 2 public/client tables inspected

- `public.customer`: `customerid`, `email`, `phone`, `address`; no name column was found.
- `public.vehicle`: `vehicleid`, `vehicletypeid`, `locationid`, `vin`, `licenseplate`, `manufacturer`, `model`, `vehicle_year`, `vehicle_condition`, `mileage`.
- `public.vehicle_type`: `vehicletypeid`, `classification`, `description`.
- `public.vehicle_profile`: `vehicle_id`, `vehicle_kind`, `features jsonb`, `created_at`; count is 20 for 25 vehicles. Profiles are optional. Use a left join and show base vehicle data when absent.
- `public.vehicle_rates`: `rateid`, `vehicletypeid`, `daily`, `weekly`, `startdate`, `enddate`; rates are per vehicle type, not per vehicle. Count is 20 and must not be assumed to cover every current type/date. Use a date-aware left join and an honest “rate unavailable” fallback.
- `public.location`: `locationid`, `province`, `city`, `address`, `locationname`, `postalcode`, `email`, `phone`, `description`.
- `public.pickup_location`: `locationpickupid`, `locationid`, nullable `description`.
- `public.reservation`: `reservationid`, `customerid`, `vehicletypeid`, `locationpickupid`, `locationreturnid`, nullable `vehicleid`, `pickupdate`, `returndate`, `status`, nullable `notes`; inspected status values are `Confirmed`, `Pending`.
- `public.rental`: `rentalid`, `reservationid`, `vehicleid`, `employeeid`, `pickupdate`, `returndate`, `rentalstatus`, `fuelagereturned`, `mileagereturned`, `mileagepickup`, nullable `rentalnotes`; inspected status value is `Completed`.

Runtime descriptions and query evidence are in `test-results/phase-01/task-004-*-schema.txt`. Status/category/branch values were read via Laravel query builder without selecting customer data. Full schema verification for later workflows remains pending. The database remains unchanged; no migration, seed, write query, reset, truncate, or import was run.

The Phase 2 catalog SELECT was subsequently exercised against the live connection in read-only mode. It returned 20 locations, 20 categories, 24 vehicles available for the query's default date window, five without optional profile details, and no eligible vehicle without a matching rate. Evidence is the aggregate-only `test-results/phase-02/task-005-postgres-catalog.txt`; no vehicle rows or personal customer data were printed. The observed count is availability-window-specific and does not replace the user-reported 25-row vehicle table count.

## Phase 3 Yard workflow schema — inspected read-only

System catalog name lookup found `public.vehicle_return`, `inspection`, `inspection_item`, `checklist_item`, `damage_report`, `damage_assessment`, `damage_evidence`, `damage_type`, `return_reinspection_request`, `return_reinspection_result`, `return_status_history`, `return_charge`, and `return_location`. `db:table` definitions and aggregate values were inspected; evidence is `test-results/phase-03/task-001-*-schema.txt`, `task-001-yard-runtime-values.txt`, and `task-001-yard-check-constraints.txt`.

- `vehicle_return`: `returnid` PK, unique `rentalid`, `locationreturnid`, `employeeid`, `returnstatus`, `processedat`, nullable notes. It references existing rental, return location and employee rows. Runtime status values present are `Received` and `Completed`; the previously inspected procedure permits the transition `Received` → `Inspection` → `Completed`.
- `inspection`: one row per `returnid` (unique), employee, inspection date/type, overall condition, pass flag and notes. Runtime inspection type observed: `Return`.
- `checklist_item`: `checklistitemid`, name, category, nullable description, required flag. Twelve labels/required flags were read without customer data and saved in `task-001-checklist-seed-values.txt`.
- `inspection_item`: unique `(inspectionid, checklistitemid)`, condition status, passed flag, optional notes. Runtime condition values observed: `Good`, `Damaged`.
- `damage_report`: inspection/type IDs, required description/severity/date/status and optional location. Existing report status observed: `Assessed`. `damage_assessment` is unique per damage and stores estimated repair cost, customer responsibility, optional recommended charge and notes. Read-only inspection of live trigger `trg_validate_damage_assessment` and function `fn_validate_damage_assessment` confirmed that a positive recommended charge is rejected when `customerresponsible` is false.
- `damage_evidence`: damage ID, private file reference, evidence type, captured time and optional description. This is metadata for evidence; Phase 3 demo files remain in the isolated private demo storage and do not write this table.
- `return_reinspection_request`: return/requesting employee/optional assigned Yard employee, optional original inspection, nonblank reason, optional requested items, status and timestamps. A unique index prevents more than one active request per return. Allowed statuses: Requested, InProgress, Submitted, Closed, Cancelled. No request rows existed when values were inspected.
- `return_reinspection_result`: request, inspecting employee, optional follow-up inspection, nullable damage, mileage/fuel observations, notes and submitted time.
- `return_status_history`: return ID, status, timestamp and optional notes. `return_location` maps return-location IDs to existing locations. `return_charge` links a return and rental charge, optionally a damage report.

The live `sp_update_return_status` procedure was read-only inspected from `pg_proc`: it accepts only Received, Inspection and Completed, no-ops on same-status updates, enforces Received → Inspection → Completed, and appends `return_status_history`; it locks the return row during a transition. These live tables are not mutated by the Yard demo. The isolated demo SQLite record keeps the return status in the DB-compatible set and stores damage review, submitting, sent-to-office and reinspection workflow as demo substates. This avoids inventing PostgreSQL status values while supporting the requested Yard screens. No employee/customer data rows were selected; no PostgreSQL write occurred.

## Phase 2 integration rules

- Use `DATA_MODE=demo|postgres`, selected server-side. Demo mutations stay in server session/demo storage. PostgreSQL fleet/client reads use parameterized query-builder queries and least privilege; no write is enabled.
- Authenticate customers against existing `auth.user_account`, require an active customer-linked account and deny employee-linked accounts on the client portal. Do not rely on a client-provided role.
- Public fleet queries should left join `vehicle_profile` and date-eligible `vehicle_rates`. A missing profile/rate must not hide a vehicle or fabricate a price.
- Do not write reservations, payments, password resets, or account registrations to PostgreSQL without an explicit reviewed migration/write authorization. In Postgres read-only mode, disable unsupported actions with a clear explanation rather than silently simulating them.
- Use existing `reservation.customerid` ownership scope for client reads. No customer records or credentials belong in test logs/screenshots.
