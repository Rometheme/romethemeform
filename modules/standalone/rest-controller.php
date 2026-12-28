<?php

namespace RomethemeForm\Standalone;

defined( 'ABSPATH' ) || exit;

use WP_Error;
use WP_Post;
use WP_REST_Request;

/**
 * REST API controller for standalone RTMForm dashboard (rform/v1).
 * Mirrors RTMKit Dashboard Forms, Entries, and Settings endpoints.
 */
final class Rest_Controller {

	const NAMESPACE_V1         = 'rform/v1';
	const PLACEMENTS_TRANSIENT = 'rform_standalone_placements_v1';

	public function register() {
		add_action( 'rest_api_init', array( $this, 'register_routes' ) );
	}

	public static function clear_placements_cache() {
		delete_transient( self::PLACEMENTS_TRANSIENT );
	}

	public function can_manage() {
		return current_user_can( 'manage_options' );
	}

	public function register_routes() {
		$bulk_args = array(
			'action' => array(
				'type'     => 'string',
				'required' => true,
				'enum'     => array( 'publish', 'draft', 'trash', 'restore', 'delete', 'spam', 'unspam' ),
			),
			'ids'    => array(
				'type'     => 'array',
				'required' => true,
				'items'    => array( 'type' => 'integer' ),
			),
		);

		register_rest_route(
			self::NAMESPACE_V1,
			'/forms',
			array(
				'methods'             => 'GET',
				'callback'            => array( $this, 'get_forms' ),
				'permission_callback' => array( $this, 'can_manage' ),
			)
		);

		register_rest_route(
			self::NAMESPACE_V1,
			'/forms/save',
			array(
				'methods'             => 'POST',
				'callback'            => array( $this, 'save_form' ),
				'permission_callback' => array( $this, 'can_manage' ),
				'args'                => array(
					'id'       => array(
						'type'     => 'integer',
						'required' => false,
					),
					'title'    => array(
						'type'     => 'string',
						'required' => true,
					),
					'settings' => array(
						'type'     => 'object',
						'required' => true,
					),
				),
			)
		);

		register_rest_route(
			self::NAMESPACE_V1,
			'/forms/bulk',
			array(
				'methods'             => 'POST',
				'callback'            => array( $this, 'forms_bulk' ),
				'permission_callback' => array( $this, 'can_manage' ),
				'args'                => $bulk_args,
			)
		);

		register_rest_route(
			self::NAMESPACE_V1,
			'/forms/(?P<id>\d+)/export',
			array(
				'methods'             => 'GET',
				'callback'            => array( $this, 'export_form_entries' ),
				'permission_callback' => array( $this, 'can_manage' ),
			)
		);

		register_rest_route(
			self::NAMESPACE_V1,
			'/entries',
			array(
				'methods'             => 'GET',
				'callback'            => array( $this, 'get_entries' ),
				'permission_callback' => array( $this, 'can_manage' ),
			)
		);

		register_rest_route(
			self::NAMESPACE_V1,
			'/entries/export',
			array(
				'methods'             => 'GET',
				'callback'            => array( $this, 'export_all_entries' ),
				'permission_callback' => array( $this, 'can_manage' ),
				'args'                => array(
					'form' => array(
						'type'     => 'integer',
						'required' => false,
					),
				),
			)
		);

		register_rest_route(
			self::NAMESPACE_V1,
			'/entries/bulk',
			array(
				'methods'             => 'POST',
				'callback'            => array( $this, 'entries_bulk' ),
				'permission_callback' => array( $this, 'can_manage' ),
				'args'                => $bulk_args,
			)
		);

		register_rest_route(
			self::NAMESPACE_V1,
			'/entries/(?P<id>\d+)',
			array(
				'methods'             => 'GET',
				'callback'            => array( $this, 'get_entry' ),
				'permission_callback' => array( $this, 'can_manage' ),
			)
		);

		register_rest_route(
			self::NAMESPACE_V1,
			'/entries/(?P<id>\d+)/read',
			array(
				'methods'             => 'POST',
				'callback'            => array( $this, 'mark_entry_read' ),
				'permission_callback' => array( $this, 'can_manage' ),
				'args'                => array(
					'read' => array(
						'type'    => 'boolean',
						'default' => true,
					),
				),
			)
		);

		register_rest_route(
			self::NAMESPACE_V1,
			'/settings',
			array(
				array(
					'methods'             => 'GET',
					'callback'            => array( $this, 'get_settings' ),
					'permission_callback' => array( $this, 'can_manage' ),
				),
				array(
					'methods'             => 'POST',
					'callback'            => array( $this, 'save_settings' ),
					'permission_callback' => array( $this, 'can_manage' ),
					'args'                => array(
						'version' => array(
							'type'     => 'string',
							'required' => true,
							'enum'     => array( 'v2', 'v3' ),
						),
						'keys'    => array(
							'type'     => 'object',
							'required' => true,
						),
					),
				),
			)
		);
	}

