<?php
/**
 * Language data for RTMForm standalone dashboard (Polylang & WPML).
 */

namespace RomethemeForm\Standalone;

defined( 'ABSPATH' ) || exit;

final class Form_Languages {

	const POST_TYPE = 'romethemeform_form';

	/**
	 * Detect active multilingual provider.
	 *
	 * @return string|null 'polylang' | 'wpml' | null
	 */
	public static function provider() {
		if ( function_exists( 'pll_languages_list' ) ) {
			$enabled = function_exists( 'pll_is_translated_post_type' )
				? pll_is_translated_post_type( self::POST_TYPE )
				: (
					function_exists( 'PLL' ) &&
					PLL() &&
					PLL()->model->is_translated_post_type( self::POST_TYPE )
				);

			return $enabled ? 'polylang' : null;
		}

		if ( defined( 'ICL_SITEPRESS_VERSION' ) ) {
			$enabled = apply_filters(
				'wpml_is_translated_post_type',
				false,
				self::POST_TYPE
			);

			return $enabled ? 'wpml' : null;
		}

		return null;
	}

	/**
	 * Collect language data for forms.
	 *
	 * @param int[] $ids Form IDs.
	 * @return array|null
	 */
	public static function collect( array $ids ) {
		$provider = self::provider();
		if ( ! $provider ) {
			return null;
		}

		$ids       = array_values( array_unique( array_filter( array_map( 'absint', $ids ) ) ) );
		$languages = self::languages( $provider );

		if ( empty( $languages ) ) {
			return null;
		}

		if ( 'polylang' === $provider && $ids ) {
			update_object_term_cache( $ids, self::POST_TYPE );
		}

		$post_type  = get_post_type_object( self::POST_TYPE );
		$can_create = (
			$post_type &&
			! empty( $post_type->cap->create_posts ) &&
			current_user_can( $post_type->cap->create_posts )
		);

		$posts = array();
		foreach ( $ids as $id ) {
			$posts[ $id ] = ( 'polylang' === $provider )
				? self::polylang_row( $id, $languages, $can_create )
				: self::wpml_row( $id, $languages, $can_create );
		}

		return array(
			'languages' => $languages,
			'posts'     => $posts,
		);
	}

	/**
	 * Get active languages from Polylang or WPML.
	 *
	 * @param string $provider
	 * @return array
	 */
	private static function languages( $provider ) {
		$list = array();

		if ( 'polylang' === $provider ) {
			foreach ( PLL()->model->get_languages_list() as $lang ) {
				$list[] = array(
					'slug'   => $lang->slug,
					'name'   => $lang->name,
					'locale' => $lang->locale,
					'flag'   => $lang->flag_url,
				);
			}
			return $list;
		}

		$active = apply_filters(
			'wpml_active_languages',
			null,
			array( 'skip_missing' => 0 )
		);

		foreach ( (array) $active as $lang ) {
			if ( empty( $lang['language_code'] ) ) {
				continue;
			}
			$list[] = array(
				'slug'   => $lang['language_code'],
				'name'   => $lang['native_name'] ?? $lang['language_code'],
				'locale' => $lang['default_locale'] ?? $lang['language_code'],
				'flag'   => $lang['country_flag_url'] ?? '',
			);
		}

		return $list;
	}

	private static function duplicate_url( $post_id, $language ) {
		return Form_Duplicate_Translation::url( $post_id, $language );
	}

	private static function polylang_row( $post_id, array $languages, $can_create ) {
		$current_language = pll_get_post_language( $post_id, 'slug' );
		$source_language  = $current_language ? $current_language : pll_default_language( 'slug' );
		$translations     = (array) pll_get_post_translations( $post_id );

		if ( ! $current_language && $source_language ) {
			$translations[ $source_language ] = $post_id;
		}

		$rows = array();
		foreach ( $languages as $language ) {
			$slug           = $language['slug'];
			$translation_id = isset( $translations[ $slug ] ) ? absint( $translations[ $slug ] ) : 0;

			$edit_url = '';
			if ( $translation_id && $translation_id !== $post_id && current_user_can( 'edit_post', $translation_id ) ) {
				$edit_url = self::edit_url( $translation_id );
			}

			$add_url = '';
			if ( ! $translation_id && $can_create && current_user_can( 'edit_post', $post_id ) ) {
				$add_url = self::duplicate_url( $post_id, $slug );
			}

			$rows[] = array(
				'lang'    => $slug,
				'id'      => $translation_id ?: null,
				'editUrl' => $edit_url,
				'addUrl'  => $add_url,
			);
		}

		return array(
			'lang'         => $source_language ?: null,
			'translations' => $rows,
		);
	}

