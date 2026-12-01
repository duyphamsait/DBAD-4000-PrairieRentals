# Accessibility target and current evidence

Target WCAG 2.2 AA. Shared base provides skip navigation, semantic landmarks, focus-visible styling, native button behavior, labeled inputs with associated help/errors, status feedback roles, minimum touch sizing for primary controls and reduced-motion handling. The theme switcher exposes `aria-pressed` and follows system preference. Shared components and variants are presented from the actual Blade views in both themes.

## Automated/browser evidence

- axe-core run against `/design-system` in Light and Dark: 53 rules passed, zero violations in each theme. axe left 3 color-contrast nodes per theme for manual review: decorative spacing samples with very small labels and the custom select chevron background gradient. The report is `test-results/phase-01/task-002-axe-final.json`.
- Keyboard browser checks cover visible focus, dialog focus containment and Escape/close behavior, and Tabs ArrowLeft/ArrowRight selection/focus.
- Reflow passes at 390, 768, 1024 and 1440 CSS pixels. A 720 CSS-pixel viewport was checked as the effective layout width for a 1440px viewport at 200% zoom; this is not a native browser zoom session.
- Token contrast checks: primary action text 5.39:1 Light / 9.23:1 Dark; focus indicator 5.39:1 Light / 8.26:1 Dark; input border 4.83:1 Light / 3.67:1 Dark. These key non-text controls exceed 3:1. Neutral card/divider borders are decorative grouping boundaries.
- Status and accent text/background contrast is checked by axe; status badge tint percentages were adjusted after the initial scan found failures.
- Repeat the scan after installing axe-core outside the application: `AXE_CORE_PATH=/path/to/axe-core/axe.min.js BASE_URL=http://127.0.0.1:8000 python tests/e2e/axe_accessibility.py`.

## Manual checks not completed

- Screen-reader and other assistive-technology navigation was not tested. Defer to Phase 5.
- Native browser 200% zoom and OS magnifier behavior were not tested; viewport-width simulation is not a native zoom session. Defer to Phase 5.
- Essential non-text contrast that axe reports as incomplete, including the CSS select-chevron gradient and component state/focus samples, requires rendered manual inspection in both themes. Defer to Phase 5.
- Keyboard navigation, focus visibility, desktop/mobile reflow, and the zoom-equivalent viewport checks performed in automated tests are recorded per phase; they do not replace native zoom or assistive-technology review.
- At Phase 5, record actual browser/OS/assistive technology, pages and themes examined, checks performed, issues found and remediation. Do not mark these items passed until that evidence exists.
- axe results and token calculations do not establish full WCAG compliance; manually review focus appearance, non-text states, errors/status announcements and screen-reader behavior during Phase 5.

## Phase 2 automated evidence

- Axe-core ran against 20 public, authentication, checkout/confirmation and Client routes in Light and Dark (40 route/theme scans). Each scan passed 36–42 rules with zero violations. Axe left 58 color-contrast nodes marked incomplete across both themes; they are not counted as passing. The full targets/reasons are in `test-results/phase-02/task-005-axe.json`.
- The incomplete contrast nodes include arrow-only decorative text and native select background gradients; use the saved targets to identify any essential UI controls, then visually verify those controls in Phase 5. The public hero container's unsupported `aria-label` was removed; the descriptive vehicle icon retains its accessible name.
- Playwright checked keyboard entry through the public skip link, page errors, demo guest booking and client navigation, theme persistence, and no horizontal overflow at 390/768/1024/1440px on public and Client pages. It did not run a native browser 200% zoom session or assistive technology.
- `npm run tokens:check` verified selected semantic text/action and filled-control pairs at 4.5:1 or greater. This automated check is not a manual assessment of essential non-text contrast.

## Phase 3.5 TASK-002 focused review (2026-11-25)

Axe ran on Public Homepage, Client Dashboard and Yard Dashboard in Light and Dark via headless Chrome: zero reported violations in six scans (`test-results/phase-03.5/task-002-axe.json`). Color contrast had incomplete checks: 12 nodes per theme on Public, 2 per theme on Client and Yard. This is not a full contrast pass or WCAG certification. Browser checks found no unintended horizontal overflow at 390/768/1024/1440 px; Yard mobile menu opened via Enter, closed via Escape and restored focus. Native 200% zoom, screen reader, complete keyboard traversal and essential non-text contrast were not performed and remain Phase 5 manual checks. Python Playwright E2E was blocked by its missing package; Chrome CDP checks were performed separately.
