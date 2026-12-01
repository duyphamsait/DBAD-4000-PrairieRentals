# AGENTS.md — PrairieRentals

## Mission
Build a polished, responsive, demonstrable Laravel application for a Canadian vehicle rental company. Public customer website, authenticated Client area, Yard Staff portal and Office Staff portal share ONE design system. The approved visual concept uses modern emerald green and amber orange with neutral surfaces and graphite dark mode. After the web application is validated, create an editable Figma counterpart from the same design contract. Do not implement the Figma plugin before the web acceptance gate.

## Read before changing anything
1. `AGENTS.md` (this file); `docs/REQUIREMENTS.md`, `docs/DESIGN_SYSTEM.md`, `docs/ACCEPTANCE.md`, and `design/tokens.json` if present. Create missing specifications before implementation; this AGENTS.md takes precedence over legacy React instructions.
2. Inspect the actual repository, package manifests, existing code, `A(1).fig`, approved concept image, and `database_schema(1).sql` if present. The Figma file is a content/workflow reference, not the old visual style. If native Figma nodes cannot be read, use its thumbnail/export or request a frame export; do not pretend to have parsed it.
3. Keep existing working code and conventions when compatible. Record deviations and assumptions in `docs/IMPLEMENTATION_LOG.md`. Never invent database columns or claim a feature is integrated without running it.

## Non-negotiable architecture
- Use ONE Laravel application: PHP, Blade, Vite, Tailwind CSS, Alpine.js, Lucide icons and PostgreSQL. Use existing compatible Laravel/PHP versions; for a new project choose a supported version compatible with the installed runtime. No React, Inertia, Express, separate SPA, REST API layer, or Livewire unless explicitly approved. Vite builds assets only. Use Laravel web routes, controllers, Form Requests, services, policies, Eloquent/query builder, sessions and CSRF. Use ordinary form submissions and redirects; Alpine handles local UI interactions. Avoid unnecessary dependencies and infrastructure.
- Organize `resources/views/components/{ui,forms,navigation,feedback,data,domain}`, `resources/views/layouts`, and `resources/views/{public,auth,client,yard,office,design-system}`; `resources/css` for generated tokens and shared styles; `resources/js` for reusable Alpine modules; `app/{Models,Services,Enums,Policies,Http}` for server logic. Use Blade anonymous or class-based components with validated props, named slots and attribute merging. Centralize variant class maps; never dynamically construct Tailwind class names that the scanner cannot discover.
- Single source of truth: `design/tokens.json` → deterministic token generator → generated CSS variables and PHP/JavaScript token metadata. Never hand-edit generated files. Include primitive and semantic tokens, Light/Dark mode mappings, component tokens, typography, spacing, layout, focus, border, radius, elevation and motion. Run token generation and drift checks in CI. Design tokens must also be consumable by the future Figma plugin.
- NO raw hex/rgb, arbitrary spacing, repeated font sizes, shadows or brand styles in feature screens or component CSS; exceptions are generated tokens, asset artwork and test fixtures. Use semantic tokens for foreground/background/border/status/action. Use role-neutral shared components; role differences belong in permissions, data and configuration. Do not fork component implementations for Light/Dark or for desktop/mobile.
- Shared theme controller (Alpine store and early initialization script): `light | dark | system`; honor OS preference, persist chosen theme, prevent flash on first render, update `data-theme` and `color-scheme`. One DOM tree, one stylesheet/component. Public site and portals share theme preference.
- Build reusable primitives first. Expose validated, documented `variant`, `size`, `state` (where meaningful), `disabled`, `loading`, icon and composition slots. Prefer composition over boolean-prop explosion. Native focus/hover/active/disabled states use CSS and accessible HTML; controlled business states use props. Do not expose impossible interactive states as production props just to support a visual gallery.
- Separate domain states from visual variants. Central status registry maps domain values to label, tone, icon, description and allowed actions. Never scatter status strings, permission logic or inline status colors across pages. State machine/service decides transitions; UI renders them. No role-specific duplicate Button, Card, Input, Table, StatusBadge, Modal or Layout.
- Centralize routes, role navigation, permission policy, Form Requests, formatters (CAD, en-CA dates, kilometres, fuel fraction), and responsive patterns. Use view models independent of raw SQL row shapes. Validate and normalize server inputs.
- Blade pages compose shared components and layouts; no SQL, business logic or network calls inside visual primitives. Never copy/paste whole pages to create variants.
- Shared `DataTable` and responsive card/list rendering use the same column/data definitions; shared `FormField` provides label, help and error association. Layout shells may differ in structure (public header vs staff sidebar), but must reuse shared navigation controls and tokens.
- Document all component contracts, variants, slots, states and examples in `/design-system` (development/demo only) ; include visual state matrix in BOTH themes and all role-independent primitives. Each component has one implementation. Add automated interaction and accessibility tests.

