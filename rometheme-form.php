<?php

/**
 * Plugin Name:       RTMForm Builder
 * Description:       The Advanced Form Builder for Elementor
 * Version:           1.3.0
 * Requires at least: 6.0
 * Requires PHP:      7.4
 * Author:            Rometheme
 * Author URI:        https://rometheme.net/
 * License:           GPLv3
 * Text Domain:       romethemeform
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'ROMETHEMEFORM_PLUGIN_DIR', plugin_dir_path( __FILE__ ) );

/**
 * Define RomeThemeForm
 */

class RomeThemeForm {

	private $initialized = false;

	public function __construct() {
		require_once self::plugin_dir() . 'libs/notice/notice.php';
		// add_action('admin_menu', [$this, 'romethemeform_add_menu']);
		add_action( 'rtmkit_loaded', array( $this, 'init' ) );
		add_action( 'init', array( $this, 'init' ), 20 );
	}
	/**
	 * Check whether RTMKit (version >= 2.0.0) is active.
	 */
	public static function is_rtmkit_active() {
		if ( ! did_action( 'rtmkit_loaded' ) && ! class_exists( 'RTMKit\\Core\\Plugin' ) ) {
			return false;
		}

		if ( defined( 'RTM_KIT_VERSION' ) && version_compare( RTM_KIT_VERSION, '2.0.0', '<' ) ) {
			return false;
		}

		return true;
	}

	public function isCompatible() {
		if ( ! did_action( 'elementor/loaded' ) ) {
			if ( is_admin() ) {
				add_action( 'admin_head', array( $this, 'missing_elementor' ) );
			}
			return false;
		}

		if ( did_action( 'rtmkit_loaded' ) && defined( 'RTM_KIT_VERSION' ) && version_compare( RTM_KIT_VERSION, '2.0.0', '<' ) ) {
			if ( is_admin() ) {
				add_action( 'admin_head', array( $this, 'rtmkit_version_notice' ) );
			}
			return false;
		}

		return true;
	}
	public function init() {
		if ( $this->initialized ) {
			return;
		}

		if ( ! did_action( 'elementor/loaded' ) && ! doing_action( 'init' ) && ! did_action( 'init' ) ) {
			return;
		}

		$this->initialized = true;

		if ( $this->isCompatible() ) {
			require_once self::plugin_dir() . '/plugin.php';
			\RomethemeFormPlugin\Plugin::register_autoloader();
			\RomethemeFormPlugin\Plugin::load_romethemeform_form();
			if ( ! self::is_rtmkit_active() ) {
				\RomethemeFormPlugin\Plugin::load_standalone();
			}
			add_action( 'admin_enqueue_scripts', array( $this, 'register_style' ) );
			add_action( 'elementor/widgets/register', array( \RomethemeFormPlugin\Plugin::class, 'register_widget' ) );
			add_action( 'elementor/elements/categories_registered', array( \RomethemeFormPlugin\Plugin::class, 'add_elementor_widget_categories' ) );
			add_action( 'wp_enqueue_scripts', array( \RomethemeFormPlugin\Plugin::class, 'register_widget_styles' ), 5 );
			add_action( 'wp_enqueue_scripts', array( \RomethemeFormPlugin\Plugin::class, 'register_widget_scripts' ), 5 );
			add_action( 'elementor/frontend/after_register_styles', array( \RomethemeFormPlugin\Plugin::class, 'register_widget_styles' ) );
			add_action( 'elementor/frontend/after_register_scripts', array( \RomethemeFormPlugin\Plugin::class, 'register_widget_scripts' ) );
			add_action( 'elementor/editor/before_enqueue_styles', array( \RomethemeFormPlugin\Plugin::class, 'register_widget_styles' ) );
			add_action( 'elementor/editor/before_register_scripts', array( \RomethemeFormPlugin\Plugin::class, 'register_widget_scripts' ) );
			add_action( 'elementor/controls/register', array( \RomethemeFormPlugin\Plugin::class, 'add_controls' ) );
			add_action( 'wp_ajax_rform_remove_notice', array( $this, 'remove_notice' ) );
			add_action( 'rform_notices', array( $this, 'rform_notice' ) );
			// do_action('rform_notices');
			add_action( 'elementor/editor/before_enqueue_styles', array( \RomethemeFormPlugin\Plugin::class, 'enqueue_frontend' ) );
		}
	}

