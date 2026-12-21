<?php
/**
 * Diagnostics screen view.
 *
 * @package StrictAdminAutoLogout
 *
 * @var array $data    View data.
 * @var array $checks  Diagnostic checks.
 * @var array $summary State summary counts.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

// phpcs:disable WordPress.NamingConventions.PrefixAllGlobals.NonPrefixedVariableFound -- This view is included from SAALSG_Admin_Pages::view(), so these variables are local to that method, not globals.

$checks  = $data['checks'];
$summary = $data['summary'];
?>
<div class="wrap saalsg">
	<div class="saalsg-pageheader">
		<div>
			<h1 class="saalsg-h1"><?php esc_html_e( 'Diagnostics', 'strict-admin-auto-logout-security-guard' ); ?></h1>
			<p class="saalsg-subtle"><?php esc_html_e( 'Environment and compatibility checks for session enforcement.', 'strict-admin-auto-logout-security-guard' ); ?></p>
		</div>
		<div class="saalsg-actions">
			<a class="button" href="<?php echo esc_url( admin_url( 'admin.php?page=saalsg-diagnostics' ) ); ?>"><?php esc_html_e( 'Re-run checks', 'strict-admin-auto-logout-security-guard' ); ?></a>
		</div>
	</div>

	<div class="saalsg-diagsummary">
		<div class="saalsg-diagsummary__item"><span class="saalsg-state saalsg-state--pass"></span><strong><?php echo esc_html( $summary['pass'] ); ?></strong> <?php esc_html_e( 'passed', 'strict-admin-auto-logout-security-guard' ); ?></div>
		<div class="saalsg-diagsummary__item"><span class="saalsg-state saalsg-state--warning"></span><strong><?php echo esc_html( $summary['warning'] ); ?></strong> <?php esc_html_e( 'warnings', 'strict-admin-auto-logout-security-guard' ); ?></div>
		<div class="saalsg-diagsummary__item"><span class="saalsg-state saalsg-state--fail"></span><strong><?php echo esc_html( $summary['fail'] ); ?></strong> <?php esc_html_e( 'failed', 'strict-admin-auto-logout-security-guard' ); ?></div>
	</div>

	<div class="saalsg-card">
		<?php foreach ( $checks as $c ) : ?>
			<div class="saalsg-diagrow">
				<span class="saalsg-statebadge <?php echo esc_attr( $this->state_class( $c['state'] ) ); ?>"><?php echo esc_html( $this->state_label( $c['state'] ) ); ?></span>
				<div class="saalsg-diagrow__body">
					<div class="saalsg-diagrow__label"><?php echo esc_html( $c['label'] ); ?></div>
					<div class="saalsg-diagrow__detail"><?php echo esc_html( $c['detail'] ); ?></div>
				</div>
			</div>
		<?php endforeach; ?>
	</div>
</div>
