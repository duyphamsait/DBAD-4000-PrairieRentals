# PRAIRIERENTALS
# Phase 3.5 — TASK-002: Commercial UI Redesign and Advanced UI Compliance

## 1. Project context
PrairieRentals is a functional academic demonstration for SAIT DSGN 4000 — Advanced User Interface. Deliver a polished, believable commercial automotive rental experience, not a production-scale backend. Demonstrate reusable design systems, responsive and accessible interactions, observable workflow states and evidence-based design decisions.

TASK-001 visual design is NOT APPROVED. Passing builds and tests do not establish visual quality. Make structural layout and interaction improvements, not merely cosmetic CSS changes.

## 2. Required references
Read AGENTS.md, docs/PROGRESS.md, docs/REQUIREMENTS.md, docs/DESIGN_SYSTEM.md, docs/ACCESSIBILITY.md, docs/ACCEPTANCE.md, existing acceptance criteria, Phase 3.5 SUMMARY.md and TASK-001.md, TASK-001 screenshots, approved visual concept, design/tokens.json and design/statuses.json. Consult original Figma references where relevant; do not claim native Figma inspection if unavailable.

Locate and read relevant sections of these course references, preferably under references/course/:
- DSGN_4000_Tom_Tat_Mon_Hoc.md
- DSGN4000_Combined_Weeks_01-10.md

If unavailable, report the exact limitation and apply the course principles specified below. Do not claim to have read missing files. Resume from the latest checkpoint; do not repeatedly scan unchanged files or restart completed analysis.

## 3. Scope
Redesign only Public Homepage, Client Dashboard and Yard Staff Dashboard. Shared shells, navigation, components, tokens and image infrastructure may change as necessary; document incidental effects on other screens. Do not individually restyle remaining Phase 2/3 screens, start Office Staff Phase 4, generate Figma or develop production infrastructure. Stop for explicit visual approval.

## 4. Known visual defects
Address each defect or explicitly report it unresolved.

**Public:** small hero heading, weak hierarchy, excessive unused hero space, poor vehicle cropping, inconspicuous booking search, insufficient automotive imagery, generic vehicle icons, weak brand identity, search too far down mobile page, oversized mobile theme controls, weak amber accents.

**Client:** oversized promotional banner competing with rental tasks, insufficient upcoming rental prominence and imagery, weak KPI hierarchy, unclear customer workspace navigation, inconsistent spacing/density, excessive mobile navigation.

**Yard:** duplicate branding and theme controls, public navigation inside staff workspace, weak sidebar and KPIs, cramped tables and unclear actions, oversized tablet sidebar and mobile navigation, overly prominent destructive demo reset, unclear operational priorities, insufficient vehicle identification imagery.

## 5. Commercial visual direction
Premium automotive website and modern professional SaaS dashboards without copying another company's identity. Communicate trust, reliability, simplicity, Canadian prairie identity and operational efficiency. Public should be welcoming; Client personal and task-oriented; Yard efficient and professional. All share one product identity.

Use strong typography, purposeful whitespace, consistent alignment, clean neutral surfaces, restrained elevation, meaningful Lucide icons, automotive imagery, clear action hierarchy and subtle feedback. Avoid generic Laravel scaffolding, academic wireframes, excessive rounded cards, borders, shadows, decorative gradients, tiny labels, redundant badges, repetitive grids, unused space, emoji icons and decorative content competing with tasks.

## 6. Design system architecture
Maintain one centralized primitive/semantic/component token system for colors, typography, spacing, radius, elevation, focus, motion, breakpoints, status and themes. Reuse deterministic token generation. Do not hardcode theme-specific values or raw visual values in feature templates. Extend existing components before creating new ones. Add tokens only for justified gaps, document their purpose, regenerate artifacts and verify both themes. A central token/component change should propagate consistently. Preserve existing component contracts unless justified.

## 7. Color and theme
Preserve emerald/amber branding. Emerald for primary identity/actions, active navigation and selected states. Amber for intentional brand accents and appropriate attention; distinguish brand accent from semantic warning with labels and context. Use existing status registry. Define clear page, navigation, content, card, elevated, input and disabled surfaces. Light mode: clean neutral surfaces and readable contrast. Dark mode: professional graphite hierarchy, not simple inversion or universal pure black. Preserve Light/Dark/System controller and persistence; one compact theme control per shell, placed in mobile menu/account area. Verify theme switching does not reset input or workflow state.

