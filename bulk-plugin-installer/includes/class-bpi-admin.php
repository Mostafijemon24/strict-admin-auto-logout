<?php
/**
 * Admin screen (Plugins → Bulk Install) and its AJAX endpoints.
 *
 * @package BulkPluginInstaller
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Admin UI controller.
 */
class BPI_Admin {

	const SLUG        = 'bulk-plugin-installer';
	const NONCE       = 'bpi_ajax';
	const OPT_PRESETS = 'bpi_presets';

	/**
	 * Page hook suffix.
	 *
	 * @var string
	 */
	private $hook = '';

	/**
	 * Hook everything up.
	 */
	public function register() {
		add_action( 'admin_menu', array( $this, 'menu' ) );
		add_action( 'network_admin_menu', array( $this, 'menu' ) );
		add_action( 'admin_enqueue_scripts', array( $this, 'assets' ) );
		add_filter( 'plugin_action_links_' . plugin_basename( BPI_FILE ), array( $this, 'action_link' ) );
		add_filter( 'network_admin_plugin_action_links_' . plugin_basename( BPI_FILE ), array( $this, 'action_link' ) );

		add_action( 'wp_ajax_bpi_install_slug', array( $this, 'ajax_install_slug' ) );
		add_action( 'wp_ajax_bpi_install_zip', array( $this, 'ajax_install_zip' ) );
		add_action( 'wp_ajax_bpi_save_preset', array( $this, 'ajax_save_preset' ) );
		add_action( 'wp_ajax_bpi_delete_preset', array( $this, 'ajax_delete_preset' ) );
	}

	/**
	 * Add the submenu under Plugins (single site, or network admin on multisite).
	 */
	public function menu() {
		if ( is_multisite() && ! is_network_admin() ) {
			return; // On multisite plugins are installed from the network admin only.
		}
		$this->hook = add_plugins_page(
			__( 'Bulk Plugin Installer', 'bulk-plugin-installer' ),
			__( 'Bulk Install', 'bulk-plugin-installer' ),
			'install_plugins',
			self::SLUG,
			array( $this, 'render' )
		);
	}

	/**
	 * "Bulk Install" link on the Plugins list.
	 *
	 * @param array $links Links.
	 * @return array
	 */
	public function action_link( $links ) {
		$url = is_network_admin() ? network_admin_url( 'plugins.php?page=' . self::SLUG ) : admin_url( 'plugins.php?page=' . self::SLUG );
		array_unshift( $links, '<a href="' . esc_url( $url ) . '">' . esc_html__( 'Bulk Install', 'bulk-plugin-installer' ) . '</a>' );
		return $links;
	}

	/**
	 * Enqueue JS/CSS on our page only.
	 *
	 * @param string $hook Current page hook.
	 */
	public function assets( $hook ) {
		if ( $hook !== $this->hook || '' === $this->hook ) {
			return;
		}
		wp_enqueue_style( 'bpi-admin', BPI_URL . 'assets/admin.css', array(), BPI_VERSION );
		wp_enqueue_script( 'bpi-admin', BPI_URL . 'assets/admin.js', array(), BPI_VERSION, true );
		wp_localize_script(
			'bpi-admin',
			'BPI',
			array(
				'ajaxUrl'   => admin_url( 'admin-ajax.php' ),
				'nonce'     => wp_create_nonce( self::NONCE ),
				'network'   => is_network_admin() ? 1 : 0,
				'presets'   => (object) $this->get_presets(),
				'installed' => BPI_Installer::installed_slugs(),
				'maxUpload' => (int) wp_max_upload_size(),
				'pluginsUrl'=> is_network_admin() ? network_admin_url( 'plugins.php' ) : admin_url( 'plugins.php' ),
				'i18n'      => array(
					'queued'      => __( 'Waiting', 'bulk-plugin-installer' ),
					'working'     => __( 'Installing…', 'bulk-plugin-installer' ),
					'installed'   => __( 'Installed', 'bulk-plugin-installer' ),
					'exists'      => __( 'Already installed', 'bulk-plugin-installer' ),
					'error'       => __( 'Failed', 'bulk-plugin-installer' ),
					'nothing'     => __( 'Add at least one plugin first.', 'bulk-plugin-installer' ),
					'notZip'      => __( 'Not a .zip file.', 'bulk-plugin-installer' ),
					'tooBig'      => __( 'File is larger than the server upload limit.', 'bulk-plugin-installer' ),
					'network'     => __( 'Request failed (timeout or server error). Check the plugin manually.', 'bulk-plugin-installer' ),
					'done'        => __( 'Done: %1$d installed, %2$d already there, %3$d failed.', 'bulk-plugin-installer' ),
					'presetName'  => __( 'Name for this preset (e.g. "Client starter pack"):', 'bulk-plugin-installer' ),
					'presetSaved' => __( 'Preset saved.', 'bulk-plugin-installer' ),
					'confirmDel'  => __( 'Delete this preset?', 'bulk-plugin-installer' ),
					'choose'      => __( '— Choose a preset —', 'bulk-plugin-installer' ),
					'leave'       => __( 'Installation is still running. Leave anyway?', 'bulk-plugin-installer' ),
				),
			)
		);
	}

