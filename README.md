<p align="center">
  <img src=".github/assets/banner.jpg" alt="Strict Admin Auto-Logout &amp; Security Guard — Server-enforced idle logout and an audited username workflow for WordPress administrators." width="100%">
</p>

<h1 align="center">Strict Admin Auto-Logout &amp; Security Guard</h1>

<p align="center">
  <b>Server-enforced idle logout and an audited username workflow for WordPress administrators.</b>
</p>

<p align="center">
  <a href="https://github.com/Mostafijemon24/strict-admin-auto-logout/actions/workflows/tests.yml"><img src="https://github.com/Mostafijemon24/strict-admin-auto-logout/actions/workflows/tests.yml/badge.svg" alt="Tests"></a>
  <img src="https://img.shields.io/badge/version-1.0.0-0B63F6" alt="Version 1.0.0">
  <img src="https://img.shields.io/badge/WordPress-5.8%2B-21759B?logo=wordpress&logoColor=white" alt="Requires WordPress 5.8 or newer">
  <img src="https://img.shields.io/badge/tested%20up%20to-6.6-21759B" alt="Tested up to 6.6">
  <img src="https://img.shields.io/badge/PHP-7.4%2B-777BB4?logo=php&logoColor=white" alt="Requires PHP 7.4 or newer">
  <a href="LICENSE"><img src="https://img.shields.io/badge/license-GPL--2.0--or--later-green" alt="GPL-2.0-or-later"></a>
</p>

<p align="center">
  <a href="#why-server-side-enforcement">Why server-side</a> ·
  <a href="#features">Features</a> ·
  <a href="#installation">Installation</a> ·
  <a href="#recovery--anti-lockout">Recovery</a> ·
  <a href="#documentation">Docs</a>
</p>

<p align="center">
  <img src=".github/assets/screenshot-overview.png" alt="Security Guard overview screen: idle timeout, covered roles, warning time and recent activity (interactive prototype)" width="100%">
</p>

---

A lightweight, dependency-free WordPress plugin that reduces the risk of
unattended administrative sessions. It has two independent modules:

- **Strict Admin Auto-Logout** — server-enforced idle logout for selected roles,
  with a lightweight browser activity detector and an accessible warning dialog.
- **Administrator Username Management** — a safe, authorized, audited workflow for
  changing a user's login name while preserving the account completely.

> **Security honesty.** This plugin adds an *administrative access restriction* on
> top of normal WordPress authentication. It does **not** replace strong
> passwords, MFA, correct capabilities, or protect against stolen cookies and
> compromised accounts. Changing a username is an account-management action, not a
> brute-force defense.

## Why server-side enforcement

A browser timer alone is not a security boundary — it can be paused, modified, or
blocked. This plugin stores a **last-activity timestamp inside the native
WordPress session token record** (`WP_Session_Tokens`) and computes the idle
deadline on the **server** for every protected request (admin pages, admin-ajax,
Heartbeat, and REST). The browser timer only drives the warning dialog and sends
*authorized* activity confirmations; it can never extend the deadline on its own.

The session token API already stores sessions keyed by a one-way hash of the raw
token. The plugin never stores raw tokens, passwords, or cookies, and never
exposes session data in HTML, JavaScript, logs, or REST responses.

## Features

- Configurable idle timeout (5–120 minutes, default 15) with presets.
- Server-authoritative deadline; client timer manipulation cannot bypass it.
- Optional, accessible "about to expire" warning with a real countdown.
- "Stay logged in" performs a nonce-checked, server-verified activity confirmation.
- Multiple-tab coordination via `BroadcastChannel` (timestamps/flags only — never tokens).
- Background requests (Heartbeat/autosave) do **not** keep a session alive.
- Role scope: administrators only (default), admins + editors, or selected roles.
- Authorized username change: validation, uniqueness, reauthentication,
  narrowly-scoped prepared update, verification, session invalidation, audit log.
- Audit log in a dedicated table with search, filter, pagination, retention.
- Real diagnostics for WP/PHP versions, session API, object cache, multisite, etc.
- Translation-ready, WordPress Coding Standards oriented, `uninstall.php` cleanup.

## Requirements

- WordPress 5.8+
- PHP 7.4+

## Installation

1. Copy this plugin folder into `wp-content/plugins/strict-admin-auto-logout-security-guard/`.
2. Activate **Strict Admin Auto-Logout & Security Guard** from **Plugins**.
3. Open **Security Guard → Session Security**, enable idle logout, choose a
   timeout and role scope, and save.

## Recovery / anti-lockout

Safe defaults prevent most lockouts (minimum 5-minute timeout, administrators-only
default, baseline activity on first request). If a misconfiguration ever blocks
access, add this to `wp-config.php` to disable idle enforcement without
deactivating the plugin:

```php
define( 'SAALSG_DISABLE', true );
```

Reload any admin page, fix the policy in **Session Security**, then remove the line.

## The prototype

`prototype/index.html` is a fully clickable, framework-free UI prototype of all six
screens with a fresh/configured demo switch. **All operations in the prototype are
simulated** and never change real WordPress sessions or accounts.

## Documentation

See [`docs/`](docs/): architecture, security model, session management, username
management, UX/UI spec, design system, component library, wireframes, compatibility,
testing, and the release checklist.

## Security reporting

Please report vulnerabilities privately — see [`SECURITY.md`](SECURITY.md).

## License

GPL-2.0-or-later. See [`LICENSE`](LICENSE).

---

<div align="center">

### Author

**Md Mostafijur Rahman (Mostafij Emon)**<br>
Lead Website Designer &amp; full-stack developer · Dhaka, Bangladesh

[![Portfolio](https://img.shields.io/badge/Portfolio-mostafijemon.com-0D152C?style=flat-square)](https://mostafijemon.com)
[![GitHub](https://img.shields.io/badge/GitHub-Mostafijemon24-181717?style=flat-square&logo=github)](https://github.com/Mostafijemon24)
[![Email](https://img.shields.io/badge/Email-hello%40mostafijemon.com-EA4335?style=flat-square&logo=gmail&logoColor=white)](mailto:hello@mostafijemon.com)

If this project is useful to you, please give it a ⭐. It helps other people find it.

</div>