	/*
	-------------------------------------------------------------------------
	 * Forms
	 * ---------------------------------------------------------------------- */

	public function get_forms() {
		global $wpdb;

		$statuses     = array( 'publish', 'draft', 'pending', 'private', 'future', 'trash' );
		$placeholders = implode( ',', array_fill( 0, count( $statuses ), '%s' ) );

        // phpcs:ignore WordPress.DB.DirectDatabaseQuery.DirectQuery, WordPress.DB.DirectDatabaseQuery.NoCaching
		$ids = array_map(
			'intval',
            // phpcs:ignore WordPress.DB.DirectDatabaseQuery.DirectQuery, WordPress.DB.DirectDatabaseQuery.NoCaching -- Direct query bypasses Polylang/WPML filters to include unassigned forms.
			$wpdb->get_col(
				$wpdb->prepare(
                    // phpcs:ignore WordPress.DB.PreparedSQL.InterpolatedNotPrepared
					"SELECT ID FROM {$wpdb->posts} WHERE post_type = %s AND post_status IN ({$placeholders}) ORDER BY post_date DESC, ID DESC",
					array_merge( array( 'romethemeform_form' ), $statuses )
				)
			)
		);

		if ( $ids ) {
			_prime_post_caches( $ids, true, true );
		}

		$posts      = array_filter( array_map( 'get_post', $ids ) );
		$counts     = $this->entry_counts();
		$placements = $this->placements();

		$langs = null;
		if ( class_exists( '\RomethemeForm\Standalone\Form_Languages' ) ) {
			try {
				$langs = Form_Languages::collect( $ids );
				if ( $langs ) {
					$hidden = Form_Languages::hidden_translation_ids(
						$langs['posts'],
						wp_list_pluck( $posts, 'post_status', 'ID' )
					);
					if ( $hidden ) {
						$posts = array_filter(
							$posts,
							function ( $post ) use ( $hidden ) {
								return ! in_array( $post->ID, $hidden, true );
							}
						);
					}
				}
			} catch ( \Throwable $e ) {
				if ( defined( 'WP_DEBUG' ) && WP_DEBUG && defined( 'WP_DEBUG_LOG' ) && WP_DEBUG_LOG ) {
					error_log( 'RTMForm standalone languages: ' . $e->getMessage() ); // phpcs:ignore WordPress.PHP.DevelopmentFunctions.error_log_error_log
				}
			}
		}

		$items = array();
		foreach ( $posts as $post ) {
			$shortcode = (string) get_post_meta( $post->ID, 'rtform_shortcode', true );
			$edit_link = (string) get_edit_post_link( $post->ID, 'raw' );

			$item = array(
				'id'           => $post->ID,
				'title'        => html_entity_decode( get_the_title( $post ), ENT_QUOTES ),
				'status'       => $post->post_status,
				'entries'      => $counts[ $post->ID ] ?? 0,
				'display'      => $placements[ $post->ID ] ?? array(),
				'shortcode'    => $shortcode ? $shortcode : '[rform form_id=' . $post->ID . ']',
				'author'       => get_the_author_meta( 'display_name', $post->post_author ),
				'editUrl'      => $edit_link,
				'elementorUrl' => $edit_link ? str_replace( 'action=edit', 'action=elementor', $edit_link ) : '',
				'settings'     => $this->settings_of( $post->ID ),
			) + $this->post_dates( $post );

			if ( $langs && isset( $langs['posts'][ $post->ID ] ) ) {
				$item['lang']         = $langs['posts'][ $post->ID ]['lang'];
				$item['translations'] = $langs['posts'][ $post->ID ]['translations'];
			}

			$items[] = $item;
		}

		$language_available = ( null !== $langs && ! empty( $langs['languages'] ) );

		$payload = apply_filters(
			'romethemeform_rest_forms_response',
			array(
				'items'              => $items,
				'language_available' => $language_available,
				'languages'          => $language_available ? $langs['languages'] : array(),
			)
		);

		return rest_ensure_response( $payload );
	}

