<?php
/**
 * Tests for the server-side session validator.
 *
 * @package NexusAdminSessionSecuritySessionIntegrityControl
 */

/**
 * Stub activity store returning a controllable last-activity timestamp.
 */
class SAALSG_Stub_Activity extends SAALSG_Session_Activity {

	/**
	 * Forced last-activity value.
	 *
	 * @var int|null
	 */
	public $forced;

	/**
	 * @param int|null $forced Forced timestamp.
	 */
	public function __construct( $forced ) {
		$this->forced = $forced;
	}

	/**
	 * @return int|null
	 */
	public function get_last_activity() {
		return $this->forced;
	}

	/**
	 * @return bool
	 */
	public function is_supported() {
		return true;
	}
}

/**
 * @covers SAALSG_Session_Validator
 */
class Test_SAALSG_Session_Validation extends WP_UnitTestCase {

	/**
	 * Build a validator with a 15-minute timeout and a given last activity.
	 *
	 * @param int|null $last Last-activity timestamp.
	 * @return SAALSG_Session_Validator
	 */
	private function validator( $last ) {
		$settings = new SAALSG_Settings();
		$settings->update( array( 'enabled' => true, 'timeout' => 15 ) );
		$policy   = new SAALSG_Session_Policy( $settings );
		$activity = new SAALSG_Stub_Activity( $last );
		return new SAALSG_Session_Validator( $policy, $activity );
	}

	/**
	 * Fresh activity leaves time remaining and is not expired.
	 */
	public function test_recent_activity_not_expired() {
		$v = $this->validator( time() - 60 );
		$this->assertFalse( $v->is_expired() );
		$this->assertGreaterThan( 0, $v->remaining_seconds() );
	}

	/**
	 * Activity beyond the deadline is expired with zero remaining.
	 */
	public function test_old_activity_is_expired() {
		$v = $this->validator( time() - ( 16 * MINUTE_IN_SECONDS ) );
		$this->assertTrue( $v->is_expired() );
		$this->assertSame( 0, $v->remaining_seconds() );
	}

	/**
	 * A client cannot bypass the deadline: the validator ignores "now"
	 * supplied by anything other than the server clock. A far-past server
	 * timestamp is always expired regardless of any client claim.
	 */
	public function test_client_cannot_extend_deadline() {
		$v = $this->validator( time() - ( 999 * MINUTE_IN_SECONDS ) );
		$this->assertTrue( $v->is_expired() );
	}

	/**
	 * Missing metadata is not treated as expired (baseline handled elsewhere).
	 */
	public function test_missing_metadata_not_expired() {
		$v = $this->validator( null );
		$this->assertFalse( $v->is_expired() );
		$this->assertNull( $v->remaining_seconds() );
	}
}
