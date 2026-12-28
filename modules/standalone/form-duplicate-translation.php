<?php
/**
 * Duplicate RTMForm forms into another language (Polylang & WPML).
 */

namespace RomethemeForm\Standalone;

defined( 'ABSPATH' ) || exit;

final class Form_Duplicate_Translation {

	private const POST_TYPE = 'romethemeform_form';
	private const ACTION    = 'rform_duplicate_form_translation';

	public static function register() {
		add_action( 'admin_post_' . self::ACTION, array( __CLASS__, 'handle' ) );
	}

	public static function url( $post_id, $language ) {
		$post_id  = absint( $post_id );
		$language = sanitize_key( $language );

		return add_query_arg(
			array(
				'action'   => self::ACTION,
				'post_id'  => $post_id,
				'language' => $language,
			),
			wp_nonce_url(
				admin_url( 'admin-post.php' ),
				self::nonce_action( $post_id, $language )
			)
		);
	}

	private static function nonce_action( $post_id, $language ) {
		return self::ACTION . '_' . absint( $post_id ) . '_' . sanitize_key( $language );
	}

	public static function handle() {
		$post_id  = isset( $_GET['post_id'] ) ? absint( $_GET['post_id'] ) : 0;
		$language = isset( $_GET['language'] ) ? sanitize_key( wp_unslash( $_GET['language'] ) ) : '';

		check_admin_referer( self::nonce_action( $post_id, $language ) );

		$source = get_post( $post_id );
		if ( ! $source || self::POST_TYPE !== $source->post_type || 'trash' === $source->post_status ) {
			self::fail( __( 'The source form could not be found.', 'romethemeform' ) );
		}

		if ( ! current_user_can( 'edit_post', $post_id ) ) {
			self::fail( __( 'You cannot edit the source form.', 'romethemeform' ) );
		}

		$post_type = get_post_type_object( self::POST_TYPE );
		if ( ! $post_type || empty( $post_type->cap->create_posts ) || ! current_user_can( $post_type->cap->create_posts ) ) {
			self::fail( __( 'You do not have permission to create forms.', 'romethemeform' ) );
		}

		$provider = Form_Languages::provider();
		if ( ! $provider ) {
			self::fail( __( 'No multilingual provider is available.', 'romethemeform' ) );
		}

		if ( ! self::is_active_language( $provider, $language ) ) {
			self::fail( __( 'The selected language is not available.', 'romethemeform' ) );
		}

		$result = ( 'polylang' === $provider )
			? self::duplicate_polylang( $source, $language )
			: self::duplicate_wpml( $source, $language );

		if ( is_wp_error( $result ) ) {
			self::fail( $result->get_error_message() );
		}

		$new_id = absint( $result );
		if ( ! $new_id || ! get_post( $new_id ) ) {
			self::fail( __( 'The form could not be duplicated.', 'romethemeform' ) );
		}

		$elementor_url = add_query_arg(
			array(
				'post'   => $new_id,
				'action' => 'elementor',
			),
			admin_url( 'post.php' )
		);

		wp_safe_redirect( $elementor_url );
		exit;
	}

	private static function is_active_language( $provider, $language ) {
		if ( 'polylang' === $provider ) {
			$active = pll_languages_list( array( 'fields' => 'slug' ) );
			return in_array( $language, (array) $active, true );
		}

		$active = apply_filters( 'wpml_active_languages', null, array( 'skip_missing' => 0 ) );
		foreach ( (array) $active as $item ) {
			if ( isset( $item['language_code'] ) && $item['language_code'] === $language ) {
				return true;
			}
		}

		return false;
	}

