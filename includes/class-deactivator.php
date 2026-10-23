<?php
/**
 * Deactivation routine.
 *
 * @package NexusAdminSessionSecuritySessionIntegrityControl
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Handles plugin deactivation.
 *
 * Deactivation is non-destructive: settings, logs and capabilities are
 * preserved. Only the scheduled cleanup event is cleared. Data removal
 * happens in uninstall.php.
 */
class SAALSG_Deactivator {

	/**
	 * Run on deactivation.
	 *
	 * @return void
	 */
	public static function deactivate() {
		$timestamp = wp_next_scheduled( 'saalsg_daily_cleanup' );
		if ( $timestamp ) {
			wp_unschedule_event( $timestamp, 'saalsg_daily_cleanup' );
		}
		wp_clear_scheduled_hook( 'saalsg_daily_cleanup' );
	}
}
