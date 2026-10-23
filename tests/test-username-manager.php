<?php
/**
 * Tests for the username manager.
 *
 * @package NexusAdminSessionSecuritySessionIntegrityControl
 */

/**
 * @covers SAALSG_Username_Manager
 */
class Test_SAALSG_Username_Manager extends WP_UnitTestCase {

	/**
	 * Manager under test.
	 *
	 * @var SAALSG_Username_Manager
	 */
	private $manager;

	/**
	 * Set up.
	 */
	public function set_up() {
		parent::set_up();
		$log           = new SAALSG_Activity_Log();
		$this->manager = new SAALSG_Username_Manager( $log );
	}

	/**
	 * Empty and invalid usernames are rejected.
	 */
	public function test_rejects_empty_and_invalid() {
		$user = self::factory()->user->create( array( 'user_login' => 'alice' ) );
		$this->assertWPError( $this->manager->validate_new_login( '', $user ) );
		$this->assertWPError( $this->manager->validate_new_login( 'bad<script>', $user ) );
	}

	/**
	 * Duplicate usernames are rejected.
	 */
	public function test_rejects_duplicate() {
		self::factory()->user->create( array( 'user_login' => 'taken' ) );
		$user = self::factory()->user->create( array( 'user_login' => 'alice' ) );
		$this->assertWPError( $this->manager->validate_new_login( 'taken', $user ) );
	}

	/**
	 * Same username is rejected.
	 */
	public function test_rejects_same() {
		$user = self::factory()->user->create( array( 'user_login' => 'alice' ) );
		$this->assertWPError( $this->manager->validate_new_login( 'alice', $user ) );
	}

	/**
	 * Unauthorized users cannot change usernames.
	 */
	public function test_unauthorized_blocked() {
		$sub    = self::factory()->user->create( array( 'role' => 'subscriber' ) );
		$target = self::factory()->user->create( array( 'user_login' => 'alice' ) );
		wp_set_current_user( $sub );

		$result = $this->manager->change_username( $target, 'alice_new', array( 'require_reauth' => false ) );
		$this->assertWPError( $result );
		$this->assertSame( 'saalsg_forbidden', $result->get_error_code() );
	}

	/**
	 * A valid change preserves ID, roles and content ownership.
	 */
	public function test_valid_change_preserves_account() {
		$admin = self::factory()->user->create( array( 'role' => 'administrator' ) );
		$admin_role = get_role( 'administrator' );
		$admin_role->add_cap( SAALSG_CAP );
		wp_set_current_user( $admin );

		$target_id = self::factory()->user->create(
			array(
				'user_login' => 'oldname',
				'role'       => 'author',
			)
		);
		$post_id = self::factory()->post->create( array( 'post_author' => $target_id ) );

		$result = $this->manager->change_username( $target_id, 'newname', array( 'require_reauth' => false ) );

		$this->assertIsArray( $result );
		$this->assertSame( 'newname', $result['new'] );

		$fresh = get_userdata( $target_id );
		$this->assertSame( $target_id, (int) $fresh->ID );
		$this->assertSame( 'newname', $fresh->user_login );
		$this->assertContains( 'author', $fresh->roles );

		// Content ownership preserved.
		$post = get_post( $post_id );
		$this->assertSame( $target_id, (int) $post->post_author );
	}

	/**
	 * Reauthentication failure blocks the change.
	 */
	public function test_reauth_failure_blocks() {
		$admin = self::factory()->user->create( array( 'role' => 'administrator' ) );
		get_role( 'administrator' )->add_cap( SAALSG_CAP );
		wp_set_current_user( $admin );

		$target_id = self::factory()->user->create( array( 'user_login' => 'oldname' ) );

		$result = $this->manager->change_username(
			$target_id,
			'newname',
			array(
				'require_reauth'  => true,
				'reauth_password' => 'definitely-wrong',
			)
		);
		$this->assertWPError( $result );
		$this->assertSame( 'saalsg_reauth', $result->get_error_code() );

		// Username unchanged.
		$this->assertSame( 'oldname', get_userdata( $target_id )->user_login );
	}
}