	public function save_form( WP_REST_Request $request ) {
		$id       = absint( $request['id'] );
		$title    = sanitize_text_field( $request['title'] );
		$settings = (array) $request['settings'];

		if ( '' === $title ) {
			return new WP_Error( 'rform_invalid', __( 'Form name is required.', 'romethemeform' ), array( 'status' => 400 ) );
		}

		do_action( 'romethemeform_before_save_form', $id, $title, $settings );

		if ( $id ) {
			$post = get_post( $id );
			if ( ! $post || 'romethemeform_form' !== $post->post_type ) {
				return new WP_Error( 'rform_not_found', __( 'Form not found.', 'romethemeform' ), array( 'status' => 404 ) );
			}
			$result = wp_update_post(
				array(
					'ID'         => $id,
					'post_title' => $title,
				),
				true
			);
		} else {
			$result = wp_insert_post(
				array(
					'post_author' => get_current_user_id(),
					'post_title'  => $title,
					'post_type'   => 'romethemeform_form',
					'post_status' => 'publish',
				),
				true
			);
		}

		if ( is_wp_error( $result ) ) {
			return new WP_Error( 'rform_save_failed', $result->get_error_message(), array( 'status' => 500 ) );
		}

		$id = (int) $result;
		$this->persist_settings( $id, $settings );

		do_action( 'romethemeform_after_save_form', $id, $title, $settings );

		$data            = $this->get_forms()->get_data();
		$data['savedId'] = $id;

		return rest_ensure_response( $data );
	}

	public function forms_bulk( WP_REST_Request $request ) {
		if ( in_array( $request['action'], array( 'spam', 'unspam' ), true ) ) {
			return new WP_Error( 'rform_invalid', __( 'Forms cannot be marked as spam.', 'romethemeform' ), array( 'status' => 400 ) );
		}

		$ids       = (array) $request['ids'];
		$processed = $this->run_bulk( 'romethemeform_form', $request['action'], $ids );

		do_action( 'romethemeform_forms_bulk_action', $request['action'], $ids, $processed );

		$data              = $this->get_forms()->get_data();
		$data['processed'] = $processed;

		return rest_ensure_response( $data );
	}

	/*
	-------------------------------------------------------------------------
	 * Entries
	 * ---------------------------------------------------------------------- */

