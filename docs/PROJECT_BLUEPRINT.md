# Project Blueprint

**Plugin:** Nexus Admin Session Security & Session Integrity Control
**Version:** 1.0.0
**Status:** Implemented (foundation + both modules + prototype + docs). Automated
tests are written but were **not executed** in this environment (no WordPress test
suite available here). See `docs/TESTING.md`.

## Goal

Reduce the risk of unattended administrative sessions, and provide a safe,
authorized username-management workflow — without replacing WordPress
authentication or weakening it.

## Modules

| Module | Status | Notes |
| ------ | ------ | ----- |
| A. Idle Auto-Logout | Implemented | Server-enforced via `WP_Session_Tokens`; admin/AJAX/Heartbeat/REST coverage. |
| B. Administrator Username Management | Implemented | Authorized workflow, reauth, prepared update, verification, session invalidation, audit log. |
| Security Dashboard (6 screens) | Implemented | Overview, Session Security, Username Management, Activity Logs, Settings, Diagnostics. |
| Clickable prototype | Implemented | `prototype/index.html`, framework-free, all screens + modals, demo switch. |
| Automated tests | Written, not executed | PHPUnit suite in `tests/`. |
| CI / packaging | Prepared | GitHub Actions, PHPCS/PHPUnit config, readme.txt. |

## Implementation status vs. spec

- Server-side enforcement is authoritative. **Done.**
- Client timer is UX-only; cannot extend deadline. **Done** (ping is nonce-checked
  and refuses to resurrect an expired session; status is read-only).
- Background requests do not keep sessions alive. **Done** (only navigation and
  explicit activity refresh; Heartbeat/autosave never refresh).
- No raw tokens/passwords/cookies stored or exposed. **Done.**
- Username change preserves ID/roles/caps/ownership. **Done** (narrow prepared
  UPDATE of `user_login` only).
- Anti-lockout recovery. **Done** (`SAALSG_DISABLE`, min timeout, baseline grace,
  reset-to-defaults).
- i18n, uninstall, capabilities, Settings API. **Done.**

## Known limitations

See `docs/COMPATIBILITY.md` and `SECURITY.md`. Environments without a consistent,
shared session store across requests/servers may degrade enforcement; Diagnostics
surfaces these.

## Next steps

1. Run the PHPUnit suite against the WP test library and record results.
2. Run `phpcs` with WPCS and resolve any findings.
3. Manual QA pass per `docs/RELEASE_CHECKLIST.md`.
