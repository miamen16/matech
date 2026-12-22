<?php
/**
 * Block editor integration: one script (build/editor.js) that registers the
 * MATECH blocks, the "Highlight" text format and the sidebar panels with the
 * Project / Product / Partner details.
 *
 * @package MatechCore
 */

defined( 'ABSPATH' ) || exit;

/**
 * Loads the editor bundle.
 *
 * @return void
 */
function matech_core_editor_assets() {
	$asset_file = MATECH_CORE_DIR . 'build/editor.asset.php';

	if ( ! file_exists( $asset_file ) ) {
		return;
	}

	$asset = require $asset_file;

	wp_enqueue_script(
		'matech-core-editor',
		MATECH_CORE_URL . 'build/editor.js',
		(array) ( $asset['dependencies'] ?? array() ),
		(string) ( $asset['version'] ?? MATECH_CORE_VERSION ),
		true
	);

	if ( file_exists( MATECH_CORE_DIR . 'build/editor.css' ) ) {
		wp_enqueue_style( 'matech-core-editor', MATECH_CORE_URL . 'build/editor.css', array( 'wp-components' ), (string) ( $asset['version'] ?? MATECH_CORE_VERSION ) );
	}

	wp_set_script_translations( 'matech-core-editor', 'matech-core' );

	$screen    = function_exists( 'get_current_screen' ) ? get_current_screen() : null;
	$post_type = $screen && $screen->post_type ? $screen->post_type : '';
	$groups    = matech_core_field_groups();
	$fields    = array();

	foreach ( $groups[ $post_type ]['fields'] ?? array() as $key => $field ) {
		$fields[] = array(
			'key'      => MATECH_CORE_META . $key,
			'label'    => $field['label'],
			'type'     => $field['type'],
			'help'     => $field['help'] ?? '',
			'choices'  => $field['choices'] ?? null,
			'postType' => $field['post_type'] ?? '',
		);
	}

	$settings = function_exists( 'matech_core_site_settings' ) ? matech_core_site_settings() : array();

	/**
	 * Filters the icon names offered by the blocks' icon picker. The theme
	 * provides the names of the icons in its sprite.
	 *
	 * @param string[] $icons Icon names.
	 */
	$icons = (array) apply_filters( 'matech_core_icon_names', array() );

	/**
	 * Filters the URL of the SVG sprite used for icon previews in the editor.
	 *
	 * @param string $url Sprite URL.
	 */
	$sprite = (string) apply_filters( 'matech_core_icon_sprite_url', '' );

	$data = array(
		'postType'    => $post_type,
		'panelTitle'  => $groups[ $post_type ]['title'] ?? '',
		'fields'      => $fields,
		'icons'       => array_values( array_map( 'strval', $icons ) ),
		'sprite'      => esc_url_raw( $sprite ),
		'cta'         => array(
			'title'  => (string) ( $settings['cta.title'] ?? '' ),
			'text'   => (string) ( $settings['cta.text'] ?? '' ),
			'button' => (string) ( $settings['cta.button'] ?? '' ),
			'phone'  => (string) ( $settings['contact.phone'] ?? '' ),
		),
		'solutions'   => matech_core_editor_solution_choices(),
		'settingsUrl' => admin_url( 'admin.php?page=matech-settings&tab=layout' ),
		'adminUrl'    => admin_url(),
	);

	wp_add_inline_script( 'matech-core-editor', 'window.matechCore = ' . wp_json_encode( $data ) . ';', 'before' );
}
add_action( 'enqueue_block_editor_assets', 'matech_core_editor_assets' );

/**
 * Inquiry types for the "pre-select in the quote form" option.
 *
 * @return array<int, array{value: string, label: string}>
 */
function matech_core_editor_solution_choices() {
	$choices = array(
		array(
			'value' => '',
			'label' => __( '— None —', 'matech-core' ),
		),
	);

	if ( function_exists( 'matech_inquiry_options' ) ) {
		foreach ( matech_inquiry_options() as $value => $label ) {
			$choices[] = array(
				'value' => (string) $value,
				'label' => (string) $label,
			);
		}
	}

	return $choices;
}
