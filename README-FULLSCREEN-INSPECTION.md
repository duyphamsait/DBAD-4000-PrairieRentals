# PrairieRentals — Full-screen Guided Inspection

## Install over Guided-Inspection-Complete

From the project root, commit/back up current changes, then extract this archive.

```sh
unzip -o ~/Downloads/PrairieRentals-Fullscreen-Inspection-Draft.zip
php install-inspection-drafts.php
php artisan optimize:clear
php artisan view:cache
php artisan route:list --name=yard.draft
php artisan test --filter=InspectionDraftTest
php artisan test --filter=GuidedInspectionTest
```

The route installer inserts one require into the existing `yard` middleware group; it is idempotent and refuses unknown group shapes. Do not skip it. No npm rebuild is needed for the inline Blade styles/scripts; a working existing Vite build is required. The patch is based on the uploaded Return-Queue-Debug source with Guided-Inspection-Complete overlaid. It replaces the listed Yard controller/store and return workflow views only, plus new files. Review `git diff` if other local controller/store changes have been made.

## Interaction and persistence

- Existing five macro steps Vehicle → Inspect → Review → Submit → Done. Inspect has Readings plus the five photo-guide areas. The five area guides are illustrations, not evidence. On desktop the guide sits beside the condition/evidence fields; on mobile the fields stack. A 72px collapsed rail expands to the existing 256px sidebar token. Mobile uses a native dialog drawer. A single scroll region between progress and the action bar is used, with a natural scrolling fallback at very short viewport heights.
- Back, Next and Save & exit wait for a successful save; editing is debounced (900ms) while stationary. The header distinguishes unsaved, saving, saved and error. Reload restores the last acknowledged snapshot and area. Unacknowledged changes remain in the open page and trigger the browser's leave warning; this is not guaranteed offline persistence or background upload. Reopen a return to resume. Discard explicitly deletes unsubmitted draft photos, not previously recorded evidence.
- Drafts are scoped to the existing demo record ID and staff email. New `demo_inspection_drafts` table is created automatically ONLY on the existing demo SQLite connection, with no migration or PostgreSQL change. Private draft photos use the existing demo evidence disk and are not included in committed reports until inspection is saved. New uploads replace the draft photos for the selected area, maximum two draft photos per area and ten total including existing evidence. On final inspection save the draft revision is consumed transactionally with the record update; committed evidence is not deleted. Revision/base-state checks reject stale updates. The existing demo reset also clears draft rows and evidence. No external notifications are sent.
- The `Review` button at the end of the fifth area saves the inspection (existing backend contract) and opens the existing confirmation/review screen. Final Confirm & complete / Send for review is separate. Edit links in review reopen the selected area. Defaults for hidden 12-item checklist remain demo-only, as in the previous guided release. Damage, reinspection, Office handoff and completion use existing transitions.

## Verification

PHP syntax checks (including native PHP fragments of Blade templates), JavaScript syntax, idempotent route installer on copied routes, ZIP integrity and SVG XML parsing are performed in the delivery environment. These do NOT compile Blade or exercise Laravel. The container lacks the project's vendor directory and PHP SQLite driver. The attempted Chromium fixture test was blocked by the browser environment before navigation, so no browser results are claimed. Included feature tests must be run on the Mac; they configure an isolated `:memory:` demo database and fake evidence disk.

Manual acceptance checklist:
1. In desktop 1440×900, collapse/expand the sidebar; revisit and confirm preference. On mobile 390×844 and 320px, open menu, Escape/close, check focus and reflow.
2. Enter mileage/fuel, Next; choose damaged, component/severity/description, upload JPEG, Next, Back. Verify all data and preview. Wait for All changes saved; reload and verify restored area and evidence. Repeat Save & exit and reopen.
3. Use browser offline/network failure before Next; confirm no transition, no lost inputs, Retry after network restored. Changes not acknowledged by server cannot be guaranteed after reload.
4. Open two tabs of same return; save in one, confirm other rejects stale revision instead of overwriting. Discard draft only when confirmed; verify existing evidence remains.
5. Complete clean and damage paths; verify exactly one set of draft evidence in committed record, correct Review and Done states, no duplicate submission. Test existing damage preservation, invalid mileage, photo size/type/limit.
6. Run WAVE on all stages, mobile/desktop and light/dark; manually verify keyboard, focus, screen reader, zoom 200%, safe area, and camera chooser. Do not claim WCAG conformance or WAVE 10/10 before testing.

## Scope

No changes to Yard Overview, Return Queue, Client Portal, main staff layout, global design tokens, existing PostgreSQL database or existing route definitions. Reinspection retains its existing layout. The new inspection layout is reusable, but not automatically applied to other pages.
