# Component inventory

The component contracts live in `design/components.json`, `design/variants.json`, `design/states.json`; rendered registry documentation lives in `design-system/`.

## Implemented in Phase 1 (33 contracts)
- `x-ui.button`: primary/secondary/accent/outline/ghost/danger, sm/md/lg, disabled/loading, optional icon slot.
- `x-ui.card`: default/interactive, sm/md/lg, header/default/footer slots.
- `x-ui.badge`: neutral/success/warning/error/info/brand/rented, sm/md.
- `x-forms.input`: label/name/type, sizes and default/error/success/disabled state; validation error/help association.
- `x-ui.alert`: success/warning/error/info with optional title.
- `x-ui.stat-card`: label/value/optional trend.
- `x-data.table`: shared column and row definitions; table turns into labeled cards on small screens.
- `x-domain.vehicle-card`: generic vehicle summary with composition slot.
- `x-ui.icon`: whitelisted Lucide icons with decorative/label modes.
- `x-ui.dropdown`: native `<details>` composition.
- `x-ui.dialog`: native modal dialog with focus containment and method=dialog close buttons.
- `x-ui.empty-state`: reusable empty content state.
- `x-domain.inspection-checklist`: labeled checklist controls.
- `x-navigation.theme-switcher`: Light/Dark/System; one Alpine store.
- `x-forms.select`, `textarea`, `checkbox`, `radio-group`; `x-data.pagination`; `x-ui.stepper`; `x-navigation.breadcrumb` and `sidebar`; `x-domain.rental-card`.
- `x-layouts.auth` and `x-layouts.staff` compose the shared application shell and navigation.


Implemented components now include IconButton, DatePicker, Toast, Skeleton, Tabs, StatusBadge, DamageMarker and PhotoUpload. Domain state metadata is sourced from `design/statuses.json` and generated into PHP for rendering. PhotoUpload remains a gallery control: no server upload or validation workflow is connected. Current role layouts are shells only; no portal pages or business workflows exist yet.

The two-theme variant/state matrix is in `/design-system`; it renders registered variants and sizes for Button, IconButton, Card, Badge, Input, Icon, Alert and Toast, plus disabled/loading and gallery-only hover/pressed/focus examples. Components with no visual variant props use their shared default implementations in the gallery rather than adding demo-only production props.
