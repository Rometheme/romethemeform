<?php
/**
 * RTMForm Pro - Submission Detail View
 *
 * Drop-in view for displaying stored form submissions with widget-aware output.
 * Supported special renderers:
 * - File Upload
 * - Google Map Location
 * - Advanced Selection (Choose widget)
 * - Rating
 * - Calendar (single date / date range)
 * - Multi-Select
 * - Simple Repeater
 *
 * Unknown fields are rendered through a safe generic fallback so their values
 * are not silently omitted.
 *
 * @package RTMFormPro
 */

defined( 'ABSPATH' ) || exit;

// phpcs:ignore WordPress.Security.NonceVerification.Missing -- Legacy admin submission detail view (read-only).
$entry_id = isset( $_POST['entries_id'] ) ? absint( wp_unslash( $_POST['entries_id'] ) ) : 0;

$entry = $entry_id ? get_post( $entry_id ) : null;

if ( ! $entry instanceof WP_Post ) {
	wp_die( esc_html__( 'The requested submission could not be found.', 'romethemeform' ) );
}

$raw_data = get_post_meta( $entry_id, 'rform-entri-data', true );
$datas    = is_array( $raw_data )
	? $raw_data
	: ( is_string( $raw_data ) ? json_decode( $raw_data, true ) : array() );

if ( ! is_array( $datas ) ) {
	$datas = array();
}

$form_id   = absint( get_post_meta( $entry_id, 'rform-entri-form-id', true ) );
$form_name = $form_id ? get_the_title( $form_id ) : '';
$form_name = is_string( $form_name ) ? $form_name : '';

$page_id    = absint( get_post_meta( $entry_id, 'rform-entri-referal', true ) );
$page_url   = $page_id ? get_permalink( $page_id ) : '';
$page_title = $page_id ? get_the_title( $page_id ) : '';
$page_title = is_string( $page_title ) ? $page_title : '';

/**
 * Resolve the Elementor widget settings belonging to this form.
 *
 * This lets the detail view use the field labels and option labels configured
 * when the form was built, instead of exposing raw submitted values only.
 *
 * @param int $form_id Form post ID.
 * @return array{fields: array<string, array<string, mixed>>, options: array<string, array<string, array<string, mixed>>>}
 */
$rtm_get_form_field_map = static function ( int $form_id ): array {
	$result = array(
		'fields'  => array(),
		'options' => array(),
	);

	if ( ! $form_id ) {
		return $result;
	}

	$elementor_data = get_post_meta( $form_id, '_elementor_data', true );

	if ( is_string( $elementor_data ) ) {
		$elementor_data = json_decode( $elementor_data, true );
	}

	if ( ! is_array( $elementor_data ) ) {
		return $result;
	}

	$add_options = static function ( string $field_name, array $settings, string $source ) use ( &$result ): void {
		$rows = array();

		if ( $source === 'advanced_selection' ) {
			$rows = is_array( $settings['custom_options'] ?? null )
				? $settings['custom_options']
				: array();
		} elseif ( $source === 'multi_select' ) {
			$rows = is_array( $settings['manual_options'] ?? null )
				? $settings['manual_options']
				: ( is_array( $settings['options'] ?? null ) ? $settings['options'] : array() );
		}

		foreach ( $rows as $row ) {
			if ( ! is_array( $row ) ) {
				continue;
			}

			$title = sanitize_text_field(
				(string) (
				$row['option_title']
				?? $row['option_label']
				?? $row['label']
				?? $row['title']
				?? ''
				)
			);

			$value = sanitize_text_field(
				(string) (
				$row['option_value']
				?? $row['value']
				?? ''
				)
			);

			if ( $value === '' && $title !== '' ) {
				$value = sanitize_title( $title );
			}

			if ( $value === '' ) {
				continue;
			}

			$image_data = is_array( $row['option_image'] ?? null )
				? $row['option_image']
				: ( is_array( $row['image'] ?? null ) ? $row['image'] : array() );

			$image_id  = absint( $image_data['id'] ?? 0 );
			$image_url = $image_id
				? wp_get_attachment_image_url( $image_id, 'medium' )
				: (string) ( $image_data['url'] ?? '' );

			$result['options'][ $field_name ][ $value ] = array(
				'title'       => $title !== '' ? $title : $value,
				'description' => sanitize_textarea_field(
					(string) (
					$row['option_description']
					?? $row['description']
					?? ''
					)
				),
				'image'       => ( $settings['show_image'] ?? '' ) === 'yes' && $image_url
					? esc_url_raw( $image_url )
					: '',
			);
		}
	};

	$walk_elements = null;
	$walk_elements = static function ( array $elements ) use ( &$walk_elements, &$result, $add_options ): void {
		foreach ( $elements as $element ) {
			if ( ! is_array( $element ) ) {
				continue;
			}

			$widget_type = sanitize_key( (string) ( $element['widgetType'] ?? '' ) );
			$settings    = is_array( $element['settings'] ?? null )
				? $element['settings']
				: array();

			$field_name = '';
			$field_type = '';
			$label      = '';

			if ( strpos( $widget_type, 'google_map_location' ) !== false ) {
				$field_name = sanitize_key( (string) ( $settings['field_name'] ?? 'rform-location' ) );
				$field_type = 'google_map_location';
				$label      = (string) ( $settings['label'] ?? __( 'Location', 'romethemeform' ) );
			} elseif ( strpos( $widget_type, 'calendar' ) !== false ) {
				$field_name = sanitize_key( (string) ( $settings['name_input'] ?? 'rform-calendar' ) );
				$field_type = 'calendar';
				$label      = (string) ( $settings['label_text'] ?? __( 'Select Date', 'romethemeform' ) );
			} elseif ( strpos( $widget_type, 'rating' ) !== false ) {
				$field_name = sanitize_key( (string) ( $settings['name_input'] ?? 'rform-rating' ) );
				$field_type = 'rating';
				$label      = (string) ( $settings['label_text'] ?? __( 'Your Rating', 'romethemeform' ) );
			} elseif ( strpos( $widget_type, 'phone' ) !== false || strpos( $widget_type, 'mobile' ) !== false ) {
				$field_name = sanitize_key( (string) ( $settings['name_input'] ?? $settings['field_name'] ?? 'rform-phone' ) );
				$field_type = 'phone';
				$label      = (string) ( $settings['label_text'] ?? $settings['label'] ?? __( 'Phone Number', 'romethemeform' ) );
			} elseif ( strpos( $widget_type, 'choose' ) !== false || strpos( $widget_type, 'advanced_selection' ) !== false ) {
				$field_name = sanitize_key( (string) ( $settings['name_input'] ?? 'rform-choose' ) );
				$field_type = 'advanced_selection';
				$label      = (string) ( $settings['label_text'] ?? __( 'Choose Item', 'romethemeform' ) );
				$add_options( $field_name, $settings, $field_type );
			} elseif ( strpos( $widget_type, 'multiselect' ) !== false || strpos( $widget_type, 'multi_select' ) !== false ) {
				$field_name = sanitize_key( (string) ( $settings['field_name'] ?? 'rform-multiselect' ) );
				$field_type = 'multi_select';
				$label      = (string) ( $settings['label'] ?? __( 'Select Options', 'romethemeform' ) );
				$add_options( $field_name, $settings, $field_type );
			} elseif ( strpos( $widget_type, 'simple_repeater' ) !== false || strpos( $widget_type, 'repeater' ) !== false ) {
				$field_name = sanitize_key( (string) ( $settings['name_input'] ?? 'rform-repeater' ) );
				$field_type = 'repeater';
				$label      = (string) ( $settings['label_text'] ?? __( 'Items', 'romethemeform' ) );

				$sub_fields = array();
				foreach ( ( $settings['repeater_fields'] ?? array() ) as $sub_field ) {
					if ( ! is_array( $sub_field ) ) {
						continue;
					}

					$sub_name = sanitize_key( (string) ( $sub_field['field_name'] ?? '' ) );
					if ( $sub_name === '' ) {
						continue;
					}

					$sub_fields[ $sub_name ] = array(
						'label' => sanitize_text_field( (string) ( $sub_field['field_label'] ?? $sub_name ) ),
						'type'  => sanitize_key( (string) ( $sub_field['field_type'] ?? 'text' ) ),
					);
				}

				$result['fields'][ $field_name ]['sub_fields'] = $sub_fields;
			} elseif ( strpos( $widget_type, 'range_slider' ) !== false ) {
				$field_name = sanitize_key( (string) ( $settings['name_input'] ?? 'rform-range' ) );
				$field_type = 'range_slider';
				$label      = (string) ( $settings['label_text'] ?? __( 'Range Slider', 'romethemeform' ) );
			} elseif ( strpos( $widget_type, 'signature' ) !== false ) {
				$field_name = sanitize_key( (string) ( $settings['name_input'] ?? 'rform-signature' ) );
				$field_type = 'signature';
				$label      = (string) ( $settings['label_text'] ?? __( 'Signature', 'romethemeform' ) );
			} elseif ( strpos( $widget_type, 'color_picker' ) !== false ) {
				$field_name = sanitize_key( (string) ( $settings['name_input'] ?? 'rform-color' ) );
				$field_type = 'color_picker';
				$label      = (string) ( $settings['label_text'] ?? __( 'Color', 'romethemeform' ) );
			} elseif ( strpos( $widget_type, 'rtmformpro_switch' ) !== false || $widget_type === 'switch' ) {
				$field_name = sanitize_key( (string) ( $settings['name_input'] ?? 'rform-switch' ) );
				$field_type = 'switch';
				$label      = (string) ( $settings['label_text'] ?? __( 'Switch', 'romethemeform' ) );
			}

			if ( $field_name !== '' && $field_type !== '' ) {
				$field_meta = array(
					'type'  => $field_type,
					'label' => sanitize_text_field( $label ),
				);

				if ( $field_type === 'rating' ) {
					$field_meta['scale'] = (int) ( $settings['rating_scale'] ?? 5 ) === 10 ? 10 : 5;
					$field_meta['icon']  = is_array( $settings['rating_icon'] ?? null )
						? $settings['rating_icon']
						: array();
				} elseif ( $field_type === 'range_slider' ) {
					$field_meta['prefix']             = preg_replace( '/[\x00-\x1F\x7F]/u', '', wp_strip_all_tags( (string) ( $settings['value_prefix'] ?? '' ) ) ) ?? '';
					$field_meta['suffix']             = preg_replace( '/[\x00-\x1F\x7F]/u', '', wp_strip_all_tags( (string) ( $settings['value_suffix'] ?? '' ) ) ) ?? '';
					$field_meta['thousand_separator'] = ( $settings['thousand_separator'] ?? '' ) === 'yes';
				} elseif ( $field_type === 'color_picker' ) {
					$swatch_map = array();
					foreach ( ( $settings['color_swatches'] ?? array() ) as $sw ) {
						if ( ! is_array( $sw ) || empty( $sw['swatch_color'] ) ) {
							continue;
						}
						$hex_key  = strtoupper( trim( sanitize_text_field( (string) $sw['swatch_color'] ) ) );
						$sw_label = sanitize_text_field( (string) ( $sw['swatch_label'] ?? '' ) );
						if ( $sw_label !== '' && preg_match( '/^#(?:[0-9A-F]{3}|[0-9A-F]{6})$/', $hex_key ) ) {
							$swatch_map[ $hex_key ] = $sw_label;
						}
					}
					$field_meta['swatches'] = $swatch_map;
				} elseif ( $field_type === 'switch' ) {
					$field_meta['value_on']  = sanitize_text_field( (string) ( $settings['value_on'] ?? 'Yes' ) );
					$field_meta['value_off'] = sanitize_text_field( (string) ( $settings['value_off'] ?? 'No' ) );
					$field_meta['label_on']  = sanitize_text_field( (string) ( $settings['label_on'] ?? '' ) );
					$field_meta['label_off'] = sanitize_text_field( (string) ( $settings['label_off'] ?? '' ) );
				}

				$result['fields'][ $field_name ] = array_merge(
					$result['fields'][ $field_name ] ?? array(),
					$field_meta
				);
			}

			if ( ! empty( $element['elements'] ) && is_array( $element['elements'] ) ) {
				$walk_elements( $element['elements'] );
			}
		}
	};

	$walk_elements( $elementor_data );

	return $result;
};

