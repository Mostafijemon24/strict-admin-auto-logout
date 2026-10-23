<?php
/**
 * Activation routine.
 *
 * @package NexusAdminSessionSecuritySessionIntegrityControl
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

require_once SAALSG_PATH . 'includes/class-capabilities.php';
require_once SAALSG_PATH . 'includes/class-settings.php';
require_once SAALSG_PATH . 'includes/class-activity-log.php';

/**
 * Handles plugin activation: capabilities, default options, log table, cron.
 */
class SAALSG_Activator {

	/**
	 * Run on activation.
	 *
	 * @return void
	 */
	public static function activate() {
		// Grant the management capability to administrators.
		SAALSG_Capabilities::grant();

		// Seed default settings only if none exist (preserve existing config).
		if ( false === get_option( SAALSG_OPTION, false ) ) {
			$settings = new SAALSG_Settings();
			add_option( SAALSG_OPTION, $settings->defaults() );
		}

		// Create / upgrade the activity log table.
		SAALSG_Activity_Log::install_table();

		// Schedule the daily retention cleanup.
		if ( ! wp_next_scheduled( 'saalsg_daily_cleanup' ) ) {
			wp_schedule_event( time() + HOUR_IN_SECONDS, 'daily', 'saalsg_daily_cleanup' );
		}

		// Store the installed DB version for future migrations.
		update_option( 'saalsg_db_version', SAALSG_VERSION );
	}
}