	private static function duplicate_polylang( \WP_Post $source, $target_language ) {
		$source_id       = $source->ID;
		$source_language = pll_get_post_language( $source_id, 'slug' );

		if ( ! $source_language ) {
			$source_language = pll_default_language( 'slug' );
			if ( ! $source_language ) {
				return new \WP_Error(
					'rform_missing_default_language',
					__( 'The default language could not be determined.', 'romethemeform' )
				);
			}
			pll_set_post_language( $source_id, $source_language );
		}

		$translations = (array) pll_get_post_translations( $source_id );
		if ( ! empty( $translations[ $target_language ] ) ) {
			return (int) $translations[ $target_language ];
		}

		if ( $source_language === $target_language ) {
			return $source_id;
		}

		$new_id = self::insert_duplicate( $source, $target_language );
		if ( is_wp_error( $new_id ) ) {
			return $new_id;
		}

		pll_set_post_language( $new_id, $target_language );

		$translations[ $source_language ] = $source_id;
		$translations[ $target_language ] = $new_id;
		pll_save_post_translations( $translations );

		$saved = (array) pll_get_post_translations( $source_id );
		if ( empty( $saved[ $target_language ] ) || (int) $saved[ $target_language ] !== $new_id ) {
			wp_delete_post( $new_id, true );
			return new \WP_Error(
				'rform_polylang_link_failed',
				__( 'The Polylang translation relationship could not be saved.', 'romethemeform' )
			);
		}

		return $new_id;
	}

	private static function duplicate_wpml( \WP_Post $source, $target_language ) {
		$source_id    = $source->ID;
		$element_type = 'post_' . self::POST_TYPE;

		$details = apply_filters(
			'wpml_element_language_details',
			null,
			array(
				'element_id'   => $source_id,
				'element_type' => $element_type,
			)
		);

		if ( ! is_object( $details ) || empty( $details->language_code ) ) {
			$source_language = apply_filters( 'wpml_default_language', null );
			if ( ! $source_language ) {
				return new \WP_Error(
					'rform_wpml_default_language_missing',
					__( 'The WPML default language could not be determined.', 'romethemeform' )
				);
			}

			do_action(
				'wpml_set_element_language_details',
				array(
					'element_id'           => $source_id,
					'element_type'         => $element_type,
					'trid'                 => false,
					'language_code'        => $source_language,
					'source_language_code' => null,
				)
			);

			$details = apply_filters(
				'wpml_element_language_details',
				null,
				array(
					'element_id'   => $source_id,
					'element_type' => $element_type,
				)
			);
		}

		if ( ! is_object( $details ) || empty( $details->trid ) || empty( $details->language_code ) ) {
			return new \WP_Error(
				'rform_wpml_translation_group_missing',
				__( 'The WPML translation group could not be determined.', 'romethemeform' )
			);
		}

		$source_language = $details->language_code;
		$trid            = (int) $details->trid;

		$translations = (array) apply_filters( 'wpml_get_element_translations', array(), $trid, $element_type );
		if ( isset( $translations[ $target_language ] ) && ! empty( $translations[ $target_language ]->element_id ) ) {
			return (int) $translations[ $target_language ]->element_id;
		}

		if ( $source_language === $target_language ) {
			return $source_id;
		}

		$new_id = self::insert_duplicate( $source, $target_language );
		if ( is_wp_error( $new_id ) ) {
			return $new_id;
		}

		do_action(
			'wpml_set_element_language_details',
			array(
				'element_id'           => $new_id,
				'element_type'         => $element_type,
				'trid'                 => $trid,
				'language_code'        => $target_language,
				'source_language_code' => $source_language,
			)
		);

		$saved_details = apply_filters(
			'wpml_element_language_details',
			null,
			array(
				'element_id'   => $new_id,
				'element_type' => $element_type,
			)
		);

		if (
			! is_object( $saved_details ) ||
			empty( $saved_details->trid ) ||
			(int) $saved_details->trid !== $trid ||
			$saved_details->language_code !== $target_language
		) {
			wp_delete_post( $new_id, true );
			return new \WP_Error(
				'rform_wpml_link_failed',
				__( 'The WPML translation relationship could not be saved.', 'romethemeform' )
			);
		}

		return $new_id;
	}

