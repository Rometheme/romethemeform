<?php

namespace RomethemeForm\Form;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

use RomeTheme;
use WP_Query;

class Form {

	public $dir;
	public $url;

	public function __construct() {
		$this->dir = \RomethemeForm::module_dir() . 'form/';
		$this->url = \RomeThemeForm::module_url() . 'form/';
		add_action( 'init', array( $this, 'romethemeform_template_post_type' ), 99 );
		add_action( 'init', array( $this, 'register_post_meta' ), 99 );
		add_action( 'admin_init', array( $this, 'maybe_migrate_entries_to_private' ) );
		// add_action('admin_menu', [$this, 'add_form_menu']);
		$this->compare_metadata_widget();
		add_action( 'admin_enqueue_scripts', array( $this, 'enqueue_romethemeform_scripts' ) );
		if ( wp_doing_ajax() ) {
			add_action( 'wp_ajax_rtformnewform', array( $this, 'rtformnewform' ) );
			add_action( 'wp_ajax_rtformupdate', array( $this, 'rtformupdate' ) );
			add_action( 'wp_ajax_rformsendform', array( $this, 'rformsendform' ) );
			add_action( 'wp_ajax_nopriv_rformsendform', array( $this, 'rformsendform' ) );
			add_action( 'wp_ajax_rform_export_entries', array( $this, 'export_entries' ) );
			add_action( 'wp_ajax_rform_get_form_data', array( $this, 'get_form_data' ) );
			add_action( 'wp_ajax_rform_save_recaptcha_settings', array( $this, 'save_recaptcha_settings' ) );
			add_action( 'wp_ajax_rform_get_recaptcha_settings_version', array( $this, 'get_recaptcha_settings_version' ) );
			add_action(
				'wp_ajax_rformuploadfile',
				array( $this, 'rform_ajax_upload_file_handler' )
			);
			add_action(
				'wp_ajax_nopriv_rformuploadfile',
				array( $this, 'rform_ajax_upload_file_handler' )
			);
		}
		add_filter( 'single_template', array( $this, 'load_canvas_template' ) );
		add_shortcode( 'rform', array( $this, 'rform_shortcode' ) );
		if ( \RomeThemeForm::is_rtmkit_active() ) {
			add_filter(
				'rtmkit_menus',
				function ( $menus ) {
					$menus['settings']['form_settings'] = array(
						'title'       => esc_html__( 'Form Settings', 'romethemeform' ),
						'capability'  => 'manage_options',
						'menu_slug'   => 'rtmkit&path=form_settings',
						'function'    => array( $this, 'rtmkit_root_page' ),
						'render_view' => \RomethemeForm::module_dir() . 'form/views/form_settings.php',
					);
					return $menus;
				}
			);
			add_filter(
				'rtmkit_themebuilder',
				function ( $themebuilder ) {
					$themebuilder['form'] = array(
						'name'  => 'form',
						'title' => 'Form',
					);
					return $themebuilder;
				}
			);
		}

		add_action( 'elementor/editor/before_enqueue_scripts', array( $this, 'rtmformpro_js' ) );
	}

	public function add_form_menu() {
		if ( ! class_exists( 'RomeTheme' ) ) {
			add_submenu_page( 'romethemeform', 'Forms', 'Forms', 'manage_options', 'romethemeform-form', array( $this, 'romethemeform_form_call' ) );
			add_submenu_page( 'romethemeform', 'Entries', 'Entries', 'manage_options', 'romethemeform-entries', array( $this, 'romethemeform_entries_call' ) );
		}
	}
	public function romethemeform_form_call() {
		require_once $this->dir . 'views/form-view.php';
	}

	public function romethemeform_entries_call() {
        // phpcs:ignore WordPress.Security.NonceVerification.Recommended -- Admin page routing parameter only.
		if ( empty( $_GET['entry_id'] ) || isset( $_GET['rform_id'] ) ) {
			require_once $this->dir . 'views/entries-table.php';
		} else {
			require_once $this->dir . 'views/entries-view.php';
		}
	}

	private function get_rtmform_pro_widget() {
		return array(
			'login'               => array(
				'name'   => 'Login',
				'icon'   => 'eicon-lock-user',
				'status' => true,
			),
			'register'            => array(
				'name'   => 'Register',
				'icon'   => 'rtmicon rtmicon-person-add',
				'status' => true,
			),
			'multistep'           => array(
				'name'   => 'Multi Step Form',
				'icon'   => 'eicon-form-horizontal',
				'status' => true,
			),
			'nextstep'            => array(
				'name'   => 'Next Step',
				'icon'   => 'rtmicon rtmicon-arrow-right',
				'status' => true,
			),
			'previousstep'        => array(
				'name'   => 'Previous Step',
				'icon'   => 'rtmicon rtmicon-arrow-left',
				'status' => true,
			),
			'fileupload'          => array(
				'name'   => 'File Upload',
				'icon'   => 'rtmicon rtmicon-file-arrow-down',
				'status' => true,
			),
			'calculation'         => array(
				'name'   => 'Calculation',
				'icon'   => 'rtmicon rtmicon-calculate',
				'status' => true,
			),
			'choose'              => array(
				'name'   => 'Advanced Selection',
				'icon'   => 'eicon-atomic-checkbox',
				'status' => true,
			),
			'calendar'            => array(
				'name'   => 'Calendar',
				'icon'   => 'rtmicon rtmicon-calendar',
				'status' => true,
			),
			'summary'             => array(
				'name'   => 'Summary',
				'icon'   => 'eicon-post-content',
				'status' => true,
			),
			'simplerepeater'      => array(
				'name'   => 'Simple Repeater',
				'icon'   => 'eicon-inner-section',
				'status' => true,
			),
			'rating'              => array(
				'name'   => 'Rating',
				'icon'   => 'eicon-rating',
				'status' => true,
			),
			'google_map_location' => array(
				'name'   => 'Google Map Location',
				'icon'   => 'eicon-google-maps',
				'status' => true,
			),
			'multi_select'        => array(
				'name'   => 'Multi Select',
				'icon'   => 'eicon-select',
				'status' => true,
			),
			'range_slider'        => array(
				'name'   => 'Range Slider',
				'icon'   => 'rtmicon rtmicon-sliders',
				'status' => true,
			),
			'signature'           => array(
				'name'   => 'Signature',
				'icon'   => 'rtmicon rtmicon-pen',
				'status' => true,
			),
			'color_picker'        => array(
				'name'   => 'Color Picker',
				'icon'   => 'rtmicon rtmicon-color-picker',
				'status' => true,
			),
			'switch'              => array(
				'name'   => 'Switch',
				'icon'   => 'rtmicon rtmicon-toggle-on',
				'status' => true,
			),
		);
	}

