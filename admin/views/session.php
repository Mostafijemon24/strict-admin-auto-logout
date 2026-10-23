<?php
/**
 * Session Security screen view.
 *
 * @package MostafijemonAdminSessionSecurity
 *
 * @var array $data        View data.
 * @var array $settings    Settings array.
 * @var array $roles       Role name map (slug => name).
 * @var string $scope_label Scope label.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$settings = $data['settings'];
$roles    = $data['roles'];

$presets  = array( 5, 10, 15, 30, 60 );
$timeout  = (int) $settings['timeout'];
$scope    = $settings['scope'];
$custom   = (array) $settings['custom_roles'];
?>
<div class="wrap saalsg">
	<h1 class="saalsg-h1"><?php esc_html_e( 'Session Security', 'mostafijemon-admin-session-security' ); ?></h1>
	<p class="saalsg-subtle saalsg-subtle--lead">
		<?php esc_html_e( 'Control idle auto-logout. Browser activity updates a timer; the server enforces the final inactivity deadline on every protected request.', 'mostafijemon-admin-session-security' ); ?>
	</p>

	<form method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>">
		<input type="hidden" name="action" value="saalsg_save_session">
		<?php wp_nonce_field( 'saalsg_save_session' ); ?>

		<div class="saalsg-card saalsg-pad">
			<label class="saalsg-toggle">
				<input type="checkbox" name="enabled" value="1" <?php checked( ! empty( $settings['enabled'] ) ); ?>>
				<span>
					<strong><?php esc_html_e( 'Idle auto-logout', 'mostafijemon-admin-session-security' ); ?></strong><br>
					<span class="saalsg-subtle"><?php esc_html_e( 'End the session after a period of administrative inactivity.', 'mostafijemon-admin-session-security' ); ?></span>
				</span>
			</label>
		</div>

		<div class="saalsg-card saalsg-pad">
			<div class="saalsg-card__title"><?php esc_html_e( 'Idle timeout', 'mostafijemon-admin-session-security' ); ?></div>
			<p class="saalsg-subtle"><?php esc_html_e( 'Recommended default is 15 minutes. Allowed range 5–120 minutes.', 'mostafijemon-admin-session-security' ); ?></p>
			<div class="saalsg-presets" id="saalsg-presets">
				<?php foreach ( $presets as $p ) : ?>
					<button type="button" class="saalsg-preset <?php echo $timeout === $p ? 'is-active' : ''; ?>" data-minutes="<?php echo esc_attr( $p ); ?>">
						<?php echo esc_html( $p . ' ' . __( 'min', 'mostafijemon-admin-session-security' ) ); ?>
					</button>
				<?php endforeach; ?>
			</div>
			<div class="saalsg-inline">
				<label for="saalsg-timeout"><?php esc_html_e( 'Custom:', 'mostafijemon-admin-session-security' ); ?></label>
				<input type="number" id="saalsg-timeout" name="timeout" min="5" max="120" value="<?php echo esc_attr( $timeout ); ?>">
				<span class="saalsg-subtle"><?php esc_html_e( 'minutes', 'mostafijemon-admin-session-security' ); ?></span>
			</div>
		</div>

		<div class="saalsg-card saalsg-pad">
			<div class="saalsg-card__title"><?php esc_html_e( 'Warning before logout', 'mostafijemon-admin-session-security' ); ?></div>
			<label class="saalsg-check">
				<input type="checkbox" name="warn_enabled" value="1" <?php checked( ! empty( $settings['warn_enabled'] ) ); ?>>
				<?php esc_html_e( 'Show a countdown warning before the session ends', 'mostafijemon-admin-session-security' ); ?>
			</label>
			<div class="saalsg-inline">
				<span class="saalsg-subtle"><?php esc_html_e( 'Warning appears', 'mostafijemon-admin-session-security' ); ?></span>
				<select name="warn_interval">
					<?php
					$intervals = array(
						1 => __( '1 minute', 'mostafijemon-admin-session-security' ),
						2 => __( '2 minutes', 'mostafijemon-admin-session-security' ),
						5 => __( '5 minutes', 'mostafijemon-admin-session-security' ),
					);
					foreach ( $intervals as $val => $label ) :
						?>
						<option value="<?php echo esc_attr( $val ); ?>" <?php selected( (int) $settings['warn_interval'], $val ); ?>><?php echo esc_html( $label ); ?></option>
					<?php endforeach; ?>
				</select>
				<span class="saalsg-subtle"><?php esc_html_e( 'before logout', 'mostafijemon-admin-session-security' ); ?></span>
			</div>
			<button type="button" class="button" id="saalsg-preview-warning"><?php esc_html_e( 'Preview warning dialog', 'mostafijemon-admin-session-security' ); ?></button>
		</div>

		<div class="saalsg-card saalsg-pad">
			<div class="saalsg-card__title"><?php esc_html_e( 'Covered roles', 'mostafijemon-admin-session-security' ); ?></div>
			<?php
			$scope_options = array(
				'admins'         => array( __( 'Administrators only', 'mostafijemon-admin-session-security' ), __( 'Recommended default. Only administrator sessions are affected.', 'mostafijemon-admin-session-security' ) ),
				'admins_editors' => array( __( 'Administrators & Editors', 'mostafijemon-admin-session-security' ), __( 'Apply the idle policy to administrator and editor sessions.', 'mostafijemon-admin-session-security' ) ),
				'custom'         => array( __( 'Selected roles', 'mostafijemon-admin-session-security' ), __( 'Choose specific roles below.', 'mostafijemon-admin-session-security' ) ),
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
				<?php esc_html_e( 'Coordinate activity across multiple open admin tabs', 'mostafijemon-admin-session-security' ); ?>
			</label>
		</div>

		<div class="saalsg-note saalsg-note--info">
			<strong><?php esc_html_e( 'Browser activity vs. server-verified activity.', 'mostafijemon-admin-session-security' ); ?></strong>
			<?php esc_html_e( 'Keyboard, pointer and navigation reset the on-screen timer, but “Stay logged in” sends an authorized request so the server confirms the session is still valid. A client timer alone can never extend the deadline.', 'mostafijemon-admin-session-security' ); ?>
		</div>

		<p class="submit saalsg-submit">
			<button type="submit" class="button button-primary"><?php esc_html_e( 'Save changes', 'mostafijemon-admin-session-security' ); ?></button>
		</p>
	</form>

	<form method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>" onsubmit="return confirm('<?php echo esc_js( __( 'Reset all settings to defaults?', 'mostafijemon-admin-session-security' ) ); ?>');">
		<input type="hidden" name="action" value="saalsg_reset">
		<?php wp_nonce_field( 'saalsg_reset' ); ?>
		<button type="submit" class="button"><?php esc_html_e( 'Reset to defaults', 'mostafijemon-admin-session-security' ); ?></button>
	</form>
</div>
