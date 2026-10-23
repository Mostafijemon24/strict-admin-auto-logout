<?php
/**
 * Plugin Name:       Nexus Admin Session Security & Session Integrity Control
 * Description:       Server-enforced idle auto-logout for administrative sessions, plus a safe, authorized administrator username-management workflow with audit logging.
 * Version:           1.0.0
 * Requires at least: 5.8
 * Requires PHP:      7.4
 * Author:            Mostafij Emon
 * Author URI:        https://mostafijemon.com
 * License:           GPL-2.0-or-later
 * License URI:       https://www.gnu.org/licenses/gpl-2.0.html
 * Text Domain:       nexus-admin-session-security-session-integrity-control
 * Domain Path:       /languages
 *
 * @package NexusAdminSessionSecuritySessionIntegrityControl
 */

// Prevent direct access.
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Plugin version. Keep in sync with the plugin header and readme.txt.
 */
if ( ! defined( 'SAALSG_VERSION' ) ) {
	define( 'SAALSG_VERSION', '1.0.0' );
}

/**
 * Absolute path to the plugin main file.
 */
if ( ! defined( 'SAALSG_FILE' ) ) {
	define( 'SAALSG_FILE', __FILE__ );
}

/**
 * Absolute path to the plugin directory, with trailing slash.
 */
if ( ! defined( 'SAALSG_PATH' ) ) {
	define( 'SAALSG_PATH', plugin_dir_path( __FILE__ ) );
}

/**
 * URL to the plugin directory, with trailing slash.
 */
if ( ! defined( 'SAALSG_URL' ) ) {
	define( 'SAALSG_URL', plugin_dir_url( __FILE__ ) );
}

/**
 * Plugin basename, e.g. "nexus-admin-session-security-session-integrity-control/nexus-admin-session-security-session-integrity-control.php".
 */
if ( ! defined( 'SAALSG_BASENAME' ) ) {
	define( 'SAALSG_BASENAME', plugin_basename( __FILE__ ) );
}

/**
 * Option key used for the single settings array.
 */
if ( ! defined( 'SAALSG_OPTION' ) ) {
	define( 'SAALSG_OPTION', 'saalsg_settings' );
}

/**
 * Custom capability that gates all plugin management screens and actions.
 */
if ( ! defined( 'SAALSG_CAP' ) ) {
	define( 'SAALSG_CAP', 'saalsg_manage' );
}

/**
 * Recovery / anti-lockout kill switch.
 *
 * Define SAALSG_DISABLE as true in wp-config.php to fully disable idle
 * enforcement without deactivating the plugin. Documented in README.md.
 */
if ( ! defined( 'SAALSG_DISABLE' ) ) {
	define( 'SAALSG_DISABLE', false );
}

// Core includes.
require_once SAALSG_PATH . 'includes/class-plugin.php';
require_once SAALSG_PATH . 'includes/class-activator.php';
require_once SAALSG_PATH . 'includes/class-deactivator.php';

// Activation / deactivation lifecycle.
register_activation_hook( __FILE__, array( 'SAALSG_Activator', 'activate' ) );
register_deactivation_hook( __FILE__, array( 'SAALSG_Deactivator', 'deactivate' ) );

/**
 * Boot the plugin.
 *
 * @return SAALSG_Plugin
 */
function saalsg() {
	return SAALSG_Plugin::instance();
}

// Start on plugins_loaded so translations and dependencies are ready.
add_action( 'plugins_loaded', 'saalsg', 5 );
