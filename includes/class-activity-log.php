<?php
/**
 * Activity (audit) log.
 *
 * @package StrictAdminAutoLogout
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Records and queries security-relevant events.
 *
 * Never stores passwords, cookies, session tokens or raw auth headers.
 */
class SAALSG_Activity_Log {

	/**
	 * Valid severities.
	 */
	const SEVERITIES = array( 'info', 'notice', 'warning', 'error' );

	/**
	 * Valid event categories.
	 */
	const CATEGORIES = array( 'policy', 'session', 'username', 'security', 'compat' );

	/**
	 * Full table name including prefix.
	 *
	 * @return string
	 */
	public static function table() {
		global $wpdb;
		return esc_sql( $wpdb->prefix . 'saalsg_log' );
	}

	/**
	 * Create or upgrade the log table.
	 *
	 * @return void
	 */
	public static function install_table() {
		global $wpdb;

		$table           = self::table();
		$charset_collate = $wpdb->get_charset_collate();

		$sql = "CREATE TABLE {$table} (
			id BIGINT(20) UNSIGNED NOT NULL AUTO_INCREMENT,
			created_at DATETIME NOT NULL DEFAULT '0000-00-00 00:00:00',
			category VARCHAR(20) NOT NULL DEFAULT 'policy',
			severity VARCHAR(10) NOT NULL DEFAULT 'info',
			event VARCHAR(60) NOT NULL DEFAULT '',
			user_id BIGINT(20) UNSIGNED NOT NULL DEFAULT 0,
			user_label VARCHAR(100) NOT NULL DEFAULT '',
			description TEXT NOT NULL,
			result VARCHAR(60) NOT NULL DEFAULT '',
			PRIMARY KEY  (id),
			KEY created_at (created_at),
			KEY category (category),
			KEY severity (severity)
		) {$charset_collate};";

