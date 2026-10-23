<?php
/**
 * Activity Logs screen view.
 *
 * @package MostafijemonAdminSessionSecurity
 *
 * @var array  $data      View data.
 * @var array  $rows      Log rows.
 * @var int    $total     Total matching rows.
 * @var string $category  Active category filter.
 * @var string $search    Active search term.
 * @var int    $paged     Current page.
 * @var int    $per_page  Page size.
 * @var int    $retention Retention days.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$rows      = $data['rows'];
$total     = $data['total'];
$category  = $data['category'];
$search    = $data['search'];
$paged     = $data['paged'];
$per_page  = $data['per_page'];
$retention = $data['retention'];

$total_pages = max( 1, (int) ceil( $total / $per_page ) );
$base_url    = admin_url( 'admin.php?page=saalsg-logs' );

$tabs = array(
	'all'      => __( 'All', 'mostafijemon-admin-session-security' ),
	'session'  => __( 'Session', 'mostafijemon-admin-session-security' ),
	'username' => __( 'Username', 'mostafijemon-admin-session-security' ),
	'policy'   => __( 'Policy', 'mostafijemon-admin-session-security' ),
	'security' => __( 'Security', 'mostafijemon-admin-session-security' ),
	'compat'   => __( 'Compatibility', 'mostafijemon-admin-session-security' ),
);
?>
<div class="wrap saalsg">
	<h1 class="saalsg-h1"><?php esc_html_e( 'Activity Logs', 'mostafijemon-admin-session-security' ); ?></h1>
	<p class="saalsg-subtle saalsg-subtle--lead">
		<?php esc_html_e( 'Security-relevant events. Passwords, cookies and session tokens are never recorded.', 'mostafijemon-admin-session-security' ); ?>
	</p>

	<form method="get" class="saalsg-logbar">
		<input type="hidden" name="page" value="saalsg-logs">
		<div class="saalsg-tabs">
			<?php foreach ( $tabs as $key => $label ) : ?>
				<a class="saalsg-tab <?php echo $category === $key ? 'is-active' : ''; ?>" href="<?php echo esc_url( add_query_arg( array( 'cat' => $key ), $base_url ) ); ?>"><?php echo esc_html( $label ); ?></a>
			<?php endforeach; ?>
		</div>
		<input type="search" name="s" value="<?php echo esc_attr( $search ); ?>" placeholder="<?php esc_attr_e( 'Search events…', 'mostafijemon-admin-session-security' ); ?>">
		<input type="hidden" name="cat" value="<?php echo esc_attr( $category ); ?>">
		<button type="submit" class="button"><?php esc_html_e( 'Search', 'mostafijemon-admin-session-security' ); ?></button>
	</form>

	<div class="saalsg-card">
		<table class="saalsg-table">
			<thead>
				<tr>
					<th><?php esc_html_e( 'Time', 'mostafijemon-admin-session-security' ); ?></th>
					<th><?php esc_html_e( 'Event', 'mostafijemon-admin-session-security' ); ?></th>
					<th><?php esc_html_e( 'User', 'mostafijemon-admin-session-security' ); ?></th>
					<th><?php esc_html_e( 'Result', 'mostafijemon-admin-session-security' ); ?></th>
				</tr>
			</thead>
			<tbody>
				<?php if ( empty( $rows ) ) : ?>
					<tr><td colspan="4" class="saalsg-empty"><?php esc_html_e( 'No events match the current filter.', 'mostafijemon-admin-session-security' ); ?></td></tr>
				<?php else : ?>
					<?php foreach ( $rows as $row ) : ?>
						<tr>
							<td class="saalsg-subtle"><?php echo esc_html( $row->created_at ); ?></td>
							<td>
								<span class="saalsg-badge <?php echo esc_attr( $this->sev_class( $row->severity ) ); ?>"><?php echo esc_html( $this->sev_label( $row->severity ) ); ?></span>
								<?php echo esc_html( $row->description ); ?>
							</td>
							<td><?php echo esc_html( $row->user_label ? $row->user_label : __( 'system', 'mostafijemon-admin-session-security' ) ); ?></td>
							<td><?php echo esc_html( $row->result ); ?></td>
						</tr>
					<?php endforeach; ?>
				<?php endif; ?>
			</tbody>
		</table>
	</div>

	<div class="saalsg-pager">
		<span class="saalsg-subtle">
			<?php
			printf(
				/* translators: 1: shown count, 2: total, 3: retention days. */
				esc_html__( 'Showing %1$d of %2$d events · retention %3$d days', 'mostafijemon-admin-session-security' ),
				count( $rows ),
				(int) $total,
				(int) $retention
			);
			?>
		</span>
		<span class="saalsg-pager__btns">
			<?php
			$prev_disabled = $paged <= 1;
			$next_disabled = $paged >= $total_pages;
			$prev_url      = add_query_arg( array( 'cat' => $category, 's' => $search, 'paged' => max( 1, $paged - 1 ) ), $base_url );
			$next_url      = add_query_arg( array( 'cat' => $category, 's' => $search, 'paged' => min( $total_pages, $paged + 1 ) ), $base_url );
			?>
			<a class="button <?php echo $prev_disabled ? 'disabled' : ''; ?>" <?php echo $prev_disabled ? '' : 'href="' . esc_url( $prev_url ) . '"'; ?>>&lsaquo; <?php esc_html_e( 'Prev', 'mostafijemon-admin-session-security' ); ?></a>
			<a class="button <?php echo $next_disabled ? 'disabled' : ''; ?>" <?php echo $next_disabled ? '' : 'href="' . esc_url( $next_url ) . '"'; ?>><?php esc_html_e( 'Next', 'mostafijemon-admin-session-security' ); ?> &rsaquo;</a>
		</span>
	</div>
</div>
