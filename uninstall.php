<?php
/**
 * Uninstall routine.
 *
 * Removes all plugin data: settings, the activity log table, the custom
 * capability, scheduled events and transients. Runs only on real uninstall.
 *
 * @package StrictAdminAutoLogout
 */

if ( ! defined( 'WP_UNINSTALL_PLUGIN' ) ) {
	exit;
}

/**
 * Drop the activity log table of the current site.
 *
 * @return void
 */
function saalsg_uninstall_drop_table() {
	global $wpdb;
	$saalsg_table = esc_sql( $wpdb->prefix . 'saalsg_log' );
	$wpdb->query( "DROP TABLE IF EXISTS `{$saalsg_table}`" ); // phpcs:ignore WordPress.DB.DirectDatabaseQuery, WordPress.DB.PreparedSQL, WordPress.DB.DirectDatabaseQuery.SchemaChange, PluginCheck.Security.DirectDB.UnescapedDBParameter -- Plugin's own escaped table name; removed on uninstall.
}

/**
 * Remove all plugin data.
 *
 * @return void
 */
function saalsg_uninstall() {
	// Delete settings and bookkeeping options.
	delete_option( 'saalsg_settings' );
	delete_option( 'saalsg_db_version' );

	// Remove transients.
	delete_transient( 'saalsg_unsupported_note' );

	// Drop the activity log table.
	saalsg_uninstall_drop_table();

	// Remove the custom capability from every role.
	if ( function_exists( 'wp_roles' ) ) {
		foreach ( array_keys( wp_roles()->roles ) as $slug ) {
			$role = get_role( $slug );
			if ( $role && $role->has_cap( 'saalsg_manage' ) ) {
				$role->remove_cap( 'saalsg_manage' );
			}
		}
	}

	// Clear scheduled cleanup.
	$timestamp = wp_next_scheduled( 'saalsg_daily_cleanup' );
	if ( $timestamp ) {
		wp_unschedule_event( $timestamp, 'saalsg_daily_cleanup' );
	}
	wp_clear_scheduled_hook( 'saalsg_daily_cleanup' );

	// Multisite cleanup for the current network's sites.
	if ( is_multisite() ) {
		$site_ids = get_sites(
			array(
				'fields' => 'ids',
				'number' => 0,
			)
		);
		foreach ( (array) $site_ids as $site_id ) {
			switch_to_blog( $site_id );
			delete_option( 'saalsg_settings' );
			delete_option( 'saalsg_db_version' );
			saalsg_uninstall_drop_table();
			restore_current_blog();
		}
	}
}

saalsg_uninstall();
