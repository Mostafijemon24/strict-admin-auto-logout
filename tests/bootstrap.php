<?php
/**
 * PHPUnit bootstrap for the WordPress test suite.
 *
 * @package NexusAdminSessionSecuritySessionIntegrityControl
 */

$_tests_dir = getenv( 'WP_TESTS_DIR' );

if ( ! $_tests_dir ) {
	$_tmp       = getenv( 'TMPDIR' ) ? getenv( 'TMPDIR' ) : '/tmp';
	$_tests_dir = rtrim( $_tmp, '/' ) . '/wordpress-tests-lib';
}

$_functions = $_tests_dir . '/includes/functions.php';

if ( ! file_exists( $_functions ) ) {
	echo "Could not find the WordPress test suite at {$_tests_dir}." . PHP_EOL; // phpcs:ignore
	echo 'Run bin/install-wp-tests.sh first (see README/docs/TESTING.md).' . PHP_EOL; // phpcs:ignore
	exit( 1 );
}

require_once $_functions;

/**
 * Load the plugin for testing.
 *
 * @return void
 */
function _saalsg_manually_load_plugin() {
	require dirname( __DIR__ ) . '/nexus-admin-session-security-session-integrity-control.php';
}
tests_add_filter( 'muplugins_loaded', '_saalsg_manually_load_plugin' );

require $_tests_dir . '/includes/bootstrap.php';
