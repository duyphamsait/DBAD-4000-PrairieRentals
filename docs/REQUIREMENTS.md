# Requirements and phases

## Product scope
A responsive Canadian vehicle-rental application in one Laravel + Blade + Vite app. Public customers can search without signing in; booking requires server-side authentication. Client, Yard and Office experiences share a design system. Demo data is fictional and isolated. PostgreSQL integration is read-only by default. Do not present demo authentication, payment, email, or writes as production integrations.

## Phases
1. Inventory schema and references; complete architecture and design contracts; implement tokens, shared themes, Blade primitives/layout and `/design-system`; validate artifacts/accessibility baseline. No feature workflows before review.
2. Public search, auth entry and client rental journeys.
3. Yard inspection and Office return assessment with cross-role demo flow; add read-only fleet integration only after runtime schema verification.
4. Automated functional, responsive, theme, accessibility and security checks; capture actual evidence.
5. After web acceptance, create editable Figma counterpart without overwriting the reference.

## Phase 1 acceptance
Generated artifacts derive from `design/tokens.json`; references resolve; generation is deterministic. Theme supports light/dark/system, OS preference and local persistence. Components have validated centralized variants and accessible labels. Playground uses those actual components. Feature screens use semantic tokens and shared components. PostgreSQL is inspected without writes. See `docs/ACCEPTANCE_CRITERIA.md` for gates.

## Known constraints
Assignment/rubric absent. The user manually verified PostgreSQL 18.6 connectivity and selected table counts on `prairierentals_dev`. Read-only definitions for existing auth and relevant Phase 2 tables were inspected; this is not a full live catalog audit. The supplied static schema dump differs from the live database and omits auth tables. Preserve the DB without migrations or destructive operations, use existing auth tables, and inspect additional definitions before later workflow work. Remaining native zoom, assistive-technology and manual non-text contrast checks are deferred to Phase 5. A native Figma canvas is bundled with a thumbnail; no full node audit is claimed.