	public function get_entries() {
		$forms = array();
		foreach ( get_posts(
			array(
				'post_type'      => 'romethemeform_form',
				'post_status'    => array( 'publish', 'draft', 'trash' ),
				'posts_per_page' => -1,
				'orderby'        => 'title',
				'order'          => 'ASC',
			)
		) as $form ) {
			$forms[ $form->ID ] = html_entity_decode( get_the_title( $form ), ENT_QUOTES );
		}

		$entries = get_posts(
			array(
				'post_type'      => 'romethemeform_entry',
				'post_status'    => array( 'publish', 'private', 'draft', 'trash', Standalone::SPAM_STATUS ),
				'posts_per_page' => -1,
				'orderby'        => 'date',
				'order'          => 'DESC',
			)
		);

		$items = array();
		foreach ( $entries as $entry ) {
			$form_id = absint( get_post_meta( $entry->ID, 'rform-entri-form-id', true ) );
			$items[] = array(
				'id'        => $entry->ID,
				'title'     => html_entity_decode( get_the_title( $entry ), ENT_QUOTES ),
				'status'    => $this->entry_status( $entry ),
				'read'      => '1' === (string) get_post_meta( $entry->ID, '_rtmkit_entry_read', true ),
				'formId'    => $form_id,
				'formTitle' => $forms[ $form_id ] ?? __( '(deleted form)', 'romethemeform' ),
				'referer'   => $this->entry_referer( $entry->ID ),
			) + $this->post_dates( $entry );
		}

		$form_list = array();
		foreach ( $forms as $id => $title ) {
			$form_list[] = array(
				'id'    => $id,
				'title' => $title,
			);
		}

		$payload = apply_filters(
			'romethemeform_rest_entries_response',
			array(
				'forms' => $form_list,
				'items' => $items,
			)
		);

		return rest_ensure_response( $payload );
	}

	public function get_entry( WP_REST_Request $request ) {
		$entry = get_post( absint( $request['id'] ) );
		if ( ! $entry || 'romethemeform_entry' !== $entry->post_type ) {
			return new WP_Error( 'rform_not_found', __( 'Entry not found.', 'romethemeform' ), array( 'status' => 404 ) );
		}

		$fields = array();
		foreach ( $this->entry_values( $entry->ID ) as $key => $value ) {
			$fields[] = array(
				'key'   => (string) $key,
				'label' => ucwords( str_replace( array( '-', '_' ), ' ', (string) $key ) ),
				'value' => $this->value_text( $value ),
			);
		}

		$form_id   = absint( get_post_meta( $entry->ID, 'rform-entri-form-id', true ) );
		$timestamp = get_post_timestamp( $entry );

		return rest_ensure_response(
			array(
				'id'          => $entry->ID,
				'title'       => html_entity_decode( get_the_title( $entry ), ENT_QUOTES ),
				'status'      => $this->entry_status( $entry ),
				'read'        => '1' === (string) get_post_meta( $entry->ID, '_rtmkit_entry_read', true ),
				'formTitle'   => $form_id ? html_entity_decode( get_the_title( $form_id ), ENT_QUOTES ) : '',
				'referer'     => $this->entry_referer( $entry->ID ),
				'ip'          => (string) get_post_meta( $entry->ID, '_rtmkit_entry_ip', true ),
				'submittedAt' => $timestamp
					? sprintf(
						__( '%1$s at %2$s', 'romethemeform' ),
						wp_date( get_option( 'date_format' ), $timestamp ),
						wp_date( get_option( 'time_format' ), $timestamp )
					)
					: $entry->post_date,
				'fields'      => $fields,
			)
		);
	}

	public function mark_entry_read( WP_REST_Request $request ) {
		$entry = get_post( absint( $request['id'] ) );
		if ( ! $entry || 'romethemeform_entry' !== $entry->post_type ) {
			return new WP_Error( 'rform_not_found', __( 'Entry not found.', 'romethemeform' ), array( 'status' => 404 ) );
		}

		if ( $request['read'] ) {
			update_post_meta( $entry->ID, '_rtmkit_entry_read', '1' );
		} else {
			delete_post_meta( $entry->ID, '_rtmkit_entry_read' );
		}

		return rest_ensure_response(
			array(
				'id'   => $entry->ID,
				'read' => (bool) $request['read'],
			)
		);
	}

	public function entries_bulk( WP_REST_Request $request ) {
		$ids       = (array) $request['ids'];
		$processed = $this->run_bulk( 'romethemeform_entry', $request['action'], $ids );

		do_action( 'romethemeform_entries_bulk_action', $request['action'], $ids, $processed );

		$data              = $this->get_entries()->get_data();
		$data['processed'] = $processed;

		return rest_ensure_response( $data );
	}

