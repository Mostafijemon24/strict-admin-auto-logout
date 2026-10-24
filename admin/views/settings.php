<?php
/**
 * Settings screen view.
 *
 * @package AuthSentryShield
 *
 * @var array $data     View data.
 * @var array $settings Settings array.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$settings    = $data['settings'];
$all_events  = array(
	'policy'   => __( 'Policy changes', 'auth-sentry-shield' ),
	'session'  => __( 'Session events', 'auth-sentry-shield' ),
	'username' => __( 'Username changes', 'auth-sentry-shield' ),
	'security' => __( 'Security events', 'auth-sentry-shield' ),
	'compat'   => __( 'Compatibility warnings', 'auth-sentry-shield' ),
);
$log_events = (array) $settings['log_events'];
?>
<div class="wrap saalsg">
	<h1 class="saalsg-h1"><?php esc_html_e( 'Settings', 'auth-sentry-shield' ); ?></h1>
	<p class="saalsg-subtle saalsg-subtle--lead">
		<?php esc_html_e( 'All state-changing actions require a capability check and a verified nonce on the server.', 'auth-sentry-shield' ); ?>
	</p>

	<form method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>">
		<input type="hidden" name="action" value="saalsg_save_settings">
		<?php wp_nonce_field( 'saalsg_save_settings' ); ?>

		<div class="saalsg-card">
			<div class="saalsg-card__head"><?php esc_html_e( 'Security', 'auth-sentry-shield' ); ?></div>
			<div class="saalsg-settingrow">
				<div><strong><?php esc_html_e( 'Username management', 'auth-sentry-shield' ); ?></strong><div class="saalsg-subtle"><?php esc_html_e( 'Expose the authorized username-change workflow.', 'auth-sentry-shield' ); ?></div></div>
				<label class="saalsg-switch"><input type="checkbox" name="username_mgmt" value="1" <?php checked( ! empty( $settings['username_mgmt'] ) ); ?>><span></span></label>
			</div>
			<div class="saalsg-settingrow">
				<div><strong><?php esc_html_e( 'Require reauthentication', 'auth-sentry-shield' ); ?></strong><div class="saalsg-subtle"><?php esc_html_e( 'Prompt for the admin password before sensitive changes.', 'auth-sentry-shield' ); ?></div></div>
				<label class="saalsg-switch"><input type="checkbox" name="reauth" value="1" <?php checked( ! empty( $settings['reauth'] ) ); ?>><span></span></label>
			</div>
			<div class="saalsg-settingrow">
				<div><strong><?php esc_html_e( 'Safe post-login redirect', 'auth-sentry-shield' ); ?></strong><div class="saalsg-subtle"><?php esc_html_e( 'Return to the originating admin page after re-login.', 'auth-sentry-shield' ); ?></div></div>
				<label class="saalsg-switch"><input type="checkbox" name="safe_redirect" value="1" <?php checked( ! empty( $settings['safe_redirect'] ) ); ?>><span></span></label>
			</div>
		</div>

		<div class="saalsg-card">
			<div class="saalsg-card__head"><?php esc_html_e( 'Logging', 'auth-sentry-shield' ); ?></div>
			<div class="saalsg-settingrow saalsg-settingrow--stack">
				<div><strong><?php esc_html_e( 'Event types to record', 'auth-sentry-shield' ); ?></strong></div>
				<div class="saalsg-checkgrid">
					<?php foreach ( $all_events as $key => $label ) : ?>
						<label class="saalsg-check">
							<input type="checkbox" name="log_events[]" value="<?php echo esc_attr( $key ); ?>" <?php checked( in_array( $key, $log_events, true ) ); ?>>
							<?php echo esc_html( $label ); ?>
						</label>
					<?php endforeach; ?>
				</div>
			</div>
			<div class="saalsg-settingrow">
				<div><strong><?php esc_html_e( 'Retention period (days)', 'auth-sentry-shield' ); ?></strong><div class="saalsg-subtle"><?php esc_html_e( 'Events older than this are purged daily. 1–365.', 'auth-sentry-shield' ); ?></div></div>
				<input type="number" name="retention" min="1" max="365" value="<?php echo esc_attr( (int) $settings['retention'] ); ?>">
			</div>
		</div>

		<div class="saalsg-card">
			<div class="saalsg-card__head"><?php esc_html_e( 'Advanced', 'auth-sentry-shield' ); ?></div>
			<div class="saalsg-settingrow">
				<div><strong><?php esc_html_e( 'Debug mode', 'auth-sentry-shield' ); ?></strong><div class="saalsg-subtle"><?php esc_html_e( 'Record additional diagnostic detail.', 'auth-sentry-shield' ); ?></div></div>
				<label class="saalsg-switch"><input type="checkbox" name="debug" value="1" <?php checked( ! empty( $settings['debug'] ) ); ?>><span></span></label>
			</div>
		</div>

		<p class="submit saalsg-submit">
			<button type="submit" class="button button-primary"><?php esc_html_e( 'Save settings', 'auth-sentry-shield' ); ?></button>
		</p>
	</form>

	<form method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>" onsubmit="return confirm('<?php echo esc_js( __( 'Reset all settings to defaults? This cannot be undone.', 'auth-sentry-shield' ) ); ?>');">
		<input type="hidden" name="action" value="saalsg_reset">
		<?php wp_nonce_field( 'saalsg_reset' ); ?>
		<button type="submit" class="button saalsg-danger-btn"><?php esc_html_e( 'Reset all to defaults', 'auth-sentry-shield' ); ?></button>
	</form>
</div>
