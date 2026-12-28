<?php

namespace RomethemeForm\Standalone;

defined( 'ABSPATH' ) || exit;

require_once __DIR__ . '/form-duplicate-translation.php';
require_once __DIR__ . '/form-languages.php';
require_once __DIR__ . '/rest-controller.php';
require_once __DIR__ . '/quickstart.php';

/**
 * Standalone mode bootstrap for RTMForm when RTMKit is not active.
 * Provides its own admin menu, WordPress-React dashboard assets,
 * entry spam/IP tracking, and REST API endpoints.
 */
final class Standalone {

	const MENU_SLUG   = 'rtmform';
	const SPAM_STATUS = 'rform_spam';

	private static $instance = null;
	private $booted          = false;

	public static function instance() {
		if ( null === self::$instance ) {
			self::$instance = new self();
		}
		return self::$instance;
	}

	public function init() {
		if ( $this->booted ) {
			return;
		}
		$this->booted = true;

		add_action( 'init', array( $this, 'register_spam_status' ), 25 );
		add_action( 'wp_insert_post', array( $this, 'capture_entry_ip' ), 10, 3 );
		add_action( 'save_post', array( Rest_Controller::class, 'clear_placements_cache' ) );
		add_action( 'deleted_post', array( Rest_Controller::class, 'clear_placements_cache' ) );
		add_action( 'elementor/editor/after_save', array( Rest_Controller::class, 'clear_placements_cache' ) );

		add_action( 'admin_menu', array( $this, 'register_menu' ) );
		add_filter( 'admin_body_class', array( $this, 'admin_body_class' ) );
		add_action( 'admin_enqueue_scripts', array( $this, 'enqueue_assets' ) );
		add_action( 'elementor/editor/before_enqueue_styles', array( $this, 'enqueue_editor_styles' ) );

		Form_Duplicate_Translation::register();
		( new Rest_Controller() )->register();
		( new QuickStart() )->register();
	}

	public function register_spam_status() {
		if ( get_post_status_object( self::SPAM_STATUS ) ) {
			return;
		}

		register_post_status(
			self::SPAM_STATUS,
			array(
				'label'                     => _x( 'Spam', 'form entry status', 'romethemeform' ),
				'public'                    => false,
				'internal'                  => true,
				'exclude_from_search'       => true,
				'show_in_admin_all_list'    => false,
				'show_in_admin_status_list' => false,
			)
		);
	}

	public function capture_entry_ip( $post_id, $post, $update ) {
		if ( $update || 'romethemeform_entry' !== $post->post_type || ! wp_doing_ajax() ) {
			return;
		}

		$ip = isset( $_SERVER['REMOTE_ADDR'] )
			? filter_var( wp_unslash( $_SERVER['REMOTE_ADDR'] ), FILTER_VALIDATE_IP )
			: false;

		if ( $ip ) {
			add_post_meta( $post_id, '_rtmkit_entry_ip', $ip, true );
		}
	}

	public static function is_standalone_page() {
		if ( ! is_admin() ) {
			return false;
		}
        // phpcs:ignore WordPress.Security.NonceVerification.Recommended -- Admin page routing parameter only.
		$page = isset( $_GET['page'] ) ? sanitize_key( wp_unslash( $_GET['page'] ) ) : '';
		return self::MENU_SLUG === $page;
	}

	public function register_menu() {
		$icon_url = \RomeThemeForm::plugin_url() . 'assets/images/rform.svg';

		add_menu_page(
			__( 'RTMForm', 'romethemeform' ),
			__( 'RTMForm', 'romethemeform' ),
			'manage_options',
			self::MENU_SLUG,
			array( $this, 'render_page' ),
			$icon_url,
			20
		);

		$submenus = array(
			array(
				'page_title' => __( 'Forms', 'romethemeform' ),
				'menu_title' => __( 'Forms', 'romethemeform' ),
				'capability' => 'manage_options',
				'menu_slug'  => self::MENU_SLUG,
				'callback'   => array( $this, 'render_page' ),
			),
			array(
				'page_title' => __( 'Entries', 'romethemeform' ),
				'menu_title' => __( 'Entries', 'romethemeform' ),
				'capability' => 'manage_options',
				'menu_slug'  => self::MENU_SLUG . '&path=entries',
				'callback'   => array( $this, 'render_page' ),
			),
			array(
				'page_title' => __( 'Form Settings', 'romethemeform' ),
				'menu_title' => __( 'Form Settings', 'romethemeform' ),
				'capability' => 'manage_options',
				'menu_slug'  => self::MENU_SLUG . '&path=settings',
				'callback'   => array( $this, 'render_page' ),
			),
		);

		$submenus = apply_filters( 'romethemeform_standalone_submenu_items', $submenus );

		foreach ( $submenus as $submenu ) {
			if ( empty( $submenu['menu_slug'] ) || empty( $submenu['menu_title'] ) ) {
				continue;
			}
			add_submenu_page(
				self::MENU_SLUG,
				$submenu['page_title'] ?? $submenu['menu_title'],
				$submenu['menu_title'],
				$submenu['capability'] ?? 'manage_options',
				$submenu['menu_slug'],
				$submenu['callback'] ?? array( $this, 'render_page' )
			);
		}
	}

