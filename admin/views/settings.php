<?php
/**
 * Settings screen view.
 *
 * @package AdminSessionSecuritySessionIntegrityControl
 *
 * @var array $data     View data.
 * @var array $settings Settings array.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$settings    = $data['settings'];
$all_events  = array(
	'policy'   => __( 'Policy changes', 'admin-session-security-session-integrity-control' ),
	'session'  => __( 'Session events', 'admin-session-security-session-integrity-control' ),
	'username' => __( 'Username changes', 'admin-session-security-session-integrity-control' ),
	'security' => __( 'Security events', 'admin-session-security-session-integrity-control' ),
	'compat'   => __( 'Compatibility warnings', 'admin-session-security-session-integrity-control' ),
);
$log_events = (array) $settings['log_events'];
?>
<div class="wrap saalsg">
	<h1 class="saalsg-h1"><?php esc_html_e( 'Settings', 'admin-session-security-session-integrity-control' ); ?></h1>
	<p class="saalsg-subtle saalsg-subtle--lead">
		<?php esc_html_e( 'All state-changing actions require a capability check and a verified nonce on the server.', 'admin-session-security-session-integrity-control' ); ?>
	</p>

	<form method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>">
		<input type="hidden" name="action" value="saalsg_save_settings">
		<?php wp_nonce_field( 'saalsg_save_settings' ); ?>

		<div class="saalsg-card">
			<div class="saalsg-card__head"><?php esc_html_e( 'Security', 'admin-session-security-session-integrity-control' ); ?></div>
			<div class="saalsg-settingrow">
				<div><strong><?php esc_html_e( 'Username management', 'admin-session-security-session-integrity-control' ); ?></strong><div class="saalsg-subtle"><?php esc_html_e( 'Expose the authorized username-change workflow.', 'admin-session-security-session-integrity-control' ); ?></div></div>
				<label class="saalsg-switch"><input type="checkbox" name="username_mgmt" value="1" <?php checked( ! empty( $settings['username_mgmt'] ) ); ?>><span></span></label>
			</div>
			<div class="saalsg-settingrow">
				<div><strong><?php esc_html_e( 'Require reauthentication', 'admin-session-security-session-integrity-control' ); ?></strong><div class="saalsg-subtle"><?php esc_html_e( 'Prompt for the admin password before sensitive changes.', 'admin-session-security-session-integrity-control' ); ?></div></div>
				<label class="saalsg-switch"><input type="checkbox" name="reauth" value="1" <?php checked( ! empty( $settings['reauth'] ) ); ?>><span></span></label>
			</div>
			<div class="saalsg-settingrow">
				<div><strong><?php esc_html_e( 'Safe post-login redirect', 'admin-session-security-session-integrity-control' ); ?></strong><div class="saalsg-subtle"><?php esc_html_e( 'Return to the originating admin page after re-login.', 'admin-session-security-session-integrity-control' ); ?></div></div>
				<label class="saalsg-switch"><input type="checkbox" name="safe_redirect" value="1" <?php checked( ! empty( $settings['safe_redirect'] ) ); ?>><span></span></label>
			</div>
		</div>

		<div class="saalsg-card">
			<div class="saalsg-card__head"><?php esc_html_e( 'Logging', 'admin-session-security-session-integrity-control' ); ?></div>
			<div class="saalsg-settingrow saalsg-settingrow--stack">
				<div><strong><?php esc_html_e( 'Event types to record', 'admin-session-security-session-integrity-control' ); ?></strong></div>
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
				<div><strong><?php esc_html_e( 'Retention period (days)', 'admin-session-security-session-integrity-control' ); ?></strong><div class="saalsg-subtle"><?php esc_html_e( 'Events older than this are purged daily. 1–365.', 'admin-session-security-session-integrity-control' ); ?></div></div>
				<input type="number" name="retention" min="1" max="365" value="<?php echo esc_attr( (int) $settings['retention'] ); ?>">
			</div>
		</div>

		<div class="saalsg-card">
			<div class="saalsg-card__head"><?php esc_html_e( 'Advanced', 'admin-session-security-session-integrity-control' ); ?></div>
			<div class="saalsg-settingrow">
				<div><strong><?php esc_html_e( 'Debug mode', 'admin-session-security-session-integrity-control' ); ?></strong><div class="saalsg-subtle"><?php esc_html_e( 'Record additional diagnostic detail.', 'admin-session-security-session-integrity-control' ); ?></div></div>
				<label class="saalsg-switch"><input type="checkbox" name="debug" value="1" <?php checked( ! empty( $settings['debug'] ) ); ?>><span></span></label>
			</div>
		</div>

		<p class="submit saalsg-submit">
			<button type="submit" class="button button-primary"><?php esc_html_e( 'Save settings', 'admin-session-security-session-integrity-control' ); ?></button>
		</p>
	</form>

	<form method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>" onsubmit="return confirm('<?php echo esc_js( __( 'Reset all settings to defaults? This cannot be undone.', 'admin-session-security-session-integrity-control' ) ); ?>');">
		<input type="hidden" name="action" value="saalsg_reset">
		<?php wp_nonce_field( 'saalsg_reset' ); ?>
		<button type="submit" class="button saalsg-danger-btn"><?php esc_html_e( 'Reset all to defaults', 'admin-session-security-session-integrity-control' ); ?></button>
	</form>
</div>
