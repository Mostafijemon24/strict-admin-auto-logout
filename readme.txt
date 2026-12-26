=== Strict Admin Auto-Logout & Security Guard ===
Contributors: mostafijemon
Tags: auto logout, idle timeout, session timeout, security, change username
Requires at least: 5.8
Tested up to: 7.2
Requires PHP: 7.4
Stable tag: 1.0.1
License: GPLv2 or later
License URI: https://www.gnu.org/licenses/gpl-2.0.html

End idle admin sessions on the server, with a countdown warning. Includes a safe, logged way to change your username.

== Description ==

An admin who walks away from an open dashboard leaves the whole site open. Strict Admin Auto-Logout & Security Guard signs that session out after a set period of inactivity, and it makes the decision on the server, so a paused or edited browser timer cannot keep the session alive.

It also gives administrators a controlled way to change their own username without creating a new account or editing the database by hand.

Both features are off until you turn them on, so activating the plugin changes nothing about how your team signs in.

= Idle auto-logout =

* Set the idle timeout from 5 to 120 minutes. The default is 15.
* Cover administrators only, administrators and editors, or any roles you select.
* Show a countdown 1, 2 or 5 minutes before logout, with "Stay logged in" and "Log out now" buttons.
* Work across several admin tabs. Activity in one tab counts for the others.
* Background requests such as Heartbeat and autosave do not count as activity.
* After logging back in, return to the admin page you were on.

= Username management =

* Change the login name of the administrator account you are signed in with.
* The user ID, roles, capabilities, metadata and content stay as they are.
* Ask for your password before the change is made (on by default).
* Your sessions on other devices are ended, and you stay signed in on the current one.

= Activity log and diagnostics =

* Record idle logouts, extended sessions, policy changes, username changes and blocked attempts.
* Search and filter the log, and keep entries for 1 to 365 days.
* Check your WordPress version, PHP version, session support, object cache and multisite status on one screen.

= What it does not do =

This plugin adds a restriction on top of normal WordPress authentication. It does not replace strong passwords, two-factor authentication or correct user roles, and it does not stop an attacker who already has a valid cookie or password. Changing a username is not a brute-force defense.

= Privacy =

The plugin does not connect to any external service. The activity log is stored in your own database and contains usernames, user IDs, times and event descriptions. It never stores passwords, cookies or raw session tokens. Deleting the plugin removes its settings and its log.

== Installation ==

1. In your dashboard, go to Plugins > Add New Plugin and search for "Strict Admin Auto-Logout & Security Guard".
2. Click Install Now, then Activate.
3. Go to Security Guard > Session Security.
4. Turn on "Idle auto-logout", choose a timeout and the roles to cover, then click Save changes.
5. Optional: to change your username, go to Security Guard > Settings and turn on "Username management".

To install from a ZIP file, go to Plugins > Add New Plugin > Upload Plugin.

== Frequently Asked Questions ==

= I activated the plugin and nothing happens. Why? =

Idle auto-logout is off by default. Go to Security Guard > Session Security, turn on "Idle auto-logout" and save.

= Will I be logged out while I am writing a post? =

Not while you are typing, clicking or scrolling. Those actions count as activity, including typing in the block editor. If you stop for the full timeout, you are signed out, so save your draft before a long break or choose a longer timeout.

= Can someone bypass the logout by stopping the timer in the browser? =

No. The browser timer only shows the warning. The server stores the last activity time with the WordPress session and checks it on admin pages, AJAX, Heartbeat and REST API requests.

= Does browsing the public site count as activity? =

No. Only activity in the WordPress admin area extends the session.

= Will Heartbeat or autosave keep me logged in? =

No. Background requests are checked against the deadline but never extend it.

= Which users are affected? =

Administrators only, by default. You can include editors or select specific roles.

= I am locked out. How do I turn it off? =

Add this line to wp-config.php, above the "That's all, stop editing!" comment:

`define( 'SAALSG_DISABLE', true );`

Log in, correct the settings in Security Guard > Session Security, then remove the line.

= Can I change another user's username? =

Not from this screen. Each administrator can change the username of the account they are signed in with.

= Does changing a username affect my posts or password? =

No. The user ID, password, roles and content stay the same. Only the login name changes, so use the new name the next time you log in.

= Does changing a username log me out? =

Not on the device you are using. Your current session is renewed and your sessions on other devices end.

= Does it work on multisite? =

Settings and logs are kept per site, so set the policy on each site where you need it.

= Does it work with a persistent object cache or several servers? =

Yes, as long as all servers share the same session data. The Diagnostics screen tells you when a persistent object cache is active so you can check this.

= Are Application Passwords affected? =

No. The idle policy applies to normal browser logins, not to API clients that use Application Passwords.

= How do I report a security problem? =

Please report it privately as described in the security policy on [GitHub](https://github.com/Mostafijemon24/strict-admin-auto-logout/security/policy), not in the public support forum.

== Screenshots ==

1. The countdown warning shown before an idle session ends.
2. Session Security: idle timeout, warning time and covered roles.
3. Overview: current policy and recent activity.
4. Username Management: change a login name with password confirmation.
5. Activity Logs: search and filter security events.
6. The login screen after an idle logout.

== Changelog ==

= 1.0.1 =
* WordPress.org compliance: text domain matches the plugin slug, Tested up to 7.2.
* Translations are loaded automatically by WordPress.org.
* Hardened SQL escaping and cleaner uninstall routine.

= 1.0.0 =
* Initial release: idle auto-logout, username management, audit log, diagnostics.

== Upgrade Notice ==

= 1.0.1 =
Compliance and hardening update. Recommended for all users.

= 1.0.0 =
Initial release.
