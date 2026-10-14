# Testing

## Status (honest)

- **PHP syntax:** verified locally with `php -l` on all PHP files — **passed**.
- **PHPUnit:** test files are written in `tests/` but were **not executed** in this
  environment because the WordPress PHPUnit test library is not installed here.
- **PHPCS (WPCS):** configuration provided (`phpcs.xml.dist`); **not run** here.

Do not report these as executed until they actually run in a WP test environment.

## Set up the WP test suite

```bash
composer install
bash bin/install-wp-tests.sh wordpress_test root '' 127.0.0.1 latest
```

`bin/install-wp-tests.sh` is the standard WordPress scaffold script (see the
WP-CLI / `wp scaffold plugin-tests` output). The CI workflow runs it automatically.

## Run

```bash
composer test   # phpunit
composer lint   # phpcs (WordPress Coding Standards)
```

## Coverage written

`tests/test-session-policy.php`
- Timeout clamping (min/max), never-zero, warning < timeout.
- Invalid scope fallback; custom-role validation against existing roles.
- Policy applies to admins only by default; disabled policy never applies.
- Reset restores safe defaults.

`tests/test-session-validation.php`
- Recent activity not expired; old activity expired (0 remaining).
- Client cannot extend a far-past server deadline.
- Missing metadata is not treated as expired.

`tests/test-username-manager.php`
- Rejects empty/invalid/duplicate/same usernames.
- Unauthorized request blocked.
- Valid change preserves ID, roles and post ownership.
- Reauthentication failure blocks the change.

## Recommended additional tests (next session)

- AJAX ping/status endpoints (nonce, no-resurrect-on-expiry).
- Heartbeat and REST idle enforcement (401, invalidation).
- Multi-tab coordination behavior (JS, via integration/e2e).
- CSRF/nonce enforcement on all admin-post actions.
- XSS/escaping and SQL-injection prevention on log search.
- Concurrent username change / DB-failure branches.
