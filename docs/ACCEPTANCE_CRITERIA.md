# Acceptance criteria

## Phase 1 review checklist
- [x] Laravel 13 / PHP 8.3 app retained; no second framework or API layer.
- [x] Token source, deterministic generator and generated CSS/JS/PHP metadata.
- [x] Semantic theme mapping and persistent Light/Dark/System theme behavior.
- [x] Thirty-three reusable Blade components, with component and variant registries checked against actual implementations.
- [x] `/design-system` presents real components and a shared variant/state matrix for Button, IconButton, Card, Badge, Input, Icon, Alert and Toast in both themes.
- [x] Token-level text contrast, key non-text control contrast, keyboard interactions, responsive reflow and theme behavior have automated checks and browser screenshots.
- [x] axe WCAG 2.2 A/AA and best-practice scan run in both themes: zero violations across 53 rules; 3 color-contrast items per theme require manual review.
- [x] Both themes tested at a 720 CSS-pixel layout width (equivalent to 1440px at 200% zoom) and at 390/768/1024/1440px; no horizontal overflow.
- [x] User manually verified PostgreSQL connectivity/counts; selected auth/customer/fleet/reservation/rental table definitions were inspected read-only. This is not a full runtime catalog audit; see `docs/DATABASE_MAPPING.md`.
- [x] Schema dump and visual references inventoried; no live DB writes.
- [ ] Screen-reader/assistive-technology review and a native browser 200% zoom session; deferred to Phase 5.
- [ ] Manual review of axe's select-chevron gradient and other incomplete essential non-text contrast items; deferred to Phase 5.
- [x] Shared navigation/form/domain components and public/auth/staff layout shells exist; workflow pages are a later phase.

## Quality gates
Build and isolated automated tests pass. The automated 720px viewport is a zoom-equivalent reflow check, not a native browser zoom session. Screen-reader testing remains unperformed. See `docs/ACCESSIBILITY.md` for the manual checks and exact limits.
