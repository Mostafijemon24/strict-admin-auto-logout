# Security Model

## Threat it addresses

Unattended, authenticated administrative sessions — e.g. an admin walks away from
a logged-in screen. The plugin enforces a server-side idle deadline that ends such
sessions even if the WordPress auth cookie is still otherwise valid.

## What it is NOT

- Not a replacement for WordPress authentication.
- Not protection against stolen cookies, session hijacking, XSS-based token theft,
  or compromised accounts.
- Not a brute-force defense (changing a username does not stop password attacks).
- Not MFA.

These limitations are stated honestly in the UI and `readme.txt`.

## Principles enforced in code

1. **Server is authoritative.** `SAALSG_Session_Validator` computes expiry from the
   server clock and server-stored last-activity only.
2. **Client timers are not a boundary.** `session.js` only shows the warning and
   calls nonce-checked endpoints. The ping endpoint refuses to extend an
   already-expired session; status is read-only.
3. **No secrets stored or exposed.** No raw tokens, passwords, hashes, cookies, or
   auth headers are stored in options, the log, or output. Activity metadata is a
   plain integer timestamp inside the existing (hashed-key) session record.
4. **Background requests cannot keep sessions alive.** Only genuine navigation and
   explicit user activity refresh the deadline. Heartbeat/autosave never refresh.
5. **No client timestamp trust.** Timestamps are generated server-side.
6. **Least privilege + CSRF.** Every state-changing action requires
   `SAALSG_Capabilities::current_user_can_manage()` (custom cap **and**
   `manage_options`) plus a verified nonce (`check_admin_referer` /
   `check_ajax_referer`). REST paths use permission-aware filters.
7. **Fail safe.** Missing/invalid metadata does not grant indefinite access; a
   baseline is set on first sight and enforced thereafter. Unsupported environments
   are reported, not silently bypassed.
8. **No core modification; no custom auth system.** Uses `WP_Session_Tokens`,
   `wp_logout()`, `wp_set_auth_cookie()`.

## Username-change safety

- Authorization: `current_user_can_manage()` + `edit_user` on the target.
- Reauthentication via `wp_check_password` (never stored/logged).
- Single narrowly-scoped prepared `UPDATE` of `user_login` for one ID — no broad
  user-table writes, no password/email side effects.
- Post-write verification; failure returns a `WP_Error` and logs an error.
- Session invalidation via `destroy_all()`; for a self-change the acting admin's
  cookie is re-issued so they are not locked out.
- Audit entry records old → new login only (no credentials).

## Input / output handling

- Input: `absint`, `sanitize_key`, `sanitize_text_field`, `sanitize_user`,
  `validate_username`.
- Output: `esc_html`, `esc_attr`, `esc_url`, `esc_js` in all views.
- DB: `$wpdb->prepare` / typed `$wpdb->update`; `esc_like` for searches.

## Residual risks

See `docs/COMPATIBILITY.md`: persistent object caches, multi-server deployments
without shared session storage, custom authentication/session providers.
