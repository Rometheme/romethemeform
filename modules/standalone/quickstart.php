<?php

namespace RomethemeForm\Standalone;

defined( 'ABSPATH' ) || exit;

/**
 * Quick-Start Templates modal for Elementor editor on romethemeform_form
 * when running in standalone mode (without RTMKit).
 */
final class QuickStart {

	private const NONCE_ACTION = 'rform_quickstart_nonce';
	private const CACHE_KEY    = 'rform_standalone_layout_lib_v1';

	public function register() {
		if ( \RomeThemeForm::is_rtmkit_active() ) {
			return;
		}

		add_action( 'elementor/editor/before_enqueue_scripts', array( $this, 'enqueue_quickstart' ) );

		if ( wp_doing_ajax() ) {
			add_action( 'wp_ajax_rform_fetch_layout_lib', array( $this, 'fetch_layout_lib' ) );
		}
	}

	public function enqueue_quickstart() {
		if ( \RomeThemeForm::is_rtmkit_active() ) {
			return;
		}

		$post_id = $this->editor_post_id();
		if ( ! $post_id || 'romethemeform_form' !== get_post_type( $post_id ) ) {
			return;
		}

		if ( ! current_user_can( 'edit_post', $post_id ) ) {
			return;
		}

		$bundle_path = \RomeThemeForm::plugin_dir() . 'standalone/build/editor.js';
		if ( ! file_exists( $bundle_path ) ) {
			return;
		}

		$base_ver = \RomeThemeForm::rform_version();
		$js_ver   = $base_ver . '.' . filemtime( $bundle_path );

		wp_enqueue_style(
			'rtmform-bricolage-grotesque',
			'https://fonts.googleapis.com/css2?family=Bricolage+Grotesque:wght@300;400;500;600;700&display=swap',
			array(),
			null
		);

		wp_enqueue_script(
			'rtmform-quickstart',
			\RomeThemeForm::plugin_url() . 'standalone/build/editor.js',
			array( 'wp-element', 'wp-api-fetch', 'wp-i18n' ),
			$js_ver,
			true
		);

		$is_pro = false;
		if ( class_exists( '\RTMFormPro\LicenseService' ) ) {
			$is_pro = (bool) \RTMFormPro\LicenseService::instance()->isPermitted();
		} elseif ( function_exists( 'is_plugin_active' ) ) {
			$is_pro = is_plugin_active( 'rtm-form-pro/rtm-form-pro.php' );
		}

		$config = apply_filters(
			'romethemeform_standalone_quickstart_config',
			array(
				'ajaxUrl'       => admin_url( 'admin-ajax.php' ),
				'templateNonce' => wp_create_nonce( self::NONCE_ACTION ),
				'isPro'         => $is_pro,
				'upgradeUrl'    => 'https://rometheme.net/plugins/rtmkit/pricing/',
				'pluginUrl'     => \RomeThemeForm::plugin_url(),
				'target'        => array(
					'tab'      => 'form',
					'category' => 'all',
				),
				'autoOpen'      => ! $this->has_elementor_content( $post_id ),
			),
			$post_id
		);

		wp_add_inline_script(
			'rtmform-quickstart',
			'window.RTMFORM_QUICKSTART = ' . wp_json_encode( $config ) . ';',
			'before'
		);
	}

	public function fetch_layout_lib() {
		if ( \RomeThemeForm::is_rtmkit_active() ) {
			wp_send_json_error( 'RTMKit is active.', 409 );
		}

		if (
			! isset( $_GET['wpnonce'] ) ||
			! wp_verify_nonce( sanitize_text_field( wp_unslash( $_GET['wpnonce'] ) ), self::NONCE_ACTION )
		) {
			wp_send_json_error( 'Access Denied', 403 );
		}

		if ( ! current_user_can( 'edit_posts' ) ) {
			wp_send_json_error( 'Access Denied', 403 );
		}

		$id = isset( $_GET['id'] ) ? sanitize_text_field( wp_unslash( $_GET['id'] ) ) : '';

		if ( '' === $id ) {
			$cached = get_transient( self::CACHE_KEY );
			if ( is_array( $cached ) ) {
				wp_send_json( $cached );
			}
		}

		$url = 'https://api.rtmwp.com//wp-json/public/get_layout_api/';
		if ( '' !== $id ) {
			$url = add_query_arg( 'id', $id, $url );
		}

		$response = wp_remote_get(
			$url,
			array(
				'timeout' => 30,
				'headers' => array(
					'Accept' => 'application/json',
				),
			)
		);

		if ( is_wp_error( $response ) ) {
			wp_send_json_error( $response->get_error_message(), 502 );
		}

		$body = wp_remote_retrieve_body( $response );
		$data = json_decode( $body, true );

		if ( json_last_error() !== JSON_ERROR_NONE || ! is_array( $data ) ) {
			wp_send_json_error( 'Invalid API response', 502 );
		}

		if ( '' === $id ) {
			set_transient( self::CACHE_KEY, $data, 15 * MINUTE_IN_SECONDS );
		}

		wp_send_json( $data );
	}

	private function editor_post_id() {
        // phpcs:ignore WordPress.Security.NonceVerification.Recommended
		return isset( $_GET['post'] ) ? absint( wp_unslash( $_GET['post'] ) ) : 0;
	}

	private function has_elementor_content( $post_id ) {
		if ( ! $post_id ) {
			return false;
		}

		$data = get_post_meta( $post_id, '_elementor_data', true );

		if ( is_string( $data ) ) {
			$data = json_decode( $data, true );
		}

		return is_array( $data ) && ! empty( $data );
	}
}