## 8. Typography and spacing
Suggested desktop targets, implemented via responsive tokens rather than hardcoded feature styles: hero 48–64px; app page heading 28–36px; section 20–24px; card heading 16–18px; body 14–16px; KPI 28–36px. Adapt to tablet/mobile. Group related content, separate unrelated sections, maintain consistent gutters, alignment and readable line lengths. Avoid cramped rows, tiny labels, excessive whitespace and stretched layouts.

## 9. Vehicle imagery
Use public/images/vehicles/ and public/images/vehicle-images.json. Previous checkpoint reports 25 registry entries and 25 corresponding files verified. Reuse that result unless assets changed; verify actual rendered mapping and image loading. These are AI-generated representative thumbnails, not verified photographs of actual rental units. Do not search, download or generate additional images.

| ID | Manufacturer | Model | Year | Type ID |
|---|---|---|---|---|
|1|Honda|Civic|2024|1|
|2|Ford|Explorer|2025|2|
|3|Ram|1500|2023|3|
|4|BMW|5 Series|2024|4|
|5|Honda|Odyssey|2024|5|
|6|Tesla|Model S|2025|6|
|7|Toyota|Corolla|2023|1|
|8|GMC|Yukon|2024|2|
|9|Ford|F-150|2025|3|
|10|Chevrolet|Bolt EV|2024|6|
|11|Nissan|Versa|2024|7|
|12|Chrysler|Pacifica|2024|8|
|13|Ford|Expedition|2025|9|
|14|Toyota|Camry|2024|10|
|15|Lexus|ES|2025|11|
|16|Ram|ProMaster|2023|12|
|17|Ford|Transit|2024|13|
|18|Ford|F-350|2025|14|
|19|Kia|Telluride|2024|15|
|20|Tesla|Model Y|2025|16|
|21|Prairie Demo|Return Demo 1|2025|1|
|22|Prairie Demo|Return Demo 2|2025|2|
|23|Prairie Demo|Return Demo 3|2025|3|
|24|Prairie Demo|Return Demo 4|2025|4|
|25|Prairie Demo|Return Demo 5|2025|5|

Create/reuse centralized VehicleImage Blade component and resolver. Support identity, image source, alt text, size/aspect ratio variants, fallback and representative-image disclosure. Lookup priority: verified catalog ID, make/model/year, make/model, verified category representative, accessible fallback. Do not assume SQLite internal IDs match PostgreSQL IDs. Never silently substitute unrelated vehicles. Do not duplicate mapping logic or add DB image columns.

Use imagery for featured/category cards, upcoming rentals and operational thumbnails. Preserve whole vehicle, consistent containers and proportions; avoid stretching, poor cropping and enlarging low-resolution thumbnails. Use existing high-resolution hero asset for hero, explicit dimensions/aspect ratios, appropriate lazy loading (not primary above-fold hero). Check both themes. Record origin, limitations and missing assets; do not invent licensing. Preserve interactive SVG damage diagrams and private evidence; representative imagery is never actual inspection evidence.

## 10. Public Homepage
Primary task: find a suitable rental vehicle. Build premium responsive header with one brand, public navigation, sign-in, compact mobile menu and theme access. Strong hero headline, concise description, clear primary action, existing hero photography, balanced composition, recognizable vehicle and intentional accents. Avoid busy text backgrounds and excessive unused space.

Integrate prominent booking search into hero; preserve fields, validation and search behavior. Use persistent labels and clear Search Vehicles action. On mobile prioritize search before oversized imagery or marketing; expose search in the initial viewport where practical. Keep mobile header compact.

Show attractive category and featured vehicle cards with supplied images, actual catalog categories, make/model, supported specifications, pricing and availability, clear next actions. Handle missing data honestly. Supporting rental process, locations, benefits and help should be concise. No invented reviews, discounts, counts, prices or availability. Preserve anonymous browsing, search, filtering, comparison and details; require authentication only at booking as existing workflow requires, retaining selection across sign-in.

## 11. Client Dashboard
Dedicated customer application shell: one brand, navigation, compact topbar, theme control and account context. Remove unnecessary public navigation; provide secondary link to public site. Clear page heading and concise welcome; remove oversized promotional banner.

Prioritize upcoming/current rental with correct representative image, vehicle identity, reservation/rental ID, actual status, pickup/return dates and locations, and clear next action. Choose relevant rental based on supported workflow state. Do not invent missing data. Meaningful KPI cards only from actual records (upcoming reservations, active rentals, returns, outstanding charges where supported). Show actual activity/status history when available; avoid decorative charts and fabricated history.

