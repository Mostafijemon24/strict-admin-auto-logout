# Compatibility

## Supported baseline

- WordPress 5.8+ (tested target 6.6).
- PHP 7.4–8.x.
- Standard WordPress cookie authentication and `WP_Session_Tokens`.

## Known constraints and limitations

### Persistent object cache
Session metadata is stored in user meta (`session_tokens`). With a persistent
object cache, ensure session reads/writes are consistent across requests.
Diagnostics flags an active external object cache as a warning to review.

### Multiple application servers / load balancing
Enforcement requires that all servers see the same session store. Without shared,
consistent session storage, last-activity updates on one node may not be visible on
another, degrading enforcement. Deploy a shared persistent store.

### Custom authentication / session providers
Plugins that replace `WP_Session_Tokens`, bypass standard cookies, or short-circuit
`determine_current_user`/`authenticate` may be incompatible. Diagnostics reports the
presence of such filters. If `WP_Session_Tokens` is unavailable, enforcement is
disabled and a compatibility warning is logged (it never silently bypasses).

### Multisite
Settings and the log table are per-site. Configure the policy on each site.
`uninstall.php` cleans each site in the network.

### REST / AJAX / Heartbeat
- Cookie-authenticated REST from an idle session returns 401.
- Heartbeat and autosave never extend the session; they only report status.
- Application Passwords / token-authenticated REST are outside the cookie-session
  idle model and are not force-expired by this plugin.

### Login / logout / password reset
These flows are not interfered with. The idle logout uses `wp_logout()` and a safe
redirect to `wp-login.php` with a notice.

## Recovery

If a policy locks you out, set `define( 'SAALSG_DISABLE', true );` in `wp-config.php`,
correct the configuration, then remove the constant.