## Database and security rules
- Existing DB name: `prairierentals_dev`. Never reset, drop, truncate, reimport the supplied dump into it, or run schema modifications automatically. Do not commit real credentials, database dumps or private customer/staff data. Keep SQL and Figma reference files local or in authorized course storage; use .gitignore. No frontend DB connection, credentials or direct DB query.
- Read-only DB integration first. Inspect schema, constraints, seed values and actual runtime metadata. PostgreSQL queries must be parameterized; use transactions, locks and idempotency where needed. Use least-privilege DB accounts. No write to existing DB without explicit user permission and a reviewed migration/rollback plan; write tests against a disposable test DB only.
- `DATA_MODE=demo|postgres` server-side, explicit in UI; demo has deterministic fictional data and simulated mutations across roles, persisted locally or in a dedicated demo store. Postgres read-only default; do not silently fall back to demo. Display unavailable actions honestly. Support separate reset-demo action; never expose reset on live mode.
- The local static SQL dump did not describe the authentication tables currently present in the live database. The user manually verified connectivity to PostgreSQL 18.6 (`prairierentals_dev`, `127.0.0.1:5432`); they reported 48 tables, 14.76 MB, and `auth.user_account`/`auth.refresh_token` record counts. Read-only runtime inspection confirmed their definitions. Always inspect existing auth table definitions before implementing authentication. Use `auth.user_account`; do not create duplicate users/account/password-reset tables or run scaffold migrations against the existing DB. Its current columns are `account_id`, `login_email`, `password_hash`, nullable `customer_id`/`employee_id`, `is_active`, `created_at`. Authenticate active customer accounts server-side, verify the existing hash, use secure sessions/CSRF/rate limits, and enforce customer ownership. `auth.refresh_token` exists but must not be repurposed; use it only if a separately reviewed token workflow requires it. Demo sign-in/registration must be labeled, isolated to demo session state, and must not infer a real account role from client input. Real DB mode must never expose personal records via a demo role selector.
- Distinguish connection/count verification from full schema verification. Record which live tables and constraints were actually inspected; do not claim the entire runtime catalog is verified from a connection check or the static dump. The live DB currently differs from the supplied static dump (48 live tables versus 46 in the dump). The runtime vehicle/profile/rate tables are incomplete/independently keyed: catalog joins must tolerate missing profiles and missing type rates with left joins and honest UI fallbacks.
- No real credit-card collection/processing in this assignment. Use clearly marked simulated payment, no card details stored. No real emails or third-party writes. Uploaded evidence: demo previews or authorized storage only, validate type/size and ownership; no secrets in URLs.
- The SQL procedure `sp_update_return_status` permits only Received → Inspection → Completed. Keep review/reinspection as workflow/substates derived from related records or demo model; never write invented status strings into live DB. See requirements for detailed mapping.

## Implementation workflow
- Work incrementally in phases listed in `docs/REQUIREMENTS.md`. First inventory and document; implement and validate each phase before proceeding. Do not stop at a plan or static mockups when asked to implement.
- Add feature tests while implementing; use Laravel PHPUnit or Pest feature tests, Playwright and axe; use Vitest only for substantial JavaScript logic. Verify keyboard, focus, contrast, responsive layout, theme switch and full end-to-end flows. Tests must not rely on the user's live DB.
- Provide `composer install`, `npm ci`, `php artisan serve`, `npm run dev`, `npm run build`, `php artisan test`, `npm run test:e2e`, `npm run tokens:generate`, `npm run tokens:check`, and PHP/JS lint commands (document exact scripts). Provide `.env.example` with placeholders, README, demo accounts/instructions, screenshots and reproducible test logs.
- At each phase record changed files, commands, results, blockers, unfinished items and next steps. Never claim tests passed if not run; distinguish demo simulation from real integration. Do not commit/push/deploy or mutate live services without explicit authorization.
- Final handoff: a running web demo, clean source, component gallery, documented tokens, screen/flow registry, visual checks, and Figma-ready manifest. Figma creation is a later explicitly approved phase. No raster screenshots as substitute for editable Figma UI.

## Mandatory task reports, phase gates and resumable checkpoints

