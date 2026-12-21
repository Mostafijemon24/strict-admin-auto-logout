# Changelog

All notable changes to this project are documented here. The format is based on
[Keep a Changelog](https://keepachangelog.com/) and this project adheres to
[Semantic Versioning](https://semver.org/).

## [1.0.1] - 2026-12-21

### Changed (WordPress.org submission fixes)
- Text domain changed to `strict-admin-auto-logout-security-guard` to match the assigned slug.
- Removed the `Domain Path` header and `load_plugin_textdomain()` (WordPress.org loads translations automatically).
- `Tested up to` raised to 7.2.
- Fixed translators comment placement, prefixed uninstall globals, hardened SQL escaping.
- Added `bin/build-zip.sh`, which builds a ZIP with no hidden or development files.

## [1.0.0] - 2026-10-15

### Added
- Server-enforced idle auto-logout keyed to the WordPress session token record.
- Lightweight browser activity detection with an accessible warning dialog and countdown.
- Nonce-checked "Stay logged in" server-verified activity confirmation endpoint.
- Read-only status endpoint and Heartbeat/REST idle enforcement.
- Multiple-tab coordination via `BroadcastChannel` (timestamps/flags only).
- Role scope controls (administrators only / admins + editors / selected roles).
- Authorized administrator username-management workflow with validation,
  uniqueness checks, optional reauthentication, a narrowly-scoped prepared update,
  post-write verification, safe session invalidation, and audit logging.
- Audit log table with search, filtering, pagination, and retention cleanup cron.
- Real environment/compatibility diagnostics.
- Six-screen admin dashboard (Overview, Session Security, Username Management,
  Activity Logs, Settings, Diagnostics).
- Framework-free clickable UI prototype under `prototype/`.
- Recovery kill switch via `SAALSG_DISABLE`.
- Translation-ready strings and `uninstall.php` cleanup (single-site and multisite).
