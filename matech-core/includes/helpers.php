<?php
/**
 * Shared helpers.
 *
 * @package MatechCore
 */

defined( 'ABSPATH' ) || exit;

/**
 * Meta key prefix for all plugin fields (underscore: hidden from the
 * generic Custom Fields box).
 */
const MATECH_CORE_META = '_mt_';

/**
 * Reads a plugin meta field.
 *
 * @param int    $post_id Post ID.
 * @param string $key     Field key without prefix.
 * @return mixed
 */
function matech_core_meta( $post_id, $key ) {
	return get_post_meta( (int) $post_id, MATECH_CORE_META . $key, true );
}

/**
 * Plugin settings with defaults.
 *
 * @return array<string, mixed>
 */
function matech_core_settings() {
	$defaults = array(
		'sales_email'    => 'info@matechme.com',
		'presales_email' => 'info@matechme.com',
		'autoreply'      => 1,
		'retention_days' => 365,
		'consent'        => __( 'I agree that MATECH Communication may use these details to respond to my inquiry.', 'matech-core' ),
	);

	return wp_parse_args( (array) get_option( 'matech_core_settings', array() ), $defaults );
}

/**
 * Settings bridge for the theme (matech_theme_option() calls this first).
 * Site-wide values come from MATECH Settings (site-settings.php), inquiry
 * form values from the Inquiries tab. Returns null for keys the plugin
 * does not own, so the theme falls back to its own values.
 *
 * @param string $key Setting path, e.g. 'forms.sales_email'.
 * @return mixed|null
 */
function matech_option( $key ) {
	if ( function_exists( 'matech_core_site_value' ) ) {
		$site = matech_core_site_value( $key );
		if ( null !== $site ) {
			return $site;
		}
	}

	$map = array(
		'forms.sales_email'    => 'sales_email',
		'forms.presales_email' => 'presales_email',
		'forms.consent'        => 'consent',
	);

	if ( ! isset( $map[ $key ] ) ) {
		return null;
	}

	$settings = matech_core_settings();

	return $settings[ $map[ $key ] ] ?? null;
}

/**
 * Splits text into trimmed, non-empty lines.
 *
 * @param string $text Text.
 * @return string[]
 */
function matech_core_lines( $text ) {
	return array_values( array_filter( array_map( 'trim', preg_split( '/\r\n|\r|\n/', (string) $text ) ), 'strlen' ) );
}

/**
 * Parses "Label: value" lines into pairs (product specifications).
 *
 * @param string $text Text.
 * @return array<int, array{label: string, value: string}>
 */
function matech_core_pairs( $text ) {
	$pairs = array();

	foreach ( matech_core_lines( $text ) as $line ) {
		$parts = array_map( 'trim', explode( ':', $line, 2 ) );

		$pairs[] = array(
			'label' => $parts[0],
			'value' => $parts[1] ?? '',
		);
	}

	return $pairs;
}