$field_map     = $rtm_get_form_field_map( $form_id );
$field_meta    = $field_map['fields'];
$field_options = $field_map['options'];

/**
 * Normalize flattened Google Map Location submission fields.
 *
 * Converts fields such as:
 * rform-location[address]
 * rform-location[latitude]
 * rform-location[longitude]
 *
 * Into one associative location object.
 *
 * @param array $submission Stored submission data.
 * @param array $field_meta Form field metadata.
 * @return array
 */
$rtm_normalize_location_fields = static function ( array $submission, array $field_meta ): array {
	$normalized      = array();
	$location_groups = array();

	$location_parts = array(
		'address',
		'latitude',
		'longitude',
		'place_id',
		'country',
		'province',
		'city',
		'postal_code',
	);

	foreach ( $submission as $key => $value ) {
		$raw_key = (string) $key;

		if (
			preg_match(
				'/^(.+)\[(address|latitude|longitude|place_id|country|province|city|postal_code)\]$/i',
				$raw_key,
				$matches
			)
		) {
			$base_key = sanitize_key( $matches[1] );
			$part     = strtolower( $matches[2] );

			if (
				$base_key !== ''
				&& in_array( $part, $location_parts, true )
			) {
				$location_groups[ $base_key ][ $part ] = $value;
				continue;
			}
		}

		// Preserve all unrelated submission fields.
		$normalized[ $key ] = $value;
	}

	foreach ( $location_groups as $field_key => $location ) {
		$meta = $field_meta[ $field_key ] ?? array();

		$is_map_widget = ( $meta['type'] ?? '' ) === 'google_map_location';

		$has_coordinates = isset(
			$location['latitude'],
			$location['longitude']
		) && is_numeric( $location['latitude'] )
			&& is_numeric( $location['longitude'] );

		/*
		 * Recognize the field either through Elementor widget metadata
		 * or through its latitude + longitude submission structure.
		 */
		if ( $is_map_widget || $has_coordinates ) {
			$normalized[ $field_key ] = $location;
			continue;
		}

		/*
		 * If it is not a recognized map field, restore the original
		 * keys rather than silently discarding submitted data.
		 */
		foreach ( $location as $part => $part_value ) {
			$normalized[ $field_key . '[' . $part . ']' ] = $part_value;
		}
	}

	return $normalized;
};

// Normalize before rendering the submission table.
$datas = $rtm_normalize_location_fields( $datas, $field_meta );

/**
 * Normalize flattened Dual Range Slider fields (field[min] & field[max])
 * into a single associative min/max pair.
 */
$rtm_normalize_range_fields = static function ( array $submission, array $field_meta ): array {
	$normalized   = array();
	$range_groups = array();

	foreach ( $submission as $key => $value ) {
		$raw_key = (string) $key;
		if ( preg_match( '/^(.+)\[(min|max)\]$/i', $raw_key, $matches ) ) {
			$base_key = sanitize_key( $matches[1] );
			$part     = strtolower( $matches[2] );
			if ( $base_key !== '' ) {
				$range_groups[ $base_key ][ $part ] = $value;
				continue;
			}
		}
		$normalized[ $key ] = $value;
	}

	foreach ( $range_groups as $field_key => $pair ) {
		$meta            = $field_meta[ $field_key ] ?? array();
		$is_range_widget = ( $meta['type'] ?? '' ) === 'range_slider';
		$has_both        = isset( $pair['min'], $pair['max'] ) && is_numeric( $pair['min'] ) && is_numeric( $pair['max'] );

		if ( $is_range_widget || $has_both ) {
			$normalized[ $field_key ] = $pair;
			continue;
		}

		foreach ( $pair as $part => $part_value ) {
			$normalized[ $field_key . '[' . $part . ']' ] = $part_value;
		}
	}

	return $normalized;
};

