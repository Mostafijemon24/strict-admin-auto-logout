# Architecture

## Overview

The plugin is a set of small, single-responsibility PHP classes loaded by a
singleton bootstrapper. Admin UI code is isolated under `admin/` and loaded only
in admin context.

```
nexus-admin-session-security-session-integrity-control.php      Entry point: constants, lifecycle hooks, boot.
includes/
  class-plugin.php                Singleton; wires modules; registers hooks.
  class-activator.php             Capabilities, default options, log table, cron.
  class-deactivator.php           Clears scheduled cron (non-destructive).
  class-capabilities.php          Grants/revokes SAALSG_CAP; manage-check helper.
  class-settings.php              Single option; defaults; sanitize/validate.
  class-activity-log.php          Audit table CRUD + retention purge.
  class-session-policy.php        Resolves effective policy / covered roles.
  class-session-activity.php      Reads/writes last-activity in session token.
  class-session-validator.php     Server-authoritative remaining/expiry logic.
  class-idle-enforcer.php         admin_init / AJAX / Heartbeat / REST enforcement.
  class-username-manager.php      Validated, authorized username change service.
  class-diagnostics.php           Real environment/compatibility checks.
admin/
  class-admin.php                 Menu, conditional asset enqueue.
  class-admin-pages.php           Prepares data; renders views.
  class-admin-actions.php         admin-post handlers (nonce + capability).
  views/                          Six screen templates (escape on output).
  css/admin.css                   WordPress-native styles.
  js/session.js                   Activity detector + warning dialog (global).
  js/admin.js                     Plugin-screen enhancements.
uninstall.php                     Full data cleanup on uninstall.
```

## Request flows

### Idle enforcement

1. `admin_init` (fires on admin pages **and** admin-ajax).
   - Not active (disabled / role not covered / unsupported) → return.
   - No activity metadata yet → set baseline, return (grace).
   - admin-ajax → `enforce_ajax()`: never refresh; if expired, invalidate session
     (own `saalsg_ping`/`saalsg_status` actions are skipped).
   - Normal admin page → if expired, log + `wp_logout()` + redirect to login with a
     message; otherwise refresh last-activity (navigation = activity).
2. `wp_ajax_saalsg_ping` — nonce-checked activity confirmation. Refuses to
   resurrect an expired session. Logs explicit "Stay logged in" confirmations.
3. `wp_ajax_saalsg_status` — read-only remaining time (no refresh).
4. `heartbeat_received` — reports remaining/expired; never refreshes.
5. `rest_authentication_errors` — blocks cookie-authenticated REST calls from idle
   sessions (401), without overriding an already-decided auth result.

### Username change

`admin-post.php?action=saalsg_change_username` → capability check +
`check_admin_referer` → `SAALSG_Username_Manager::change_username()`:
authorize → validate → (optional reauth) → re-check uniqueness → prepared
`UPDATE wp_users SET user_login` for one ID → `clean_user_cache` → verify →
invalidate sessions (re-issue cookie if self) → audit log → redirect with notice.

## Data model

- **Settings:** one option `saalsg_settings` (array), validated on write.
- **Activity:** stored as `saalsg_last_activity` inside the existing session record
  in `WP_Session_Tokens` (user meta `session_tokens`), keyed by the token verifier
  (one-way hash). No separate token storage.
- **Audit log:** table `{$prefix}saalsg_log` (id, created_at, category, severity,
  event, user_id, user_label, description, result) with indexes.

## Security boundary

The **server** owns the deadline. The browser only renders the warning and sends
authorized confirmations. See `docs/SECURITY.md` and `docs/SESSION_MANAGEMENT.md`.