Handle no rentals/history, missing image/optional data, unavailable account, recoverable errors and permission restrictions. Empty states explain situation and next action. Desktop sidebar, compact tablet navigation and mobile drawer/menu; never place full desktop sidebar above mobile content. Prioritize rental information early in viewport.

## 12. Yard Staff Dashboard
Professional operator console for frequent users, time pressure and tablet use. Outdoor/glare benefits remain hypotheses until evaluated. Remove public navigation completely. One sidebar, topbar, logo and theme control; clear active role and Demo/PostgreSQL read-only mode. Group navigation by tasks with active indicators and Lucide icons. Collapse/compact sidebar on tablet and use accessible mobile drawer or compact task navigation.

Clear Yard Operations heading, context and primary action, no promotional hero. Meaningful actual KPI counts (awaiting inspection, in progress, reinspection, completed today only where supported), readable values and labels, no fabricated trends. Prioritize return queue and reinspection tasks. Show vehicle thumbnail, identity, return ID, location, status and next action from actual records. Use supported prioritization criteria only; no invented urgency. Provide meaningful empty states.

Improve table headers, alignment, typography, spacing, status labels, actions and keyboard/touch access. Suggested row height 56–72px where appropriate. Adapt to task cards when narrow tables become unsuitable. Avoid unnecessary horizontal scrolling. Important operational touch targets preferably around 44px. Move demo reset to secondary account/settings menu with explicit confirmation and clear isolated-demo impact. Preserve authorization and never reset PostgreSQL.

## 13. DSGN 4000 course alignment
- Evidence discipline: distinguish Observation (actual visible behavior), Prediction (expected consequence for named user/task), Evidence (verification supporting prediction). No invented measured usability improvement.
- Users/context: public occasional users need guidance; clients need rental status/actions; Yard frequent users need throughput, accuracy and efficient task discovery. Different information architecture and density, shared tokens/components.
- Workflow architecture: current state, next action, preconditions, consequences, progress, failure, recovery and completion. Preserve clean/damaged return, Office handoff and reinspection.
- Component anatomy: container/group, visible label, control/action, help/instructions, status/feedback. Contracts cover structure, content, variants, states, behavior and accessibility.
- Observable states where relevant: default, visible focus, loading, empty with next action, recoverable error, permission denied with reason, extreme data (long/missing/duplicated), disabled/read-only. Preserve success/warning/domain states. Do not implement meaningless states just to tick boxes.
- Cognitive load: task priority, grouping, terminology, appropriate density, progressive disclosure, clear primary/secondary actions, no duplicate controls.
- Error prevention/recovery: validation, retain input, understandable errors, prevent duplicate submissions where relevant, progress, confirmation, cancellation and completion feedback. Never mask failures.
- Complex data: meaningful labels, units and context; charts only for actual questions; never color alone for status.
- Mode awareness: distinguish public/client/Yard and demo/PostgreSQL read-only; never imply demo writes update live database.
- Data stewardship: role authorization, privacy, demo isolation, screenshot/log redaction. No unnecessary telemetry or AI features.

## 14. Responsive design
Capture 1440 desktop, 768 tablet, 390 mobile; additionally verify 1024 and intermediate widths. Desktop uses efficient content widths and hierarchy. Tablet adapts navigation, grids, tables and touch controls rather than shrinking desktop. Mobile compact header/drawer, early search/rental/priority tasks, responsive task cards and readable controls. No unintended horizontal overflow, overlaps, clipped essential text, inaccessible actions, stretched images, duplicate navigation or excessive unused space. Long/missing data must not break layouts. Prefer 44px important touch targets; evaluate actual applicable accessibility requirements separately.

## 15. Accessibility
WCAG 2.2 AA evaluation target, not a conformance claim. Preserve semantic landmarks, heading hierarchy, persistent associated labels, accessible names, visible focus, logical keyboard order, accessible menus/dialogs and focus restoration, text/non-text contrast, status beyond color, error identification, reduced motion, alt text, accessible empty/disabled states. Verify keyboard access to navigation, theme, booking search, dashboard actions, Yard menu and reset confirmation. Run focused axe both themes and manual keyboard/responsive checks where possible. Record native zoom, screen-reader, non-text contrast and assistive technology limitations. Preserve Phase 5 obligations. Zero automated violations is not full compliance.