- Before starting a task, read `docs/PROGRESS.md` and the latest relevant task report. Initialize them if missing. Reuse recorded findings; inspect only relevant changed files. Do not repeatedly scan unchanged references.
- Every meaningful implementation, investigation, bug fix or test task must produce `docs/reports/phase-NN/TASK-NNN.md`, including failed or blocked tasks. Group tiny related edits into one task. Use sequential IDs within each phase; never overwrite an unrelated report.
- Task reports must be concise (normally 10–25 lines): task ID/title, objective, status (PASS / PARTIAL / BLOCKED / FAIL), changed files, implementation summary, commands/tests and actual results, evidence paths, assumptions/decisions, remaining work and next action. PASS requires verified acceptance criteria; explicitly mark unrun tests.
- Save actual relevant test/build output under `test-results/phase-NN/` using task-specific filenames; save screenshots when visual verification is relevant. Never fabricate evidence or include credentials, personal data or secrets. Record exit codes and failure counts where available.
- After every task, update `docs/PROGRESS.md` with current phase/task, completed and pending items, blockers, latest report link, verification status and exact next action. Record durable technical decisions in `docs/IMPLEMENTATION_LOG.md` only when needed; link rather than duplicate reports.
- At each phase boundary create `docs/reports/phase-NN/SUMMARY.md`: scope, task links, acceptance criteria with PASS/FAIL/NOT RUN, build/test totals, known limitations, demo instructions, and recommendation for the next phase. Do not mark a phase complete with unresolved mandatory failures. Stop for user approval before the next phase unless the user explicitly authorizes continuation; Figma always requires explicit website approval.
- If interrupted or blocked, save a checkpoint before ending whenever possible. Never claim unfinished work is complete. Final chat response should be short: status, key changes, verification, blockers and report paths. Reports are mandatory even when the user requests minimal chat output.
- Keep this academic demo simple and token-efficient. Use focused tests per task and broader tests at phase gates. Do not duplicate logs or generate lengthy narratives. Reporting must not reduce functional, theme, reusable-component, variant, state or accessibility requirements.

## Approved visual direction and component contract
- Modern emerald and amber-orange, not traditional forest-green panels or wheat ornaments. Use neutral white/cloud surfaces in light mode and graphite surfaces in dark mode. Emerald represents prairie grass, movement and reliability; amber represents sunlight, wheat and road markings. Use amber sparingly with dark text. Proposed starting primitives: emerald #087A4C, amber #F59E0B, graphite #111827, cloud #F5F7FA, white #FFFFFF, steel #6B7280. These are proposed values, not measured image samples. Adjust centrally for contrast; record rationale. Keep semantic success/warning/error/info separate from brand tokens even if colors overlap.
- Use Inter or a locally available equivalent, consistent spacing scale 4/8/12/16/24/32/48/64, responsive widths, clear typography, subtle borders, restrained shadows. Public website uses vehicle photography and top navigation; staff portals use neutral sidebar, tables and task-oriented dashboards. Yard workflows prioritize tablet/mobile and 48px touch targets.
- Components: Button/IconButton, FormField/Input/Select/Textarea/Checkbox/Radio/DatePicker, Card/StatCard, Badge/StatusBadge, DataTable/Pagination, Navbar/Sidebar/Breadcrumb/Tabs, Modal/Alert/Toast/Spinner/Skeleton/EmptyState, Stepper, VehicleCard, RentalCard, InspectionChecklist, DamageMarker, PhotoUpload, ThemeSwitcher. Compose rather than duplicate. Example: `<x-ui.button variant="primary" size="md" :loading="$saving">Continue</x-ui.button>`; same implementation for all roles. Variants primary/secondary/accent/outline/ghost/danger; sizes sm/md/lg; native default/hover/active/focus-visible/disabled plus loading where relevant. Use a gallery-only mechanism to demonstrate pseudo-states. Loading prevents duplicate submissions; errors associate with fields; dialogs trap and restore focus.
- Keep `design/tokens.json`, `design/components.json`, `design/variants.json`, `design/states.json`, and `design/screens.json` as documented machine-readable contracts. Component/variant/state registries must drive or be validated against actual Blade implementations; no independent hand-maintained copies. Token generation emits CSS variables and Tailwind mappings; never duplicate literal palette in Tailwind config. Gallery must use real components, not replicas. Add drift tests and a check for raw visual values in feature templates. Demonstrate changing one token and one shared component updates all relevant screens without page edits.
- WCAG 2.2 AA target: verify actual contrast in both themes (4.5:1 normal text, 3:1 large text and relevant non-text UI), keyboard navigation, visible focus, reduced motion, zoom/reflow, accessible names, errors and status announcements. Keep automated axe/browser checks with their phase acceptance evidence. Defer remaining manual native-zoom, screen-reader/assistive-technology and non-text contrast checks to Phase 5, list each outstanding item explicitly, and do not claim full conformance before they are completed.

