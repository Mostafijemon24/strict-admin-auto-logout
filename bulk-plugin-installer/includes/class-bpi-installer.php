<?php
/**
 * Installs one plugin at a time with WordPress core's own upgrader.
 *
 * The admin screen calls this once per plugin over AJAX, so a long list
 * never hits the PHP time limit and every plugin gets its own result.
 *
 * @package BulkPluginInstaller
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Plugin installation service.
 */
class BPI_Installer {

	/**
	 * Load the core admin files the upgrader needs (they are not loaded in AJAX by default).
	 */
	private static function load_core() {
		require_once ABSPATH . 'wp-admin/includes/plugin.php';
		require_once ABSPATH . 'wp-admin/includes/file.php';
		require_once ABSPATH . 'wp-admin/includes/misc.php';
		require_once ABSPATH . 'wp-admin/includes/plugin-install.php';
		require_once ABSPATH . 'wp-admin/includes/class-wp-upgrader.php';
	}

	/**
	 * Turn free text into a clean, de-duplicated list of WordPress.org slugs.
	 *
	 * Accepts one item per line or comma separated, plain slugs or links such as
	 * https://wordpress.org/plugins/contact-form-7/ or downloads.wordpress.org ZIP links.
	 *
	 * @param string $text Raw text.
	 * @return string[]
	 */
	public static function parse_slugs( $text ) {
		$slugs = array();
		foreach ( preg_split( '/[\s,]+/', (string) $text ) as $item ) {
			$item = strtolower( trim( $item ) );
			if ( '' === $item ) {
				continue;
			}
			if ( preg_match( '#wordpress\.org/plugins?/([a-z0-9_\-]+)#', $item, $m ) ) {
				$item = $m[1];
			} elseif ( preg_match( '#downloads\.wordpress\.org/plugin/([a-z0-9_\-]+?)(?:\.[0-9.]+)?\.zip#', $item, $m ) ) {
				$item = $m[1];
			}
			$item = preg_replace( '/[^a-z0-9_\-]/', '', $item );
			if ( '' !== $item ) {
				$slugs[ $item ] = true;
			}
		}
		return array_keys( $slugs );
	}

	/**
	 * Find an installed plugin's main file by its folder slug.
	 *
	 * @param string $slug Folder slug.
	 * @return string|false Plugin file relative to the plugins folder, or false.
	 */
	public static function find_installed( $slug ) {
		self::load_core();
		foreach ( array_keys( get_plugins() ) as $file ) {
			if ( 0 === strpos( $file, $slug . '/' ) || $slug . '.php' === $file ) {
				return $file;
			}
		}
		return false;
	}

	/**
	 * Folder slugs of every installed plugin (used to copy a site's plugin list).
	 *
	 * @return string[]
	 */
	public static function installed_slugs() {
		self::load_core();
		$slugs = array();
		foreach ( array_keys( get_plugins() ) as $file ) {
			$slug = false !== strpos( $file, '/' ) ? dirname( $file ) : basename( $file, '.php' );
			if ( 'bulk-plugin-installer' !== $slug ) {
				$slugs[] = $slug;
			}
		}
		sort( $slugs );
		return array_values( array_unique( $slugs ) );
	}

	/**
	 * Install a plugin from the WordPress.org directory.
	 *
	 * @param string $slug      Plugin slug.
	 * @param bool   $activate  Activate after install.
	 * @param bool   $overwrite Replace the installed copy with the latest version.
	 * @param bool   $network   Network-activate (multisite).
	 * @return array Result: status (installed|exists|error), message, name, file, activated.
	 */
	public static function install_from_wporg( $slug, $activate, $overwrite, $network = false ) {
		self::load_core();

		$api = plugins_api(
			'plugin_information',
			array(
				'slug'   => $slug,
				'fields' => array(
					'sections'          => false,
					'short_description' => false,
					'icons'             => false,
					'banners'           => false,
					'reviews'           => false,
					'contributors'      => false,
					'ratings'           => false,
					'tags'              => false,
				),
			)
		);

		if ( is_wp_error( $api ) ) {
			$reason = wp_strip_all_tags( $api->get_error_message() );
			if ( false !== stripos( $reason, 'not found' ) ) {
				return self::error(
					/* translators: %s: plugin slug. */
					sprintf( __( 'Not found on WordPress.org (%s). Check the slug; premium plugins must be uploaded as ZIP.', 'bulk-plugin-installer' ), $slug )
				);
			}
			return self::error(
				/* translators: %s: error message from WordPress. */
				sprintf( __( 'Could not reach WordPress.org: %s', 'bulk-plugin-installer' ), $reason )
			);
		}

		$name     = wp_strip_all_tags( $api->name );
		$existing = self::find_installed( $slug );

		if ( $existing && ! $overwrite ) {
			return self::finish( 'exists', __( 'Already installed.', 'bulk-plugin-installer' ), $name, $existing, $activate, $network );
		}

		return self::run_upgrader( $api->download_link, $activate, (bool) $existing, $network, $name );
	}