## 16. Component reuse
Reuse existing Blade architecture and equivalent components; names below are illustrative, not a mandate to duplicate: ApplicationShell, PublicHeader, ApplicationTopbar, Sidebar, MobileNavigation, ThemeSwitcher, PageHeader, Button, IconButton, Card, VehicleImage, VehicleCard, VehicleCategoryCard, BookingSearchPanel, MetricCard, StatusBadge, DataTable, OperationalTaskCard, EmptyState, Alert, ConfirmationDialog, ActivityTimeline. Create only meaningful reusable contracts. Preserve Alpine and ordinary Laravel forms. Update Design System Playground to show actual changed components, variants and states; no gallery-only substitutes.

## 17. Figma readiness
Keep stable names, explicit token references, predictable anatomy and documented variants/states for later native Figma variables, primitive/semantic collections, Light/Dark modes, components, properties, variants, instances, Auto Layout and workflow/state documentation. No Figma generation now; screenshots are not editable component substitutes.

## 18. Technical constraints
Preserve Laravel, Blade, Vite, Tailwind, Alpine, Lucide, routes, authentication, authorization, business logic, PostgreSQL read-only integration, shared SQLite demo persistence, workflow transitions and evidence upload security. No React/Vue/Inertia, unnecessary REST APIs, backend rewrites, duplicate auth/components, new unnecessary dependencies/tables, external image dependencies or production infrastructure. No PostgreSQL writes, schema changes, destructive commands or dump reimports. Use isolated demo/test data. Backend changes only for demonstrated defects or safe existing data access; document changes. Preserve Phase 1–3 regression behavior.

## 19. Implementation sequence
A. Inspect baseline screenshots and relevant existing code; concise defect baseline, reuse completed asset checks.
B. Improve necessary shared tokens, components, shells, navigation and image resolver.
C. Redesign Public and verify search/images.
D. Redesign Client around actual rental tasks.
E. Redesign Yard around operational queues and safe actions.
F. Capture and visually inspect actual screenshots; compare baseline, fix visible defects and recapture. Do not iterate indefinitely; report unresolved defects.
G. Run focused regression and accessibility checks.
H. Update reports and stop for visual approval.

## 20. Visual acceptance checklist
Report each ID as PASS / FAIL / NOT VERIFIED / NOT APPLICABLE (with reason), concise evidence reference and rationale. Subjective visual PASS requires actual screenshot review, not just automated tests.

| ID | Criterion |
|---|---|
|P01|Professional commercial automotive appearance|
|P02|Strong hero typography/hierarchy|
|P03|No excessive unused hero space|
|P04|Recognizable, well-composed vehicle imagery|
|P05|Prominent booking search|
|P06|Mobile search easy to discover|
|P07|Category cards use supplied imagery|
|P08|Featured cards use actual catalog data|
|P09|Compact mobile navigation|
|P10|Theme controls do not dominate mobile|
|P11|Anonymous browsing and booking auth preserved|
|C01|Dedicated customer shell|
|C02|No oversized promotional banner|
|C03|Upcoming/active rental prioritized|
|C04|Correct representative image|
|C05|Actual reservation details/status|
|C06|Obvious next action|
|C07|Data-derived KPIs|
|C08|Useful empty states|
|C09|Responsive compact navigation|
|C10|No duplicate branding/theme controls|
|Y01|No public navigation|
|Y02|One desktop sidebar/topbar|
|Y03|One visible brand|
|Y04|One theme control|
|Y05|Clear role/data mode|
|Y06|Professional heading/primary action|
|Y07|Meaningful KPIs|
|Y08|Priority return queue|
|Y09|Discoverable reinspection tasks|
|Y10|Useful vehicle thumbnails|
|Y11|Readable spaced tables|
|Y12|Understandable status labels|
|Y13|Clear accessible row actions|
|Y14|Tablet navigation preserves content space|
|Y15|Mobile navigation does not dominate|
|Y16|Touch-friendly important controls|
|Y17|Secondary reset with confirmation|
|Y18|Role permissions/workflow preserved|
|D01|Emerald/amber identity preserved|
|D02|Consistent typography hierarchy|
|D03|Consistent spacing/alignment|
|D04|Both themes polished|
|D05|System theme works|
|D06|Shared components reused|
|D07|Centralized semantic tokens|
|D08|No unnecessary duplication|
|D09|Centralized image mapping|
|D10|Playground reflects changed components|
|D11|Native Figma readiness|
|A01|No unintended overflow at 1440|
|A02|No unintended overflow at 1024|
|A03|No unintended overflow at 768|
|A04|No unintended overflow at 390|
|A05|Primary actions visible/accessible|
|A06|Essential text readable|
|A07|Visible keyboard focus|
|A08|Keyboard menus/dialogs|
|A09|Status not color-only|
|A10|Relevant empty/error/disabled states|
|A11|Long/missing data handled|
|A12|Honest automated accessibility results|
|A13|Manual limitations documented|
|T01|Production build passes|
|T02|Focused PHP regressions pass|
|T03|Token validation passes|
|T04|Component contracts pass|
|T05|Role authorization preserved|
|T06|SQLite demo persistence preserved|
|T07|PostgreSQL unchanged/read-only|
|T08|No unnecessary dependencies|
|T09|Existing workflows preserved|
|T10|Browser results/blockers documented|