	public function enqueue_romethemeform_scripts() {
		$screen = get_current_screen();
		if ( ! $screen ) {
			return;
		}

		$form_nonce = wp_create_nonce( 'rform_form_ajax_nonce' );
		$version    = \RomeThemeForm::rform_version();

		if ( ! class_exists( 'RTMKit\\Core\\Plugin' ) ) {
			if ( 'romethemeform_page_romethemeform-form' === $screen->id || 'romethemeform_page_romethemeform-entries' === $screen->id ) {
				wp_enqueue_style( 'rform-bootstrap', \RomeThemeForm::plugin_url() . 'bootstrap/css/bootstrap.min.css', array(), $version );
				wp_enqueue_script( 'rform-bootstrap-js', \RomeThemeForm::plugin_url() . 'bootstrap/js/bootstrap.min.js', array(), $version, true );
				wp_enqueue_script( 'rform-js', $this->url . 'assets/js/form.js', array( 'jquery' ), $version, true );
				wp_localize_script(
					'rform-js',
					'romethemeform_ajax_url',
					array(
						'ajax_url' => admin_url( 'admin-ajax.php' ),
						'rest_url' => rest_url( 'wp/v2/romethemeform_form/' ),
						'nonce'    => $form_nonce,
					)
				);
				wp_localize_script( 'rform-js', 'romethemeform_url', array( 'form_url' => admin_url() . 'admin.php?page=romethemeform-form' ) );
			}
		} elseif ( $screen->id === 'romethemekit_page_themebuilder' || strpos( $screen->id, 'rtmkit' ) !== false ) {
				wp_enqueue_script( 'rform-js', $this->url . 'assets/js/form.js', array( 'jquery' ), $version, true );
				wp_localize_script(
					'rform-js',
					'romethemeform_ajax_url',
					array(
						'ajax_url' => admin_url( 'admin-ajax.php' ),
						'rest_url' => rest_url( 'wp/v2/romethemeform_form/' ),
						'nonce'    => $form_nonce,
					)
				);
				wp_localize_script( 'rform-js', 'romethemeform_url', array( 'form_url' => admin_url() . 'admin.php?page=themebuilder&themebuilder=form' ) );
		}
	}

	public function rtmformpro_js() {
		if ( \Elementor\Plugin::$instance->editor->is_edit_mode() ) {
			if ( ! function_exists( 'is_plugin_active' ) ) {
				require_once ABSPATH . 'wp-admin/includes/plugin.php';
			}

			if ( \RomeThemeForm::is_rtmkit_active() ) {
				$is_pro = class_exists( '\RTMKit\Core\Plugin' )
					&& \RTMKit\Core\Plugin::instance()->pro_is_active()
					&& is_plugin_active( 'rtm-form-pro/rtm-form-pro.php' );
			} else {
				$is_pro = class_exists( '\RTMFormPro\LicenseService' )
					? (bool) \RTMFormPro\LicenseService::instance()->isPermitted()
					: is_plugin_active( 'rtm-form-pro/rtm-form-pro.php' );
			}

			$default_upgrade_url = 'https://store.rometheme.net/pricing';
			$upgrade_urls        = class_exists( '\RTMKit\Modules\Telemetry\UpgradeLink' )
				? \RTMKit\Modules\Telemetry\UpgradeLink::urls(
					array(
						'category' => array( 'editor.pro_category' ),
						'dialog'   => array( 'editor.pro_widget_dialog' ),
					)
				)
				: array(
					'category' => $default_upgrade_url,
					'dialog'   => $default_upgrade_url,
				);

			wp_enqueue_script( 'rform-pro-js', $this->url . 'assets/js/rtmformpro.js', array( 'jquery', 'wp-i18n' ), \RomeThemeForm::rform_version(), true );
			wp_localize_script(
				'rform-pro-js',
				'rtmformpro',
				array(
					'is_pro'      => $is_pro ? 'true' : 'false',
					'widgets'     => $this->get_rtmform_pro_widget(),
					// URL-nya dibentuk di PHP karena memuat kode situs dan versi plugin.
					'upgrade_url' => $upgrade_urls,
				)
			);
		}
	}

	public function romethemeform_template_post_type() {
		$labels = array(
			'name'               => esc_html__( 'Rometheme Form Templates', 'romethemeform' ),
			'singular_name'      => esc_html__( 'Templates', 'romethemeform' ),
			'menu_name'          => esc_html__( 'Form', 'romethemeform' ),
			'name_admin_bar'     => esc_html__( 'Form', 'romethemeform' ),
			'add_new'            => esc_html__( 'Add New', 'romethemeform' ),
			'add_new_item'       => esc_html__( 'Add New Template', 'romethemeform' ),
			'new_item'           => esc_html__( 'New Template', 'romethemeform' ),
			'edit_item'          => esc_html__( 'Edit Template', 'romethemeform' ),
			'view_item'          => esc_html__( 'View Template', 'romethemeform' ),
			'all_items'          => esc_html__( 'All Templates', 'romethemeform' ),
			'search_items'       => esc_html__( 'Search Templates', 'romethemeform' ),
			'parent_item_colon'  => esc_html__( 'Parent Templates:', 'romethemeform' ),
			'not_found'          => esc_html__( 'No Templates found.', 'romethemeform' ),
			'not_found_in_trash' => esc_html__( 'No Templates found in Trash.', 'romethemeform' ),
		);

		$args = array(
			'labels'              => $labels,
			'public'              => true,
			'rewrite'             => false,
			'show_ui'             => true,
			'show_in_menu'        => false,
			'show_in_rest'        => false,
			'show_in_nav_menus'   => false,
			'exclude_from_search' => true,
			'capability_type'     => 'page',
			'hierarchical'        => false,
			'map-meta-cap'        => true,
			'supports'            => array( 'title', 'thumbnail', 'elementor', 'custom-fields' ),
		);

		$label_entries = array(
			'name'          => esc_html__( 'Rometheme Form Entries', 'romethemeform' ),
			'singular_name' => esc_html__( 'Entry', 'romethemeform' ),
			'menu_name'     => esc_html__( 'Entries', 'romethemeform' ),
		);

		$args_entries = array(
			'labels'              => $label_entries,
			'public'              => false,
			'publicly_queryable'  => false,
			'query_var'           => false,
			'show_in_rest'        => false,
			'has_archive'         => false,
			'rewrite'             => false,
			'show_ui'             => true,
			'show_in_menu'        => false,
			'show_in_nav_menus'   => false,
			'exclude_from_search' => true,
			'capability_type'     => 'page',
			'hierarchical'        => false,
			'supports'            => array( 'title', 'thumbnail', 'elementor' ),
		);

		register_post_type( 'romethemeform_form', $args );
		register_post_type( 'romethemeform_entry', $args_entries );
	}

	public function maybe_migrate_entries_to_private() {
		if ( get_option( 'rform_entries_publish_restored' ) ) {
			return;
		}

		global $wpdb;
        // phpcs:ignore WordPress.DB.DirectDatabaseQuery.DirectQuery, WordPress.DB.DirectDatabaseQuery.NoCaching
		$wpdb->update(
			$wpdb->posts,
			array( 'post_status' => 'publish' ),
			array(
				'post_type'   => 'romethemeform_entry',
				'post_status' => 'private',
			),
			array( '%s' ),
			array( '%s', '%s' )
		);

		delete_option( 'rform_entries_private_migrated' );
		update_option( 'rform_entries_publish_restored', '1', false );
	}

	public function register_post_meta() {
		$auth_callback = static function () {
			return current_user_can( 'edit_posts' );
		};
		register_post_meta(
			'romethemeform_form',
			'rtform_email_confirmation',
			array(
				'show_in_rest'  => true,
				'auth_callback' => $auth_callback,
			)
		);
		register_post_meta(
			'romethemeform_form',
			'rtform_email_notification',
			array(
				'show_in_rest'  => true,
				'auth_callback' => $auth_callback,
			)
		);
	}

