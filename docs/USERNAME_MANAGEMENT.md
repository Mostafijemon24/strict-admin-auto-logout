# Username Management

WordPress has no universal API to change an existing `user_login`
(`wp_update_user()` does not change it reliably). This plugin isolates a single,
narrowly-scoped prepared update in `SAALSG_Username_Manager`.

## Workflow

1. Admin opens **Admin Session Security → Username Management** (must be enabled in
   Settings; capability-gated).
2. Current username, user ID, and role are shown (ID is explicitly "unchanged").
3. Admin enters a new username; client-side format hint is shown (server
   re-validates authoritatively).
4. Consequences are explained (sessions will be invalidated).
5. Admin submits; optional **reauthentication** (admin password) is required.
6. Server validates, re-checks uniqueness, performs the update, verifies it,
   invalidates sessions, logs the event, and redirects with a notice.

## Validation (`validate_new_login`)

- Non-empty; `sanitize_user()` must not alter the input (reject disallowed chars).
- `validate_username()` must pass.
- Length ≤ 60.
- Not equal (case-insensitive) to the current login.
- `username_exists()` must be false (re-checked immediately before the write).

## The update

```php
$wpdb->update(
    $wpdb->users,
    array( 'user_login' => $new_login ),  // only this column
    array( 'ID' => $target_user_id ),     // only this row
    array( '%s' ),
    array( '%d' )
);
clean_user_cache( $target_user_id );
// then verify get_userdata()->user_login === $new_login
```

No broad user-table writes. Password, email, nicename, roles, caps, metadata, and
all content ownership (`post_author`, comments, relationships) are untouched
because only `user_login` changes and the user **ID is preserved**.

## Session handling

- `WP_Session_Tokens::get_instance( $id )->destroy_all()` invalidates sessions.
- The auth cookie HMAC incorporates `user_login`, so a self-change would otherwise
  log the acting admin out. For a self-change the plugin re-issues the cookie via
  `wp_set_auth_cookie( $id )` with the new login, then redirects.

## Authorization & audit

- `current_user_can_manage()` (custom cap + `manage_options`) and `edit_user`.
- Nonce verified via `check_admin_referer( 'saalsg_change_username' )`.
- Blocked attempts and the result (`old → new`) are logged — never credentials.

## Failure handling

- DB failure → `WP_Error('saalsg_db')`, logged, no partial change claimed.
- Post-write verification failure → `WP_Error('saalsg_verify')`, logged.
- Reauth failure → `WP_Error('saalsg_reauth')`, username unchanged.

## Honest messaging

The UI states that changing a username is an account-management action, **not** a
substitute for strong passwords, MFA, or correct permissions.