$datas = $rtm_normalize_range_fields( $datas, $field_meta );

/**
 * Check whether an array is a sequential list.
 *
 * @param array<mixed> $value Value to inspect.
 * @return bool
 */
$rtm_is_list = static function ( array $value ): bool {
	$expected_key = 0;

	foreach ( $value as $key => $_item ) {
		if ( $key !== $expected_key ) {
			return false;
		}
		++$expected_key;
	}

	return true;
};

/**
 * Check whether an array represents one uploaded file.
 *
 * @param mixed $value Value to inspect.
 * @return bool
 */
$rtm_is_file_meta = static function ( $value ): bool {
	return is_array( $value ) && (
		array_key_exists( 'attachment_id', $value )
		|| array_key_exists( 'file_name', $value )
		|| array_key_exists( 'url', $value )
	);
};

/**
 * Render one or more uploaded files.
 *
 * @param mixed $value Stored file value.
 * @return void
 */
$rtm_render_files = static function ( $value ) use ( $rtm_is_file_meta ): void {
	$files = array();

	if ( $rtm_is_file_meta( $value ) ) {
		$files[] = $value;
	} elseif ( is_array( $value ) ) {
		foreach ( $value as $item ) {
			if ( $rtm_is_file_meta( $item ) ) {
				$files[] = $item;
			}
		}
	}

	if ( ! $files ) {
		echo '<span class="rtm-submission-empty">&mdash;</span>';
		return;
	}

	echo '<div class="rtm-submission-files">';

	foreach ( $files as $file ) {
		$attachment_id = absint( $file['attachment_id'] ?? 0 );
		$file_name     = sanitize_file_name( (string) ( $file['file_name'] ?? '' ) );
		$field_name    = sanitize_key( (string) ( $file['field_name'] ?? '' ) );
		$mime_type     = sanitize_mime_type( (string) ( $file['mime_type'] ?? '' ) );
		$file_size     = absint( $file['file_size'] ?? 0 );

		$file_url = $attachment_id ? wp_get_attachment_url( $attachment_id ) : '';
		if ( ! $file_url && ! empty( $file['url'] ) ) {
			$file_url = esc_url_raw( (string) $file['url'] );
		}

		if ( $file_name === '' && $attachment_id ) {
			$attached_file = get_attached_file( $attachment_id );
			if ( $attached_file ) {
				$file_name = wp_basename( $attached_file );
			}
		}

		if ( $file_name === '' && $file_url ) {
			$file_name = wp_basename( (string) wp_parse_url( $file_url, PHP_URL_PATH ) );
		}

		if ( $file_name === '' ) {
			$file_name = __( 'Unnamed file', 'romethemeform' );
		}

		if ( $mime_type === '' && $attachment_id ) {
			$mime_type = (string) ( get_post_mime_type( $attachment_id ) ?: '' );
		}

		$is_image       = $file_url && strpos( $mime_type, 'image/' ) === 0;
		$formatted_size = $file_size > 0 ? size_format( $file_size, 2 ) : '';
		?>
		<div class="rtm-submission-file">
			<?php if ( $is_image ) : ?>
				<a class="rtm-submission-file__preview" href="<?php echo esc_url( $file_url ); ?>" target="_blank"
					rel="noopener noreferrer" title="<?php echo esc_attr( $file_name ); ?>">
					<img src="<?php echo esc_url( $file_url ); ?>" alt="<?php echo esc_attr( $file_name ); ?>" loading="lazy">
				</a>
			<?php else : ?>
				<div class="rtm-submission-file__icon" aria-hidden="true">
					<i class="fa-regular fa-file"></i>
				</div>
			<?php endif; ?>

			<div class="rtm-submission-file__details">
				<div class="rtm-submission-file__name">
					<?php if ( $file_url ) : ?>
						<a href="<?php echo esc_url( $file_url ); ?>" target="_blank" rel="noopener noreferrer">
							<?php echo esc_html( $file_name ); ?>
						</a>
					<?php else : ?>
						<?php echo esc_html( $file_name ); ?>
					<?php endif; ?>
				</div>

				<div class="rtm-submission-file__meta">
					<?php if ( $field_name !== '' ) : ?>
						<span>
						<?php
							/* translators: %s: Form field name */
							echo esc_html( sprintf( __( 'Field: %s', 'romethemeform' ), $field_name ) );
						?>
						</span>
					<?php endif; ?>
					<?php if ( $mime_type !== '' ) : ?>
						<span><?php echo esc_html( $mime_type ); ?></span>
					<?php endif; ?>
					<?php if ( $formatted_size !== '' ) : ?>
						<span><?php echo esc_html( $formatted_size ); ?></span>
					<?php endif; ?>
					<?php if ( $attachment_id ) : ?>
						<span>
						<?php
							/* translators: %d: WordPress attachment ID */
							echo esc_html( sprintf( __( 'Attachment ID: %d', 'romethemeform' ), $attachment_id ) );
						?>
						</span>
					<?php endif; ?>
				</div>
			</div>
		</div>
		<?php
	}

	echo '</div>';
};

/**
 * Render a Google Map Location submission.
 *
 * The map is plotted only when the stored latitude and longitude are valid.
 * Address-only or incomplete legacy values remain readable without a broken map.
 *
 * @param mixed $value Stored location object.
 * @return void
 */
$rtm_render_map = static function ( $value ): void {
	if ( ! is_array( $value ) ) {
		echo '<span class="rtm-submission-empty">&mdash;</span>';
		return;
	}

	$address       = sanitize_text_field( (string) ( $value['address'] ?? '' ) );
	$latitude_raw  = trim( (string) ( $value['latitude'] ?? '' ) );
	$longitude_raw = trim( (string) ( $value['longitude'] ?? '' ) );
	$latitude      = $latitude_raw !== '' && is_numeric( $latitude_raw ) ? (float) $latitude_raw : null;
	$longitude     = $longitude_raw !== '' && is_numeric( $longitude_raw ) ? (float) $longitude_raw : null;

	$has_coordinates = $latitude !== null
		&& $longitude !== null
		&& $latitude >= -90 && $latitude <= 90
		&& $longitude >= -180 && $longitude <= 180;

	$map_query = '';
	if ( $has_coordinates ) {
		$lat_text  = rtrim( rtrim( sprintf( '%.8F', $latitude ), '0' ), '.' );
		$lng_text  = rtrim( rtrim( sprintf( '%.8F', $longitude ), '0' ), '.' );
		$map_query = $lat_text . ',' . $lng_text;
	}

	$details = array(
		__( 'Country', 'romethemeform' )     => (string) ( $value['country'] ?? '' ),
		__( 'Province', 'romethemeform' )    => (string) ( $value['province'] ?? '' ),
		__( 'City', 'romethemeform' )        => (string) ( $value['city'] ?? '' ),
		__( 'Postal Code', 'romethemeform' ) => (string) ( $value['postal_code'] ?? '' ),
	);
	?>
	<div class="rtm-submission-map">
		<?php if ( $address !== '' ) : ?>
			<div class="rtm-submission-map__address">
				<i class="fa-solid fa-location-dot" aria-hidden="true"></i>
				<span><?php echo esc_html( $address ); ?></span>
			</div>
		<?php endif; ?>

		<?php if ( $has_coordinates ) : ?>
			<div class="rtm-submission-map__frame">
				<iframe
					src="https://maps.google.com/maps?q=<?php echo esc_attr( rawurlencode( $map_query ) ); ?>&amp;z=15&amp;output=embed"
					loading="lazy" referrerpolicy="no-referrer-when-downgrade"
					title="<?php echo esc_attr( $address !== '' ? $address : __( 'Submitted location', 'romethemeform' ) ); ?>"
					allowfullscreen>
				</iframe>
			</div>
			<div class="rtm-submission-map__footer">
				<span class="rtm-submission-map__coordinates">
					<?php echo esc_html( $map_query ); ?>
				</span>
				<a href="https://www.google.com/maps/search/?api=1&amp;query=<?php echo esc_attr( rawurlencode( $map_query ) ); ?>"
					target="_blank" rel="noopener noreferrer">
					<?php esc_html_e( 'Open in Google Maps', 'romethemeform' ); ?>
					<i class="fa-solid fa-arrow-up-right-from-square" aria-hidden="true"></i>
				</a>
			</div>
		<?php else : ?>
			<div class="rtm-submission-map__notice">
				<?php esc_html_e( 'No valid coordinates were stored for this location.', 'romethemeform' ); ?>
			</div>
		<?php endif; ?>

		<?php if ( ! empty( $value['place_id'] ) ) : ?>
			<div class="rtm-submission-map__place-id">
				<?php
				/* translators: %s: Google Maps Place ID */
				echo esc_html( sprintf( __( 'Place ID: %s', 'romethemeform' ), sanitize_text_field( (string) $value['place_id'] ) ) );
				?>
			</div>
		<?php endif; ?>

		<?php
		$visible_details = array_filter(
			$details,
			static function ( $detail ) {
				return trim( (string) $detail ) !== '';
			}
		);
		?>
		<?php if ( $visible_details ) : ?>
			<div class="rtm-submission-map__details">
				<?php foreach ( $visible_details as $detail_label => $detail_value ) : ?>
					<div class="rtm-submission-map__detail">
						<span><?php echo esc_html( $detail_label ); ?></span>
						<strong><?php echo esc_html( $detail_value ); ?></strong>
					</div>
				<?php endforeach; ?>
			</div>
		<?php endif; ?>
	</div>
	<?php
};