	public function load_canvas_template( $single_template ) {

		global $post;

		if ( $post && 'romethemeform_form' === $post->post_type ) {

			$elementor_2_0_canvas = ELEMENTOR_PATH . '/modules/page-templates/templates/canvas.php';

			if ( file_exists( $elementor_2_0_canvas ) ) {
				return $elementor_2_0_canvas;
			} else {
				return ELEMENTOR_PATH . '/includes/page-templates/canvas.php';
			}
		}

		return $single_template;
	}

	public function rtformnewform() {
		$nonce = isset( $_POST['nonce'] ) ? sanitize_text_field( wp_unslash( $_POST['nonce'] ) ) : '';
		if ( empty( $nonce ) || ! wp_verify_nonce( $nonce, 'rform_form_ajax_nonce' ) ) {
			wp_send_json_error( 'Invalid nonce.', 403 );
		}

		if ( ! current_user_can( 'publish_posts' ) ) {
			wp_send_json_error( 'Access Denied', 403 );
		}

		$form_name       = isset( $_POST['form-name'] ) ? sanitize_text_field( wp_unslash( $_POST['form-name'] ) ) : '';
		$entry_name      = isset( $_POST['entry-name'] ) ? sanitize_text_field( wp_unslash( $_POST['entry-name'] ) ) : '';
		$require_login   = isset( $_POST['require-login'] ) ? sanitize_text_field( wp_unslash( $_POST['require-login'] ) ) : '';
		$success_message = isset( $_POST['success-message'] ) ? sanitize_text_field( wp_unslash( $_POST['success-message'] ) ) : '';

		$data = array(
			'post_author' => get_current_user_id(),
			'post_title'  => $form_name,
			'post_type'   => 'romethemeform_form',
			'post_status' => 'publish',
		);

		$form_id = wp_insert_post( $data );
		add_post_meta( $form_id, 'rtform_form_entry_title', $entry_name );
		add_post_meta( $form_id, 'rtform_form_restricted', $require_login );
		add_post_meta( $form_id, 'rtform_form_success_message', $success_message );
		add_post_meta( $form_id, 'rtform_shortcode', '[rform form_id=' . $form_id . ']' );

		if ( isset( $_POST['confirmation'] ) ) {
			$data_confirm = array(
				'email_subject' => isset( $_POST['email_subject'] ) ? sanitize_text_field( wp_unslash( $_POST['email_subject'] ) ) : '',
				'email_from'    => isset( $_POST['email_from'] ) ? sanitize_email( wp_unslash( $_POST['email_from'] ) ) : '',
				'email_replyto' => isset( $_POST['email_replyto'] ) ? sanitize_email( wp_unslash( $_POST['email_replyto'] ) ) : '',
				'thankyou_msg'  => isset( $_POST['tks_msg'] ) ? sanitize_textarea_field( wp_unslash( $_POST['tks_msg'] ) ) : '',
			);
			update_post_meta( $form_id, 'rtform_email_confirmation', wp_json_encode( $data_confirm ) );
		}

		if ( isset( $_POST['notification'] ) ) {
			$data_notif = array(
				'notif_subject'    => isset( $_POST['notif_subject'] ) ? sanitize_text_field( wp_unslash( $_POST['notif_subject'] ) ) : '',
				'notif_email_to'   => isset( $_POST['notif_email_to'] ) ? sanitize_text_field( wp_unslash( $_POST['notif_email_to'] ) ) : '',
				'notif_email_from' => isset( $_POST['notif_email_from'] ) ? sanitize_email( wp_unslash( $_POST['notif_email_from'] ) ) : '',
				'admin_note'       => isset( $_POST['adm_msg'] ) ? sanitize_textarea_field( wp_unslash( $_POST['adm_msg'] ) ) : '',
			);
			update_post_meta( $form_id, 'rtform_email_notification', wp_json_encode( $data_notif ) );
		}

		$url = admin_url( 'post.php?post=' . $form_id . '&action=elementor' );
		wp_send_json_success(
			array(
				'url'       => $url,
				'form_id'   => $form_id,
				'form_name' => $form_name,
			)
		);
	}

	public function rtformupdate() {
		$nonce = isset( $_POST['nonce'] ) ? sanitize_text_field( wp_unslash( $_POST['nonce'] ) ) : '';
		if ( empty( $nonce ) || ! wp_verify_nonce( $nonce, 'rform_form_ajax_nonce' ) ) {
			wp_send_json_error( array( 'message' => 'Invalid nonce.' ), 403 );
		}

		$postId = isset( $_POST['id'] ) ? absint( wp_unslash( $_POST['id'] ) ) : 0;

		if ( ! $postId || ! current_user_can( 'edit_post', $postId ) ) {
			wp_send_json_error( array( 'message' => 'Access denied.' ), 403 );
		}

		$data = array(
			'ID'         => $postId,
			'post_title' => isset( $_POST['form-name'] ) ? sanitize_text_field( wp_unslash( $_POST['form-name'] ) ) : '',
			'meta_input' => array(
				'rtform_form_entry_title'     => isset( $_POST['entry-name'] ) ? sanitize_text_field( wp_unslash( $_POST['entry-name'] ) ) : '',
				'rtform_form_restricted'      => isset( $_POST['require-login'] ) ? sanitize_text_field( wp_unslash( $_POST['require-login'] ) ) : '',
				'rtform_form_success_message' => isset( $_POST['success-message'] ) ? sanitize_text_field( wp_unslash( $_POST['success-message'] ) ) : '',
			),
		);

		// Confirmation
		if ( ! empty( $_POST['confirmation'] ) ) {
			$data_confirm = array(
				'email_subject' => isset( $_POST['email_subject'] ) ? sanitize_text_field( wp_unslash( $_POST['email_subject'] ) ) : '',
				'email_from'    => isset( $_POST['email_from'] ) ? sanitize_email( wp_unslash( $_POST['email_from'] ) ) : '',
				'email_replyto' => isset( $_POST['email_replyto'] ) ? sanitize_email( wp_unslash( $_POST['email_replyto'] ) ) : '',
				'thankyou_msg'  => isset( $_POST['tks_msg'] ) ? wp_kses_post( wp_unslash( $_POST['tks_msg'] ) ) : '',
			);

			$data['meta_input']['rtform_email_confirmation'] = wp_json_encode( $data_confirm );
		} else {
			delete_post_meta( $postId, 'rtform_email_confirmation' );
		}

		// Notification
		if ( ! empty( $_POST['notification'] ) ) {
			$data_notif = array(
				'notif_subject'    => isset( $_POST['notif_subject'] ) ? sanitize_text_field( wp_unslash( $_POST['notif_subject'] ) ) : '',
				'notif_email_to'   => isset( $_POST['notif_email_to'] ) ? sanitize_text_field( wp_unslash( $_POST['notif_email_to'] ) ) : '',
				'notif_email_from' => isset( $_POST['notif_email_from'] ) ? sanitize_email( wp_unslash( $_POST['notif_email_from'] ) ) : '',
				'admin_note'       => isset( $_POST['adm_msg'] ) ? wp_kses_post( wp_unslash( $_POST['adm_msg'] ) ) : '',
			);

			$data['meta_input']['rtform_email_notification'] = wp_json_encode( $data_notif );
		} else {
			delete_post_meta( $postId, 'rtform_email_notification' );
		}

		$result = wp_update_post( $data, true );

		if ( is_wp_error( $result ) ) {
			wp_send_json_error(
				array(
					'message' => $result->get_error_message(),
				)
			);
		}

		wp_send_json_success(
			array(
				'message' => 'Form updated successfully.',
				'post_id' => $postId,
			)
		);
	}