	/**
	 * Minimum Elementor Version
	 *
	 * @since 1.0.0
	 * @var string Minimum Elementor version required to run the plugin.
	 */
	public static function min_el_version() {
		return '3.10.0';
	}

	/**
	 * Romethemeform Version
	 *
	 * @since 1.0.0
	 * @var string Romethemeform Version
	 */
	public static function rform_version() {
		return '1.3.0';
	}


	/**
	 * Plugin file
	 *
	 * @since 1.0.0
	 * @var string plugins's root file.
	 */
	public static function plugin_file() {
		return __FILE__;
	}

	/**
	 * Plugin url
	 *
	 * @since 1.0.0
	 * @var string plugins's root url.
	 */
	public static function plugin_url() {
		return trailingslashit( plugin_dir_url( __FILE__ ) );
	}
	/**
	 * Plugin dir
	 *
	 * @since 1.0.0
	 * @var string plugins's root directory.
	 */
	public static function plugin_dir() {
		return trailingslashit( plugin_dir_path( __FILE__ ) );
	}

	/**
	 * Plugin's module directory.
	 *
	 * @since 1.0.0
	 * @var string module's root directory.
	 */
	public static function module_dir() {
		return self::plugin_dir() . 'modules/';
	}

	/**
	 * Plugin's module url.
	 *
	 * @since 1.0.0
	 * @var string module's root url.
	 */
	public static function module_url() {
		return self::plugin_url() . 'modules/';
	}

	/**
	 * Plugin's Widget directory.
	 *
	 * @since 1.0.0
	 * @var string widget's root directory.
	 */
	public static function widget_dir() {
		return self::plugin_dir() . 'widgets/';
	}

	/**
	 * Plugin's widget url.
	 *
	 * @since 1.0.0
	 * @var string widget's root url.
	 */
	public static function widget_url() {
		return self::plugin_url() . 'widgets/';
	}

	/**
	 * Plugin's controls dir.
	 *
	 * @since 1.0.0
	 * @var string control's root dir.
	 */
	public static function controls_dir() {
		return self::plugin_dir() . 'controls/';
	}

	/**
	 * Plugin's controls url.
	 *
	 * @since 1.0.0
	 * @var string control's root url.
	 */
	public static function controls_url() {
		return self::plugin_url() . 'controls/';
	}

	private function rtmform_is_themebuilder_request(): bool {
		global $pagenow;

		return (
			'admin.php' === $pagenow
            // phpcs:ignore WordPress.Security.NonceVerification.Recommended -- Read-only admin route check.
			&& isset( $_GET['page'], $_GET['path'] )
            // phpcs:ignore WordPress.Security.NonceVerification.Recommended -- Read-only admin route check.
			&& 'rtmkit' === sanitize_key( wp_unslash( $_GET['page'] ) )
            // phpcs:ignore WordPress.Security.NonceVerification.Recommended -- Read-only admin route check.
			&& 'themebuilder' === sanitize_key( wp_unslash( $_GET['path'] ) )
		);
	}