	/**
	 * Saved presets: name => newline separated slugs.
	 *
	 * @return array
	 */
	private function get_presets() {
		$presets = get_site_option( self::OPT_PRESETS, array() );
		return is_array( $presets ) ? $presets : array();
	}

	/**
	 * Render the page.
	 */
	public function render() {
		if ( ! current_user_can( 'install_plugins' ) ) {
			wp_die( esc_html__( 'You do not have permission to install plugins.', 'bulk-plugin-installer' ) );
		}
		$can_activate = current_user_can( is_network_admin() ? 'manage_network_plugins' : 'activate_plugins' );
		$fs_direct    = function_exists( 'get_filesystem_method' ) ? 'direct' === get_filesystem_method() : true;
		?>
		<div class="wrap bpi-wrap">
			<h1><?php esc_html_e( 'Bulk Plugin Installer', 'bulk-plugin-installer' ); ?></h1>
			<p class="bpi-lead"><?php esc_html_e( 'Install many plugins in one go. Each plugin is installed separately with WordPress\'s own installer, so one failure never stops the rest.', 'bulk-plugin-installer' ); ?></p>

			<?php if ( ! $fs_direct ) : ?>
				<div class="notice notice-warning"><p><?php esc_html_e( 'This server does not allow direct file writes. Installs will fail unless FTP credentials (FTP_HOST, FTP_USER, FTP_PASS) are defined in wp-config.php.', 'bulk-plugin-installer' ); ?></p></div>
			<?php endif; ?>

			<nav class="nav-tab-wrapper bpi-tabs">
				<a href="#bpi-tab-wporg" class="nav-tab nav-tab-active" data-tab="wporg"><?php esc_html_e( 'From WordPress.org', 'bulk-plugin-installer' ); ?></a>
				<a href="#bpi-tab-zip" class="nav-tab" data-tab="zip"><?php esc_html_e( 'Upload ZIP files', 'bulk-plugin-installer' ); ?></a>
			</nav>

			<div class="bpi-grid">
				<div class="bpi-main">
					<section class="bpi-card bpi-panel is-active" id="bpi-tab-wporg">
						<label for="bpi-slugs" class="bpi-label"><?php esc_html_e( 'Plugin slugs or links, one per line', 'bulk-plugin-installer' ); ?></label>
						<textarea id="bpi-slugs" rows="10" class="large-text code" spellcheck="false" placeholder="contact-form-7&#10;wordpress-seo&#10;https://wordpress.org/plugins/wordfence/&#10;elementor"></textarea>
						<p class="description"><?php esc_html_e( 'The slug is the last part of the plugin\'s WordPress.org address: wordpress.org/plugins/<slug>/. Commas also work as separators.', 'bulk-plugin-installer' ); ?></p>

						<div class="bpi-presets">
							<select id="bpi-preset-select" aria-label="<?php esc_attr_e( 'Saved presets', 'bulk-plugin-installer' ); ?>"></select>
							<button type="button" class="button" id="bpi-preset-load"><?php esc_html_e( 'Load', 'bulk-plugin-installer' ); ?></button>
							<button type="button" class="button" id="bpi-preset-save"><?php esc_html_e( 'Save list as preset', 'bulk-plugin-installer' ); ?></button>
							<button type="button" class="button-link button-link-delete" id="bpi-preset-delete"><?php esc_html_e( 'Delete preset', 'bulk-plugin-installer' ); ?></button>
							<button type="button" class="button-link" id="bpi-copy-installed"><?php esc_html_e( 'Fill with this site\'s installed plugins', 'bulk-plugin-installer' ); ?></button>
						</div>
					</section>

					<section class="bpi-card bpi-panel" id="bpi-tab-zip" hidden>
						<label class="bpi-drop" id="bpi-drop">
							<input type="file" id="bpi-files" accept=".zip,application/zip" multiple>
							<span class="dashicons dashicons-upload" aria-hidden="true"></span>
							<strong><?php esc_html_e( 'Drop plugin ZIP files here or click to choose', 'bulk-plugin-installer' ); ?></strong>
							<span class="description">
								<?php
								/* translators: %s: max upload size. */
								printf( esc_html__( 'Select as many as you like. Max size per file: %s.', 'bulk-plugin-installer' ), esc_html( size_format( wp_max_upload_size() ) ) );
								?>
							</span>
						</label>
						<ul id="bpi-file-list" class="bpi-file-list"></ul>
					</section>

					<section class="bpi-card bpi-options">
						<?php if ( $can_activate ) : ?>
							<label><input type="checkbox" id="bpi-activate" checked> <?php echo is_network_admin() ? esc_html__( 'Network activate after installing', 'bulk-plugin-installer' ) : esc_html__( 'Activate after installing', 'bulk-plugin-installer' ); ?></label>
						<?php endif; ?>
						<label><input type="checkbox" id="bpi-overwrite"> <?php esc_html_e( 'Replace plugins that are already installed (updates them to the new copy)', 'bulk-plugin-installer' ); ?></label>
						<p>
							<button type="button" class="button button-primary button-hero" id="bpi-start"><?php esc_html_e( 'Install all', 'bulk-plugin-installer' ); ?></button>
						</p>
					</section>
				</div>

				<aside class="bpi-card bpi-results" aria-live="polite">
					<h2><?php esc_html_e( 'Progress', 'bulk-plugin-installer' ); ?></h2>
					<div class="bpi-progress" hidden><div class="bpi-progress-bar"></div></div>
					<p id="bpi-summary" class="bpi-summary"><?php esc_html_e( 'Results appear here once you start.', 'bulk-plugin-installer' ); ?></p>
					<ol id="bpi-log" class="bpi-log"></ol>
					<p id="bpi-after" hidden><a class="button" href="<?php echo esc_url( is_network_admin() ? network_admin_url( 'plugins.php' ) : admin_url( 'plugins.php' ) ); ?>"><?php esc_html_e( 'Go to Plugins', 'bulk-plugin-installer' ); ?></a></p>
				</aside>
			</div>
		</div>
		<?php
	}