	/**
	 * Install a plugin from a ZIP file on disk (an uploaded file).
	 *
	 * @param string $path      Absolute path to the ZIP.
	 * @param bool   $activate  Activate after install.
	 * @param bool   $overwrite Replace an existing plugin folder with the same name.
	 * @param bool   $network   Network-activate (multisite).
	 * @return array Result.
	 */
	public static function install_from_zip( $path, $activate, $overwrite, $network = false ) {
		self::load_core();
		return self::run_upgrader( $path, $activate, $overwrite, $network, '' );
	}

	/**
	 * Run Plugin_Upgrader for one package and report the outcome.
	 *
	 * @param string $package   Download URL or local ZIP path.
	 * @param bool   $activate  Activate after install.
	 * @param bool   $overwrite Overwrite an existing folder.
	 * @param bool   $network   Network-activate.
	 * @param string $name      Display name, if known.
	 * @return array Result.
	 */
	private static function run_upgrader( $package, $activate, $overwrite, $network, $name ) {
		$skin     = new WP_Ajax_Upgrader_Skin();
		$upgrader = new Plugin_Upgrader( $skin );
		$result   = $upgrader->install( $package, array( 'overwrite_package' => $overwrite ) );

		if ( is_wp_error( $result ) ) {
			return self::error( self::explain( $result ) );
		}
		if ( is_wp_error( $skin->result ) ) {
			return self::error( self::explain( $skin->result ) );
		}
		if ( $skin->get_errors()->has_errors() ) {
			return self::error( self::explain( $skin->get_errors() ) );
		}
		if ( is_null( $result ) ) {
			global $wp_filesystem;
			if ( $wp_filesystem instanceof WP_Filesystem_Base && is_wp_error( $wp_filesystem->errors ) && $wp_filesystem->errors->has_errors() ) {
				return self::error( $wp_filesystem->errors->get_error_message() );
			}
			return self::error( __( 'Could not write to the plugins folder. Ask your host to allow direct file access (FS_METHOD "direct") or install via FTP credentials in wp-config.php.', 'bulk-plugin-installer' ) );
		}
		if ( false === $result ) {
			return self::error( __( 'Installation failed.', 'bulk-plugin-installer' ) );
		}

		$file = $upgrader->plugin_info();
		if ( ! $file ) {
			return self::error( __( 'Installed, but no valid plugin was found in the package.', 'bulk-plugin-installer' ) );
		}

		wp_clean_plugins_cache();
		if ( '' === $name ) {
			$data = get_plugin_data( WP_PLUGIN_DIR . '/' . $file, false, false );
			$name = ! empty( $data['Name'] ) ? $data['Name'] : $file;
		}

		$message = $overwrite ? __( 'Installed (replaced existing copy).', 'bulk-plugin-installer' ) : __( 'Installed.', 'bulk-plugin-installer' );
		return self::finish( 'installed', $message, $name, $file, $activate, $network );
	}

	/**
	 * Optionally activate, then build the result array.
	 *
	 * @param string $status   installed|exists.
	 * @param string $message  Message so far.
	 * @param string $name     Plugin name.
	 * @param string $file     Plugin file.
	 * @param bool   $activate Activate it.
	 * @param bool   $network  Network-activate.
	 * @return array
	 */
	private static function finish( $status, $message, $name, $file, $activate, $network ) {
		$activated = false;

		if ( $activate ) {
			$already = $network ? is_plugin_active_for_network( $file ) : is_plugin_active( $file );
			if ( $already ) {
				$activated = true;
				$message  .= ' ' . __( 'Already active.', 'bulk-plugin-installer' );
			} else {
				$activation = activate_plugin( $file, '', $network );
				if ( is_wp_error( $activation ) ) {
					$message .= ' ' . sprintf(
						/* translators: %s: error message. */
						__( 'Activation failed: %s', 'bulk-plugin-installer' ),
						$activation->get_error_message()
					);
				} else {
					$activated = true;
					$message  .= ' ' . __( 'Activated.', 'bulk-plugin-installer' );
				}
			}
		}

		return array(
			'status'    => $status,
			'message'   => $message,
			'name'      => $name,
			'file'      => $file,
			'activated' => $activated,
		);
	}

	/**
	 * Readable text for an upgrader error, with a hint for the common "folder exists" case.
	 *
	 * @param WP_Error $error Error.
	 * @return string
	 */
	private static function explain( $error ) {
		if ( in_array( 'folder_exists', $error->get_error_codes(), true ) ) {
			return __( 'This plugin is already installed. Tick "Replace plugins that are already installed" to overwrite it.', 'bulk-plugin-installer' );
		}
		return implode( ' ', array_unique( $error->get_error_messages() ) );
	}

	/**
	 * Error result.
	 *
	 * @param string $message Message.
	 * @return array
	 */
	private static function error( $message ) {
		return array(
			'status'    => 'error',
			'message'   => $message,
			'name'      => '',
			'file'      => '',
			'activated' => false,
		);
	}
}