## Required screens and demo flow
- Public Client website: home with search, browse/results with filters, vehicle details, comparison, locations, about, FAQ, contact. Search without login; require sign-in/register at booking, preserve selected vehicle, dates and locations, revalidate availability. Auth: login, registration, forgot/reset password, session expired/access denied. Staff login separate entry; role determined server-side.
- Client account: dashboard, checkout, confirmation, reservations, active rentals, history, return status/summary, damage and charges, invoices/payments, profile.
- Yard: dashboard, return queue, vehicle return, inspection form, mark damage, photo evidence, confirm return, damage review, submitting, return completed, sent to office, reinspection queue/form/result, fleet/details and inspection history. Preserve the original clean-return and issue-return flows from A.fig.
- Office: dashboard, reservations/details, rentals/details, return review queue/details, damage assessment/evidence, request reinspection/result, charge assessment, payments, finalize return, customers/details, fleet/details, maintenance, inventory, reports and settings. Secondary screens may be simplified for coursework but must be navigable, with honest empty/unavailable states rather than dead controls.
- Demo must support cross-role persistence: client books → yard inspects → clean return completes OR issue goes to office → optional reinspection → charges/finalization → client sees final summary. Use deterministic fictional data in isolated demo storage; label simulated payment and email. Keep original DB read-only until explicitly authorized. Do not silently simulate actions in postgres mode.

## Delivery gates
1. Inventory actual schema and references; reconcile legacy requirements with this Laravel stack. Document missing sources and unresolved mappings.
2. Bootstrap Laravel/Vite and token generator; implement shared layouts/components and `/design-system` gallery (both themes, all meaningful variants/states).
3. Build public website, auth and client flows; then yard and office workflows. Connect read-only fleet data where available; test isolated demo writes.
4. Run build, backend tests, browser E2E, contrast/axe checks and responsive checks at 390/768/1024/1440px. Capture actual screenshots and document limitations. No horizontal overflow except intentional accessible table scrolling. Verify guest booking redirect, role isolation, clean/damaged returns and reinspection, theme persistence and shared-component reuse.
5. Obtain user approval of working website before Figma implementation. Generate editable native frames, Auto Layout, variables with Light/Dark modes, components/variants/instances and prototype connections using shared contracts plus explicit layout specifications. HTML/CSS cannot automatically guarantee identical editable Figma layouts; compare and correct against website screenshots. Exactly five pages: Cover, Flow and States, Design System, Prototype, Accessibility. Include role/device entry points, original flows, status matrices, rationale and actual accessibility evidence. Do not overwrite original A.fig. 

## Mandatory Visual Design Quality

Although this project is an academic functional demo, its visual design must meet the quality expectations of a professional commercial application.

Functional correctness and passing automated tests alone are not sufficient for UI acceptance.

### Visual requirements

- Strong visual hierarchy and intentional page composition.
- Professional typography and consistent spacing.
- Clear primary and secondary actions.
- High-quality, relevant vehicle imagery.
- Consistent iconography using Lucide.
- Well-designed cards, tables, forms and navigation.
- Meaningful empty, loading, error and success states.
- Clear surface hierarchy in Light and Dark modes.
- Subtle, purposeful transitions and micro-interactions.
- Responsive layouts designed intentionally for desktop, tablet and mobile.

### Role-specific experience

- Public website: premium commercial vehicle rental experience.
- Client portal: modern, approachable customer dashboard.
- Yard portal: efficient, touch-friendly operational interface.
- Office portal: professional management and analytics dashboard.

### Avoid

- Generic Laravel scaffold appearance.
- Developer-tool or wireframe-like interfaces.
- Excessive small text.
- Dense layouts without visual hierarchy.
- Placeholder emoji instead of professional icons or imagery.
- Repetitive card grids without meaningful composition.
- Excessive borders, badges and unnecessary decorative elements.
- Treating every screen as a generic CRUD page.

### Architecture preservation

Continue using centralized design tokens and shared Blade components. Improve shared components centrally instead of duplicating styles across pages.

Do not introduce unnecessary frameworks, dependencies or backend complexity.

### Visual acceptance gate

Before completing a phase:

- Capture representative desktop, tablet and mobile screenshots.
- Capture Light and Dark versions.
- Review visual hierarchy, alignment, spacing, typography and component consistency.
- Compare the implementation against the approved visual concept.
- Document remaining visual limitations.
- Obtain user approval of visual quality.

Automated tests cannot replace visual acceptance.