/**
 * Render a date in the site's date format, preserving invalid legacy values.
 *
 * @param mixed $value Date value.
 * @return string
 */
$rtm_format_date = static function ( $value ): string {
	if ( ! is_scalar( $value ) ) {
		return '';
	}

	$date_value = trim( (string) $value );
	if ( $date_value === '' ) {
		return '';
	}

	$timestamp = strtotime( $date_value );
	if ( $timestamp === false ) {
		return $date_value;
	}

	return date_i18n( get_option( 'date_format' ), $timestamp );
};

/**
 * Render generic scalar, list, and associative values safely.
 *
 * @param mixed $value Submitted value.
 * @param int   $depth Current nesting depth.
 * @return void
 */
$rtm_render_generic = null;
$rtm_render_generic = static function ( $value, int $depth = 0 ) use ( &$rtm_render_generic, $rtm_is_list ): void {
	if ( $value === null || $value === '' ) {
		echo '<span class="rtm-submission-empty">&mdash;</span>';
		return;
	}

	if ( is_bool( $value ) ) {
		echo '<span class="rtm-submission-text">' . esc_html( $value ? __( 'Yes', 'romethemeform' ) : __( 'No', 'romethemeform' ) ) . '</span>';
		return;
	}

	if ( is_scalar( $value ) ) {
		echo '<span class="rtm-submission-text">' . esc_html( (string) $value ) . '</span>';
		return;
	}

	if ( ! is_array( $value ) || $depth > 4 ) {
		echo '<span class="rtm-submission-empty">&mdash;</span>';
		return;
	}

	if ( $value === array() ) {
		echo '<span class="rtm-submission-empty">&mdash;</span>';
		return;
	}

	if ( $rtm_is_list( $value ) ) {
		echo '<div class="rtm-submission-chips">';
		foreach ( $value as $item ) {
			if ( is_array( $item ) ) {
				echo '<div class="rtm-submission-nested-value">';
				$rtm_render_generic( $item, $depth + 1 );
				echo '</div>';
				continue;
			}

			if ( $item === null || $item === '' ) {
				continue;
			}
			echo '<span class="rtm-submission-chip">' . esc_html( is_bool( $item ) ? ( $item ? __( 'Yes', 'romethemeform' ) : __( 'No', 'romethemeform' ) ) : (string) $item ) . '</span>';
		}
		echo '</div>';
		return;
	}

	echo '<div class="rtm-submission-object">';
	foreach ( $value as $nested_key => $nested_value ) {
		$nested_label = ucwords( str_replace( array( '-', '_' ), ' ', (string) $nested_key ) );
		echo '<div class="rtm-submission-object__row">';
		echo '<span class="rtm-submission-object__label">' . esc_html( $nested_label ) . '</span>';
		echo '<div class="rtm-submission-object__value">';
		$rtm_render_generic( $nested_value, $depth + 1 );
		echo '</div>';
		echo '</div>';
	}
	echo '</div>';
};

/**
 * Render Advanced Selection / Choose values using the saved option settings.
 *
 * @param string $field_key Field key.
 * @param mixed  $value Submitted option value(s).
 * @return void
 */
$rtm_render_advanced_selection = static function ( string $field_key, $value ) use ( $field_options ): void {
	$selected_values = is_array( $value ) ? array_values( $value ) : array( $value );
	$selected_values = array_filter(
		$selected_values,
		static function ( $item ) {
			return is_scalar( $item ) && (string) $item !== '';
		}
	);

	if ( ! $selected_values ) {
		echo '<span class="rtm-submission-empty">&mdash;</span>';
		return;
	}

	echo '<div class="rtm-submission-selections">';

	foreach ( $selected_values as $selected_value ) {
		$selected_key = (string) $selected_value;
		$option       = $field_options[ $field_key ][ $selected_key ] ?? array();
		$title        = (string) ( $option['title'] ?? '' );
		$description  = (string) ( $option['description'] ?? '' );
		$image        = (string) ( $option['image'] ?? '' );
		$price        = '';

		// Product-based Advanced Selection stores the WooCommerce product ID.
		if ( $title === '' && ctype_digit( $selected_key ) && function_exists( 'wc_get_product' ) ) {
			$product = wc_get_product( absint( $selected_key ) );
			if ( $product ) {
				$title       = $product->get_name();
				$description = wp_strip_all_tags( (string) ( $product->get_short_description() ?: $product->get_description() ) );
				$price       = (string) $product->get_price_html();
				$image_id    = absint( $product->get_image_id() );
				$image       = $image_id ? (string) wp_get_attachment_image_url( $image_id, 'medium' ) : '';
			}
		}

		if ( $title === '' ) {
			echo '<span class="rtm-submission-chip">' . esc_html( $selected_key ) . '</span>';
			continue;
		}
		?>
		<div class="rtm-submission-selection">
			<?php if ( $image !== '' ) : ?>
				<div class="rtm-submission-selection__image">
					<img src="<?php echo esc_url( $image ); ?>" alt="<?php echo esc_attr( $title ); ?>" loading="lazy">
				</div>
			<?php endif; ?>
			<div class="rtm-submission-selection__content">
				<strong><?php echo esc_html( $title ); ?></strong>
				<?php if ( $description !== '' ) : ?>
					<span><?php echo esc_html( $description ); ?></span>
				<?php endif; ?>
				<?php if ( $price !== '' ) : ?>
					<span class="rtm-submission-selection__price"><?php echo wp_kses_post( $price ); ?></span>
				<?php endif; ?>
				<?php /* translators: %s: Selected option value */ ?>
				<small><?php echo esc_html( sprintf( __( 'Value: %s', 'romethemeform' ), $selected_key ) ); ?></small>
			</div>
		</div>
		<?php
	}

	echo '</div>';
};

