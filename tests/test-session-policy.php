<?php
/**
 * Tests for settings sanitization and session policy.
 *
 * @package NexusAdminSessionSecuritySessionIntegrityControl
 */

/**
 * @covers SAALSG_Settings
 * @covers SAALSG_Session_Policy
 */
class Test_SAALSG_Session_Policy extends WP_UnitTestCase {

	/**
	 * Settings module.
	 *
	 * @var SAALSG_Settings
	 */
	private $settings;

	/**
	 * Set up.
	 */
	public function set_up() {
		parent::set_up();
		delete_option( SAALSG_OPTION );
		$this->settings = new SAALSG_Settings();
	}

	/**
	 * Timeout is clamped into the validated range.
	 */
	public function test_timeout_is_clamped() {
		$low  = $this->settings->sanitize( array( 'timeout' => 1 ) );
		$high = $this->settings->sanitize( array( 'timeout' => 9999 ) );
		$this->assertSame( SAALSG_Settings::MIN_TIMEOUT, $low['timeout'] );
		$this->assertSame( SAALSG_Settings::MAX_TIMEOUT, $high['timeout'] );
	}

	/**
	 * Zero/unbounded timeout can never disable enforcement by accident.
	 */
	public function test_timeout_never_zero() {
		$out = $this->settings->sanitize( array( 'timeout' => 0 ) );
		$this->assertGreaterThanOrEqual( SAALSG_Settings::MIN_TIMEOUT, $out['timeout'] );
	}

	/**
	 * Warning interval must be below the timeout.
	 */
	public function test_warn_interval_below_timeout() {
		$out = $this->settings->sanitize(
			array(
				'timeout'       => 5,
				'warn_interval' => 5,
			)
		);
		$this->assertLessThan( $out['timeout'], $out['warn_interval'] );
	}

	/**
	 * Invalid scope falls back to administrators only.
	 */
	public function test_invalid_scope_falls_back() {
		$out = $this->settings->sanitize( array( 'scope' => 'everyone' ) );
		$this->assertSame( 'admins', $out['scope'] );
	}

	/**
	 * Custom roles are validated against existing roles.
	 */
	public function test_custom_roles_validated() {
		$out = $this->settings->sanitize(
			array(
				'scope'        => 'custom',
				'custom_roles' => array( 'editor', 'nonexistent_role' ),
			)
		);
		$this->assertContains( 'editor', $out['custom_roles'] );
		$this->assertNotContains( 'nonexistent_role', $out['custom_roles'] );
	}

	/**
	 * Policy applies to administrators by default and not to subscribers.
	 */
	public function test_policy_applies_to_admins_only_by_default() {
		$this->settings->update( array( 'enabled' => true, 'scope' => 'admins' ) );
		$policy = new SAALSG_Session_Policy( $this->settings );

		$admin = self::factory()->user->create_and_get( array( 'role' => 'administrator' ) );
		$sub   = self::factory()->user->create_and_get( array( 'role' => 'subscriber' ) );

		$this->assertTrue( $policy->applies_to( $admin ) );
		$this->assertFalse( $policy->applies_to( $sub ) );
	}

	/**
	 * Disabled policy never applies.
	 */
	public function test_disabled_policy_never_applies() {
		$this->settings->update( array( 'enabled' => false ) );
		$policy = new SAALSG_Session_Policy( $this->settings );
		$admin  = self::factory()->user->create_and_get( array( 'role' => 'administrator' ) );
		$this->assertFalse( $policy->applies_to( $admin ) );
	}

	/**
	 * Reset restores a known-safe configuration.
	 */
	public function test_reset_restores_defaults() {
		$this->settings->update( array( 'enabled' => true, 'timeout' => 90 ) );
		$reset = $this->settings->reset();
		$this->assertFalse( $reset['enabled'] );
		$this->assertSame( 15, $reset['timeout'] );
		$this->assertSame( 'admins', $reset['scope'] );
	}
}
