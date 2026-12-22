<?php
/**
 * Front-end asset loading.
 *
 * Assets are compiled by @wordpress/scripts into /build. Each entry has a
 * generated *.asset.php file holding its dependencies and a content hash
 * that is used as the version for cache busting.
 *
 * @package Matech
 */

defined( 'ABSPATH' ) || exit;

/**
 * Reads the generated metadata for a build entry.
 *
 * @param string $entry Entry name, e.g. 'main'.
 * @return array{dependencies: string[], version: string}|null Null when the entry was not built.
 */
function matech_get_asset_meta( $entry ) {
	// Entry names are internal slugs. Not sanitize_file_name(): it rewrites
	// names that equal a known file extension ("pages" → "unnamed-file.pages").
	if ( ! preg_match( '/^[a-z0-9-]+$/', (string) $entry ) ) {
		return null;
	}

	$file = MATECH_THEME_DIR . '/build/' . $entry . '.asset.php';

	if ( ! is_readable( $file ) ) {
		return null;
	}

	$meta = require $file;

	if ( ! is_array( $meta ) ) {
		return null;
	}

	return array(
		'dependencies' => isset( $meta['dependencies'] ) ? (array) $meta['dependencies'] : array(),
		'version'      => isset( $meta['version'] ) ? (string) $meta['version'] : MATECH_THEME_VERSION,
	);
}

/**
 * Enqueues a compiled entry's stylesheet (with RTL variant when present).
 *
 * @param string $handle Style handle.
 * @param string $entry  Build entry name.
 * @return void
 */
function matech_enqueue_entry_style( $handle, $entry ) {
	$meta = matech_get_asset_meta( $entry );
	$file = '/build/' . $entry . '.css';

	if ( ! $meta || ! file_exists( MATECH_THEME_DIR . $file ) ) {
		return;
	}

	wp_enqueue_style( $handle, MATECH_THEME_URI . $file, array(), $meta['version'] );

	if ( file_exists( MATECH_THEME_DIR . '/build/' . $entry . '-rtl.css' ) ) {
		wp_style_add_data( $handle, 'rtl', 'replace' );
	}
}

/**
 * Enqueues a compiled entry's script, deferred in the footer.
 *
 * @param string $handle Script handle.
 * @param string $entry  Build entry name.
 * @return bool Whether the script was enqueued.
 */
function matech_enqueue_entry_script( $handle, $entry ) {
	$meta = matech_get_asset_meta( $entry );
	$file = '/build/' . $entry . '.js';

	if ( ! $meta || ! file_exists( MATECH_THEME_DIR . $file ) ) {
		return false;
	}

	wp_enqueue_script(
		$handle,
		MATECH_THEME_URI . $file,
		$meta['dependencies'],
		$meta['version'],
		array(
			'in_footer' => true,
			'strategy'  => 'defer',
		)
	);

	return true;
}

/**
 * Enqueues global front-end assets.
 *
 * Page-specific bundles (catalog, contact) will be added here with
 * conditional checks when those templates are built.
 *
 * @return void
 */
function matech_enqueue_assets() {
	matech_enqueue_entry_style( 'matech-main', 'main' );

	if ( matech_enqueue_entry_script( 'matech-main', 'main' ) ) {
		$config = array(
			'i18n' => array(
				'openMenu'  => __( 'Open menu', 'matech' ),
				'closeMenu' => __( 'Close menu', 'matech' ),
			),
		);

		wp_add_inline_script(
			'matech-main',
			'window.matechTheme = ' . wp_json_encode( $config ) . ';',
			'before'
		);
	}
}
add_action( 'wp_enqueue_scripts', 'matech_enqueue_assets' );

/**
 * Swaps the "no-js" class for "js" before first paint, so CSS can
 * progressively enhance components that need JavaScript.
 *
 * @return void
 */
function matech_js_detection() {
	wp_print_inline_script_tag( "document.documentElement.classList.replace('no-js','js');" );
}
add_action( 'wp_head', 'matech_js_detection', 0 );
