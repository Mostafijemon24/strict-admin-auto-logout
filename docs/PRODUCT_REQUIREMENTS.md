# Product Requirements

## Users

Site administrators who want to reduce the risk of unattended admin sessions and
occasionally need to change a login username safely.

## Functional requirements

### Idle auto-logout
- FR-1 Configurable timeout 5–120 min, default 15, presets + custom.
- FR-2 Enable/disable; reset to known-safe defaults.
- FR-3 Server-authoritative deadline; client cannot bypass.
- FR-4 Optional warning with countdown and "Stay logged in".
- FR-5 Multiple-tab coordination; background requests don't extend.
- FR-6 Role scope: admins (default) / admins+editors / selected roles.
- FR-7 Safe redirect to login with post-login destination preserved.

### Username management
- FR-8 Authorized, confirmed, optionally reauthenticated change.
- FR-9 Format + uniqueness validation.
- FR-10 Preserve ID, roles, caps, metadata, content ownership.
- FR-11 Safe session invalidation; no self-lockout.
- FR-12 Audit log without credentials.

### Dashboard
- FR-13 Six screens; every control functional.
- FR-14 Audit log with search/filter/pagination/retention.
- FR-15 Real diagnostics.

## Non-functional requirements

- NFR-1 WordPress 5.8+, PHP 7.4+.
- NFR-2 Lightweight, dependency-free at runtime; conditional asset loading.
- NFR-3 WordPress Coding Standards; translation-ready; `uninstall.php` cleanup.
- NFR-4 No core modification; no custom auth system; no stored secrets.
- NFR-5 Accessible, responsive UI.

## Acceptance criteria

See `PART X` of the master prompt and `docs/RELEASE_CHECKLIST.md`. Summary: timeout
works and is server-enforced; client manipulation can't bypass; warning/continue
verified; multi-tab predictable; reset restores safe config; username changes are
authorized, validated, preserve the account, and are logged without secrets.

## Explicit non-goals

Stolen-cookie/hijack protection, MFA, brute-force defense, replacing WordPress
authentication.
