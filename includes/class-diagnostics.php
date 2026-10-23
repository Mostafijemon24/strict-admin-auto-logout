<?php
/**
 * Environment and compatibility diagnostics.
 *
 * @package NexusAdminSessionSecuritySessionIntegrityControl
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Produces real environment checks for session enforcement.
 */
class SAALSG_Diagnostics {

	/**
	 * Settings module.
	 *
	 * @var SAALSG_Settings
	 */
	private $settings;

	/**
	 * Policy helper.
	 *
	 * @var SAALSG_Session_Policy
	 */
	private $policy;

	/**
	 * Constructor.
	 *
	 * @param SAALSG_Settings       $settings Settings module.
	 * @param SAALSG_Session_Policy $policy   Policy helper.
	 */
	public function __construct( SAALSG_Settings $settings, SAALSG_Session_Policy $policy ) {
		$this->settings = $settings;
		$this->policy   = $policy;
	}

	/**
	 * Run all checks.
	 *
	 * @return array<int,array{label:string,state:string,detail:string}>
	 */
	public function run() {
		global $wp_version;

		$checks = array();

		// WordPress version.
		$wp_ok    = version_compare( $wp_version, '5.8', '>=' );
		$checks[] = $this->check(
			__( 'WordPress version', 'nexus-admin-session-security-session-integrity-control' ),
			$wp_ok ? 'pass' : 'warning',
			/* translators: %s: WordPress version. */
			sprintf( __( 'Running WordPress %s (minimum supported: 5.8).', 'nexus-admin-session-security-session-integrity-control' ), $wp_version )
		);

		// PHP version.
		$php_ok   = version_compare( PHP_VERSION, '7.4', '>=' );
		$checks[] = $this->check(
			__( 'PHP version', 'nexus-admin-session-security-session-integrity-control' ),
			$php_ok ? 'pass' : 'warning',
			/* translators: %s: PHP version. */
			sprintf( __( 'Running PHP %s (minimum supported: 7.4).', 'nexus-admin-session-security-session-integrity-control' ), PHP_VERSION )
		);

		// Plugin version.
		$checks[] = $this->check(
			__( 'Plugin version', 'nexus-admin-session-security-session-integrity-control' ),
			'pass',
			/* translators: %s: plugin version. */
			sprintf( __( 'Nexus Admin Session Security & Session Integrity Control %s is active.', 'nexus-admin-session-security-session-integrity-control' ), SAALSG_VERSION )
		);

		// Session token API support.
		$tokens_ok = class_exists( 'WP_Session_Tokens' ) && function_exists( 'wp_get_session_token' );
		$checks[]  = $this->check(
			__( 'Session token API', 'nexus-admin-session-security-session-integrity-control' ),
			$tokens_ok ? 'pass' : 'fail',
			$tokens_ok
				? __( 'WP_Session_Tokens is available; per-session activity metadata is supported.', 'nexus-admin-session-security-session-integrity-control' )
				: __( 'WP_Session_Tokens is unavailable; idle enforcement cannot run.', 'nexus-admin-session-security-session-integrity-control' )
		);

		// Policy configuration validity.
		$timeout      = (int) $this->settings->get( 'timeout', 15 );
		$timeout_ok   = $timeout >= SAALSG_Settings::MIN_TIMEOUT && $timeout <= SAALSG_Settings::MAX_TIMEOUT;
		$covered      = $this->policy->covered_roles();
		$policy_state = ( $timeout_ok && ! empty( $covered ) ) ? 'pass' : 'warning';
		$checks[]     = $this->check(
			__( 'Policy configuration', 'nexus-admin-session-security-session-integrity-control' ),
			$this->policy->is_enabled() ? $policy_state : 'notchecked',
			$this->policy->is_enabled()
				/* translators: 1: timeout minutes, 2: covered roles. */
				? sprintf( __( 'Idle timeout %1$d minutes; covered roles: %2$s.', 'nexus-admin-session-security-session-integrity-control' ), $timeout, implode( ', ', $covered ) )
				: __( 'Idle auto-logout is currently disabled.', 'nexus-admin-session-security-session-integrity-control' )
		);

		// Kill switch.
		if ( SAALSG_DISABLE ) {
			$checks[] = $this->check(
				__( 'Recovery kill switch', 'nexus-admin-session-security-session-integrity-control' ),
				'warning',
				__( 'SAALSG_DISABLE is defined; idle enforcement is turned off via wp-config.php.', 'nexus-admin-session-security-session-integrity-control' )
			);
		}

		// Persistent object cache.
		$ext_cache = wp_using_ext_object_cache();
		$checks[]  = $this->check(
			__( 'Object cache', 'nexus-admin-session-security-session-integrity-control' ),
			$ext_cache ? 'warning' : 'pass',
			$ext_cache
				? __( 'A persistent object cache is active. Session metadata relies on user meta; verify sessions persist across requests.', 'nexus-admin-session-security-session-integrity-control' )
				: __( 'No external persistent object cache detected.', 'nexus-admin-session-security-session-integrity-control' )
		);

		// Multisite.
		$checks[] = $this->check(
			__( 'Multisite', 'nexus-admin-session-security-session-integrity-control' ),
			is_multisite() ? 'warning' : 'pass',
			is_multisite()
				? __( 'Multisite detected. Settings are per-site; verify the policy on each site.', 'nexus-admin-session-security-session-integrity-control' )
				: __( 'Single-site installation.', 'nexus-admin-session-security-session-integrity-control' )
		);

		// Detected authentication integrations (best-effort).
		$auth_filtered = has_filter( 'authenticate' ) || has_filter( 'determine_current_user' );
		$checks[]      = $this->check(
			__( 'Authentication integrations', 'nexus-admin-session-security-session-integrity-control' ),
			$auth_filtered ? 'warning' : 'pass',
			$auth_filtered
				? __( 'Custom authentication filters are present. Confirm they are compatible with standard session tokens.', 'nexus-admin-session-security-session-integrity-control' )
				: __( 'No custom authentication filters detected.', 'nexus-admin-session-security-session-integrity-control' )
		);

		// Last session-enforcement note.
		$unsupported = get_transient( 'saalsg_unsupported_note' );
		if ( $unsupported ) {
			$checks[] = $this->check(
				__( 'Last enforcement note', 'nexus-admin-session-security-session-integrity-control' ),
				'warning',
				__( 'An unsupported-environment warning was recorded recently. See the Activity Logs.', 'nexus-admin-session-security-session-integrity-control' )
			);
		}

		return $checks;
	}

	/**
	 * Summarize checks by state.
	 *
	 * @param array $checks Checks from run().
	 * @return array<string,int>
	 */
	public function summarize( array $checks ) {
		$summary = array(
			'pass'    => 0,
			'warning' => 0,
			'fail'    => 0,
		);
		foreach ( $checks as $c ) {
			if ( isset( $summary[ $c['state'] ] ) ) {
				$summary[ $c['state'] ]++;
			}
		}
		return $summary;
	}

	/**
	 * Build a check row.
	 *
	 * @param string $label  Check label.
	 * @param string $state  One of pass|warning|fail|notchecked|unsupported.
	 * @param string $detail Explanation.
	 * @return array{label:string,state:string,detail:string}
	 */
	private function check( $label, $state, $detail ) {
		return array(
			'label'  => $label,
			'state'  => $state,
			'detail' => $detail,
		);
	}
}
