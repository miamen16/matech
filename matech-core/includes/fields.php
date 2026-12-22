<?php
/**
 * Meta field framework + field definitions per post type.
 *
 * Each field is registered once (register_post_meta, with sanitizer and
 * auth callback), rendered in a meta box, and saved with nonce, capability
 * and autosave checks. Types: text, textarea, url, checkbox, select,
 * post (relation), image, gallery, file (PDF).
 *
 * @package MatechCore
 */

defined( 'ABSPATH' ) || exit;

/**
 * Field definitions keyed by post type.
 *
 * @return array<string, array{title: string, fields: array<string, array>}>
 */
function matech_core_field_groups() {
	$groups = array(
		'mt_project' => array(
			'title'  => __( 'Project details', 'matech-core' ),
			'fields' => array(
				'client'   => array(
					'label' => __( 'Client name', 'matech-core' ),
					'type'  => 'text',
				),
				'location' => array(
					'label' => __( 'Location', 'matech-core' ),
					'type'  => 'text',
					'help'  => __( 'Where available, e.g. "Cairo, Egypt".', 'matech-core' ),
				),
				'gallery'  => array(
					'label' => __( 'Gallery', 'matech-core' ),
					'type'  => 'gallery',
					'help'  => __( 'Additional project photos. The featured image is the main image.', 'matech-core' ),
				),
				'featured' => array(
					'label' => __( 'Feature this project on the homepage and at the top of the Projects page', 'matech-core' ),
					'type'  => 'checkbox',
				),
			),
		),
		'mt_partner' => array(
			'title'  => __( 'Partner details', 'matech-core' ),
			'fields' => array(
				'industry'    => array(
					'label' => __( 'Industry specialization', 'matech-core' ),
					'type'  => 'text',
					'help'  => __( 'Short label, e.g. "Optical fiber & cables".', 'matech-core' ),
				),
				'description' => array(
					'label' => __( 'Description', 'matech-core' ),
					'type'  => 'textarea',
				),
				'country'     => array(
					'label' => __( 'Country', 'matech-core' ),
					'type'  => 'text',
					'help'  => __( 'Country of origin, e.g. "Germany".', 'matech-core' ),
				),
				'website'     => array(
					'label' => __( 'Website link', 'matech-core' ),
					'type'  => 'url',
				),
			),
		),
		'mt_product' => array(
			'title'  => __( 'Product details', 'matech-core' ),
			'fields' => array(
				'partner'   => array(
					'label'     => __( 'Brand (partner)', 'matech-core' ),
					'type'      => 'post',
					'post_type' => 'mt_partner',
				),
				'model'     => array(
					'label' => __( 'Model / part number', 'matech-core' ),
					'type'  => 'text',
				),
				'stock'     => array(
					'label'   => __( 'Availability', 'matech-core' ),
					'type'    => 'select',
					'choices' => matech_core_stock_choices(),
				),
				'datasheet' => array(
					'label' => __( 'Datasheet (PDF)', 'matech-core' ),
					'type'  => 'file',
				),
				'specs'     => array(
					'label' => __( 'Key specifications', 'matech-core' ),
					'type'  => 'textarea',
					'help'  => __( 'One per line: Label: value (e.g. "Category: Cat 6A").', 'matech-core' ),
				),
				'gallery'   => array(
					'label' => __( 'Additional images', 'matech-core' ),
					'type'  => 'gallery',
				),
			),
		),
	);

	/**
	 * Filters the field definitions.
	 *
	 * @param array $groups Groups keyed by post type.
	 */
	return (array) apply_filters( 'matech_core_field_groups', $groups );
}

/**
 * Product availability choices.
 *
 * @return array<string, string>
 */
function matech_core_stock_choices() {
	return array(
		''        => __( '— Not specified —', 'matech-core' ),
		'ready'   => __( 'Ready to ship (in stock)', 'matech-core' ),
		'request' => __( 'Available on request', 'matech-core' ),
	);
}

/**
 * Sanitizes a value for a field.
 *
 * @param mixed $value Raw value.
 * @param array $field Field definition.
 * @return string
 */
function matech_core_sanitize_field( $value, $field ) {
	$value = is_scalar( $value ) ? (string) $value : '';

	switch ( $field['type'] ) {
		case 'textarea':
			return sanitize_textarea_field( $value );
		case 'url':
			return esc_url_raw( $value, array( 'http', 'https' ) );
		case 'checkbox':
			return '' !== $value ? '1' : '';
		case 'select':
			return array_key_exists( $value, (array) ( $field['choices'] ?? array() ) ) ? $value : '';
		case 'post':
			$id = absint( $value );
			return $id && get_post_type( $id ) === $field['post_type'] ? (string) $id : '';
		case 'image':
			$id = absint( $value );
			return $id && wp_attachment_is_image( $id ) ? (string) $id : '';
		case 'file':
			$id = absint( $value );
			return $id && 'application/pdf' === get_post_mime_type( $id ) ? (string) $id : '';
		case 'gallery':
			$ids = array_filter(
				array_map( 'absint', explode( ',', $value ) ),
				static fn( $id ) => $id && wp_attachment_is_image( $id )
			);
			return implode( ',', array_unique( $ids ) );
		default:
			return sanitize_text_field( $value );
	}
}