	public function export_form_entries( WP_REST_Request $request ) {
		$form_id = absint( $request['id'] );
		$form    = get_post( $form_id );
		if ( ! $form || 'romethemeform_form' !== $form->post_type ) {
			return new WP_Error( 'rform_not_found', __( 'Form not found.', 'romethemeform' ), array( 'status' => 404 ) );
		}

		return rest_ensure_response(
			$this->build_csv( $form_id, sanitize_file_name( sanitize_title( $form->post_title ) . '-' . $form_id . '.csv' ) )
		);
	}

	public function export_all_entries( WP_REST_Request $request ) {
		$form_id = absint( $request['form'] );
		$name    = $form_id ? sanitize_title( get_the_title( $form_id ) ) . '-' . $form_id : 'all-submissions';

		return rest_ensure_response(
			$this->build_csv( $form_id, sanitize_file_name( $name . '-' . gmdate( 'Y-m-d' ) . '.csv' ) )
		);
	}

	/*
	-------------------------------------------------------------------------
	 * Settings (reCAPTCHA)
	 * ---------------------------------------------------------------------- */

	public function get_settings() {
		$keys = array();
		foreach ( array( 'v2', 'v3' ) as $version ) {
			$keys[ $version ] = array(
				'siteKey'   => (string) get_option( 'rform_recaptcha_site_key_' . $version, '' ),
				'secretKey' => (string) get_option( 'rform_recaptcha_secret_key_' . $version, '' ),
			);
		}

		$payload = apply_filters(
			'romethemeform_rest_settings_response',
			array(
				'version' => (string) get_option( 'rform_recaptcha_version', 'v2' ),
				'keys'    => $keys,
			)
		);

		return rest_ensure_response( $payload );
	}

	public function save_settings( WP_REST_Request $request ) {
		$keys    = (array) $request['keys'];
		$version = sanitize_text_field( $request['version'] );
		if ( ! in_array( $version, array( 'v2', 'v3' ), true ) ) {
			$version = 'v2';
		}

		do_action( 'romethemeform_before_save_settings', $version, $keys );

		foreach ( array( 'v2', 'v3' ) as $v ) {
			if ( ! isset( $keys[ $v ] ) || ! is_array( $keys[ $v ] ) ) {
				continue;
			}
			update_option( 'rform_recaptcha_site_key_' . $v, sanitize_text_field( $keys[ $v ]['siteKey'] ?? '' ) );
			update_option( 'rform_recaptcha_secret_key_' . $v, sanitize_text_field( $keys[ $v ]['secretKey'] ?? '' ) );
		}

		update_option( 'rform_recaptcha_version', $version );

		do_action( 'romethemeform_after_save_settings', $version, $keys );

		return $this->get_settings();
	}

	/*
	-------------------------------------------------------------------------
	 * Helpers
	 * ---------------------------------------------------------------------- */

	private function post_dates( WP_Post $post ) {
		return array(
			'date'       => get_the_date( 'Y/m/d h:i a', $post ),
			'month'      => get_the_date( 'Y-m', $post ),
			'monthLabel' => get_the_date( 'F Y', $post ),
		);
	}

	private function entry_counts() {
		global $wpdb;

        // phpcs:ignore WordPress.DB.DirectDatabaseQuery.DirectQuery, WordPress.DB.DirectDatabaseQuery.NoCaching
		$rows = $wpdb->get_results(
			"SELECT pm.meta_value AS form_id, COUNT(*) AS total
            FROM {$wpdb->postmeta} pm
            INNER JOIN {$wpdb->posts} p ON p.ID = pm.post_id
            WHERE pm.meta_key = 'rform-entri-form-id' AND p.post_type = 'romethemeform_entry' AND p.post_status NOT IN ('trash', 'rform_spam')
            GROUP BY pm.meta_value"
		);

		$counts = array();
		foreach ( (array) $rows as $row ) {
			$counts[ (int) $row->form_id ] = (int) $row->total;
		}

		return $counts;
	}

