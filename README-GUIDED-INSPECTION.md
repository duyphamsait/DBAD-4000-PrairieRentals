# PrairieRentals — Guided vehicle return inspection

Base: Return-Queue-Debug source with Figma-Return-Workflow overlay. This is a replacement-file package, not a standalone Laravel application. Install into the existing project after committing/backing up local changes. It includes the existing return workflow controller/store/reinspection view so it can replace the previous workflow package. It does not include any database, env, dependencies, or public catalog changes.

## Workflow
Vehicle return → Start inspection → Mileage/fuel → five sequential areas (front, driver side, passenger side, rear, interior) → saved review → submit → completed or sent to office. Each guide is an original, generic vector framing illustration, not a photograph of the assigned car. Real evidence is uploaded via the file picker. Back/Next preserves fields and selected files while the form stays open; a browser refresh/navigation can lose unsaved data. Server-side validation restores text/choices but requires reselecting new files. Already saved photos are retained. Damage must have an affected component, severity and description. One damage report per guided area, optional up to two new JPEG/PNG/WebP photos per area, up to 10 total including existing evidence, max 5 MiB each. PHP/web server aggregate upload limits still apply; check post_max_size, upload_max_filesize, max_file_uploads as needed. Mobile photo picker behavior depends on OS/browser.

Mapping: front/rear inspect body, glass and lights; driver/passenger additionally wheels; interior maps seats. Each damaged area explicitly identifies an affected existing checklist component. If two areas share a component, Damaged wins. The 12-item contract is preserved, only unrecorded hidden items default to Good in demo. Older damage reports and their damaged items are retained; guided edits explicitly replace their own previous answers without duplicating reports. No migrations. The guided metadata and photo area tags are stored in existing workflow_data JSON in isolated demo SQLite. No live PostgreSQL writes. Existing staff middleware and routes unchanged. Final success depends on server transition, not a timer. Office handoff remains pending decision. 

## Install
```
unzip -o ~/Downloads/PrairieRentals-Guided-Inspection-Complete.zip
php artisan optimize:clear
php artisan view:cache
php artisan test --filter=GuidedInspectionTest
```
No npm build needed: styles and script are in Blade, SVGs are served directly. Visit an awaiting inspection return; completed records are intentionally read-only. Do not reset the demo database to test unless you explicitly intend to discard demo work.

## Validation
PHP lint on controller, store, mapper, test and native-PHP portions of templates; node --check on script; XML parse five SVG files; four standalone mapping checks. Full Laravel runtime, Blade compile, PHPUnit suite, browser upload/keyboard/contrast/WAVE and responsive tests not executed in the container (no installed Laravel vendor/runtime). Verify clean and damaged branches with separate open demo returns, Back/Next, required fields, photo limits, repeat edit, server error and retry, 320/390/768/1024/1440 widths, zoom 200%, light/dark and WAVE. The 31-page Figma provides outer workflow; the five photo-guided area screens are an agreed extension, not exact copied Figma frames.