	public static function count_entries( $id_post ) {
		global $wpdb;

        // phpcs:ignore WordPress.DB.DirectDatabaseQuery.DirectQuery, WordPress.DB.DirectDatabaseQuery.NoCaching -- Direct count query for form entry totals.
		$count = $wpdb->get_row(
			$wpdb->prepare(
				"SELECT COUNT(*) AS THE_COUNT FROM {$wpdb->postmeta} WHERE (meta_key = 'rform-entri-form-id' AND meta_value = %s)",
				$id_post
			)
		);

		return $count->THE_COUNT;
	}


	public function rform_shortcode( $atts ) {
		$atts = shortcode_atts(
			array(
				'form_id'      => '',
				'redirect_url' => '',
			),
			$atts
		);

		if ( '' === (string) $atts['form_id'] ) {
			return '<h6>Please Select Form.</h6>';
		}

		$form_id = absint( $atts['form_id'] );
		if ( ! $form_id || get_post_type( $form_id ) !== 'romethemeform_form' ) {
			return '';
		}

		$status = get_post_status( $form_id );
		if ( 'publish' !== $status && ! current_user_can( 'read_post', $form_id ) ) {
			return '';
		}

		$restricted  = get_post_meta( $form_id, 'rtform_form_restricted', true );
		$success_msg = get_post_meta( $form_id, 'rtform_form_success_message', true );

		$url = ( $atts['redirect_url'] !== '' ) ? sanitize_text_field( $atts['redirect_url'] ) : '';

		ob_start();
		wp_enqueue_style( 'rform-style' );
		wp_enqueue_script( 'rform-script' );
		?>
		<form id="rform" data-form="<?php echo esc_attr( $form_id ); ?>" <?php if ( $url !== '' ) : ?>
				data-redirect="<?php echo esc_url( $url ); ?>" <?php endif; ?>>
			<div class="require-login msg">
				<div class="require-msg-body">
					<svg xmlns="http://www.w3.org/2000/svg" width="35" height="35" fill="#FF0000"
						class="bi bi-exclamation-circle-fill" viewBox="0 0 16 16">
						<path
							d="M16 8A8 8 0 1 1 0 8a8 8 0 0 1 16 0zM8 4a.905.905 0 0 0-.9.995l.35 3.507a.552.552 0 0 0 1.1 0l.35-3.507A.905.905 0 0 0 8 4zm.002 6a1 1 0 1 0 0 2 1 1 0 0 0 0-2z" />
					</svg>
					<div style="width: 100% ;">
						<h5 class="required-title">Required Login</h5>
						Please Login for Submit Form.
					</div>
					<div>
						<a type="button" class="close-msg">Close</a>
					</div>
				</div>
			</div>
			<div class="success-submit msg" 
			<?php
			if ( \Elementor\Plugin::$instance->editor->is_edit_mode() ) {
				echo 'style="display:block"';
			}
			?>
			>
				<div class="success-body">
					<svg xmlns="http://www.w3.org/2000/svg" width="35" height="35" class="bi bi-check-circle-fill success-icon"
						viewBox="0 0 16 16">
						<path
							d="M16 8A8 8 0 1 1 0 8a8 8 0 0 1 16 0zm-3.97-3.03a.75.75 0 0 0-1.08.022L7.477 9.417 5.384 7.323a.75.75 0 0 0-1.06 1.06L6.97 11.03a.75.75 0 0 0 1.079-.02l3.992-4.99a.75.75 0 0 0-.01-1.05z" />
					</svg>
					<div style="width: 100%;">
						<h5 class="success-title">Success</h5>
						<p class="success-description">
							<?php echo esc_html( $success_msg ); ?>
						</p>
					</div>
					<div>
						<button class="close-msg"></button>
					</div>
				</div>
			</div>
			<?php
            // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Rendered Elementor HTML markup.
			echo \Elementor\Plugin::$instance->frontend->get_builder_content_for_display( $form_id, true );
			?>
		</form>
		<?php
		if ( $restricted == true ) {
			if ( ! is_user_logged_in() ) {
				?>
				<script>
					jQuery(document).ready(function ($) {
						$('#rform').addClass('rform-dsb');
					});
				</script>
				<?php
			}
		}
		return ob_get_clean();
	}

	private static function get_form_elementor_elements( $form_id ) {
		$raw = get_post_meta( $form_id, '_elementor_data', true );
		if ( is_string( $raw ) ) {
			$decoded = json_decode( $raw, true );
			return is_array( $decoded ) ? $decoded : array();
		}
		return is_array( $raw ) ? $raw : array();
	}

	private static function walk_elementor_widgets( array $elements, callable $matcher ) {
		foreach ( $elements as $element ) {
			if ( ! is_array( $element ) ) {
				continue;
			}
			if ( $matcher( $element ) ) {
				return true;
			}
			if ( ! empty( $element['elements'] ) && is_array( $element['elements'] ) ) {
				if ( self::walk_elementor_widgets( $element['elements'], $matcher ) ) {
					return true;
				}
			}
		}
		return false;
	}

	private static function form_has_widget( $form_id, array $widget_types ) {
		$elements = self::get_form_elementor_elements( $form_id );
		if ( empty( $elements ) ) {
			return false;
		}
		return self::walk_elementor_widgets(
			$elements,
			static function ( $element ) use ( $widget_types ) {
				$type = isset( $element['widgetType'] ) ? (string) $element['widgetType'] : '';
				return $type !== '' && in_array( $type, $widget_types, true );
			}
		);
	}

	private static function form_has_fileupload_widget( $form_id ) {
		$elements   = self::get_form_elementor_elements( $form_id );
		$has_upload = ! empty( $elements ) && self::walk_elementor_widgets(
			$elements,
			static function ( $element ) {
				$type = isset( $element['widgetType'] ) ? strtolower( (string) $element['widgetType'] ) : '';
				if ( $type !== '' && preg_match( '/file[_-]?upload/', $type ) ) {
					return true;
				}
				if ( ! empty( $element['settings']['repeater_fields'] ) && is_array( $element['settings']['repeater_fields'] ) ) {
					foreach ( $element['settings']['repeater_fields'] as $sub_field ) {
						if ( is_array( $sub_field ) && isset( $sub_field['field_type'] ) && strtolower( (string) $sub_field['field_type'] ) === 'file' ) {
							return true;
						}
					}
				}
				return false;
			}
		);

		return (bool) apply_filters( 'rform_form_has_fileupload_widget', $has_upload, $form_id );
	}

	private static function sanitize_csv_cell( $value ) {
		if ( is_array( $value ) || is_object( $value ) ) {
			$value = wp_json_encode( $value );
		}
		$str = (string) $value;
		if ( preg_match( '/^[\t\r]*[=+\-@]/', $str ) ) {
			$str = "'" . $str;
		}
		return $str;
	}