		require_once ABSPATH . 'wp-admin/includes/upgrade.php';
		dbDelta( $sql );
	}

	/**
	 * Record an event.
	 *
	 * @param array<string,mixed> $args {
	 *     Event arguments.
	 *
	 *     @type string $category    One of CATEGORIES.
	 *     @type string $severity    One of SEVERITIES.
	 *     @type string $event       Short machine-ish event key.
	 *     @type int    $user_id     Related user ID (0 for none/unknown).
	 *     @type string $user_label  Display label (login or "system"/"unknown").
	 *     @type string $description Human-readable, sanitized description.
	 *     @type string $result      Short result string.
	 * }
	 * @return int|false Insert ID or false on failure.
	 */
	public function record( array $args ) {
		global $wpdb;

		// Respect enabled categories.
		$settings = get_option( SAALSG_OPTION, array() );
		$enabled  = isset( $settings['log_events'] ) && is_array( $settings['log_events'] )
			? $settings['log_events']
			: self::CATEGORIES;

		$category = isset( $args['category'] ) && in_array( $args['category'], self::CATEGORIES, true )
			? $args['category']
			: 'policy';

		if ( ! in_array( $category, $enabled, true ) ) {
			return false;
		}

		$severity = isset( $args['severity'] ) && in_array( $args['severity'], self::SEVERITIES, true )
			? $args['severity']
			: 'info';

		$user_id = isset( $args['user_id'] ) ? absint( $args['user_id'] ) : 0;

		$user_label = isset( $args['user_label'] ) ? sanitize_text_field( $args['user_label'] ) : '';
		if ( '' === $user_label && $user_id > 0 ) {
			$user       = get_userdata( $user_id );
			$user_label = $user ? $user->user_login : '';
		}

		$data = array(
			'created_at'  => current_time( 'mysql' ),
			'category'    => $category,
			'severity'    => $severity,
			'event'       => isset( $args['event'] ) ? substr( sanitize_key( $args['event'] ), 0, 60 ) : '',
			'user_id'     => $user_id,
			'user_label'  => substr( $user_label, 0, 100 ),
			'description' => isset( $args['description'] ) ? sanitize_text_field( $args['description'] ) : '',
			'result'      => isset( $args['result'] ) ? substr( sanitize_text_field( $args['result'] ), 0, 60 ) : '',
		);

		$ok = $wpdb->insert( self::table(), $data ); // phpcs:ignore WordPress.DB.DirectDatabaseQuery.DirectQuery -- Custom plugin table; no WordPress API exists for it.

		return $ok ? (int) $wpdb->insert_id : false;
	}

	/**
	 * Query log rows.
	 *
	 * @param array<string,mixed> $args {
	 *     @type string $category Filter by category, or 'all'.
	 *     @type string $search   Search term for description/user_label.
	 *     @type int    $per_page Page size.
	 *     @type int    $page     1-based page number.
	 * }
	 * @return array{rows: array<int,object>, total: int}
	 */
	public function query( array $args = array() ) {
		global $wpdb;

		$category = isset( $args['category'] ) ? sanitize_key( $args['category'] ) : 'all';
		$search   = isset( $args['search'] ) ? sanitize_text_field( $args['search'] ) : '';
		$per_page = isset( $args['per_page'] ) ? max( 1, min( 200, absint( $args['per_page'] ) ) ) : 25;
		$page     = isset( $args['page'] ) ? max( 1, absint( $args['page'] ) ) : 1;
		$offset   = ( $page - 1 ) * $per_page;

		$table  = self::table();
		$where  = 'WHERE 1 = %d';
		$params = array( 1 );

		if ( 'all' !== $category && in_array( $category, self::CATEGORIES, true ) ) {
			$where   .= ' AND category = %s';
			$params[] = $category;
		}

		if ( '' !== $search ) {
			$like     = '%' . $wpdb->esc_like( $search ) . '%';
			$where   .= ' AND ( description LIKE %s OR user_label LIKE %s OR event LIKE %s )';
			$params[] = $like;
			$params[] = $like;
			$params[] = $like;
		}

		// Total count.
		// $table is the plugin's own escaped table name; $where holds only fixed SQL with placeholders.
		$count_sql = "SELECT COUNT(*) FROM {$table} {$where}";
		$total     = (int) $wpdb->get_var( $wpdb->prepare( $count_sql, $params ) ); // phpcs:ignore WordPress.DB.PreparedSQL, WordPress.DB.DirectDatabaseQuery, PluginCheck.Security.DirectDB.UnescapedDBParameter -- Prepared; custom table; admin-only, uncached by design (live log).

		// Rows.
		$rows_params   = array_merge( $params, array( $per_page, $offset ) );
		$rows_sql      = "SELECT * FROM {$table} {$where} ORDER BY created_at DESC, id DESC LIMIT %d OFFSET %d";
		$rows          = $wpdb->get_results( $wpdb->prepare( $rows_sql, $rows_params ) ); // phpcs:ignore WordPress.DB.PreparedSQL, WordPress.DB.DirectDatabaseQuery, PluginCheck.Security.DirectDB.UnescapedDBParameter -- Prepared; custom table; admin-only, uncached by design (live log).

		return array(
			'rows'  => is_array( $rows ) ? $rows : array(),
			'total' => $total,
		);
	}

	/**
	 * Delete rows older than the configured retention window.
	 *
	 * @return int Number of rows removed.
	 */
	public function purge_expired() {
		global $wpdb;

		$settings  = get_option( SAALSG_OPTION, array() );
		$retention = isset( $settings['retention'] ) ? absint( $settings['retention'] ) : 30;
		$retention = max( 1, min( 365, $retention ) );

		$cutoff = gmdate( 'Y-m-d H:i:s', time() - ( $retention * DAY_IN_SECONDS ) );
		$table  = self::table();

		// phpcs:disable WordPress.DB.DirectDatabaseQuery, WordPress.DB.PreparedSQL, PluginCheck.Security.DirectDB.UnescapedDBParameter -- Prepared query on the plugin's own escaped table name.
		$deleted = $wpdb->query(
			$wpdb->prepare( "DELETE FROM {$table} WHERE created_at < %s", $cutoff )
		);
		// phpcs:enable

		return (int) $deleted;
	}

	/**
	 * Total number of log rows.
	 *
	 * @return int
	 */
	public function total() {
		global $wpdb;
		$table = self::table();
		return (int) $wpdb->get_var( "SELECT COUNT(*) FROM {$table}" ); // phpcs:ignore WordPress.DB.DirectDatabaseQuery, WordPress.DB.PreparedSQL, PluginCheck.Security.DirectDB.UnescapedDBParameter -- Plugin's own escaped table name; no user input.
	}
}