	/**
	 * Shared permission + nonce check for the install endpoints.
	 *
	 * @return array{activate:bool,overwrite:bool,network:bool}
	 */
	private function guard_install() {
		check_ajax_referer( self::NONCE, 'nonce' );
		if ( ! current_user_can( 'install_plugins' ) ) {
			wp_send_json_error( array( 'message' => __( 'You do not have permission to install plugins.', 'bulk-plugin-installer' ) ), 403 );
		}
		$network  = is_multisite() && ! empty( $_POST['network'] ) && current_user_can( 'manage_network_plugins' );
		$activate = ! empty( $_POST['activate'] ) && current_user_can( $network ? 'manage_network_plugins' : 'activate_plugins' );
		return array(
			'activate'  => $activate,
			'overwrite' => ! empty( $_POST['overwrite'] ) && current_user_can( 'update_plugins' ),
			'network'   => $network,
		);
	}

	/**
	 * AJAX: install one WordPress.org plugin.
	 */
	public function ajax_install_slug() {
		$opts  = $this->guard_install();
		$raw   = isset( $_POST['slug'] ) ? sanitize_text_field( wp_unslash( $_POST['slug'] ) ) : '';
		$slugs = BPI_Installer::parse_slugs( $raw );
		if ( empty( $slugs ) ) {
			wp_send_json_error( array( 'message' => __( 'Invalid slug.', 'bulk-plugin-installer' ) ) );
		}
		$this->send( BPI_Installer::install_from_wporg( $slugs[0], $opts['activate'], $opts['overwrite'], $opts['network'] ) );
	}