/**
 * Registers all fields as post meta (typed, sanitized, auth-checked).
 *
 * @return void
 */
function matech_core_register_meta() {
	foreach ( matech_core_field_groups() as $post_type => $group ) {
		foreach ( $group['fields'] as $key => $field ) {
			register_post_meta(
				$post_type,
				MATECH_CORE_META . $key,
				array(
					'type'              => 'string',
					'single'            => true,
					'default'           => '',
					// Editable in the block editor sidebar (editor.php). "edit"
					// context only: not exposed in public REST responses.
					'show_in_rest'      => array(
						'schema' => array(
							'type'    => 'string',
							'context' => array( 'edit' ),
						),
					),
					'sanitize_callback' => static fn( $value ) => matech_core_sanitize_field( $value, $field ),
					'auth_callback'     => static fn( $allowed, $meta_key, $post_id ) => current_user_can( 'edit_post', $post_id ),
				)
			);
		}
	}
}
add_action( 'init', 'matech_core_register_meta', 20 );

/**
 * Adds the meta boxes.
 *
 * @return void
 */
function matech_core_add_meta_boxes() {
	foreach ( matech_core_field_groups() as $post_type => $group ) {
		// The block editor shows these fields in its sidebar (editor.php);
		// the meta box remains for the classic editor only.
		if ( use_block_editor_for_post_type( $post_type ) ) {
			continue;
		}

		add_meta_box( 'matech-core-' . $post_type, $group['title'], 'matech_core_render_fields', $post_type, 'normal', 'high', array( 'post_type' => $post_type ) );
	}
}
add_action( 'add_meta_boxes', 'matech_core_add_meta_boxes' );

/**
 * Renders a field group.
 *
 * @param WP_Post $post Current post.
 * @param array   $box  Meta box args.
 * @return void
 */
function matech_core_render_fields( $post, $box ) {
	$groups = matech_core_field_groups();
	$fields = $groups[ $box['args']['post_type'] ]['fields'] ?? array();

	wp_nonce_field( 'matech_core_fields_' . $post->ID, 'matech_core_fields_nonce' );

	echo '<div class="matech-fields">';

	foreach ( $fields as $key => $field ) {
		$id    = 'matech-core-' . $key;
		$name  = 'matech_core[' . $key . ']';
		$value = (string) matech_core_meta( $post->ID, $key );

		echo '<div class="matech-field matech-field--' . esc_attr( $field['type'] ) . '">';

		if ( 'checkbox' !== $field['type'] ) {
			echo '<label class="matech-field__label" for="' . esc_attr( $id ) . '">' . esc_html( $field['label'] ) . '</label>';
		}

		switch ( $field['type'] ) {
			case 'textarea':
				printf( '<textarea id="%1$s" name="%2$s" rows="4" class="widefat">%3$s</textarea>', esc_attr( $id ), esc_attr( $name ), esc_textarea( $value ) );
				break;

			case 'checkbox':
				printf(
					'<label for="%1$s"><input type="checkbox" id="%1$s" name="%2$s" value="1" %3$s /> %4$s</label>',
					esc_attr( $id ),
					esc_attr( $name ),
					checked( '1', $value, false ),
					esc_html( $field['label'] )
				);
				break;

			case 'select':
				echo '<select id="' . esc_attr( $id ) . '" name="' . esc_attr( $name ) . '" class="widefat">';
				foreach ( (array) $field['choices'] as $choice => $label ) {
					printf( '<option value="%1$s" %2$s>%3$s</option>', esc_attr( $choice ), selected( $value, (string) $choice, false ), esc_html( $label ) );
				}
				echo '</select>';
				break;

			case 'post':
				$options = get_posts(
					array(
						'post_type'      => $field['post_type'],
						'post_status'    => array( 'publish', 'draft' ),
						'posts_per_page' => 200, // phpcs:ignore WordPress.WP.PostsPerPage.posts_per_page_posts_per_page -- Bounded admin list / cron batch.
						'orderby'        => 'title',
						'order'          => 'ASC',
						'no_found_rows'  => true,
					)
				);
				echo '<select id="' . esc_attr( $id ) . '" name="' . esc_attr( $name ) . '" class="widefat">';
				echo '<option value="">' . esc_html__( '— None —', 'matech-core' ) . '</option>';
				foreach ( $options as $option ) {
					printf( '<option value="%1$d" %2$s>%3$s</option>', (int) $option->ID, selected( $value, (string) $option->ID, false ), esc_html( get_the_title( $option ) ) );
				}
				echo '</select>';
				break;

			case 'image':
			case 'gallery':
			case 'file':
				matech_core_render_media_field( $id, $name, $value, $field['type'] );
				break;

			default:
				printf(
					'<input type="%1$s" id="%2$s" name="%3$s" value="%4$s" class="widefat" />',
					'url' === $field['type'] ? 'url' : 'text',
					esc_attr( $id ),
					esc_attr( $name ),
					esc_attr( $value )
				);
		}

		if ( ! empty( $field['help'] ) ) {
			echo '<p class="description">' . esc_html( $field['help'] ) . '</p>';
		}

		echo '</div>';
	}

	echo '</div>';
}

