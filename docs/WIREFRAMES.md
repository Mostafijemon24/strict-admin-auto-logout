# Wireframes

Textual wireframes for the six screens, inside the WordPress admin shell (dark top
bar + sidebar with an "Admin Session Security" submenu; main content area).

## Overview
```
[ H1: Nexus Admin Session Security & Session Integrity Control ]   [Configure Session Security][View Activity Logs]
[ ● status: Idle auto-logout active/disabled ]
[ Attention required (only if diagnostics warn) → Review ]
[ Metric: Idle timeout ][ Covered roles ][ Warning before logout ][ Username mgmt ]
[ Recent activity (badge + desc + time·user) ] | [ Current session policy (k/v) ]
```

## Session Security
```
[ H1 + lead: browser vs server-verified ]
[ Toggle: Idle auto-logout ]
[ Idle timeout: presets 5/10/15/30/60 + custom number ]
[ Warning before logout: checkbox + interval select + Preview dialog ]
[ Covered roles: radios (+ custom role checkboxes) ]
[ Info note: browser vs server activity ]
[ Save changes ]   [ Reset to defaults ]
```

## Username Management
```
[ H1 + lead ]
[ Danger note: not a brute-force defense ]
[ Current username | User ID (unchanged) | Role ]
[ New username input + live validation ]
[ Hints list ]
[ Reauth password (if required) ]
[ Change username ] → confirm modal → success/error notice
```

## Activity Logs
```
[ H1 + lead: no secrets logged ]
[ Tabs: All/Session/Username/Policy/Security/Compatibility ] [ Search ]
[ Table: Time | Event(badge+desc) | User | Result ]
[ Showing X of Y · retention N days ]   [ ‹ Prev ][ Next › ]
```

## Settings
```
[ H1 + lead: capability + nonce enforced ]
[ Security: username mgmt / reauth / safe redirect (switches) ]
[ Logging: event-type checkboxes + retention days ]
[ Advanced: debug mode ]
[ Save settings ]   [ Reset all to defaults ]
```

## Diagnostics
```
[ H1 + Re-run checks ]
[ Summary: ● passed  ● warnings  ● failed ]
[ Rows: [state badge] Label / detail ]
```

## Modals
- **Warning:** title, body, big MM:SS countdown (red when urgent), Stay logged in /
  Log out now, "simulated" footnote in prototype.
- **Confirm:** title, body, optional reauth field, Cancel / confirm CTA.
- **Logged out:** full-screen dark overlay, lock glyph, explanation, return action.