	/**
	 * AJAX: install one uploaded ZIP.
	 */
	public function ajax_install_zip() {
		$opts = $this->guard_install();

		// phpcs:ignore WordPress.Security.ValidatedSanitizedInput -- validated below, file path from PHP itself.
		$file = isset( $_FILES['package'] ) ? $_FILES['package'] : null;
		if ( ! $file || ! empty( $file['error'] ) || empty( $file['tmp_name'] ) || ! is_uploaded_file( $file['tmp_name'] ) ) {
			wp_send_json_error( array( 'message' => __( 'Upload failed. The file may be larger than the server allows.', 'bulk-plugin-installer' ) ) );
		}
		$name = sanitize_file_name( $file['name'] );
		if ( '.zip' !== strtolower( substr( $name, -4 ) ) ) {
			wp_send_json_error( array( 'message' => __( 'Only .zip files can be installed.', 'bulk-plugin-installer' ) ) );
		}

		// Move out of PHP's temp area so the upgrader can unzip and remove it itself.
		$tmp = wp_tempnam( $name );
		if ( ! $tmp || ! move_uploaded_file( $file['tmp_name'], $tmp ) ) {
			wp_send_json_error( array( 'message' => __( 'Could not store the uploaded file.', 'bulk-plugin-installer' ) ) );
		}

		$result = BPI_Installer::install_from_zip( $tmp, $opts['activate'], $opts['overwrite'], $opts['network'] );
		if ( file_exists( $tmp ) ) {
			wp_delete_file( $tmp );
		}
		$this->send( $result );
	}

	/**
	 * Send an installer result as JSON.
	 *
	 * @param array $result Result.
	 */
	private function send( $result ) {
		if ( 'error' === $result['status'] ) {
			wp_send_json_error( $result );
		}
		wp_send_json_success( $result );
	}

	/**
	 * Shared check for preset endpoints.
	 */
	private function guard_presets() {
		check_ajax_referer( self::NONCE, 'nonce' );
		if ( ! current_user_can( 'install_plugins' ) ) {
			wp_send_json_error( array( 'message' => __( 'Not allowed.', 'bulk-plugin-installer' ) ), 403 );
		}
	}

	/**
	 * AJAX: save a preset.
	 */
	public function ajax_save_preset() {
		$this->guard_presets();
		$name  = isset( $_POST['name'] ) ? sanitize_text_field( wp_unslash( $_POST['name'] ) ) : '';
		$slugs = isset( $_POST['slugs'] ) ? BPI_Installer::parse_slugs( sanitize_textarea_field( wp_unslash( $_POST['slugs'] ) ) ) : array();
		if ( '' === $name || empty( $slugs ) ) {
			wp_send_json_error( array( 'message' => __( 'A name and at least one slug are required.', 'bulk-plugin-installer' ) ) );
		}
		$presets          = $this->get_presets();
		$presets[ $name ] = implode( "\n", $slugs );
		ksort( $presets, SORT_NATURAL | SORT_FLAG_CASE );
		update_site_option( self::OPT_PRESETS, $presets );
		wp_send_json_success( array( 'presets' => (object) $presets ) );
	}

	/**
	 * AJAX: delete a preset.
	 */
	public function ajax_delete_preset() {
		$this->guard_presets();
		$name    = isset( $_POST['name'] ) ? sanitize_text_field( wp_unslash( $_POST['name'] ) ) : '';
		$presets = $this->get_presets();
		unset( $presets[ $name ] );
		update_site_option( self::OPT_PRESETS, $presets );
		wp_send_json_success( array( 'presets' => (object) $presets ) );
	}
}