	private static function insert_duplicate( \WP_Post $source, $language ) {
		$title = sprintf( '%s (%s)', $source->post_title, strtoupper( $language ) );

		$new_id = wp_insert_post(
			wp_slash(
				array(
					'post_type'      => $source->post_type,
					'post_status'    => 'draft',
					'post_title'     => $title,
					'post_content'   => $source->post_content,
					'post_excerpt'   => $source->post_excerpt,
					'post_author'    => get_current_user_id(),
					'post_parent'    => $source->post_parent,
					'menu_order'     => $source->menu_order,
					'comment_status' => $source->comment_status,
					'ping_status'    => $source->ping_status,
				)
			),
			true
		);

		if ( is_wp_error( $new_id ) ) {
			return $new_id;
		}

		self::copy_post_meta( $source->ID, $new_id );
		self::update_shortcode( $source->ID, $new_id );
		self::clear_elementor_cache();

		return $new_id;
	}

	private static function copy_post_meta( $source_id, $target_id ) {
		$metadata = get_post_meta( $source_id );

		$excluded = array(
			'_edit_lock',
			'_edit_last',
			'_wp_old_slug',
			'_wp_trash_meta_status',
			'_wp_trash_meta_time',
			'_elementor_css',
			'_elementor_element_cache',
			'_elementor_page_settings',
			'rtform_shortcode',
		);

		foreach ( $metadata as $key => $values ) {
			if ( in_array( $key, $excluded, true ) ) {
				continue;
			}
			if ( 0 === strpos( $key, '_icl_' ) || 0 === strpos( $key, '_wpml_' ) ) {
				continue;
			}

			delete_post_meta( $target_id, $key );
			foreach ( $values as $value ) {
				add_post_meta( $target_id, $key, $value );
			}
		}

		self::copy_elementor_page_settings( $source_id, $target_id );
		clean_post_cache( $target_id );
	}

	private static function copy_elementor_page_settings( $source_id, $target_id ) {
		$settings = maybe_unserialize( get_post_meta( $source_id, '_elementor_page_settings', true ) );

		if ( is_string( $settings ) && '' !== $settings ) {
			$decoded = json_decode( $settings, true );
			if ( JSON_ERROR_NONE === json_last_error() && is_array( $decoded ) ) {
				$settings = $decoded;
			}
		}

		if ( ! is_array( $settings ) ) {
			$settings = array();
		}

		update_post_meta( $target_id, '_elementor_page_settings', $settings );
	}

	private static function update_shortcode( $source_id, $target_id ) {
		$source_shortcode = (string) get_post_meta( $source_id, 'rtform_shortcode', true );

		if ( $source_shortcode && preg_match( '/form_id\s*=\s*["\']?\d+["\']?/i', $source_shortcode ) ) {
			$shortcode = preg_replace_callback(
				'/(form_id\s*=\s*["\']?)\d+(["\']?)/i',
				function ( $matches ) use ( $target_id ) {
					return $matches[1] . $target_id . $matches[2];
				},
				$source_shortcode,
				1
			);
		} else {
			$shortcode = '[rform form_id=' . $target_id . ']';
		}

		update_post_meta( $target_id, 'rtform_shortcode', $shortcode );
	}

	private static function clear_elementor_cache() {
		if (
			class_exists( '\Elementor\Plugin' ) &&
			isset( \Elementor\Plugin::$instance->files_manager ) &&
			method_exists( \Elementor\Plugin::$instance->files_manager, 'clear_cache' )
		) {
			\Elementor\Plugin::$instance->files_manager->clear_cache();
		}
	}

	private static function fail( $message ) {
		wp_die(
			esc_html( $message ),
			esc_html__( 'Unable to duplicate form', 'romethemeform' ),
			array( 'back_link' => true )
		);
	}
}
