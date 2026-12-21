=== Bulk Plugin Installer ===
Contributors: mostafijemon
Tags: bulk install, plugins, install multiple plugins, plugin installer, presets
Requires at least: 5.5
Tested up to: 6.9
Requires PHP: 7.4
Stable tag: 1.0.0
License: GPLv2 or later
License URI: https://www.gnu.org/licenses/gpl-2.0.html

Install and activate many plugins at once, from WordPress.org slugs or uploaded ZIP files, and reuse your list on every new site.

== Description ==

Setting up a new site means installing the same 10–20 plugins one by one. Bulk Plugin Installer does it in one click.

* **From WordPress.org** – paste slugs or plugin links, one per line (e.g. `contact-form-7`, `https://wordpress.org/plugins/wordfence/`).
* **Upload ZIP files** – choose or drag in several ZIPs at once (premium plugins, your own plugins).
* **Activate after install** – optional, network activation on multisite.
* **Replace existing** – optional, overwrites an installed copy with the new one.
* **Presets** – save a list ("Client starter pack") and load it again; or fill the list with the plugins installed on the current site and copy it to another site.
* **Live progress** – each plugin is installed in its own request with WordPress's own installer, so one failure never stops the rest and long lists never time out.

Only users who can install plugins see the screen; activation and overwriting also check their own permissions.

== Installation ==

1. Plugins → Add New → Upload Plugin, choose `bulk-plugin-installer.zip`, Install, Activate.
2. Go to **Plugins → Bulk Install**.

On multisite, network-activate it and use **Network Admin → Plugins → Bulk Install**.

== Frequently Asked Questions ==

= Where do I find a plugin's slug? =
It is the last part of its address on WordPress.org: wordpress.org/plugins/**slug**/. You can also paste the whole link.

= Installs fail with a file-system message =
Your host does not allow WordPress to write files directly. Define FTP credentials in wp-config.php, or ask the host to enable direct file access.

= It says "Could not reach WordPress.org" on my local test site =
WordPress.org refuses requests from sites whose address is `localhost`. Use a real domain or a local name such as `mysite.local`, or upload the ZIP files instead.

== Changelog ==

= 1.0.0 =
* First release.