	public static function rformsendform() {
		$nonce = isset( $_POST['nonce'] ) ? sanitize_text_field( wp_unslash( $_POST['nonce'] ) ) : '';
		if ( empty( $nonce ) || ! wp_verify_nonce( $nonce, 'rform_entries_nonce' ) ) {
			wp_send_json_error( array( 'message' => esc_html__( 'Invalid nonce.', 'romethemeform' ) ), 403 );
		}

		if ( ! isset( $_POST['id'] ) || ! isset( $_POST['data'] ) ) {
			wp_send_json_error( array( 'message' => esc_html__( 'Missing required form data.', 'romethemeform' ) ), 400 );
		}

		$form_id = absint( wp_unslash( $_POST['id'] ) );
		if ( ! $form_id || get_post_type( $form_id ) !== 'romethemeform_form' || get_post_status( $form_id ) !== 'publish' ) {
			wp_send_json_error( array( 'message' => esc_html__( 'Invalid form.', 'romethemeform' ) ), 400 );
		}

		$restricted = get_post_meta( $form_id, 'rtform_form_restricted', true );
		if ( $restricted == true && ! is_user_logged_in() ) {
			wp_send_json_error( array( 'message' => esc_html__( 'You must be logged in to perform this action.', 'romethemeform' ) ), 403 );
		}

		$captcha_version      = get_option( 'rform_recaptcha_version', 'v2' );
		$recaptcha_site_key   = get_option( 'rform_recaptcha_site_key_' . $captcha_version, '' );
		$recaptcha_secret_key = get_option( 'rform_recaptcha_secret_key_' . $captcha_version, '' );
		$requires_recaptcha   = self::form_has_widget( $form_id, array( 'rform-recaptcha' ) )
			&& ! empty( $recaptcha_site_key )
			&& ! empty( $recaptcha_secret_key );

		if ( $requires_recaptcha ) {
			$recaptcha_response = isset( $_POST['recaptchaToken'] )
				? sanitize_text_field( wp_unslash( $_POST['recaptchaToken'] ) )
				: '';

			if ( empty( $recaptcha_response ) ) {
				wp_send_json_error( array( 'message' => esc_html__( 'reCAPTCHA verification is required.', 'romethemeform' ) ), 400 );
			}

			$recaptcha_verify_url = 'https://www.google.com/recaptcha/api/siteverify';
			$response             = wp_remote_post(
				$recaptcha_verify_url,
				array(
					'timeout' => 15,
					'body'    => array(
						'secret'   => $recaptcha_secret_key,
						'response' => $recaptcha_response,
					),
				)
			);

			if ( is_wp_error( $response ) ) {
				wp_send_json_error( array( 'message' => esc_html__( 'Could not verify reCAPTCHA. Please try again.', 'romethemeform' ) ), 502 );
			}

			$response_body = wp_remote_retrieve_body( $response );
			$result        = json_decode( $response_body, true );

			$is_valid_captcha = is_array( $result )
				&& isset( $result['success'] )
				&& $result['success'] === true;

			if ( $is_valid_captcha && $captcha_version === 'v3' ) {
				$is_valid_captcha = isset( $result['score'] ) && (float) $result['score'] >= 0.5;
			}

			if ( ! $is_valid_captcha ) {
				wp_send_json_error( array( 'message' => esc_html__( 'reCAPTCHA verification failed. Please try again.', 'romethemeform' ) ), 400 );
			}
		}

		$data        = sanitize_text_field( wp_unslash( $_POST['data'] ) );
		$entri_title = get_post_meta( $form_id, 'rtform_form_entry_title', true );
		$confirm     = get_post_meta( $form_id, 'rtform_email_confirmation', true );
		$notif       = get_post_meta( $form_id, 'rtform_email_notification', true );

		$urlPage      = isset( $_POST['page'] ) ? esc_url_raw( wp_unslash( $_POST['page'] ) ) : '';
		$current_page = $urlPage ? url_to_postid( $urlPage ) : 0;

		if ( $confirm ) {
			$data_confirm = json_decode( $confirm );

			$subject    = sanitize_text_field( $data_confirm->email_subject ?? '' );
			$from       = sanitize_email( $data_confirm->email_from ?? '' );
			$reply_to   = sanitize_email( $data_confirm->email_replyto ?? '' );
			$thanks_msg = rawurldecode( $data_confirm->thankyou_msg ?? '' );

			$to = sanitize_email( wp_unslash( $_POST['email'] ?? '' ) );

			if ( ! is_email( $to ) ) {
				wp_send_json_error( array( 'message' => esc_html__( 'Invalid email address.', 'romethemeform' ) ), 400 );
			}

			if ( ! is_email( $from ) ) {
				wp_send_json_error( array( 'message' => esc_html__( 'Invalid sender email address.', 'romethemeform' ) ), 400 );
			}

			if ( ! is_email( $reply_to ) ) {
				wp_send_json_error( array( 'message' => esc_html__( 'Invalid reply-to email address.', 'romethemeform' ) ), 400 );
			}
			$headers = array(
				'MIME-Version: 1.0',
				'Content-Type: text/html; charset=UTF-8',
				'From: ' . $from,
				'Reply-To: ' . $reply_to,
			);

			$mail_error_confirm = null;

			$on_mail_confirm_failed = function ( \WP_Error $error ) use ( &$mail_error_confirm ) {
				$mail_error_confirm = $error->get_error_message();
			};

			add_action( 'wp_mail_failed', $on_mail_confirm_failed );

			$send = wp_mail( $to, $subject, $thanks_msg, $headers );

			remove_action( 'wp_mail_failed', $on_mail_confirm_failed );
			if ( ! $send ) {
				wp_send_json_error(
					array(
						'message' => $mail_error_confirm ?: esc_html__( 'Failed to send confirmation email.', 'romethemeform' ),
						'error'   => $mail_error_confirm,
					)
				);
			}
		}

		$args     = array(
			'post_type'   => 'romethemeform_entry',
			'post_status' => 'publish',
			'post_title'  => $entri_title,
		);
		$entri_id = wp_insert_post( $args );
		add_post_meta( $entri_id, 'rform-entri-data', $data );
		add_post_meta( $entri_id, 'rform-entri-form-id', $form_id );
		add_post_meta( $entri_id, 'rform-entri-referal', wp_json_encode( $current_page ) );
		// add_post_meta($entri_id, 'rform-entri-submit-page', $urlPage);

		if ( preg_match( '/{{(.*?)}}/', (string) $entri_title ) === 1 ) {
			$newTitle = preg_replace_callback(
				'/{{(.*?)}}/',
				function ( $match ) use ( $entri_id ) {
					$dataMeta = get_post_meta( $entri_id, 'rform-entri-data', true );
					$datajson = json_decode( $dataMeta, true );
					if ( ! is_array( $datajson ) || ! isset( $datajson[ $match[1] ] ) ) {
						return '';
					}
					$val = $datajson[ $match[1] ];
					return is_array( $val ) ? implode( ', ', array_map( 'strval', $val ) ) : (string) $val;
				},
				$entri_title
			);

			$arg = array(
				'ID'         => $entri_id,
				'post_title' => sanitize_text_field( $newTitle ),
			);
		} else {
			$arg = array(
				'ID'         => $entri_id,
				'post_title' => sanitize_text_field( $entri_title . ' ' . $entri_id ),
			);
		}

		wp_update_post( $arg );

		$decoded_entry_data = json_decode( $data, true );
		do_action(
			'rform_after_entry_saved',
			(int) $entri_id,
			(int) $form_id,
			is_array( $decoded_entry_data ) ? $decoded_entry_data : array(),
			array(
				'entry_title' => (string) ( $arg['post_title'] ?? '' ),
				'page_url'    => (string) $urlPage,
				'page_id'     => (int) $current_page,
			)
		);

		if ( $notif ) {
			$data_notif    = json_decode( $notif );
			$notif_subject = sanitize_text_field( $data_notif->notif_subject ?? '' );
			$notif_email   = sanitize_text_field( $data_notif->notif_email_to ?? '' );
			$notif_from    = sanitize_email( $data_notif->notif_email_from ?? '' );
			$admin_note    = rawurldecode( $data_notif->admin_note ?? '' );
			$data_form     = '';
			$json          = json_decode( $data, true );
			if ( is_array( $json ) ) {
				foreach ( $json as $key => $value ) {
					if ( is_array( $value ) ) {
						$flat = array();
						foreach ( $value as $item ) {
							$flat[] = is_array( $item ) ? ( $item['url'] ?? wp_json_encode( $item ) ) : (string) $item;
						}
						$value = implode( ', ', $flat );
					}

					$data_form .= '<div style="width:100% ">';
					$data_form .= '<strong style="background-color: #a7d3fc; padding:0.5rem; display:block;">' . esc_html( (string) $key ) . '</strong>';
					$data_form .= '<span style="white-space: normal; padding:0.5rem ; display:block;">' . esc_html( (string) $value ) . '</span>';
					$data_form .= '</div>';
				}
			}

			$entry_admin_url = admin_url( 'admin.php?page=romethemeform-entries&entry_id=' . $entri_id );
			$msg             = '
            <div style="margin-bottom:1rem;">
                <span>' . wp_kses_post( $admin_note ) . '</span>
                <div style="margin-top:1rem">
                    ' . $data_form . '
                </div>
            </div>
            <a href="' . esc_url( $entry_admin_url ) . '">' . esc_html( $entry_admin_url ) . '</a>
            ';

			$mail_headers = array(
				'MIME-Version: 1.0',
				'Content-Type: text/html; charset=UTF-8',
				'From: ' . $notif_from,
			);

			$mail_error_notif = null;

			$on_mail_notif_failed = function ( \WP_Error $error ) use ( &$mail_error_notif ) {
				$mail_error_notif = $error->get_error_message();
			};

			add_action( 'wp_mail_failed', $on_mail_notif_failed );

			$send_mail = wp_mail( $notif_email, $notif_subject, $msg, $mail_headers );

			remove_action( 'wp_mail_failed', $on_mail_notif_failed );
			if ( ! $send_mail ) {
				wp_send_json_error(
					array(
						'message' => $mail_error_notif ?: esc_html__( 'Failed to send notification email.', 'romethemeform' ),
						'data'    => $mail_error_notif,
					)
				);
			}
		}

		wp_send_json_success( 'Form submitted successfully.' );
	}

