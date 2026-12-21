<?php
/**
 * Remove saved presets when the plugin is deleted.
 *
 * @package BulkPluginInstaller
 */

if ( ! defined( 'WP_UNINSTALL_PLUGIN' ) ) {
	exit;
}

delete_site_option( 'bpi_presets' );
delete_option( 'bpi_presets' );
