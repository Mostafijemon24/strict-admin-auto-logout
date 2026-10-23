<?php
/**
 * Uninstall routine.
 *
 * Removes all plugin data: settings, the activity log table, the custom
 * capability, scheduled events and transients. Runs only on real uninstall.
 *
 * @package NexusAdminSessionSecuritySessionIntegrityControl
 */

if ( ! defined( 'WP_UNINSTALL_PLUGIN' ) ) {
	exit;
}

global $wpdb;

// Delete settings and bookkeeping options.
delete_option( 'saalsg_settings' );
delete_option( 'saalsg_db_version' );

// Remove transients.
delete_transient( 'saalsg_unsupported_note' );

// Drop the activity log table.
$table = $wpdb->prefix . 'saalsg_log';
$wpdb->query( "DROP TABLE IF EXISTS {$table}" ); // phpcs:ignore WordPress.DB.DirectDatabaseQuery, WordPress.DB.PreparedSQL

// Remove the custom capability from every role.
if ( function_exists( 'wp_roles' ) ) {
	foreach ( wp_roles()->roles as $slug => $details ) {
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
		$site_table = $wpdb->prefix . 'saalsg_log';
		$wpdb->query( "DROP TABLE IF EXISTS {$site_table}" ); // phpcs:ignore WordPress.DB.DirectDatabaseQuery, WordPress.DB.PreparedSQL
		restore_current_blog();
	}
}
