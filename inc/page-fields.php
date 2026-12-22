<?php
/**
 * "Page content" fields for the theme's page templates.
 *
 * Each page template declares its editable fields (inc/page-content.php).
 * The fields appear in a "Page content" box below the editor when that
 * template is assigned. Values are stored as post meta "_matech_{key}";
 * an empty field falls back to the default text from the Sitemap
 * Specification, so pages are complete out of the box.
 *
 * The meta keys are stable: the planned matech-core plugin can take over
 * this UI without data migration.
 *
 * @package Matech
 */

defined( 'ABSPATH' ) || exit;

const MATECH_FIELD_PREFIX = '_matech_';

/**
 * Field groups keyed by page template file.
 *
 * Field: [ 'label' => string, 'type' => text|textarea|lines|select,
 *          'default' => string|callable(int $post_id): string,
 *          'choices' => array (select), 'help' => string ].
 *
 * @return array<string, array{title: string, fields: array<string, array>}>
 */
function matech_page_field_groups() {
	/**
	 * Filters the page field groups.
	 *
	 * @param array $groups Groups keyed by template file.
	 */
	return (array) apply_filters( 'matech_page_field_groups', array() );
}

/**
 * Field definitions for a page.
 *
 * @param int $post_id Page ID.
 * @return array<string, array>
 */
function matech_page_fields_for( $post_id ) {
	$groups   = matech_page_field_groups();
	$template = (string) get_page_template_slug( $post_id );

	return isset( $groups[ $template ] ) ? $groups[ $template ]['fields'] : array();
}

/**
 * Reads a page field (saved value, or the template default).
 *
 * @param string $key     Field key.
 * @param int    $post_id Page ID. Default: current page.
 * @return string
 */
function matech_page_field( $key, $post_id = 0 ) {
	$post_id = $post_id ? (int) $post_id : (int) get_the_ID();
	$value   = (string) get_post_meta( $post_id, MATECH_FIELD_PREFIX . $key, true );

	if ( '' !== trim( $value ) ) {
		return $value;
	}

	$fields  = matech_page_fields_for( $post_id );
	$default = $fields[ $key ]['default'] ?? '';

	return is_callable( $default ) ? (string) $default( $post_id ) : (string) $default;
}

/**
 * Reads a multi-line page field as a list.
 *
 * @param string $key     Field key.
 * @param int    $post_id Page ID.
 * @return string[]
 */
function matech_page_lines( $key, $post_id = 0 ) {
	return matech_split_lines( matech_page_field( $key, $post_id ) );
}

/**
 * Reads "Title | Text" lines as items.
 *
 * @param string $key     Field key.
 * @param int    $post_id Page ID.
 * @return array<int, array{title: string, text: string}>
 */
function matech_page_items( $key, $post_id = 0 ) {
	$items = array();

	foreach ( matech_page_lines( $key, $post_id ) as $line ) {
		list( $title, $text ) = matech_split_parts( $line, 2 );

		if ( '' !== $title ) {
			$items[] = array(
				'title' => $title,
				'text'  => $text,
			);
		}
	}

	return $items;
}

/**
 * Hero intro for a page: saved "Hero introduction" field, else a manual
 * excerpt, else the template default.
 *
 * @param int $post_id Page ID.
 * @return string
 */
function matech_page_intro( $post_id = 0 ) {
	$post_id = $post_id ? (int) $post_id : (int) get_the_ID();
	$saved   = trim( (string) get_post_meta( $post_id, MATECH_FIELD_PREFIX . 'hero_intro', true ) );

	if ( '' !== $saved ) {
		return $saved;
	}

	if ( has_excerpt( $post_id ) ) {
		return (string) get_the_excerpt( $post_id );
	}

	return matech_page_field( 'hero_intro', $post_id );
}

/**
 * Fields still edited in the "Page content" box. Fields marked "legacy"
 * moved into the page's blocks (or its excerpt); their definitions remain
 * only so existing values and defaults can be migrated.
 *
 * @param array<string, array> $fields Field definitions.
 * @return array<string, array>
 */
function matech_page_editable_fields( $fields ) {
	return array_filter( $fields, static fn( $field ) => empty( $field['legacy'] ) );
}

/**
 * Registers the "Page content" box for pages using a theme template.
 *
 * @param WP_Post $post Current page.
 * @return void
 */
function matech_page_fields_meta_box( $post ) {
	$groups   = matech_page_field_groups();
	$template = (string) get_page_template_slug( $post );

	if ( ! isset( $groups[ $template ] ) || ! matech_page_editable_fields( $groups[ $template ]['fields'] ) ) {
		return;
	}

	add_meta_box(
		'matech-page-content',
		$groups[ $template ]['title'],
		'matech_render_page_fields',
		'page',
		'normal',
		'high'
	);
}
add_action( 'add_meta_boxes_page', 'matech_page_fields_meta_box' );