	private function placements() {
		$cached = get_transient( self::PLACEMENTS_TRANSIENT );
		if ( is_array( $cached ) ) {
			return $cached;
		}

		global $wpdb;
		$found = array();
		$add   = function ( $form_id, $post_id ) use ( &$found ) {
			$found[ (int) $form_id ][ (int) $post_id ] = true;
		};

        // phpcs:ignore WordPress.DB.DirectDatabaseQuery.DirectQuery, WordPress.DB.DirectDatabaseQuery.NoCaching
		$elementor = $wpdb->get_results(
			"SELECT pm.post_id, pm.meta_value
            FROM {$wpdb->postmeta} pm
            INNER JOIN {$wpdb->posts} p ON p.ID = pm.post_id
            WHERE pm.meta_key = '_elementor_data' AND pm.meta_value LIKE '%form-control%'
            AND p.post_status = 'publish' AND p.post_type NOT IN ('revision', 'romethemeform_form', 'romethemeform_entry')"
		);
		foreach ( (array) $elementor as $row ) {
			if ( preg_match_all( '/"form-control"\s*:\s*"?(\d+)"?/', $row->meta_value, $m ) ) {
				foreach ( $m[1] as $form_id ) {
					$add( $form_id, $row->post_id );
				}
			}
		}

        // phpcs:ignore WordPress.DB.DirectDatabaseQuery.DirectQuery, WordPress.DB.DirectDatabaseQuery.NoCaching
		$content = $wpdb->get_results(
			"SELECT ID, post_content FROM {$wpdb->posts}
            WHERE post_content LIKE '%[rform%' AND post_status = 'publish' AND post_type NOT IN ('revision', 'romethemeform_form')"
		);
		foreach ( (array) $content as $row ) {
			if ( preg_match_all( '/\[rform[^\]]*form_id=["\']?(\d+)/', $row->post_content, $m ) ) {
				foreach ( $m[1] as $form_id ) {
					$add( $form_id, $row->ID );
				}
			}
		}

		$placements = array();
		foreach ( $found as $form_id => $posts ) {
			foreach ( array_keys( $posts ) as $post_id ) {
				$placements[ $form_id ][] = array(
					'id'    => $post_id,
					'title' => html_entity_decode( get_the_title( $post_id ), ENT_QUOTES ),
					'url'   => (string) get_permalink( $post_id ),
				);
			}
		}

		set_transient( self::PLACEMENTS_TRANSIENT, $placements, 30 * MINUTE_IN_SECONDS );

		return $placements;
	}

	private function json_meta( $post_id, $key ) {
		$raw  = get_post_meta( $post_id, $key, true );
		$data = is_string( $raw ) ? json_decode( $raw, true ) : $raw;
		return is_array( $data ) ? $data : null;
	}

	private function settings_of( $post_id ) {
		$confirm = $this->json_meta( $post_id, 'rtform_email_confirmation' );
		$notif   = $this->json_meta( $post_id, 'rtform_email_notification' );

		return array(
			'entryTitle'     => (string) get_post_meta( $post_id, 'rtform_form_entry_title', true ),
			'successMessage' => (string) get_post_meta( $post_id, 'rtform_form_success_message', true ),
			'requireLogin'   => 'true' === (string) get_post_meta( $post_id, 'rtform_form_restricted', true ),
			'confirmation'   => array(
				'enabled' => null !== $confirm,
				'subject' => (string) ( $confirm['email_subject'] ?? '' ),
				'from'    => (string) ( $confirm['email_from'] ?? '' ),
				'replyTo' => (string) ( $confirm['email_replyto'] ?? '' ),
				'message' => rawurldecode( (string) ( $confirm['thankyou_msg'] ?? '' ) ),
			),
			'notification'   => array(
				'enabled' => null !== $notif,
				'subject' => (string) ( $notif['notif_subject'] ?? '' ),
				'to'      => (string) ( $notif['notif_email_to'] ?? '' ),
				'from'    => (string) ( $notif['notif_email_from'] ?? '' ),
				'message' => rawurldecode( (string) ( $notif['admin_note'] ?? '' ) ),
			),
		);
	}