	public static function export_entries() {
		$nonce = isset( $_GET['nonce'] ) ? sanitize_text_field( wp_unslash( $_GET['nonce'] ) ) : '';
		if ( empty( $nonce ) || ! wp_verify_nonce( $nonce, 'rform_form_ajax_nonce' ) ) {
			wp_send_json_error( 'Invalid nonce.', 403 );
		}

		if ( ! current_user_can( 'manage_options' ) ) {
			wp_send_json_error( 'Access Denied', 403 );
		}

		$form_id = isset( $_GET['form_id'] ) ? absint( wp_unslash( $_GET['form_id'] ) ) : 0;
		if ( ! $form_id || get_post_type( $form_id ) !== 'romethemeform_form' ) {
			wp_die( esc_html__( 'Invalid form ID.', 'romethemeform' ), 400 );
		}

		$raw_form_name = isset( $_GET['form_name'] ) ? trim( sanitize_text_field( wp_unslash( $_GET['form_name'] ) ) ) : '';
		if ( $raw_form_name === '' ) {
			$raw_form_name = get_the_title( $form_id );
		}
		$safe_form_name = sanitize_file_name( $raw_form_name );
		if ( $safe_form_name === '' ) {
			$safe_form_name = 'form';
		}

		$filename = sprintf( '%s-%d.csv', $safe_form_name, $form_id );

		header( 'Content-Type: text/csv; charset=utf-8' );
		header( 'Content-Disposition: attachment; filename="' . $filename . '"' );
		header( 'Pragma: no-cache' );
		header( 'Expires: 0' );

		$file = fopen( 'php://output', 'w' );
		if ( $file === false ) {
			wp_die( esc_html__( 'Unable to open CSV output stream.', 'romethemeform' ) );
		}

		$has_written_header = false;
		$batch_size         = 200;
		$paged              = 1;

		do {
			$args = array(
				'post_type'      => 'romethemeform_entry',
				'post_status'    => array( 'publish', 'private' ),
				'posts_per_page' => $batch_size,
				'paged'          => $paged,
				'no_found_rows'  => true,
				// phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_meta_query, WordPress.DB.SlowDBQuery.slow_db_query_meta_value -- Filter entries by form ID.
				'meta_query'     => array(
					// phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_meta_value -- Named clause for form ID lookup.
					'meta_value' => array(
						'key'     => 'rform-entri-form-id',
						'value'   => $form_id,
						'compare' => '=',
					),
				),
				'orderby'        => 'ID',
				'order'          => 'ASC',
			);

			$entries = new WP_Query( $args );
			$count   = $entries->post_count;

			while ( $entries->have_posts() ) {
				$entries->the_post();
				$entri_id    = get_the_ID();
				$entri_title = get_the_title();
				$raw_meta    = get_post_meta( $entri_id, 'rform-entri-data', true );
				$datas       = is_string( $raw_meta ) ? json_decode( $raw_meta, true ) : $raw_meta;
				if ( ! is_array( $datas ) ) {
					$datas = array();
				}

				if ( ! $has_written_header ) {
					$header = array_keys( $datas );
					array_unshift( $header, 'Entry' );
					$header = array_map( array( self::class, 'sanitize_csv_cell' ), $header );
					fputcsv( $file, $header );
					$has_written_header = true;
				}

				$row = array_values( $datas );
				array_unshift( $row, $entri_title );
				$row = array_map( array( self::class, 'sanitize_csv_cell' ), $row );
				fputcsv( $file, $row );
			}

			wp_reset_postdata();
			++$paged;
		} while ( $count === $batch_size );

		fclose( $file );
		exit;
	}

	public function get_form_data() {
		check_ajax_referer( 'rform_form_ajax_nonce', 'nonce' );

		if ( ! current_user_can( 'edit_posts' ) ) {
			wp_send_json_error( 'Access Denied', 403 );
		}

		$form_id = isset( $_POST['form_id'] ) ? absint( wp_unslash( $_POST['form_id'] ) ) : 0;
		if ( ! $form_id || get_post_type( $form_id ) !== 'romethemeform_form' ) {
			wp_send_json_error( 'Invalid form ID.', 400 );
		}

		$data = array();

		$data['title']        = get_the_title( $form_id );
		$data['entri_title']  = get_post_meta( $form_id, 'rtform_form_entry_title', true );
		$data['success_msg']  = get_post_meta( $form_id, 'rtform_form_success_message', true );
		$data['restricted']   = get_post_meta( $form_id, 'rtform_form_restricted', true );
		$data['confirmation'] = get_post_meta( $form_id, 'rtform_email_confirmation', true );
		$data['notification'] = get_post_meta( $form_id, 'rtform_email_notification', true );

		wp_send_json_success( $data );
	}