/**
 * Render a repeater's nested submitted rows.
 *
 * @param mixed                $value Repeater value.
 * @param array<string, mixed> $meta Repeater field metadata.
 * @return void
 */
$rtm_render_repeater = static function ( $value, array $meta ) use ( $rtm_render_generic ): void {
	if ( ! is_array( $value ) || ! $value ) {
		echo '<span class="rtm-submission-empty">&mdash;</span>';
		return;
	}

	$sub_fields = is_array( $meta['sub_fields'] ?? null ) ? $meta['sub_fields'] : array();
	$items      = array_values( array_filter( $value, 'is_array' ) );

	if ( ! $items ) {
		$rtm_render_generic( $value );
		return;
	}

	echo '<div class="rtm-submission-repeater">';
	foreach ( $items as $index => $item ) {
		echo '<section class="rtm-submission-repeater__item">';
		/* translators: %d: Repeater item index */
		echo '<h4>' . esc_html( sprintf( __( 'Item %d', 'romethemeform' ), $index + 1 ) ) . '</h4>';
		echo '<div class="rtm-submission-repeater__fields">';

		foreach ( $item as $sub_key => $sub_value ) {
			$sub_key   = (string) $sub_key;
			$sub_meta  = $sub_fields[ $sub_key ] ?? array();
			$sub_label = (string) ( $sub_meta['label'] ?? ucwords( str_replace( array( '-', '_' ), ' ', $sub_key ) ) );

			echo '<div class="rtm-submission-repeater__field">';
			echo '<span>' . esc_html( $sub_label ) . '</span>';
			echo '<div>';
			$rtm_render_generic( $sub_value );
			echo '</div>';
			echo '</div>';
		}

		echo '</div>';
		echo '</section>';
	}
	echo '</div>';
};

/**
 * Render a widget-aware submission field.
 *
 * @param string               $field_key Field key.
 * @param mixed                $value Submitted value.
 * @param array<string, mixed> $meta Field metadata.
 * @return void
 */
$rtm_render_field_value = static function ( string $field_key, $value, array $meta ) use ( $field_options, $rtm_is_file_meta, $rtm_render_files, $rtm_render_map, $rtm_format_date, $rtm_render_generic, $rtm_render_advanced_selection, $rtm_render_repeater ): void {
	$field_type = (string) ( $meta['type'] ?? '' );

	// Signature: render crisp preview card on light surface so dark ink is clearly visible.
	if ( $field_type === 'signature' ) {
		$sig_url   = '';
		$sig_name  = __( 'Signature', 'romethemeform' );
		$file_item = null;

		if ( $rtm_is_file_meta( $value ) ) {
			$file_item = $value;
		} elseif ( is_array( $value ) ) {
			foreach ( $value as $item ) {
				if ( $rtm_is_file_meta( $item ) ) {
					$file_item = $item;
					break;
				}
			}
		}

		if ( $file_item ) {
			$att_id  = absint( $file_item['attachment_id'] ?? 0 );
			$sig_url = $att_id ? (string) wp_get_attachment_url( $att_id ) : esc_url_raw( (string) ( $file_item['url'] ?? '' ) );
			if ( ! empty( $file_item['file_name'] ) ) {
				$sig_name = sanitize_file_name( (string) $file_item['file_name'] );
			}
		} elseif ( is_string( $value ) && preg_match( '/^data:image\/png;base64,[A-Za-z0-9+\/=]+$/', $value ) === 1 ) {
			$sig_url = $value;
		}

		if ( $sig_url === '' ) {
			echo '<span class="rtm-submission-empty">&mdash;</span>';
			return;
		}
		$is_http_sig = strpos( $sig_url, 'http://' ) === 0 || strpos( $sig_url, 'https://' ) === 0;
		?>
		<div class="rtm-submission-signature">
			<div class="rtm-submission-signature__canvas">
				<img src="<?php echo $is_http_sig ? esc_url( $sig_url ) : esc_attr( $sig_url ); ?>" alt="<?php echo esc_attr( $sig_name ); ?>" loading="lazy">
			</div>
			<?php if ( $is_http_sig ) : ?>
				<div class="rtm-submission-signature__actions">
					<a href="<?php echo esc_url( $sig_url ); ?>" target="_blank" rel="noopener noreferrer">
						<?php esc_html_e( 'Open Full Image', 'romethemeform' ); ?>
					</a>
					<a href="<?php echo esc_url( $sig_url ); ?>" download="<?php echo esc_attr( $sig_name ); ?>">
						<?php esc_html_e( 'Download PNG', 'romethemeform' ); ?>
					</a>
				</div>
			<?php endif; ?>
		</div>
		<?php
		return;
	}

	// Color Picker: swatch box + formatted color code + optional swatch label.
	if ( $field_type === 'color_picker' && is_scalar( $value ) && trim( (string) $value ) !== '' ) {
		$raw_color = trim( sanitize_text_field( (string) $value ) );
		$swatch_bg = '';
		if ( preg_match( '/^#([0-9a-fA-F]{3}|[0-9a-fA-F]{6})$/', $raw_color ) ) {
			$swatch_bg = $raw_color;
		} elseif ( preg_match( '/^rgb\(\s*(\d{1,3})\s*,\s*(\d{1,3})\s*,\s*(\d{1,3})\s*\)$/i', $raw_color, $rgb_m ) ) {
			if ( (int) $rgb_m[1] <= 255 && (int) $rgb_m[2] <= 255 && (int) $rgb_m[3] <= 255 ) {
				$swatch_bg = sprintf( 'rgb(%d, %d, %d)', (int) $rgb_m[1], (int) $rgb_m[2], (int) $rgb_m[3] );
			}
		}
		$swatches_map = is_array( $meta['swatches'] ?? null ) ? $meta['swatches'] : array();
		$swatch_label = $swatches_map[ strtoupper( $raw_color ) ] ?? '';
		?>
		<div class="rtm-submission-color">
			<?php if ( $swatch_bg !== '' ) : ?>
				<span class="rtm-submission-color__swatch" style="background-color: <?php echo esc_attr( $swatch_bg ); ?>;" aria-hidden="true"></span>
			<?php endif; ?>
			<code class="rtm-submission-color__code"><?php echo esc_html( $raw_color ); ?></code>
			<?php if ( $swatch_label !== '' ) : ?>
				<span class="rtm-submission-color__label"><?php echo esc_html( $swatch_label ); ?></span>
			<?php endif; ?>
		</div>
		<?php
		return;
	}

	// Range Slider: formatted single value or min–max range.
	if ( $field_type === 'range_slider' ) {
		$prefix     = (string) ( $meta['prefix'] ?? '' );
		$suffix     = (string) ( $meta['suffix'] ?? '' );
		$use_sep    = ! empty( $meta['thousand_separator'] );
		$format_num = static function ( $num ) use ( $prefix, $suffix, $use_sep ): string {
			if ( ! is_numeric( $num ) ) {
				return (string) $num;
			}
			$num_str   = trim( (string) $num );
			$dot_pos   = strpos( $num_str, '.' );
			$decimals  = $dot_pos === false ? 0 : strlen( substr( $num_str, $dot_pos + 1 ) );
			$formatted = $use_sep ? number_format( (float) $num, $decimals, '.', ',' ) : $num_str;
			return $prefix . $formatted . $suffix;
		};

		if ( is_array( $value ) && ( array_key_exists( 'min', $value ) || array_key_exists( 'max', $value ) ) ) {
			$min_txt = isset( $value['min'] ) && $value['min'] !== '' ? $format_num( $value['min'] ) : '—';
			$max_txt = isset( $value['max'] ) && $value['max'] !== '' ? $format_num( $value['max'] ) : '—';
			echo '<span class="rtm-submission-chip">' . esc_html( $min_txt . ' – ' . $max_txt ) . '</span>';
			return;
		}
		if ( is_scalar( $value ) && trim( (string) $value ) !== '' ) {
			echo '<span class="rtm-submission-chip">' . esc_html( $format_num( $value ) ) . '</span>';
			return;
		}
	}

	// Switch: styled ON / OFF status badge.
	if ( $field_type === 'switch' && is_scalar( $value ) && trim( (string) $value ) !== '' ) {
		$val_str     = trim( (string) $value );
		$expected_on = trim( (string) ( $meta['value_on'] ?? 'Yes' ) );
		$is_on       = strcasecmp( $val_str, $expected_on ) === 0 || in_array( strtolower( $val_str ), array( 'yes', 'on', 'true', '1' ), true );
		?>
		<span class="rtm-submission-switch <?php echo $is_on ? 'is-on' : 'is-off'; ?>">
			<span class="rtm-submission-switch__dot" aria-hidden="true"></span>
			<?php echo esc_html( $val_str ); ?>
		</span>
		<?php
		return;
	}

	// File Upload: detect by stored attachment metadata, not by field name.
	$is_file_value = $rtm_is_file_meta( $value );
	if ( ! $is_file_value && is_array( $value ) ) {
		foreach ( $value as $item ) {
			if ( $rtm_is_file_meta( $item ) ) {
				$is_file_value = true;
				break;
			}
		}
	}

	if ( $is_file_value ) {
		$rtm_render_files( $value );
		return;
	}

	// Google Map Location: one associative object with address + coordinates.
	$is_map_value = $field_type === 'google_map_location'
		|| ( is_array( $value )
			&& array_key_exists( 'latitude', $value )
			&& array_key_exists( 'longitude', $value )
			&& ( array_key_exists( 'address', $value ) || array_key_exists( 'place_id', $value ) ) );

	if ( $is_map_value ) {
		$rtm_render_map( $value );
		return;
	}

	if ( $field_type === 'advanced_selection' ) {
		$rtm_render_advanced_selection( $field_key, $value );
		return;
	}

	if ( $field_type === 'rating' ) {
		if ( ! is_numeric( $value ) ) {
			$rtm_render_generic( $value );
			return;
		}

		$scale  = (int) ( $meta['scale'] ?? 5 );
		$scale  = $scale === 10 ? 10 : 5;
		$rating = max( 0, min( $scale, (int) $value ) );
		?>
		<div class="rtm-submission-rating" role="img"
			<?php /* translators: 1: Rating value 2: Maximum rating scale */ ?>
			aria-label="<?php echo esc_attr( sprintf( __( '%1$d out of %2$d', 'romethemeform' ), $rating, $scale ) ); ?>">
			<span class="rtm-submission-rating__stars" aria-hidden="true">
				<?php for ( $rating_index = 1; $rating_index <= $scale; $rating_index++ ) : ?>
					<span class="rtm-submission-rating__icon <?php echo $rating_index <= $rating ? 'is-filled' : ''; ?>">
						<?php
						if ( ! empty( $meta['icon']['value'] ) && class_exists( '\Elementor\Icons_Manager' ) ) {
							\Elementor\Icons_Manager::render_icon( $meta['icon'], array( 'aria-hidden' => 'true' ) );
						} else {
							echo $rating_index <= $rating ? '&#9733;' : '&#9734;';
						}
						?>
					</span>
				<?php endfor; ?>
			</span>
			<strong><?php echo esc_html( $rating . ' / ' . $scale ); ?></strong>
		</div>
		<?php
		return;
	}

	if ( $field_type === 'phone' ) {
		if ( is_scalar( $value ) && trim( (string) $value ) !== '' ) {
			$phone_value = trim( (string) $value );
			$phone_uri   = preg_replace( '/[^0-9+*#;,]/', '', $phone_value );
			if ( $phone_uri !== '' ) {
				echo '<a class="rtm-submission-phone" href="tel:' . esc_attr( $phone_uri ) . '">' . esc_html( $phone_value ) . '</a>';
			} else {
				$rtm_render_generic( $phone_value );
			}
		} else {
			$rtm_render_generic( $value );
		}
		return;
	}

	if ( $field_type === 'calendar' ) {
		if ( is_array( $value ) && ( array_key_exists( 'start', $value ) || array_key_exists( 'end', $value ) ) ) {
			$start = $rtm_format_date( $value['start'] ?? '' );
			$end   = $rtm_format_date( $value['end'] ?? '' );
			?>
			<div class="rtm-submission-date-range">
				<div>
					<span><?php esc_html_e( 'Start Date', 'romethemeform' ); ?></span>
					<strong><?php echo $start !== '' ? esc_html( $start ) : '&mdash;'; ?></strong>
				</div>
				<div>
					<span><?php esc_html_e( 'End Date', 'romethemeform' ); ?></span>
					<strong><?php echo $end !== '' ? esc_html( $end ) : '&mdash;'; ?></strong>
				</div>
			</div>
			<?php
		} elseif ( is_scalar( $value ) && (string) $value !== '' ) {
			echo '<span class="rtm-submission-date">' . esc_html( $rtm_format_date( $value ) ) . '</span>';
		} else {
			$rtm_render_generic( $value );
		}
		return;
	}

	if ( $field_type === 'multi_select' ) {
		if ( is_array( $value ) ) {
			echo '<div class="rtm-submission-chips">';
			foreach ( $value as $item ) {
				if ( ! is_scalar( $item ) || (string) $item === '' ) {
					continue;
				}

				$item_key     = (string) $item;
				$option_label = (string) ( $field_options[ $field_key ][ $item_key ]['title'] ?? $item_key );
				echo '<span class="rtm-submission-chip">' . esc_html( $option_label ) . '</span>';
			}
			echo '</div>';
		} else {
			$rtm_render_generic( $value );
		}
		return;
	}

	if ( $field_type === 'repeater' ) {
		$rtm_render_repeater( $value, $meta );
		return;
	}

	// Generic input, checkbox, radio, and unknown widgets.
	$rtm_render_generic( $value );
};

