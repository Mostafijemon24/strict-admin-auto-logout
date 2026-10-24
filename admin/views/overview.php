<?php
/**
 * Overview screen view.
 *
 * @package AuthSentryShield
 *
 * @var array                 $data        View data.
 * @var array                 $settings    Settings array.
 * @var SAALSG_Session_Policy $policy      Policy helper.
 * @var string                $scope_label Scope label.
 * @var array                 $recent      Recent log rows.
 * @var SAALSG_Diagnostics    $diagnostics Diagnostics module.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$settings    = $data['settings'];
$policy      = $data['policy'];
$scope_label = $data['scope_label'];
$recent      = $data['recent'];
$diagnostics = $data['diagnostics'];

$enabled      = ! empty( $settings['enabled'] );
$status_text  = $enabled
	? __( 'Idle auto-logout is active', 'auth-sentry-shield' )
	: __( 'Idle auto-logout is disabled', 'auth-sentry-shield' );
$status_class = $enabled ? 'saalsg-dot--on' : 'saalsg-dot--off';

$checks   = $diagnostics->run();
$warnings = array();
foreach ( $checks as $c ) {
	if ( 'fail' === $c['state'] || 'warning' === $c['state'] ) {
		$warnings[] = $c;
	}
}
?>
<div class="wrap saalsg">
	<div class="saalsg-pageheader">
		<div>
			<h1 class="saalsg-h1"><?php esc_html_e( 'Auth Sentry Shield', 'auth-sentry-shield' ); ?></h1>
			<p class="saalsg-subtle">
				<span class="saalsg-dot <?php echo esc_attr( $status_class ); ?>"></span>
				<?php echo esc_html( $status_text ); ?>
			</p>
		</div>
		<div class="saalsg-actions">
			<a class="button button-primary" href="<?php echo esc_url( admin_url( 'admin.php?page=saalsg-session' ) ); ?>"><?php esc_html_e( 'Configure Session Security', 'auth-sentry-shield' ); ?></a>
			<a class="button" href="<?php echo esc_url( admin_url( 'admin.php?page=saalsg-logs' ) ); ?>"><?php esc_html_e( 'View Activity Logs', 'auth-sentry-shield' ); ?></a>
		</div>
	</div>

	<?php if ( ! empty( $warnings ) ) : ?>
		<div class="saalsg-attention">
			<div class="saalsg-attention__title"><?php esc_html_e( 'Attention required', 'auth-sentry-shield' ); ?></div>
			<?php foreach ( $warnings as $w ) : ?>
				<div class="saalsg-attention__row">
					<span><?php echo esc_html( $w['label'] . ' — ' . $w['detail'] ); ?></span>
					<a href="<?php echo esc_url( admin_url( 'admin.php?page=saalsg-diagnostics' ) ); ?>"><?php esc_html_e( 'Review', 'auth-sentry-shield' ); ?></a>
				</div>
			<?php endforeach; ?>
		</div>
	<?php endif; ?>

	<div class="saalsg-cards">
		<div class="saalsg-card saalsg-card--metric">
			<div class="saalsg-card__label"><?php esc_html_e( 'Idle timeout', 'auth-sentry-shield' ); ?></div>
			<div class="saalsg-card__value"><?php echo esc_html( (int) $settings['timeout'] . ' ' . __( 'min', 'auth-sentry-shield' ) ); ?></div>
			<div class="saalsg-card__sub"><?php echo $enabled ? esc_html__( 'Enforced server-side', 'auth-sentry-shield' ) : esc_html__( 'Policy disabled', 'auth-sentry-shield' ); ?></div>
		</div>
		<div class="saalsg-card saalsg-card--metric">
			<div class="saalsg-card__label"><?php esc_html_e( 'Covered roles', 'auth-sentry-shield' ); ?></div>
			<div class="saalsg-card__value"><?php echo esc_html( $scope_label ); ?></div>
			<div class="saalsg-card__sub"><?php echo esc_html( implode( ', ', $policy->covered_roles() ) ); ?></div>
		</div>
		<div class="saalsg-card saalsg-card--metric">
			<div class="saalsg-card__label"><?php esc_html_e( 'Warning before logout', 'auth-sentry-shield' ); ?></div>
			<div class="saalsg-card__value"><?php echo ! empty( $settings['warn_enabled'] ) ? esc_html( (int) $settings['warn_interval'] . ' ' . __( 'min', 'auth-sentry-shield' ) ) : esc_html__( 'Off', 'auth-sentry-shield' ); ?></div>
			<div class="saalsg-card__sub"><?php esc_html_e( 'Before deadline', 'auth-sentry-shield' ); ?></div>
		</div>
		<div class="saalsg-card saalsg-card--metric">
			<div class="saalsg-card__label"><?php esc_html_e( 'Username management', 'auth-sentry-shield' ); ?></div>
			<div class="saalsg-card__value"><?php echo ! empty( $settings['username_mgmt'] ) ? esc_html__( 'Available', 'auth-sentry-shield' ) : esc_html__( 'Disabled', 'auth-sentry-shield' ); ?></div>
			<div class="saalsg-card__sub"><?php esc_html_e( 'Authorized workflow', 'auth-sentry-shield' ); ?></div>
		</div>
	</div>

	<div class="saalsg-grid">
		<div class="saalsg-card">
			<div class="saalsg-card__head"><?php esc_html_e( 'Recent activity', 'auth-sentry-shield' ); ?></div>
			<?php if ( empty( $recent ) ) : ?>
				<div class="saalsg-empty"><?php esc_html_e( 'No events recorded yet. Enable the idle policy to start logging.', 'auth-sentry-shield' ); ?></div>
			<?php else : ?>
				<?php foreach ( $recent as $row ) : ?>
					<div class="saalsg-logrow">
						<span class="saalsg-badge <?php echo esc_attr( $this->sev_class( $row->severity ) ); ?>"><?php echo esc_html( $this->sev_label( $row->severity ) ); ?></span>
						<div class="saalsg-logrow__body">
							<div class="saalsg-logrow__desc"><?php echo esc_html( $row->description ); ?></div>
							<div class="saalsg-logrow__meta"><?php echo esc_html( $row->created_at . ' · ' . ( $row->user_label ? $row->user_label : __( 'system', 'auth-sentry-shield' ) ) ); ?></div>
						</div>
					</div>
				<?php endforeach; ?>
			<?php endif; ?>
		</div>

		<div class="saalsg-card">
			<div class="saalsg-card__head"><?php esc_html_e( 'Current session policy', 'auth-sentry-shield' ); ?></div>
			<div class="saalsg-kv">
				<?php
				$rows = array(
					array( __( 'Idle timeout', 'auth-sentry-shield' ), (int) $settings['timeout'] . ' ' . __( 'minutes', 'auth-sentry-shield' ) ),
					array( __( 'Warning interval', 'auth-sentry-shield' ), ! empty( $settings['warn_enabled'] ) ? (int) $settings['warn_interval'] . ' ' . __( 'minutes', 'auth-sentry-shield' ) : __( 'Disabled', 'auth-sentry-shield' ) ),
					array( __( 'Policy scope', 'auth-sentry-shield' ), $scope_label ),
					array( __( 'Multiple-tab coordination', 'auth-sentry-shield' ), ! empty( $settings['multi_tab'] ) ? __( 'On', 'auth-sentry-shield' ) : __( 'Off', 'auth-sentry-shield' ) ),
					array( __( 'Last configuration update', 'auth-sentry-shield' ), $settings['last_update'] ? $settings['last_update'] : __( 'Never', 'auth-sentry-shield' ) ),
				);
				foreach ( $rows as $r ) :
					?>
					<div class="saalsg-kv__row">
						<span class="saalsg-kv__k"><?php echo esc_html( $r[0] ); ?></span>
						<span class="saalsg-kv__v"><?php echo esc_html( $r[1] ); ?></span>
					</div>
				<?php endforeach; ?>
			</div>
		</div>
	</div>
</div>