	public function missing_elementor() {
		$btn = array(
			'default_class' => 'button',
			'class'         => 'button-primary ', // button-primary button-secondary button-small button-large button-link
		);

		if ( file_exists( WP_PLUGIN_DIR . '/elementor/elementor.php' ) ) {
			$btn['text'] = esc_html__( 'Activate Elementor', 'romethemeform' );
			$btn['url']  = wp_nonce_url( 'plugins.php?action=activate&plugin=elementor/elementor.php&plugin_status=all&paged=1', 'activate-plugin_elementor/elementor.php' );
		} else {
			$btn['text'] = esc_html__( 'Install Elementor', 'romethemeform' );
			$btn['url']  = wp_nonce_url( self_admin_url( 'update.php?action=install-plugin&plugin=elementor' ), 'install-plugin_elementor' );
		}

		$message = sprintf(
			/* translators: 1: Plugin name 2: Elementor */
			esc_html__( '%1$s requires %2$s to work properly. Please install and activate it first.', 'romethemeform' ),
			'<strong>' . esc_html__( 'RomeThemeForm', 'romethemeform' ) . '</strong>',
			'<strong>' . esc_html__( 'Elementor', 'romethemeform' ) . '</strong>'
		);

		\Oxaim\Libs\Notice::instance( 'romethemeform', 'unsupported-elementor-version' )
			->set_type( 'error' )
			->set_message( $message )
			->set_button( $btn )
			->call();
	}

	public function rtmkit_version_notice() {
		$rtmkit_version = '';
		if ( defined( 'RTM_KIT_VERSION' ) ) {
			$rtmkit_version = RTM_KIT_VERSION;
		} else {
			$rtmkit_file = WP_PLUGIN_DIR . '/rometheme-for-elementor/RomeTheme.php';
			if ( file_exists( $rtmkit_file ) ) {
				if ( ! function_exists( 'get_plugin_data' ) ) {
					require_once ABSPATH . 'wp-admin/includes/plugin.php';
				}
				$rtmkit_data    = get_plugin_data( $rtmkit_file );
				$rtmkit_version = $rtmkit_data['Version'] ?? '';
			}
		}
		$message = sprintf(
			/* translators: 1: Plugin name 2: RTMForm version 3: Required plugin name 4: Required version 5: Current version */
			esc_html__( '%1$s version %2$s requires %3$s version %4$s or greater. You are using version %5$s. Please update %3$s to the latest version.', 'romethemeform' ),
			'<strong>' . esc_html__( 'RTMForm', 'romethemeform' ) . '</strong>',
			esc_html( self::rform_version() ),
			'<strong>' . esc_html__( 'RTMKit', 'romethemeform' ) . '</strong>',
			'<strong>2.0.0</strong>',
			'<strong>' . esc_html( $rtmkit_version ) . '</strong>'
		);

		\Oxaim\Libs\Notice::instance( 'romethemeform', 'unsupported-rtmkit-version' )
			->set_type( 'error' )
			->set_message( $message )
			->call();
	}

	public function missing_romethemekit() {
		$btn = array(
			'default_class' => 'button',
			'class'         => 'button-primary ', // button-primary button-secondary button-small button-large button-link
		);

		if ( file_exists( WP_PLUGIN_DIR . '/rometheme-for-elementor/RomeTheme.php' ) ) {
			$btn['text'] = esc_html__( 'Activate RomethemeKit For Elementor', 'romethemeform' );
			$btn['url']  = wp_nonce_url( 'plugins.php?action=activate&plugin=rometheme-for-elementor/RomeTheme.php&plugin_status=all&paged=1', 'activate-plugin_rometheme-for-elementor/RomeTheme.php' );
		} else {
			$btn['text'] = esc_html__( 'Install RomethemeKit For Elementor', 'romethemeform' );
			$btn['url']  = wp_nonce_url( self_admin_url( 'update.php?action=install-plugin&plugin=rometheme-for-elementor' ), 'install-plugin_rometheme-for-elementor' );
		}

		$message = sprintf(
			/* translators: 1: Plugin name 2: Elementor */
			esc_html__( '%1$s requires %2$s to work properly. Please install and activate it first.', 'romethemeform' ),
			'<strong>' . esc_html__( 'RomeThemeForm', 'romethemeform' ) . '</strong>',
			'<strong>' . esc_html__( 'RomethemeKit for Elementor', 'romethemeform' ) . '</strong>'
		);

		\Oxaim\Libs\Notice::instance( 'romethemeform', 'unsupported-elementor-version' )
			->set_type( 'error' )
			->set_message( $message )
			->set_button( $btn )
			->call();
	}


