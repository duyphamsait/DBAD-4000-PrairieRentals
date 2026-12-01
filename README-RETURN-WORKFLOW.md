# Vehicle Return — Figma workflow

Based on A (1).pdf (31 pages): Vehicle → Inspect → Review → Submit → Done. Uses the current PrairieRentals theme rather than the prototype's earlier purple gradient. Pages 1–10 and 16–25 describe both clean and damaged flows; pages 13/28 describe retry, page 31 describes submission confirmation without claiming Office review is complete.

## Install
Commit or back up the current work first. Extract into project root. Run `php artisan optimize:clear`, `php artisan view:cache`, `php artisan route:list --name=yard`, then open a return from the queue. No migrations or PostgreSQL writes. Inline stylesheet/script require no Vite rebuild. This replacement is based on the uploaded Return-Queue-Debug archive, with the prior Five-Item inspection behavior incorporated. If controller/store have been edited since the archive, compare before overwriting.

## Demo behavior and limitations
- Vehicle page precedes inspection. Start inspection opens the inspection form; the existing database state becomes Inspection when the form is saved, not on opening.
- Five optional visible checklist fields; remaining missing entries default to Good only with demo wizard flag in demo mode. Existing hidden results are preserved. Recorded damage must be reported and cannot be marked clean with damaged checklist entries. This is not a production inspection policy.
- Fuel gauge uses eight visual segments but current backend enum allows quarter increments; electric charge remains a separate existing option. Checkout mileage/fuel/known damage appear only if present in workflow data. Exact return time/inspector identity beyond role unavailable in provided fixtures.
- Damage uses existing location/severity/note and private evidence upload (up to four total). No pixel-coordinate image markers are persisted. New damage evidence is shown in review after upload. Edit supports saved inspection before confirmation and retains prior photos; no photo deletion is introduced.
- Review confirms through existing transitions. Submit page automatically posts finalize once after successful transition; on reload/known failure offers a manual continuation. Clean result completes return, damaged result goes to office. No actual office decision is simulated. No external notifications.
- Existing reinspection template preserved in a separate view; controller and service replacement required for edit/defaulting. Other pages unchanged.
- Static PHP source and native PHP blocks linted, JS syntax checked, ZIP integrity checked. No Laravel vendor/runtime or browser available here; Blade compilation, live DB integration, WAVE, keyboard, mobile and dark-mode behavior remain unverified.

## Test cases
1. Clean return: start, mileage/fuel, No, review, edit, confirm, done; verify 12 checklist values in isolated demo record.
2. Damage return: Yes, location/severity/note, upload, review, edit, send, confirm sent to office; office review remains pending.
3. Validation: missing mileage/fuel/condition, missing damage note, damaged checklist with clean condition, mileage below known checkout, too many evidence files.
4. Reload while submitting; verify retry/continue does not create duplicate completed events; check existing transition guards.
5. Reinspection remains available. Verify queue and Overview after completion. Test desktop, 390px, 320px, 200% zoom, Light/Dark, WAVE and keyboard.
