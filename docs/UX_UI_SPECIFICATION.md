# UX / UI Specification

## Navigation

Top-level admin menu **Admin Session Security** (shield icon) with submenus: Overview,
Session Security, Username Management, Activity Logs, Settings, Diagnostics. The UI
uses the native WordPress admin shell; it is not a standalone SaaS layout.

## Interaction specs

### Session Security
- Toggle enables/disables idle logout.
- Preset buttons set the custom number input and highlight the active value; typing
  a custom value updates the active preset state (`admin/js/admin.js`).
- Warning checkbox + interval select (1/2/5 min, validated `< timeout` server-side).
- "Preview warning dialog" shows a non-destructive 20s countdown demo.
- Scope radios; selecting "Selected roles" reveals role checkboxes.
- Save posts to `admin-post.php` (nonce + capability); success notice on return.
- Reset-to-defaults asks for confirmation.

### Username Management
- Live client-side format validation (letters, numbers, space, `. - _ @`),
  disabling submit until plausibly valid. **Server re-validates authoritatively.**
- Optional reauthentication field.
- Submit → success/error admin notice; audit entry recorded.

### Activity Logs
- Category tabs + search (GET filters), pagination, retention display.

### Diagnostics
- Real checks with Passed / Warning / Failed / Not checked / Unsupported states and
  a summary count row.

## Warning dialog (live)
- Accessible `role="alertdialog"`, `aria-modal`, focus moves to "Stay logged in".
- Keyboard: Esc = log out now.
- Countdown driven by server-authoritative remaining time (status poll), refined
  locally per second; turns red at ≤ 30s.
- "Stay logged in" performs a server-verified ping; it never merely resets a JS
  timer, and cannot resurrect an expired session.

## Accessibility & responsiveness
- Sufficient contrast on status colors; text labels accompany color.
- Keyboard-operable controls and dialog.
- Grids collapse to a single column on narrow viewports (`@media max-width`).

## Honesty rules enforced in UI
- No fabricated login counts, prevented-attack numbers, or risk scores.
- Metric cards show real configuration values only.
- Prototype operations are clearly labelled "simulated".
