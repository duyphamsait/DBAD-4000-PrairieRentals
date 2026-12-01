# Design system contract

`design/tokens.json` is the sole source for primitives, semantic theme mappings, component tokens, typography, spacing, radius, elevation, motion and layout. Run `npm run tokens:generate` to update generated CSS, JS, PHP and compatibility JSON mirrors. Run `npm run tokens:check` to validate references and deterministic generation. Never hand edit generated files.

## Theme behavior
Supported preference is `light`, `dark` or `system`; storage key is `prairie-theme`. A small early head script applies stored/system preference before rendering, then Alpine owns changes and reacts to operating-system changes while in System mode. The root `data-theme` and `color-scheme` are synchronized.

## Blade components
- `<x-ui.button variant="primary" size="md" :loading="$saving">Continue</x-ui.button>`; variants primary, secondary, accent, outline, ghost, danger; sizes sm/md/lg. Loading and disabled prevent repeat actions. Optional named `icon` slot.
- `<x-ui.card variant="default" size="md"><x-slot:header>...</x-slot:header>...</x-ui.card>`; slots header/default/footer.
- `<x-ui.badge variant="success">Completed</x-ui.badge>`; variants neutral/success/warning/error/info/brand/rented.
- `<x-forms.input label="Email" name="email" type="email" help="We will use this for updates." />`; supports error association and default/error/success/disabled states.
- `<x-ui.alert variant="warning" title="Action needed">Review the return.</x-ui.alert>`.
- `<x-ui.stat-card label="Returns today" value="12" />`, `<x-data.table :columns="$columns" :rows="$rows" caption="Recent returns" />`, `<x-domain.vehicle-card ...>...</x-domain.vehicle-card>` and `<x-domain.inspection-checklist :items="$items" />`.
- `<x-forms.select ... />`, `<x-forms.textarea ... />`, `<x-forms.checkbox ... />`, and `<x-forms.radio-group ... />` share form labeling.
- `<x-navigation.sidebar :items="$items" />`, `<x-navigation.breadcrumb :items="$crumbs" />`, `<x-data.pagination ... />` and `<x-ui.stepper :steps="$steps" :current="2" />` are role-neutral navigation/data controls.
- `<x-domain.rental-card ... :status="$status" />` composes the shared badge; `<x-layouts.auth>` and `<x-layouts.staff>` compose the common shell.
- `<x-navigation.theme-switcher />` shares theme state across all layouts.

Machine-readable sources in `design/` define tokens, 33 component contracts, variants, interaction states, screens and domain statuses. The generator emits the CSS/PHP/JavaScript token artifacts and compatibility registry files in `design-system/`; checks compare these contracts with the shared Blade implementations. The Phase 1 gallery renders the shared components, including data table, tabs, dialog and domain examples. PhotoUpload is presentation only; upload handling is not wired.

The gallery's two-theme variant/state matrix uses the same Button, IconButton, Card, Badge, Input, Icon, Alert and Toast Blade views. Native browser interaction states are represented with gallery examples instead of extra production props. Components without visual variant props are shown in the shared playground examples and keep one implementation across roles/themes. `npm run tokens:check` verifies generated-token drift, contract/view mappings, declared variants, status tones/icons and raw visual values; E2E asserts the same shared component counts in the Light and Dark matrix panels.

## Phase 3.5 TASK-002 shared presentation

The three representative screens reuse the shared `vehicle-card`, `vehicle-image`, `mobile-menu`, buttons, status badges, shell navigation and semantic tokens. `VehicleImageCatalog` resolves a catalog/model image when available and otherwise a category representative with visible disclosure; it never assumes a demo ID is a PostgreSQL ID. The display typography token and yard workflow statuses are generated from `design/tokens.json` and `design/statuses.json`; run `npm run tokens:generate` after contract changes and `npm run tokens:check` to verify drift. The design-system page includes the actual `vehicle-image` component.

Rental occupancy uses the shared `rented` and `onRented` theme aliases; regenerate all artifacts after changes.