	public function admin_body_class( $classes ) {
		if ( self::is_standalone_page() ) {
			$classes .= ' rtmf-admin-page';
		}
		return $classes;
	}

	public function render_page() {
		echo '<div class="wrap rtmf-notices"><hr class="wp-header-end"></div>';
		echo '<div id="rtmform-root" class="rtmkit rtmf-standalone"></div>';
	}

	public function enqueue_assets() {
		if ( ! self::is_standalone_page() ) {
			return;
		}

		$dir      = \RomeThemeForm::plugin_dir() . 'standalone/build/';
		$url      = \RomeThemeForm::plugin_url() . 'standalone/build/';
		$base_ver = \RomeThemeForm::rform_version();

		$js_ver = file_exists( $dir . 'index.js' ) ? $base_ver . '.' . filemtime( $dir . 'index.js' ) : $base_ver;

		wp_enqueue_style(
			'rtmform-bricolage-grotesque',
			'https://fonts.googleapis.com/css2?family=Bricolage+Grotesque:wght@300;400;500;600;700&display=swap',
			array(),
			null
		);

		wp_enqueue_script(
			'rtmform-standalone-admin',
			$url . 'index.js',
			array( 'wp-element', 'wp-api-fetch', 'wp-i18n' ),
			$js_ver,
			true
		);

		if ( file_exists( \RomeThemeForm::plugin_dir() . 'assets/css/rtmicons.css' ) ) {
			wp_enqueue_style(
				'rform-rtmicons',
				\RomeThemeForm::plugin_url() . 'assets/css/rtmicons.css',
				array(),
				$base_ver
			);
		}

		if ( ! function_exists( 'is_plugin_active' ) ) {
			require_once ABSPATH . 'wp-admin/includes/plugin.php';
		}

		$config = apply_filters(
			'romethemeform_standalone_dashboard_config',
			array(
				'restUrl'   => esc_url_raw( rest_url( 'rform/v1/' ) ),
				'nonce'     => wp_create_nonce( 'wp_rest' ),
				'adminUrl'  => admin_url(),
				'pluginUrl' => \RomeThemeForm::plugin_url(),
				'version'   => $base_ver,
				'isPro'     => is_plugin_active( 'rtm-form-pro/rtm-form-pro.php' ),
			)
		);

		wp_add_inline_script(
			'rtmform-standalone-admin',
			'window.RTMFORM_DASHBOARD = ' . wp_json_encode( $config ) . ';',
			'before'
		);

		do_action( 'romethemeform_standalone_enqueue_assets', $base_ver );
	}

	/**
	 * Enqueue widget icons and Elementor panel styles when running standalone
	 * (without RTMKit).
	 */
	public function enqueue_editor_styles() {
		$version = \RomeThemeForm::rform_version();

		if ( file_exists( \RomeThemeForm::plugin_dir() . 'assets/css/rtmicon-regular.css' ) ) {
			wp_enqueue_style(
				'rform-rtmicons',
				\RomeThemeForm::plugin_url() . 'assets/css/rtmicon-regular.css',
				array(),
				$version
			);
		}

		if ( file_exists( \RomeThemeForm::plugin_dir() . 'assets/css/panel.css' ) ) {
			wp_enqueue_style(
				'rform-elementor-panel',
				\RomeThemeForm::plugin_url() . 'assets/css/panel.css',
				array(),
				$version
			);
		}
	}
}