## 21. Screenshot evidence
Capture 18 full-page screenshots: Public, Client, Yard × 1440/768/390 × Light/Dark. Use consistent viewport heights and deterministic demo data. Additionally capture initial viewport for desktop/mobile where needed to assess above-fold tasks. Preserve TASK-001 baseline; use distinct TASK-002 filenames under docs/testing/. Inspect actual pixels, not merely successful capture. Compare hero, images, search, typography, hierarchy, navigation, KPIs, tables, responsiveness, theme and action placement. If visual inspection unavailable, report NOT VERIFIED. Correct defects and recapture affected screens.

## 22. Functional verification
Reuse existing infrastructure: production build, PHP regressions, token generation/validation/contrast, component contracts, raw visual value audits, PHP/JS lint, git diff check, browser regression and focused axe. Public: load, image loading, valid/invalid search, guest browsing, theme. Client: demo login, dashboard, actual rental details, navigation, empty states, denied access. Yard: authorized login, dashboard, queue/reinspection navigation, vehicle identity, reset confirmation, denied access. Preserve clean/damaged return regression, shared cross-session demo persistence and evidence security. Resolve existing Playwright configuration where practical; no second framework. Report exact blockers and never claim browser tests passed from PHP tests or screenshots alone.

## 23. Evidence-based evaluation
For important changes record observation, affected user/task, course principle/heuristic, prediction, implemented change, verification method, actual evidence and limitation. Example: duplicate public/staff navigation observed; Yard staff finding next inspection may face visual competition; dedicated shell implemented; screenshots and navigation behavior verify structural change; no participant task-time measurement. Do not fabricate participants, task times, error rates, satisfaction or measured improvements. Define future measures only where useful.

## 24. Design decision records
Document at minimum separate public/operator IA, representative imagery instead of generic icons, Client rental priority, Yard queue priority, responsive navigation, centralized tokens/components. Record problem, alternatives, selected approach, rationale, trade-offs, evidence and limitations. Reuse existing decision records; avoid duplicate documentation.

## 25. Reporting and deliverables
Update docs/PROGRESS.md, docs/IMPLEMENTATION_LOG.md if maintained, docs/DESIGN_SYSTEM.md, docs/ACCESSIBILITY.md, docs/reports/phase-03.5/TASK-002.md and SUMMARY.md (use actual existing phase directory naming). Update image inventory with mapping coverage, missing assets, representative limitations and resolver architecture. Save logs under test-results/phase-03.5/ and screenshots under docs/testing/.

Task report: scope, known defects addressed, changed components/tokens, asset integration, Public/Client/Yard improvements, course alignment, acceptance checklist, actual tests, screenshot references, design decisions, limitations, blockers and recommended next action. Reference evidence; avoid repeating unchanged reports. Keep implementation and reporting token-efficient.

## 26. Completion rules
Build/tests passing is not visual approval. Screenshot generation is not visual review. Zero axe violations is not full conformance. Predictions are not measured user improvements. Representative AI images are not actual rental-unit photographs. Report IMPLEMENTED — AWAITING VISUAL APPROVAL only when implementation and available verification are complete; otherwise PARTIAL — BLOCKERS REMAIN with exact blockers and affected IDs. Do not mark Phase 3.5 approved or project production-ready. User retains final aesthetic approval.

## 27. Final response
Concise implementation status, main visual improvements, image integration, changed components/tokens, acceptance summary, actual test results, screenshot locations, limitations and explicit approval request. Do not paste entire source files or unchanged documentation. Stop after TASK-002. Do not restyle remaining screens, start Phase 4 or generate Figma. Wait for explicit user visual approval.
