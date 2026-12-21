<?php
/**
 * Session Security screen view.
 *
 * @package StrictAdminAutoLogout
 *
 * @var array $data        View data.
 * @var array $settings    Settings array.
 * @var array $roles       Role name map (slug => name).
 * @var string $scope_label Scope label.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

// phpcs:disable WordPress.NamingConventions.PrefixAllGlobals.NonPrefixedVariableFound -- This view is included from SAALSG_Admin_Pages::view(), so these variables are local to that method, not globals.

$settings = $data['settings'];
$roles    = $data['roles'];

$presets  = array( 5, 10, 15, 30, 60 );
$timeout  = (int) $settings['timeout'];
$scope    = $settings['scope'];
$custom   = (array) $settings['custom_roles'];
?>
<div class="wrap saalsg">
	<h1 class="saalsg-h1"><?php esc_html_e( 'Session Security', 'strict-admin-auto-logout-security-guard' ); ?></h1>
	<p class="saalsg-subtle saalsg-subtle--lead">
		<?php esc_html_e( 'Control idle auto-logout. Browser activity updates a timer; the server enforces the final inactivity deadline on every protected request.', 'strict-admin-auto-logout-security-guard' ); ?>
	</p>

	<form method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>">
		<input type="hidden" name="action" value="saalsg_save_session">
		<?php wp_nonce_field( 'saalsg_save_session' ); ?>

		<div class="saalsg-card saalsg-pad">
			<label class="saalsg-toggle">
				<input type="checkbox" name="enabled" value="1" <?php checked( ! empty( $settings['enabled'] ) ); ?>>
				<span>
					<strong><?php esc_html_e( 'Idle auto-logout', 'strict-admin-auto-logout-security-guard' ); ?></strong><br>
					<span class="saalsg-subtle"><?php esc_html_e( 'End the session after a period of administrative inactivity.', 'strict-admin-auto-logout-security-guard' ); ?></span>
				</span>
			</label>
		</div>

		<div class="saalsg-card saalsg-pad">
			<div class="saalsg-card__title"><?php esc_html_e( 'Idle timeout', 'strict-admin-auto-logout-security-guard' ); ?></div>
			<p class="saalsg-subtle"><?php esc_html_e( 'Recommended default is 15 minutes. Allowed range 5–120 minutes.', 'strict-admin-auto-logout-security-guard' ); ?></p>
			<div class="saalsg-presets" id="saalsg-presets">
				<?php foreach ( $presets as $p ) : ?>
					<button type="button" class="saalsg-preset <?php echo $timeout === $p ? 'is-active' : ''; ?>" data-minutes="<?php echo esc_attr( $p ); ?>">
						<?php echo esc_html( $p . ' ' . __( 'min', 'strict-admin-auto-logout-security-guard' ) ); ?>
					</button>
				<?php endforeach; ?>
			</div>
			<div class="saalsg-inline">
				<label for="saalsg-timeout"><?php esc_html_e( 'Custom:', 'strict-admin-auto-logout-security-guard' ); ?></label>
				<input type="number" id="saalsg-timeout" name="timeout" min="5" max="120" value="<?php echo esc_attr( $timeout ); ?>">
				<span class="saalsg-subtle"><?php esc_html_e( 'minutes', 'strict-admin-auto-logout-security-guard' ); ?></span>
			</div>
		</div>

		<div class="saalsg-card saalsg-pad">
			<div class="saalsg-card__title"><?php esc_html_e( 'Warning before logout', 'strict-admin-auto-logout-security-guard' ); ?></div>
			<label class="saalsg-check">
				<input type="checkbox" name="warn_enabled" value="1" <?php checked( ! empty( $settings['warn_enabled'] ) ); ?>>
				<?php esc_html_e( 'Show a countdown warning before the session ends', 'strict-admin-auto-logout-security-guard' ); ?>
			</label>
			<div class="saalsg-inline">
				<span class="saalsg-subtle"><?php esc_html_e( 'Warning appears', 'strict-admin-auto-logout-security-guard' ); ?></span>
				<select name="warn_interval">
					<?php
					$intervals = array(
						1 => __( '1 minute', 'strict-admin-auto-logout-security-guard' ),
						2 => __( '2 minutes', 'strict-admin-auto-logout-security-guard' ),
						5 => __( '5 minutes', 'strict-admin-auto-logout-security-guard' ),
					);
					foreach ( $intervals as $val => $label ) :
						?>
						<option value="<?php echo esc_attr( $val ); ?>" <?php selected( (int) $settings['warn_interval'], $val ); ?>><?php echo esc_html( $label ); ?></option>
					<?php endforeach; ?>
				</select>
				<span class="saalsg-subtle"><?php esc_html_e( 'before logout', 'strict-admin-auto-logout-security-guard' ); ?></span>
			</div>
			<button type="button" class="button" id="saalsg-preview-warning"><?php esc_html_e( 'Preview warning dialog', 'strict-admin-auto-logout-security-guard' ); ?></button>
		</div>

		<div class="saalsg-card saalsg-pad">
			<div class="saalsg-card__title"><?php esc_html_e( 'Covered roles', 'strict-admin-auto-logout-security-guard' ); ?></div>
			<?php
			$scope_options = array(
				'admins'         => array( __( 'Administrators only', 'strict-admin-auto-logout-security-guard' ), __( 'Recommended default. Only administrator sessions are affected.', 'strict-admin-auto-logout-security-guard' ) ),
				'admins_editors' => array( __( 'Administrators & Editors', 'strict-admin-auto-logout-security-guard' ), __( 'Apply the idle policy to administrator and editor sessions.', 'strict-admin-auto-logout-security-guard' ) ),
				'custom'         => array( __( 'Selected roles', 'strict-admin-auto-logout-security-guard' ), __( 'Choose specific roles below.', 'strict-admin-auto-logout-security-guard' ) ),
			);
			foreach ( $scope_options as $key => $opt ) :
				?>
				<label class="saalsg-radio">
					<input type="radio" name="scope" value="<?php echo esc_attr( $key ); ?>" <?php checked( $scope, $key ); ?> class="saalsg-scope-radio">
					<span><strong><?php echo esc_html( $opt[0] ); ?></strong><br><span class="saalsg-subtle"><?php echo esc_html( $opt[1] ); ?></span></span>
				</label>
			<?php endforeach; ?>

			<div class="saalsg-custom-roles <?php echo 'custom' === $scope ? '' : 'saalsg-hidden'; ?>" id="saalsg-custom-roles">
				<?php foreach ( $roles as $slug => $name ) : ?>
					<label class="saalsg-check">
						<input type="checkbox" name="custom_roles[]" value="<?php echo esc_attr( $slug ); ?>" <?php checked( in_array( $slug, $custom, true ) ); ?>>
						<?php echo esc_html( $name ); ?>
					</label>
				<?php endforeach; ?>
			</div>
		</div>

		<div class="saalsg-card saalsg-pad">
			<label class="saalsg-check">
				<input type="checkbox" name="multi_tab" value="1" <?php checked( ! empty( $settings['multi_tab'] ) ); ?>>
				<?php esc_html_e( 'Coordinate activity across multiple open admin tabs', 'strict-admin-auto-logout-security-guard' ); ?>
			</label>
		</div>

		<div class="saalsg-note saalsg-note--info">
			<strong><?php esc_html_e( 'Browser activity vs. server-verified activity.', 'strict-admin-auto-logout-security-guard' ); ?></strong>
			<?php esc_html_e( 'Keyboard, pointer and navigation reset the on-screen timer, but “Stay logged in” sends an authorized request so the server confirms the session is still valid. A client timer alone can never extend the deadline.', 'strict-admin-auto-logout-security-guard' ); ?>
		</div>

		<p class="submit saalsg-submit">
			<button type="submit" class="button button-primary"><?php esc_html_e( 'Save changes', 'strict-admin-auto-logout-security-guard' ); ?></button>
		</p>
	</form>

	<form method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>" onsubmit="return confirm('<?php echo esc_js( __( 'Reset all settings to defaults?', 'strict-admin-auto-logout-security-guard' ) ); ?>');">
		<input type="hidden" name="action" value="saalsg_reset">
		<?php wp_nonce_field( 'saalsg_reset' ); ?>
		<button type="submit" class="button"><?php esc_html_e( 'Reset to defaults', 'strict-admin-auto-logout-security-guard' ); ?></button>
	</form>
</div>
