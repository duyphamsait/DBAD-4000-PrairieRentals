# PrairieRentals UI colour standard
Client Portal is the visual baseline. Reuse shared summary cards, semantic tokens, typography and spacing. Do not infer urgency from task category.

| Task category | Token |
|---|---|
| Pickup | info |
| Return / inspection | warning |
| Detailing | success |
| Reinspection | task-reinspection (new categorical token; light #7545a6, dark #c4a5f4) |

Status: awaiting inspection / review required = warning (clock for waiting); requested / in progress = info; ready / completed = success; overdue / failed = error; not started = neutral. Priority: urgent error, high warning, normal info, low success, unassigned neutral. Always pair colour with text and icon. Task category and status remain separate columns. Use identical mappings in AI review and work queue. Purple is a proposed categorical addition, currently scoped to Yard Overview; promote to global tokens after contrast and design-system review.

Desktop Undo toast top right; mobile bottom snackbar with safe area, 30-second expiry, explicit Undo. No notifications are sent. Keep human confirmation and server-side validation. Do not change database for visual work.

Course reference: DSGN4000_Combined_Weeks_01-10.md, defect 6 (status carried by colour alone), and guidance to avoid colour-only state indicators. Palette is a project design decision, not a prescribed course palette. Verify contrast in both themes and keyboard/zoom/mobile behaviour before claiming compliance.

## Rental occupancy (shared semantic extension)
Indigo `rented` identifies active rentals and occupied vehicles, not generic in-progress tasks or reinspection. Light #4338CA; dark #A5B4FC. Use `rented` in rental KPI, fleet chart/legend and rental status badge; scheduled pickups remain `info`, ready remains `success`, attention remains `warning`. Always retain text and icons.

## Office dashboard reservation filters
Today count = info; Upcoming = foreground-muted; Active = rented; At risk = warning. Keep labels neutral and use the primary action underline plus stronger label weight for selection. These are filter buttons with aria-pressed, not tab panels. Preserve keyboard focus and existing filter behavior. Scope styling to Office Dashboard.