?>

<div class="d-flex flex-column gap-3 mt-3 rtm-submission-detail">
	<div class="d-flex align-items-center gap-3 rounded-2">
		<button class="btn btn-secondary px-4 py-2" id="back-to-submission" type="button">
			<i class="fa-solid fa-arrow-left" aria-hidden="true"></i>
			<?php esc_html_e( 'Back', 'romethemeform' ); ?>
		</button>
		<h3 class="m-0 text-white"><?php echo esc_html( $entry->post_title ); ?></h3>
	</div>

	<div class="row gx-5 gy-4">
		<div class="col-12 col-lg-7">
			<div class="d-flex flex-column">
				<table class="rtm-table table-list rtm-submission-table" style="border-spacing: 0 12px;">
					<tbody>
						<?php if ( $datas ) : ?>
							<?php $index = 0; ?>
							<?php foreach ( $datas as $key => $value ) : ?>
								<?php
								++$index;
								$field_key = sanitize_key( (string) $key );
								$meta      = $field_meta[ $field_key ] ?? array();
								$label     = (string) ( $meta['label'] ?? '' );
								if ( $label === '' ) {
									$label = ucwords( str_replace( array( '-', '_' ), ' ', (string) $key ) );
								}
								?>
								<tr>
									<td class="rtm-submission-table__index"><?php echo esc_html( sprintf( '%02d', $index ) ); ?>
									</td>
									<td scope="row" class="rtm-submission-table__label"><?php echo esc_html( $label ); ?></td>
									<td class="rtm-submission-table__value">
										<?php $rtm_render_field_value( $field_key, $value, $meta ); ?>
									</td>
								</tr>
							<?php endforeach; ?>
						<?php else : ?>
							<tr>
								<td colspan="3" class="rtm-submission-empty-row">
									<?php esc_html_e( 'No submission data is available.', 'romethemeform' ); ?>
								</td>
							</tr>
						<?php endif; ?>
					</tbody>
				</table>
			</div>
		</div>

		<div class="col-12 col-lg-5">
			<div class="card rounded-3 p-4 gap-3">
				<h3 class="m-0 text-white"><?php esc_html_e( 'Submission Information', 'romethemeform' ); ?></h3>
				<table class="rtm-table table-flush">
					<tbody>
						<tr>
							<td><?php esc_html_e( 'Form Name', 'romethemeform' ); ?></td>
							<td><?php echo $form_name !== '' ? esc_html( $form_name ) : '&mdash;'; ?></td>
						</tr>
						<tr>
							<td><?php esc_html_e( 'Entry ID', 'romethemeform' ); ?></td>
							<td><?php echo esc_html( (string) $entry_id ); ?></td>
						</tr>
						<tr>
							<td><?php esc_html_e( 'Referral Page', 'romethemeform' ); ?></td>
							<td>
								<?php if ( $page_url && $page_title !== '' ) : ?>
									<a href="<?php echo esc_url( $page_url ); ?>" class="link-accent" target="_blank"
										rel="noopener noreferrer">
										<?php echo esc_html( $page_title ); ?>
									</a>
								<?php else : ?>
									&mdash;
								<?php endif; ?>
							</td>
						</tr>
						<tr>
							<td><?php esc_html_e( 'Entry Date', 'romethemeform' ); ?></td>
							<td><?php echo esc_html( get_date_from_gmt( $entry->post_date_gmt, get_option( 'date_format' ) . ' ' . get_option( 'time_format' ) ) ); ?>
							</td>
						</tr>
						<?php
						$gsheet_status = sanitize_key( (string) get_post_meta( $entry_id, '_rtmformpro_gsheet_sync_status', true ) );
						if ( $gsheet_status !== '' ) :
							$gsheet_synced_at = sanitize_text_field( (string) get_post_meta( $entry_id, '_rtmformpro_gsheet_synced_at', true ) );
							$gsheet_error     = sanitize_text_field( (string) get_post_meta( $entry_id, '_rtmformpro_gsheet_error', true ) );
							$gsheet_range     = sanitize_text_field( (string) get_post_meta( $entry_id, '_rtmformpro_gsheet_range', true ) );
							?>
							<tr>
								<td><?php esc_html_e( 'Google Sheets', 'romethemeform' ); ?></td>
								<td>
									<?php if ( $gsheet_status === 'synced' ) : ?>
										<span class="rtm-submission-switch is-on">
											<span class="rtm-submission-switch__dot" aria-hidden="true"></span>
											<?php esc_html_e( 'Synced', 'romethemeform' ); ?>
										</span>
										<?php if ( $gsheet_range !== '' || $gsheet_synced_at !== '' ) : ?>
											<div class="mt-1" style="font-size: 12px; color: var(--rtm-submission-muted);">
												<?php echo esc_html( trim( $gsheet_range . ( $gsheet_synced_at !== '' ? ' · ' . $gsheet_synced_at : '' ) ) ); ?>
											</div>
										<?php endif; ?>
									<?php elseif ( $gsheet_status === 'failed' ) : ?>
										<span class="rtm-submission-switch" style="border-color: rgba(239, 68, 68, 0.45); background: rgba(239, 68, 68, 0.14); color: #fca5a5;">
											<span class="rtm-submission-switch__dot" style="background: #ef4444;" aria-hidden="true"></span>
											<?php esc_html_e( 'Failed', 'romethemeform' ); ?>
										</span>
										<?php if ( $gsheet_error !== '' ) : ?>
											<div class="mt-1" style="font-size: 12px; color: #fca5a5;">
												<?php echo esc_html( $gsheet_error ); ?>
											</div>
										<?php endif; ?>
									<?php else : ?>
										<span class="rtm-submission-switch">
											<span class="rtm-submission-switch__dot" aria-hidden="true"></span>
											<?php echo esc_html( ucfirst( $gsheet_status ) ); ?>
										</span>
									<?php endif; ?>
								</td>
							</tr>
						<?php endif; ?>
					</tbody>
				</table>
			</div>
		</div>
	</div>