	private function persist_settings( $id, $settings ) {
		$confirm = (array) ( $settings['confirmation'] ?? array() );
		$notif   = (array) ( $settings['notification'] ?? array() );

		update_post_meta( $id, 'rtform_form_entry_title', sanitize_text_field( $settings['entryTitle'] ?? '' ) );
		update_post_meta( $id, 'rtform_form_success_message', sanitize_text_field( $settings['successMessage'] ?? '' ) );
		update_post_meta( $id, 'rtform_form_restricted', ! empty( $settings['requireLogin'] ) ? 'true' : '' );
		if ( ! get_post_meta( $id, 'rtform_shortcode', true ) ) {
			update_post_meta( $id, 'rtform_shortcode', '[rform form_id=' . $id . ']' );
		}

		if ( ! empty( $confirm['enabled'] ) ) {
			update_post_meta(
				$id,
				'rtform_email_confirmation',
				wp_json_encode(
					array(
						'email_subject' => sanitize_text_field( $confirm['subject'] ?? '' ),
						'email_from'    => sanitize_email( $confirm['from'] ?? '' ),
						'email_replyto' => sanitize_email( $confirm['replyTo'] ?? '' ),
						'thankyou_msg'  => wp_kses_post( $confirm['message'] ?? '' ),
					)
				)
			);
		} else {
			delete_post_meta( $id, 'rtform_email_confirmation' );
		}

		if ( ! empty( $notif['enabled'] ) ) {
			update_post_meta(
				$id,
				'rtform_email_notification',
				wp_json_encode(
					array(
						'notif_subject'    => sanitize_text_field( $notif['subject'] ?? '' ),
						'notif_email_to'   => sanitize_text_field( $notif['to'] ?? '' ),
						'notif_email_from' => sanitize_email( $notif['from'] ?? '' ),
						'admin_note'       => wp_kses_post( $notif['message'] ?? '' ),
					)
				)
			);
		} else {
			delete_post_meta( $id, 'rtform_email_notification' );
		}
	}

	private function entry_values( $entry_id ) {
		$raw  = (string) get_post_meta( $entry_id, 'rform-entri-data', true );
		$data = json_decode( $raw, true );
		if ( ! is_array( $data ) ) {
			$data = json_decode( stripslashes( $raw ), true );
		}
		return is_array( $data ) ? $data : array();
	}

	private function value_text( $value ) {
		$value = $this->plain_value( $value );
		return is_array( $value ) ? $value : (string) $value;
	}

	private function plain_value( $value ) {
		if ( is_object( $value ) ) {
			$value = method_exists( $value, '__toString' )
				? (string) $value
				: get_object_vars( $value );
		}

		return is_array( $value )
			? array_map( array( $this, 'plain_value' ), $value )
			: $value;
	}

	private function entry_status( WP_Post $entry ) {
		if ( Standalone::SPAM_STATUS === $entry->post_status ) {
			return 'spam';
		}
		return 'private' === $entry->post_status ? 'publish' : $entry->post_status;
	}

	private function entry_referer( $entry_id ) {
		$page_id = absint( json_decode( (string) get_post_meta( $entry_id, 'rform-entri-referal', true ) ) );

		return $page_id
			? array(
				'id'    => $page_id,
				'title' => html_entity_decode( get_the_title( $page_id ), ENT_QUOTES ),
				'url'   => (string) get_permalink( $page_id ),
			)
			: null;
	}

