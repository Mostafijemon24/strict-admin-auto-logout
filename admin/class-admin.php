<?php
/**
 * Admin controller: menu, assets and action routing.
 *
 * @package NexusAdminSessionSecuritySessionIntegrityControl
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Registers the admin menu, enqueues assets, and renders pages.
 */
class SAALSG_Admin {

	/**
	 * Plugin container.
	 *
	 * @var SAALSG_Plugin
	 */
	private $plugin;

	/**
	 * Pages renderer.
	 *
	 * @var SAALSG_Admin_Pages
	 */
	private $pages;

	/**
	 * Actions handler.
	 *
	 * @var SAALSG_Admin_Actions
	 */
	private $actions;

	/**
	 * Admin menu slug.
	 */
	const SLUG = 'saalsg';

	/**
	 * Hook suffixes of our screens.
	 *
	 * @var string[]
	 */
	private $screen_hooks = array();

	/**
	 * Constructor.
	 *
	 * @param SAALSG_Plugin $plugin Plugin container.
	 */
	public function __construct( SAALSG_Plugin $plugin ) {
		$this->plugin  = $plugin;
		$this->pages   = new SAALSG_Admin_Pages( $plugin );
		$this->actions = new SAALSG_Admin_Actions( $plugin );
	}

	/**
	 * Register admin hooks.
	 *
	 * @return void
	 */
	public function register_hooks() {
		add_action( 'admin_menu', array( $this, 'register_menu' ) );
		add_action( 'admin_enqueue_scripts', array( $this, 'enqueue_assets' ) );
		$this->actions->register_hooks();
	}

	/**
	 * Register the plugin menu and submenus.
	 *
	 * @return void
	 */
	public function register_menu() {
		$cap = SAALSG_CAP;

		$this->screen_hooks[] = add_menu_page(
			__( 'Admin Session Security', 'nexus-admin-session-security-session-integrity-control' ),
			__( 'Admin Session Security', 'nexus-admin-session-security-session-integrity-control' ),
			$cap,
			self::SLUG,
			array( $this->pages, 'render_overview' ),
			'dashicons-shield-alt',
			75
		);

		$subpages = array(
			array( 'saalsg', __( 'Overview', 'nexus-admin-session-security-session-integrity-control' ), 'render_overview' ),
			array( 'saalsg-session', __( 'Session Security', 'nexus-admin-session-security-session-integrity-control' ), 'render_session' ),
			array( 'saalsg-username', __( 'Username Management', 'nexus-admin-session-security-session-integrity-control' ), 'render_username' ),
			array( 'saalsg-logs', __( 'Activity Logs', 'nexus-admin-session-security-session-integrity-control' ), 'render_logs' ),
			array( 'saalsg-settings', __( 'Settings', 'nexus-admin-session-security-session-integrity-control' ), 'render_settings' ),
			array( 'saalsg-diagnostics', __( 'Diagnostics', 'nexus-admin-session-security-session-integrity-control' ), 'render_diagnostics' ),
		);

		foreach ( $subpages as $sub ) {
			$this->screen_hooks[] = add_submenu_page(
				self::SLUG,
				$sub[1],
				$sub[1],
				$cap,
				$sub[0],
				array( $this->pages, $sub[2] )
			);
		}
	}

	/**
	 * Conditionally enqueue admin assets.
	 *
	 * The CSS loads only on our screens. The lightweight session script loads
	 * on every admin screen (so idle logout works everywhere) but only when
	 * enforcement is active for the current user.
	 *
	 * @param string $hook_suffix Current admin page hook.
	 * @return void
	 */
	public function enqueue_assets( $hook_suffix ) {
		$on_plugin_screen = in_array( $hook_suffix, $this->screen_hooks, true );

		if ( $on_plugin_screen ) {
			wp_enqueue_style(
				'saalsg-admin',
				SAALSG_URL . 'admin/css/admin.css',
				array(),
				SAALSG_VERSION
			);
		}

		// Session monitor: load across the whole admin when enforcement applies.
		$config = $this->plugin->enforcer->js_config();
		if ( ! empty( $config['enforced'] ) ) {
			wp_enqueue_script(
				'saalsg-session',
				SAALSG_URL . 'admin/js/session.js',
				array(),
				SAALSG_VERSION,
				true
			);
			wp_localize_script( 'saalsg-session', 'SAALSG', $config );
		}

		if ( $on_plugin_screen ) {
			wp_enqueue_script(
				'saalsg-admin',
				SAALSG_URL . 'admin/js/admin.js',
				array(),
				SAALSG_VERSION,
				true
			);
		}
	}
}