	private static function wpml_row( $post_id, array $languages, $can_create ) {
		$element_type = 'post_' . self::POST_TYPE;
		$details      = apply_filters(
			'wpml_element_language_details',
			null,
			array(
				'element_id'   => $post_id,
				'element_type' => $element_type,
			)
		);

		$current_language = ( is_object( $details ) && ! empty( $details->language_code ) )
			? $details->language_code
			: null;
		$source_language  = $current_language
			? $current_language
			: apply_filters( 'wpml_default_language', null );
		$trid             = ( is_object( $details ) && ! empty( $details->trid ) )
			? (int) $details->trid
			: 0;

		$translations = $trid
			? (array) apply_filters( 'wpml_get_element_translations', array(), $trid, $element_type )
			: array();

		if ( ! $current_language && $source_language ) {
			$translations[ $source_language ] = (object) array( 'element_id' => $post_id );
		}

		$rows = array();
		foreach ( $languages as $language ) {
			$slug           = $language['slug'];
			$translation_id = ( isset( $translations[ $slug ] ) && ! empty( $translations[ $slug ]->element_id ) )
				? absint( $translations[ $slug ]->element_id )
				: 0;

			$edit_url = '';
			if ( $translation_id && $translation_id !== $post_id && current_user_can( 'edit_post', $translation_id ) ) {
				$edit_url = self::edit_url( $translation_id );
			}

			$add_url = '';
			if ( ! $translation_id && $can_create && current_user_can( 'edit_post', $post_id ) ) {
				$add_url = self::duplicate_url( $post_id, $slug );
			}

			$rows[] = array(
				'lang'    => $slug,
				'id'      => $translation_id ?: null,
				'editUrl' => $edit_url,
				'addUrl'  => $add_url,
			);
		}

		return array(
			'lang'         => $source_language ?: null,
			'translations' => $rows,
		);
	}

	private static function default_language( $provider ) {
		if ( 'polylang' === $provider ) {
			$slug = pll_default_language( 'slug' );
			return $slug ? $slug : null;
		}

		$slug = apply_filters( 'wpml_default_language', null );
		return $slug ? $slug : null;
	}

	/**
	 * IDs of forms that must be hidden because they are translations of another form.
	 * Each translation group keeps one row (default language when present, else lowest ID).
	 * Trashed forms are not grouped.
	 *
	 * @param array $rows
	 * @param array $statuses
	 * @return int[]
	 */
	public static function hidden_translation_ids( array $rows, array $statuses ) {
		$provider = self::provider();
		if ( ! $provider ) {
			return array();
		}

		$default = self::default_language( $provider );
		$groups  = array();

		foreach ( $rows as $id => $row ) {
			$id = (int) $id;
			if ( ! isset( $statuses[ $id ] ) || 'trash' === $statuses[ $id ] ) {
				continue;
			}

			$members = array( $id );
			foreach ( (array) $row['translations'] as $translation ) {
				$tid = isset( $translation['id'] ) ? (int) $translation['id'] : 0;
				if ( $tid && isset( $statuses[ $tid ] ) && 'trash' !== $statuses[ $tid ] ) {
					$members[] = $tid;
				}
			}

			$groups[ min( $members ) ][ $id ] = isset( $row['lang'] ) ? $row['lang'] : null;
		}

		$hidden = array();
		foreach ( $groups as $members ) {
			if ( count( $members ) < 2 ) {
				continue;
			}

			$keep = $default ? array_search( $default, $members, true ) : false;
			if ( false === $keep ) {
				$keep = min( array_keys( $members ) );
			}

			foreach ( array_keys( $members ) as $member_id ) {
				if ( $member_id !== $keep ) {
					$hidden[] = $member_id;
				}
			}
		}

		return $hidden;
	}

	private static function edit_url( $post_id ) {
		if ( class_exists( '\Elementor\Plugin' ) && \Elementor\Plugin::$instance->documents ) {
			$document = \Elementor\Plugin::$instance->documents->get( $post_id );
			if ( $document ) {
				return $document->get_edit_url();
			}
		}

		return (string) get_edit_post_link( $post_id, 'raw' );
	}
}