	public function save_recaptcha_settings() {
		check_ajax_referer( 'rform_form_ajax_nonce', 'nonce' );

		if ( ! current_user_can( 'manage_options' ) ) {
			wp_send_json_error( 'Access Denied', 403 );
		}

		$site_key   = isset( $_POST['site_key'] ) ? sanitize_text_field( wp_unslash( $_POST['site_key'] ) ) : '';
		$secret_key = isset( $_POST['secret_key'] ) ? sanitize_text_field( wp_unslash( $_POST['secret_key'] ) ) : '';
		$version    = isset( $_POST['version'] ) ? sanitize_text_field( wp_unslash( $_POST['version'] ) ) : 'v2';
		if ( ! in_array( $version, array( 'v2', 'v3' ), true ) ) {
			wp_send_json_error( 'Invalid reCAPTCHA version.', 400 );
		}

		update_option( 'rform_recaptcha_site_key_' . $version, $site_key );
		update_option( 'rform_recaptcha_secret_key_' . $version, $secret_key );
		update_option( 'rform_recaptcha_version', $version );

		wp_send_json_success( 'reCAPTCHA settings saved successfully.' );
	}

	public function get_recaptcha_settings_version() {
		check_ajax_referer( 'rform_form_ajax_nonce', 'nonce' );

		if ( ! current_user_can( 'manage_options' ) ) {
			wp_send_json_error( 'Access Denied', 403 );
		}

		$version = isset( $_POST['version'] ) ? sanitize_text_field( wp_unslash( $_POST['version'] ) ) : 'v2';
		if ( ! in_array( $version, array( 'v2', 'v3' ), true ) ) {
			wp_send_json_error( 'Invalid reCAPTCHA version.', 400 );
		}

		$site_key = get_option( 'rform_recaptcha_site_key_' . $version, '' );
		wp_send_json_success(
			array(
				'site_key' => $site_key,
			)
		);
	}

	public function compare_metadata_widget() {
		if ( ! defined( 'RTM_KIT_DIR' ) || ! class_exists( '\RTMKit\Modules\Widgets\WidgetStorage' ) ) {
			return;
		}
		$inKit  = \RTMKit\Modules\Widgets\WidgetStorage::instance()->get_widget_data( 'form' );
		$inForm = $this->listWidgetForm();
		if ( $inKit !== $inForm ) {
			$metadataFormFile = \RomeThemeForm::plugin_dir() . '/assets/js/form_widgets.json';
			$metadataKitFile  = trailingslashit( RTM_KIT_DIR ) . 'metadata/form_widgets.json';
			if ( file_exists( $metadataFormFile ) && is_writable( dirname( $metadataKitFile ) ) ) {
				copy( $metadataFormFile, $metadataKitFile );
			}
		}
	}

	public function listWidgetForm() {
		$widgetsFileJson = file_get_contents( \RomeThemeForm::plugin_dir() . '/assets/js/form_widgets.json' );

		$widgets = json_decode( $widgetsFileJson, true );

		uasort(
			$widgets,
			function ( $a, $b ) {
				if ( $a['category'] === $b['category'] ) {
					return strcasecmp( $a['name'], $b['name'] );
				}
				return strcasecmp( $a['category'], $b['category'] );
			}
		);

		return $widgets;
	}