</div>

<style>
	.rtm-submission-detail {
		--rtm-submission-bg: #111a22;
		--rtm-submission-bg-soft: #0b1219;
		--rtm-submission-border: #263440;
		--rtm-submission-text: #e2e8f0;
		--rtm-submission-muted: #94a3b8;
		--rtm-submission-accent: #00b8a9;
	}

	.rtm-submission-table {
		width: 100%;
		border-collapse: separate;
	}

	.rtm-submission-table tr>td {
		vertical-align: top;
	}

	.rtm-submission-table__index {
		width: 42px;
		color: var(--rtm-submission-muted);
		font-variant-numeric: tabular-nums;
	}

	.rtm-submission-table__label {
		width: 28%;
		min-width: 130px;
		color: var(--rtm-submission-text);
		font-weight: 600;
		overflow-wrap: anywhere;
	}

	.rtm-submission-table__value {
		min-width: 0;
		color: var(--rtm-submission-text);
		overflow-wrap: anywhere;
	}

	.rtm-submission-empty,
	.rtm-submission-empty-row {
		color: var(--rtm-submission-muted);
	}

	.rtm-submission-text,
	.rtm-submission-date {
		color: var(--rtm-submission-text);
		overflow-wrap: anywhere;
	}

	.rtm-submission-files,
	.rtm-submission-selections,
	.rtm-submission-repeater {
		display: flex;
		flex-direction: column;
		gap: 10px;
		min-width: 0;
	}

	.rtm-submission-file,
	.rtm-submission-selection,
	.rtm-submission-repeater__item {
		display: flex;
		align-items: flex-start;
		gap: 12px;
		min-width: 0;
		padding: 12px;
		background: var(--rtm-submission-bg);
		border: 1px solid var(--rtm-submission-border);
		border-radius: 10px;
	}

	.rtm-submission-file__preview,
	.rtm-submission-selection__image {
		display: block;
		flex: 0 0 84px;
		width: 84px;
		height: 84px;
		overflow: hidden;
		background: var(--rtm-submission-bg-soft);
		border: 1px solid var(--rtm-submission-border);
		border-radius: 8px;
	}

	.rtm-submission-file__preview img,
	.rtm-submission-selection__image img {
		display: block;
		width: 100%;
		height: 100%;
		object-fit: cover;
	}

	.rtm-submission-file__icon {
		display: flex;
		flex: 0 0 52px;
		width: 52px;
		height: 52px;
		align-items: center;
		justify-content: center;
		color: var(--rtm-submission-muted);
		background: var(--rtm-submission-bg-soft);
		border: 1px solid var(--rtm-submission-border);
		border-radius: 8px;
		font-size: 22px;
	}

	.rtm-submission-file__details,
	.rtm-submission-selection__content {
		flex: 1 1 auto;
		min-width: 0;
	}

	.rtm-submission-file__name {
		margin-bottom: 8px;
		font-weight: 600;
		overflow-wrap: anywhere;
	}

	.rtm-submission-file__name a,
	.rtm-submission-selection__content strong {
		color: var(--rtm-submission-text);
		text-decoration: none;
	}

	.rtm-submission-file__name a:hover,
	.rtm-submission-map__footer a:hover {
		color: var(--rtm-submission-accent);
	}

	.rtm-submission-file__meta {
		display: flex;
		flex-wrap: wrap;
		gap: 5px 10px;
		color: var(--rtm-submission-muted);
		font-size: 12px;
	}

	.rtm-submission-file__meta span,
	.rtm-submission-selection__content span,
	.rtm-submission-selection__content small {
		overflow-wrap: anywhere;
	}

	.rtm-submission-selection__content {
		display: flex;
		flex-direction: column;
		gap: 5px;
	}

	.rtm-submission-selection__content>span {
		color: var(--rtm-submission-muted);
		font-size: 13px;
	}

	.rtm-submission-selection__content small {
		color: var(--rtm-submission-muted);
		font-size: 11px;
	}

	.rtm-submission-selection__price {
		color: var(--rtm-submission-text) !important;
		font-weight: 600;
	}

	.rtm-submission-map {
		display: flex;
		flex-direction: column;
		gap: 10px;
		min-width: 0;
		padding: 12px;
		background: var(--rtm-submission-bg);
		border: 1px solid var(--rtm-submission-border);
		border-radius: 10px;
	}

	.rtm-submission-map__address {
		display: flex;
		align-items: flex-start;
		gap: 8px;
		color: var(--rtm-submission-text);
		font-weight: 600;
		overflow-wrap: anywhere;
	}

	.rtm-submission-map__address i {
		margin-top: 4px;
		color: var(--rtm-submission-accent);
	}

	.rtm-submission-map__frame {
		position: relative;
		width: 100%;
		height: 260px;
		overflow: hidden;
		background: var(--rtm-submission-bg-soft);
		border: 1px solid var(--rtm-submission-border);
		border-radius: 8px;
	}

	.rtm-submission-map__frame iframe {
		display: block;
		width: 100%;
		height: 100%;
		border: 0;
	}

	.rtm-submission-map__footer {
		display: flex;
		flex-wrap: wrap;
		align-items: center;
		justify-content: space-between;
		gap: 8px;
		color: var(--rtm-submission-muted);
		font-size: 12px;
	}

	.rtm-submission-map__footer a {
		color: var(--rtm-submission-text);
		text-decoration: none;
	}

	.rtm-submission-map__notice,
	.rtm-submission-map__place-id {
		color: var(--rtm-submission-muted);
		font-size: 12px;
		overflow-wrap: anywhere;
	}

	.rtm-submission-map__details {
		display: grid;
		grid-template-columns: repeat(2, minmax(0, 1fr));
		gap: 8px;
		padding-top: 10px;
		border-top: 1px solid var(--rtm-submission-border);
	}

	.rtm-submission-map__detail {
		display: flex;
		flex-direction: column;
		gap: 3px;
		min-width: 0;
	}

	.rtm-submission-map__detail span,
	.rtm-submission-date-range span {
		color: var(--rtm-submission-muted);
		font-size: 11px;
	}

	.rtm-submission-map__detail strong,
	.rtm-submission-date-range strong {
		color: var(--rtm-submission-text);
		font-size: 13px;
		font-weight: 500;
		overflow-wrap: anywhere;
	}

	.rtm-submission-chips {
		display: flex;
		flex-wrap: wrap;
		gap: 6px;
	}

	.rtm-submission-chip {
		display: inline-flex;
		align-items: center;
		max-width: 100%;
		padding: 5px 9px;
		color: var(--rtm-submission-text);
		background: var(--rtm-submission-bg);
		border: 1px solid var(--rtm-submission-border);
		border-radius: 999px;
		font-size: 12px;
		overflow-wrap: anywhere;
	}

	.rtm-submission-rating {
		display: inline-flex;
		flex-wrap: wrap;
		align-items: center;
		gap: 9px;
	}

	.rtm-submission-rating__stars {
		display: inline-flex;
		align-items: center;
		gap: 3px;
		color: #aab4c0;
		font-size: 21px;
		line-height: 1;
		white-space: nowrap;
	}

	.rtm-submission-rating__icon {
		display: inline-flex;
		align-items: center;
		justify-content: center;
	}

	.rtm-submission-rating__icon.is-filled {
		color: #f5b301;
	}

	.rtm-submission-rating__icon svg {
		display: block;
		width: 1em;
		height: 1em;
	}

	.rtm-submission-phone {
		color: var(--rtm-submission-text);
		text-decoration: none;
	}

	.rtm-submission-phone:hover {
		color: var(--rtm-submission-accent);
	}

	.rtm-submission-rating strong {
		color: var(--rtm-submission-text);
		font-size: 13px;
	}

	.rtm-submission-date-range {
		display: flex;
		flex-wrap: wrap;
		gap: 16px;
	}

	.rtm-submission-date-range>div {
		display: flex;
		flex-direction: column;
		gap: 4px;
	}

	.rtm-submission-repeater__item {
		display: block;
	}

	.rtm-submission-repeater__item h4 {
		margin: 0 0 10px;
		color: var(--rtm-submission-text);
		font-size: 14px;
		font-weight: 600;
	}

	.rtm-submission-repeater__fields,
	.rtm-submission-object {
		display: flex;
		flex-direction: column;
		gap: 9px;
	}

	.rtm-submission-repeater__field,
	.rtm-submission-object__row {
		display: grid;
		grid-template-columns: minmax(90px, 34%) minmax(0, 1fr);
		gap: 10px;
		align-items: start;
	}

	.rtm-submission-repeater__field>span,
	.rtm-submission-object__label {
		color: var(--rtm-submission-muted);
		font-size: 12px;
	}

	.rtm-submission-repeater__field>div,
	.rtm-submission-object__value {
		min-width: 0;
		color: var(--rtm-submission-text);
	}

	.rtm-submission-nested-value {
		min-width: 0;
	}

	.rtm-submission-signature {
		display: flex;
		flex-direction: column;
		gap: 8px;
		max-width: 360px;
	}

	.rtm-submission-signature__canvas {
		padding: 10px;
		background: #ffffff;
		border: 1px solid var(--rtm-submission-border);
		border-radius: 10px;
		overflow: hidden;
	}

	.rtm-submission-signature__canvas img {
		display: block;
		width: 100%;
		max-height: 160px;
		object-fit: contain;
	}

	.rtm-submission-signature__actions {
		display: flex;
		flex-wrap: wrap;
		gap: 12px;
		font-size: 12px;
	}

	.rtm-submission-signature__actions a {
		color: var(--rtm-submission-accent);
		text-decoration: none;
	}

	.rtm-submission-signature__actions a:hover {
		text-decoration: underline;
	}

	.rtm-submission-color {
		display: inline-flex;
		align-items: center;
		gap: 8px;
		padding: 5px 10px;
		background: var(--rtm-submission-bg);
		border: 1px solid var(--rtm-submission-border);
		border-radius: 8px;
	}

	.rtm-submission-color__swatch {
		display: inline-block;
		width: 20px;
		height: 20px;
		border-radius: 5px;
		border: 1px solid rgba(255, 255, 255, 0.25);
		flex-shrink: 0;
	}

	.rtm-submission-color__code {
		color: var(--rtm-submission-text);
		background: transparent;
		padding: 0;
		font-size: 13px;
	}

	.rtm-submission-color__label {
		color: var(--rtm-submission-muted);
		font-size: 12px;
	}

	.rtm-submission-switch {
		display: inline-flex;
		align-items: center;
		gap: 7px;
		padding: 4px 11px;
		border-radius: 999px;
		font-size: 12px;
		font-weight: 600;
		border: 1px solid var(--rtm-submission-border);
		background: var(--rtm-submission-bg);
		color: var(--rtm-submission-muted);
	}

	.rtm-submission-switch__dot {
		width: 8px;
		height: 8px;
		border-radius: 50%;
		background: var(--rtm-submission-muted);
	}

	.rtm-submission-switch.is-on {
		border-color: rgba(0, 184, 169, 0.45);
		background: rgba(0, 184, 169, 0.14);
		color: #5eead4;
	}

	.rtm-submission-switch.is-on .rtm-submission-switch__dot {
		background: var(--rtm-submission-accent);
	}

	@media (max-width: 767px) {

		.rtm-submission-file,
		.rtm-submission-selection {
			gap: 8px;
			padding: 8px;
		}

		.rtm-submission-file__preview,
		.rtm-submission-selection__image {
			flex-basis: 64px;
			width: 64px;
			height: 64px;
		}

		.rtm-submission-map__frame {
			height: 220px;
		}

		.rtm-submission-map__details {
			grid-template-columns: minmax(0, 1fr);
		}

		.rtm-submission-table__label {
			min-width: 100px;
		}
	}
</style>