	public function romethemeform_add_menu() {
		if ( ! class_exists( 'RomeTheme' ) ) {
			add_menu_page(
				'romethemeform', // page-title
				'RomethemeForm', // title
				'manage_options', // capability
				'romethemeform', // slug
				array( $this, 'romethemeform_call' ), // callback,
				$this->plugin_url() . 'assets/images/rform.svg', // icon,
				20
			);

			add_submenu_page(
				'romethemeform',
				'RomethemeForm Dashboard',
				'Dashboard',
				'manage_options',
				'romethemeform',
				array( $this, 'romethemeform_call' ),
			);
		}
	}
	public function romethemeform_call() {
		require self::plugin_dir() . 'views/welcome.php';
	}

	public function register_style() {
		$screen = get_current_screen();
		if ( ! $screen ) {
			return;
		}

		$is_rform_screen = in_array(
			$screen->id,
			array(
				'toplevel_page_romethemeform',
				'toplevel_page_rtmform',
				'romethemeform_page_romethemeform-form',
				'romethemeform_page_romethemeform-entries',
			),
			true
		) || strpos( $screen->id, 'rtmkit' ) !== false || strpos( $screen->id, 'rtmform' ) !== false;

		$should_load_notice = has_action( 'admin_notices', array( \RomethemeFormPlugin\Plugin::class, 'rform_notice_raw' ) )
			|| ( $is_rform_screen && current_user_can( 'manage_options' ) && empty( get_user_meta( get_current_user_id(), 'rform-hasbeen-rated', true ) ) );

		if ( $should_load_notice ) {
			wp_enqueue_script( 'rform-notice-js', self::plugin_url() . 'assets/js/notice.js', array( 'jquery' ), self::rform_version(), true );
			wp_localize_script(
				'rform-notice-js',
				'rformNoticeAjax',
				array(
					'ajax_url' => admin_url( 'admin-ajax.php' ),
					'nonce'    => wp_create_nonce( 'rform_notice_nonce' ),
				)
			);
		}

		if ( $screen->id === 'toplevel_page_romethemeform' ) {
			wp_enqueue_style( 'rform-bootstrap', self::plugin_url() . 'bootstrap/css/bootstrap.min.css', array(), self::rform_version() );
			wp_enqueue_style( 'rform-rtmicons', self::plugin_url() . 'assets/css/rtmicons.css', array(), self::rform_version(), 'all' );
		}

		if ( $is_rform_screen ) {
			wp_enqueue_style( 'rform-admin-style', self::plugin_url() . 'assets/css/admin_style.css', array(), self::rform_version(), 'all' );
		}
	}

	public function rform_notice() {
		if ( ! current_user_can( 'manage_options' ) ) {
			return;
		}
		$rform_hasbeen_rated = get_user_meta( get_current_user_id(), 'rform-hasbeen-rated' );
		if ( empty( $rform_hasbeen_rated ) ) {
			add_action( 'admin_notices', array( \RomethemeFormPlugin\Plugin::class, 'rform_notice_raw' ) );
		}
	}

	public function remove_notice() {
		check_ajax_referer( 'rform_notice_nonce', 'nonce' );

		if ( ! current_user_can( 'manage_options' ) ) {
			wp_send_json_error( array( 'message' => esc_html__( 'You do not have sufficient permissions to access this page.', 'romethemeform' ) ), 403 );
		}

		$userid = get_current_user_id();
		update_user_meta( $userid, 'rform-hasbeen-rated', 'true' );
		wp_send_json_success();
	}
}

new RomethemeForm();