	/**
	 * Handle RTMForm AJAX file uploads.
	 *
	 * Validates the request, verifies uploaded files, and stores them
	 * in the WordPress Media Library.
	 *
	 * @return void
	 */
	public function rform_ajax_upload_file_handler() {
		// --------------------------------------------------
		// 1. Validate request method.
		// --------------------------------------------------

		if (
			! isset( $_SERVER['REQUEST_METHOD'] ) ||
			strtoupper( sanitize_text_field( wp_unslash( $_SERVER['REQUEST_METHOD'] ) ) ) !== 'POST'
		) {
			wp_send_json_error(
				'Invalid request method.',
				405
			);
		}

		// --------------------------------------------------
		// 2. Verify nonce.
		// --------------------------------------------------

		$nonce = isset( $_POST['nonce'] )
			? sanitize_text_field( wp_unslash( $_POST['nonce'] ) )
			: '';

		/*
		 * IMPORTANT:
		 * Replace 'romethemeform_nonce' with the exact nonce action
		 * used when romethemeform_ajax_url.nonce is generated.
		 *
		 * Example:
		 * wp_create_nonce('romethemeform_nonce')
		 */
		if (
			empty( $nonce ) ||
			! wp_verify_nonce( $nonce, 'rform_entries_nonce' )
		) {
			wp_send_json_error(
				'Security verification failed. Please reload the page.',
				403
			);
		}

		// --------------------------------------------------
		// 3. Validate form ID, restriction & upload widget.
		// --------------------------------------------------

		$form_id = isset( $_POST['id'] )
			? absint( wp_unslash( $_POST['id'] ) )
			: 0;

		if (
			! $form_id ||
			get_post_type( $form_id ) !== 'romethemeform_form' ||
			get_post_status( $form_id ) !== 'publish'
		) {
			wp_send_json_error(
				'Invalid form ID.',
				400
			);
		}

		$restricted = get_post_meta( $form_id, 'rtform_form_restricted', true );
		if ( $restricted == true && ! is_user_logged_in() ) {
			wp_send_json_error(
				'You must be logged in to upload files to this form.',
				403
			);
		}

		if ( ! self::form_has_fileupload_widget( $form_id ) ) {
			wp_send_json_error(
				'This form does not accept file uploads.',
				403
			);
		}

		// --------------------------------------------------
		// 4. Validate uploaded files & enforce limits/rate limit.
		// --------------------------------------------------

		if (
			empty( $_FILES['files'] ) ||
			! isset( $_FILES['files']['name'] ) ||
			! is_array( $_FILES['files']['name'] )
		) {
			wp_send_json_error(
				'No files were received.',
				400
			);
		}

        // phpcs:ignore WordPress.Security.ValidatedSanitizedInput.InputNotSanitized -- Uploaded files are validated individually below.
		$files = $_FILES['files'];

		$field_names = isset( $_POST['field_names'] )
			? array_map(
				'sanitize_key',
				(array) wp_unslash( $_POST['field_names'] )
			)
			: array();

		/*
		 * Configure these limits according to your plugin settings.
		 * The server's upload_max_filesize and post_max_size also apply.
		 */
		$max_files        = max( 1, min( 10, (int) apply_filters( 'rform_upload_max_files', 5, $form_id ) ) );
		$server_max       = wp_max_upload_size();
		$default_max_size = $server_max > 0 ? min( 5 * MB_IN_BYTES, $server_max ) : 5 * MB_IN_BYTES;
		$max_file_size    = max( 1, (int) apply_filters( 'rform_upload_max_file_size', $default_max_size, $form_id ) );

		/*
		 * Allow only the file types listed here.
		 * Add or remove extensions to match RTMForm's settings.
		 */
		$allowed_mimes = array(
			// Images
			'jpg|jpeg|jpe' => 'image/jpeg',
			'png'          => 'image/png',
			'gif'          => 'image/gif',
			'webp'         => 'image/webp',

			// Documents
			'pdf'          => 'application/pdf',
			'txt'          => 'text/plain',
			'csv'          => 'text/csv',
			'doc'          => 'application/msword',
			'docx'         => 'application/vnd.openxmlformats-officedocument.wordprocessingml.document',
			'xls'          => 'application/vnd.ms-excel',
			'xlsx'         => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',

			// Archives
			'zip'          => 'application/zip',
			'rar'          => 'application/vnd.rar',
		);

		$file_count = count( $files['name'] );

		if ( $file_count < 1 || $file_count > $max_files ) {
			wp_send_json_error(
				sprintf(
					'You can upload between 1 and %d files per request.',
					$max_files
				),
				400
			);
		}

		// Per-IP rate limiting (default: max 20 files per 10 minutes).
		$client_ip      = isset( $_SERVER['REMOTE_ADDR'] ) ? sanitize_text_field( wp_unslash( $_SERVER['REMOTE_ADDR'] ) ) : 'unknown';
		$rate_key       = 'rform_upload_rl_' . md5( $client_ip );
		$rate_limit     = max( 1, (int) apply_filters( 'rform_upload_rate_limit', 20, $form_id ) );
		$rate_window    = max( 60, (int) apply_filters( 'rform_upload_rate_window', 10 * MINUTE_IN_SECONDS, $form_id ) );
		$recent_uploads = (int) get_transient( $rate_key );

		if ( ( $recent_uploads + $file_count ) > $rate_limit ) {
			wp_send_json_error(
				'Too many file uploads. Please try again later.',
				429
			);
		}

		// --------------------------------------------------
		// 5. Load WordPress media functions & isolate upload dir.
		// --------------------------------------------------

		if ( ! function_exists( 'media_handle_upload' ) ) {
			require_once ABSPATH . 'wp-admin/includes/file.php';
			require_once ABSPATH . 'wp-admin/includes/media.php';
			require_once ABSPATH . 'wp-admin/includes/image.php';
		}

		$isolate_upload_dir = static function ( $dirs ) {
			$sub            = '/romethemeform' . $dirs['subdir'];
			$dirs['path']   = $dirs['basedir'] . $sub;
			$dirs['url']    = $dirs['baseurl'] . $sub;
			$dirs['subdir'] = $sub;
			return $dirs;
		};

		$wp_upload_dir = wp_upload_dir();
		if ( ! empty( $wp_upload_dir['basedir'] ) ) {
			$rform_base = trailingslashit( $wp_upload_dir['basedir'] ) . 'romethemeform';
			if ( ! file_exists( $rform_base ) ) {
				wp_mkdir_p( $rform_base );
			}
			if ( is_dir( $rform_base ) && is_writable( $rform_base ) ) {
				if ( ! file_exists( $rform_base . '/index.php' ) ) {
					file_put_contents( $rform_base . '/index.php', "<?php\n// Silence is golden.\n" );
				}
				if ( ! file_exists( $rform_base . '/.htaccess' ) ) {
					file_put_contents(
						$rform_base . '/.htaccess',
						"<FilesMatch \"\\.(php|php\\d|phtml|phar)$\">\n    Require all denied\n</FilesMatch>\nOptions -Indexes\n"
					);
				}
			}
		}

		$uploaded_files = array();

		// --------------------------------------------------
		// 6. Process each file.
		// --------------------------------------------------

		add_filter( 'upload_dir', $isolate_upload_dir );
		try {
			for ( $i = 0; $i < $file_count; $i++ ) {
				$original_name = isset( $files['name'][ $i ] )
					? sanitize_file_name( $files['name'][ $i ] )
					: '';

				$tmp_name   = $files['tmp_name'][ $i ] ?? '';
				$error_code = isset( $files['error'][ $i ] )
					? (int) $files['error'][ $i ]
					: UPLOAD_ERR_NO_FILE;

				$file_size = isset( $files['size'][ $i ] )
					? (int) $files['size'][ $i ]
					: 0;

				// Reject empty or invalid uploads.
				if (
					$error_code !== UPLOAD_ERR_OK ||
					empty( $tmp_name ) ||
					! is_uploaded_file( $tmp_name )
				) {
					wp_send_json_error(
						sprintf(
							'Upload failed for file: %s',
							$original_name ?: 'unknown'
						),
						400
					);
				}

				$actual_size = is_readable( $tmp_name ) ? filesize( $tmp_name ) : false;
				if ( $actual_size !== false ) {
					$file_size = (int) $actual_size;
				}

				// Validate file size against lower and upper bounds.
				if ( $file_size <= 0 ) {
					wp_send_json_error(
						sprintf(
							'File "%s" is empty.',
							$original_name
						),
						400
					);
				}

				if ( $file_size > $max_file_size ) {
					wp_send_json_error(
						sprintf(
							'File "%s" exceeds the maximum allowed size of %s.',
							$original_name,
							size_format( $max_file_size )
						),
						400
					);
				}

				// Validate the actual file type, not only its extension.
				$file_check = wp_check_filetype_and_ext(
					$tmp_name,
					$original_name,
					$allowed_mimes
				);

				if (
					empty( $file_check['type'] ) ||
					empty( $file_check['ext'] )
				) {
					wp_send_json_error(
						sprintf(
							'File type is not allowed: %s',
							$original_name
						),
						400
					);
				}

				// Prepare one file for WordPress media_handle_upload().
				$_FILES['rform_upload_item'] = array(
					'name'     => $original_name,
					'type'     => $files['type'][ $i ] ?? '',
					'tmp_name' => $tmp_name,
					'error'    => $error_code,
					'size'     => $file_size,
				);

				// Upload to the isolated WordPress Media Library directory as a private attachment
				// with empty content/excerpt and stripped alt metadata to prevent shortcode/XMP injection.
				$attachment_id = media_handle_upload(
					'rform_upload_item',
					0,
					array(
						'post_title'   => sanitize_file_name( pathinfo( $original_name, PATHINFO_FILENAME ) ),
						'post_content' => '',
						'post_excerpt' => '',
						'post_status'  => 'private',
					),
					array(
						'test_form' => false,
						'mimes'     => $allowed_mimes,
					)
				);

				unset( $_FILES['rform_upload_item'] );

				if ( is_wp_error( $attachment_id ) ) {
					wp_send_json_error(
						sprintf(
							'Could not upload "%s": %s',
							$original_name,
							$attachment_id->get_error_message()
						),
						500
					);
				}

				$attachment_id = absint( $attachment_id );

				wp_update_post(
					array(
						'ID'           => $attachment_id,
						'post_status'  => 'private',
						'post_content' => '',
						'post_excerpt' => '',
					)
				);
				delete_post_meta( $attachment_id, '_wp_attachment_image_alt' );

				$attachment_path = get_attached_file( $attachment_id );
				$attachment_url  = wp_get_attachment_url( $attachment_id );

				// Associate the uploaded file with its original field.
				$field_name = isset( $field_names[ $i ] )
					? $field_names[ $i ]
					: 'file';

				$uploaded_files[] = array(
					'attachment_id' => $attachment_id,
					'field_name'    => $field_name,
					'file_name'     => get_the_title( $attachment_id ),
					'url'           => $attachment_url,
					'mime_type'     => get_post_mime_type( $attachment_id ),
					'file_size'     => $attachment_path && file_exists( $attachment_path )
						? filesize( $attachment_path )
						: $file_size,
				);
			}
		} finally {
			remove_filter( 'upload_dir', $isolate_upload_dir );
		}

		set_transient( $rate_key, $recent_uploads + count( $uploaded_files ), $rate_window );

		// --------------------------------------------------
		// 7. Return response expected by the frontend.
		// --------------------------------------------------

		wp_send_json_success(
			array(
				'form_id' => $form_id,
				'files'   => $uploaded_files,
				'count'   => count( $uploaded_files ),
			)
		);
	}
}