	private function build_csv( $form_id, $filename ) {
		$args = array(
			'post_type'      => 'romethemeform_entry',
			'post_status'    => array( 'publish', 'private', 'draft' ),
			'posts_per_page' => -1,
			'orderby'        => 'ID',
			'order'          => 'ASC',
		);
		if ( $form_id ) {
            // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_meta_key -- Filter entries by form ID for CSV export.
			$args['meta_key'] = 'rform-entri-form-id';
            // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_meta_value -- Exact match on form ID for CSV export.
			$args['meta_value'] = (string) $form_id;
		}

		$with_form = ! $form_id;
		$columns   = array();
		$records   = array();
		foreach ( get_posts( $args ) as $entry ) {
			$values = $this->entry_values( $entry->ID );
			foreach ( array_keys( $values ) as $key ) {
				$columns[ $key ] = true;
			}
			$records[] = array( $entry, $values );
		}

		$columns = array_keys( $columns );
		$rows    = array();
		foreach ( $records as $record ) {
			list($entry, $values) = $record;
			$row                  = array( html_entity_decode( get_the_title( $entry ), ENT_QUOTES ) );
			if ( $with_form ) {
				$row[] = html_entity_decode( get_the_title( absint( get_post_meta( $entry->ID, 'rform-entri-form-id', true ) ) ), ENT_QUOTES );
			}
			$row[] = $entry->post_date;
			$row[] = (string) get_post_meta( $entry->ID, '_rtmkit_entry_ip', true );
			foreach ( $columns as $key ) {
				$val   = $this->value_text( $values[ $key ] ?? '' );
				$row[] = is_array( $val ) ? implode( ', ', $val ) : $val;
			}
			$rows[] = $row;
		}

		$headers = $with_form ? array( 'Entry', 'Form', 'Date', 'IP Address' ) : array( 'Entry', 'Date', 'IP Address' );

		return array(
			'filename' => $filename,
			'headers'  => array_merge( $headers, $columns ),
			'rows'     => $rows,
		);
	}

	private function run_bulk( $post_type, $action, $ids ) {
		$ids       = array_unique( array_filter( array_map( 'absint', (array) $ids ) ) );
		$processed = 0;

		foreach ( $ids as $id ) {
			$post = get_post( $id );
			if ( ! $post || $post_type !== $post->post_type ) {
				continue;
			}

			$is_trash = 'trash' === $post->post_status;
			$is_spam  = Standalone::SPAM_STATUS === $post->post_status;

			switch ( $action ) {
				case 'spam':
				case 'unspam':
					$target = 'spam' === $action ? Standalone::SPAM_STATUS : 'publish';
					if ( ! $is_trash && ( 'spam' === $action ) !== $is_spam && current_user_can( 'edit_post', $id ) ) {
						$result = wp_update_post(
							array(
								'ID'          => $id,
								'post_status' => $target,
							),
							true
						);
						if ( ! is_wp_error( $result ) ) {
							++$processed;
						}
					}
					break;
				case 'publish':
				case 'draft':
					if ( ! $is_trash && current_user_can( 'edit_post', $id ) ) {
						$result = wp_update_post(
							array(
								'ID'          => $id,
								'post_status' => $action,
							),
							true
						);
						if ( ! is_wp_error( $result ) ) {
							++$processed;
						}
					}
					break;
				case 'trash':
					if ( ! $is_trash && current_user_can( 'delete_post', $id ) && wp_trash_post( $id ) ) {
						++$processed;
					}
					break;
				case 'restore':
					add_filter( 'wp_untrash_post_status', 'wp_untrash_post_set_previous_status', 10, 3 );
					if ( $is_trash && current_user_can( 'delete_post', $id ) && wp_untrash_post( $id ) ) {
						++$processed;
					}
					remove_filter( 'wp_untrash_post_status', 'wp_untrash_post_set_previous_status', 10 );
					break;
				case 'delete':
					if ( $is_trash && current_user_can( 'delete_post', $id ) && wp_delete_post( $id, true ) ) {
						++$processed;
					}
					break;
			}
		}

		return $processed;
	}
}