/**
 * Renders a media picker (image, gallery or PDF file).
 *
 * @param string $id    Input id.
 * @param string $name  Input name.
 * @param string $value Attachment ID(s).
 * @param string $type  image | gallery | file.
 * @return void
 */
function matech_core_render_media_field( $id, $name, $value, $type ) {
	$ids = array_filter( array_map( 'absint', explode( ',', $value ) ) );

	printf(
		'<div class="matech-media" data-matech-media="%1$s"><input type="hidden" id="%2$s" name="%3$s" value="%4$s" /><ul class="matech-media__preview">',
		esc_attr( $type ),
		esc_attr( $id ),
		esc_attr( $name ),
		esc_attr( implode( ',', $ids ) )
	);

	foreach ( $ids as $attachment_id ) {
		if ( 'file' === $type ) {
			printf( '<li class="matech-media__file">%s</li>', esc_html( wp_basename( (string) get_attached_file( $attachment_id ) ) ) );
		} else {
			echo '<li>' . wp_get_attachment_image( $attachment_id, 'thumbnail' ) . '</li>';
		}
	}

	echo '</ul>';
	printf(
		'<button type="button" class="button matech-media__select">%1$s</button> <button type="button" class="button-link matech-media__clear"%2$s>%3$s</button>',
		esc_html( 'file' === $type ? __( 'Select PDF', 'matech-core' ) : ( 'gallery' === $type ? __( 'Select images', 'matech-core' ) : __( 'Select image', 'matech-core' ) ) ),
		$ids ? '' : ' hidden',
		esc_html__( 'Remove', 'matech-core' )
	);
	echo '</div>';
}

/**
 * Saves the fields of a post.
 *
 * @param int     $post_id Post ID.
 * @param WP_Post $post    Post object.
 * @return void
 */
function matech_core_save_fields( $post_id, $post ) {
	$groups = matech_core_field_groups();

	if (
		! isset( $groups[ $post->post_type ] )
		|| ! isset( $_POST['matech_core_fields_nonce'] )
		|| ! wp_verify_nonce( sanitize_key( wp_unslash( $_POST['matech_core_fields_nonce'] ) ), 'matech_core_fields_' . $post_id )
		|| ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE )
		|| wp_is_post_revision( $post_id )
		|| ! current_user_can( 'edit_post', $post_id )
	) {
		return;
	}

	// phpcs:ignore WordPress.Security.ValidatedSanitizedInput.InputNotSanitized -- Sanitized per field below.
	$input = isset( $_POST['matech_core'] ) && is_array( $_POST['matech_core'] ) ? wp_unslash( $_POST['matech_core'] ) : array();

	foreach ( $groups[ $post->post_type ]['fields'] as $key => $field ) {
		$value = matech_core_sanitize_field( $input[ $key ] ?? '', $field );

		if ( '' === $value ) {
			delete_post_meta( $post_id, MATECH_CORE_META . $key );
		} else {
			update_post_meta( $post_id, MATECH_CORE_META . $key, $value );
		}
	}
}
add_action( 'save_post', 'matech_core_save_fields', 10, 2 );

/**
 * Admin assets (media picker) on the plugin's edit screens only.
 *
 * @param string $hook Admin page hook.
 * @return void
 */
function matech_core_admin_assets( $hook ) {
	$screen = get_current_screen();

	if ( ! $screen || ! in_array( $hook, array( 'post.php', 'post-new.php' ), true ) || ! isset( matech_core_field_groups()[ $screen->post_type ] ) ) {
		return;
	}

	wp_enqueue_media();
	wp_enqueue_style( 'matech-core-admin', MATECH_CORE_URL . 'assets/admin/admin.css', array(), MATECH_CORE_VERSION );
	wp_enqueue_script( 'matech-core-media', MATECH_CORE_URL . 'assets/admin/media-fields.js', array( 'jquery' ), MATECH_CORE_VERSION, true );
	wp_localize_script(
		'matech-core-media',
		'matechCoreMedia',
		array(
			'chooseImage'  => __( 'Choose image', 'matech-core' ),
			'chooseImages' => __( 'Choose images', 'matech-core' ),
			'choosePdf'    => __( 'Choose datasheet (PDF)', 'matech-core' ),
			'useSelection' => __( 'Use selection', 'matech-core' ),
		)
	);
}
add_action( 'admin_enqueue_scripts', 'matech_core_admin_assets' );
