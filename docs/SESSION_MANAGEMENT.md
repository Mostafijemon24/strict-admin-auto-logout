# Session Management

## Where activity lives

Each WordPress session is a record in `WP_Session_Tokens` (stored in user meta,
keyed by the token's one-way *verifier*). The plugin adds one field,
`saalsg_last_activity` (a Unix timestamp), to the **current** session record via
`WP_Session_Tokens::update()`. No parallel session system; no raw token storage.

## Deadline computation

```
deadline  = last_activity + (timeout_minutes * 60)
remaining = max(0, deadline - server_now)
expired   = (remaining === 0)
```

Timeout is clamped to 5–120 minutes on write. If no metadata exists yet, a baseline
is set (grace) so a fresh session is never immediately logged out.

## What counts as activity (refreshes the deadline)

- Genuine admin **page navigation** (non-AJAX `admin_init`).
- An **explicit** nonce-checked activity ping from `session.js`, triggered by real
  interaction (keydown, mousedown, click, scroll, touch, throttled mousemove), at
  most once per `pingThrottle` (60s), and never while the warning is open.
- "Stay logged in" (explicit ping, logged).

## What does NOT refresh the deadline

- Heartbeat ticks and editor autosave.
- Any background admin-ajax or REST request.
- Merely having a tab open.

This is the core guarantee: an unattended page emitting periodic background
requests will still expire.

## Enforcement points

| Context | Behavior on expiry |
| ------- | ------------------ |
| Admin page (non-AJAX) | Log, `wp_logout()`, redirect to login with notice + safe `redirect_to`. |
| admin-ajax (background) | Invalidate session; let in-flight request finish (avoid breaking ops). |
| Heartbeat | Report `expired` to client; invalidate; client redirects. |
| REST (cookie auth) | Return 401 `saalsg_idle`; invalidate. |

## Browser side (`session.js`)

- Tracks `serverRemaining` + `lastSync`; derives a local countdown.
- Polls `saalsg_status` every `pollEvery` (30s) for the authoritative value and on
  reaching zero (handles clock skew before redirecting).
- Shows the accessible warning dialog when `remaining <= warn interval`.
- "Stay logged in" → explicit ping; success hides the dialog; failure keeps it open.
- Multi-tab: `BroadcastChannel('saalsg_session')` relays `activity`/`loggedout`
  **flags and timestamps only** — never tokens. Other tabs resync optimistically
  and the next status poll corrects authoritatively.

## Warning dialog

Configurable interval (1 / 2 / 5 minutes, must be < timeout). Accessible
`alertdialog` with focusable actions and keyboard support (Esc = log out). The
countdown never claims certainty the server cannot confirm; the status poll is the
source of truth.

## Recovery

- Minimum 5-minute timeout; administrators-only default.
- `define( 'SAALSG_DISABLE', true )` in `wp-config.php` disables enforcement.
- Reset-to-defaults restores a known-safe policy.