/**
 * Renders the fields.
 *
 * @param WP_Post $post Current page.
 * @return void
 */
function matech_render_page_fields( $post ) {
	wp_nonce_field( 'matech_page_fields_' . $post->ID, 'matech_page_fields_nonce' );

	echo '<p class="description">' . esc_html__( 'Leave a field empty to use the default text shown as placeholder.', 'matech' ) . '</p>';

	foreach ( matech_page_editable_fields( matech_page_fields_for( $post->ID ) ) as $key => $field ) {
		$id      = 'matech-field-' . $key;
		$name    = 'matech_fields[' . $key . ']';
		$value   = (string) get_post_meta( $post->ID, MATECH_FIELD_PREFIX . $key, true );
		$default = $field['default'] ?? '';
		$default = is_callable( $default ) ? (string) $default( $post->ID ) : (string) $default;
		$type    = $field['type'] ?? 'text';

		echo '<p style="margin:1.25em 0 .35em"><label for="' . esc_attr( $id ) . '"><strong>' . esc_html( $field['label'] ) . '</strong></label></p>';

		if ( 'select' === $type ) {
			echo '<select id="' . esc_attr( $id ) . '" name="' . esc_attr( $name ) . '" class="widefat">';
			echo '<option value="">' . esc_html__( '— Default —', 'matech' ) . '</option>';
			foreach ( (array) ( $field['choices'] ?? array() ) as $choice => $label ) {
				printf( '<option value="%1$s" %2$s>%3$s</option>', esc_attr( $choice ), selected( $value, $choice, false ), esc_html( $label ) );
			}
			echo '</select>';
		} elseif ( 'text' === $type ) {
			printf(
				'<input type="text" id="%1$s" name="%2$s" value="%3$s" placeholder="%4$s" class="widefat" />',
				esc_attr( $id ),
				esc_attr( $name ),
				esc_attr( $value ),
				esc_attr( $default )
			);
		} else {
			$rows = 'lines' === $type ? max( 4, count( matech_split_lines( $default ) ) + 1 ) : 3;
			printf(
				'<textarea id="%1$s" name="%2$s" rows="%3$d" placeholder="%4$s" class="widefat">%5$s</textarea>',
				esc_attr( $id ),
				esc_attr( $name ),
				(int) $rows,
				esc_attr( $default ),
				esc_textarea( $value )
			);
		}

		if ( ! empty( $field['help'] ) ) {
			echo '<span class="description">' . esc_html( $field['help'] ) . '</span>';
		} elseif ( 'lines' === $type ) {
			echo '<span class="description">' . esc_html__( 'One item per line.', 'matech' ) . '</span>';
		}
	}
}

/**
 * Saves the fields (nonce, capability and autosave checks; sanitized by type).
 *
 * @param int $post_id Page ID.
 * @return void
 */
function matech_save_page_fields( $post_id ) {
	if (
		! isset( $_POST['matech_page_fields_nonce'] )
		|| ! wp_verify_nonce( sanitize_key( wp_unslash( $_POST['matech_page_fields_nonce'] ) ), 'matech_page_fields_' . $post_id )
		|| ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE )
		|| wp_is_post_revision( $post_id )
		|| ! current_user_can( 'edit_page', $post_id )
	) {
		return;
	}

	// phpcs:ignore WordPress.Security.ValidatedSanitizedInput.InputNotSanitized -- Sanitized per field below.
	$input = isset( $_POST['matech_fields'] ) && is_array( $_POST['matech_fields'] ) ? wp_unslash( $_POST['matech_fields'] ) : array();

	foreach ( matech_page_editable_fields( matech_page_fields_for( $post_id ) ) as $key => $field ) {
		$raw  = isset( $input[ $key ] ) ? (string) $input[ $key ] : '';
		$type = $field['type'] ?? 'text';

		switch ( $type ) {
			case 'select':
				$value = array_key_exists( $raw, (array) ( $field['choices'] ?? array() ) ) ? $raw : '';
				break;
			case 'text':
				$value = sanitize_text_field( $raw );
				break;
			default:
				$value = sanitize_textarea_field( $raw );
		}

		if ( '' === trim( $value ) ) {
			delete_post_meta( $post_id, MATECH_FIELD_PREFIX . $key );
		} else {
			update_post_meta( $post_id, MATECH_FIELD_PREFIX . $key, $value );
		}
	}
}
add_action( 'save_post_page', 'matech_save_page_fields' );
