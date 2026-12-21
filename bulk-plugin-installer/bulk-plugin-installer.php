<?php
/**
 * Plugin Name:       Bulk Plugin Installer
 * Plugin URI:        https://github.com/Mostafijemon24/strict-admin-auto-logout
 * Description:       Install (and optionally activate) many plugins at once: paste a list of WordPress.org slugs or links, or upload several ZIP files together. Save lists as presets and reuse them on every new site.
 * Version:           1.0.0
 * Requires at least: 5.5
 * Requires PHP:      7.4
 * Author:            Mostafij Emon
 * Author URI:        https://mostafijemon.com/
 * License:           GPL-2.0-or-later
 * License URI:       https://www.gnu.org/licenses/gpl-2.0.html
 * Text Domain:       bulk-plugin-installer
 * Network:           false
 *
 * @package BulkPluginInstaller
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'BPI_VERSION', '1.0.0' );
define( 'BPI_FILE', __FILE__ );
define( 'BPI_PATH', plugin_dir_path( __FILE__ ) );
define( 'BPI_URL', plugin_dir_url( __FILE__ ) );

require_once BPI_PATH . 'includes/class-bpi-installer.php';
require_once BPI_PATH . 'includes/class-bpi-admin.php';

add_action(
	'plugins_loaded',
	static function () {
		if ( is_admin() ) {
			( new BPI_Admin() )->register();
		}
	}
);
