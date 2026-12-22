<?php
/**
 * Front-end performance: head cleanup and resource hints.
 *
 * @package Matech
 */

defined( 'ABSPATH' ) || exit;

/**
 * Removes default output that this site does not use.
 *
 * @return void
 */
function matech_cleanup_head() {
	// Emoji detection script and styles (browsers render emoji natively).
	remove_action( 'wp_head', 'print_emoji_detection_script', 7 );
	remove_action( 'admin_print_scripts', 'print_emoji_detection_script' );
	remove_action( 'wp_enqueue_scripts', 'wp_enqueue_emoji_styles' );
	remove_action( 'admin_enqueue_scripts', 'wp_enqueue_emoji_styles' );
	remove_action( 'wp_print_styles', 'print_emoji_styles' ); // Pre-6.4 hook.
	remove_action( 'admin_print_styles', 'print_emoji_styles' ); // Pre-6.4 hook.
	remove_filter( 'the_content_feed', 'wp_staticize_emoji' );
	remove_filter( 'comment_text_rss', 'wp_staticize_emoji' );
	remove_filter( 'wp_mail', 'wp_staticize_emoji_for_email' );

	// Legacy / unused discovery links.
	remove_action( 'wp_head', 'rsd_link' );
	remove_action( 'wp_head', 'wlwmanifest_link' );
	remove_action( 'wp_head', 'wp_shortlink_wp_head' );
	remove_action( 'wp_head', 'wp_generator' );
	remove_action( 'wp_head', 'wp_oembed_add_discovery_links' );
	remove_action( 'wp_head', 'wp_oembed_add_host_js' );
}
add_action( 'init', 'matech_cleanup_head' );

/**
 * Removes the emoji CDN from DNS prefetch hints.
 *
 * @param array<int, string|array> $urls          Hint URLs.
 * @param string                   $relation_type Hint type.
 * @return array<int, string|array>
 */
function matech_resource_hints( $urls, $relation_type ) {
	if ( 'dns-prefetch' !== $relation_type ) {
		return $urls;
	}

	return array_values(
		array_filter(
			$urls,
			static function ( $url ) {
				return ! is_string( $url ) || ! str_contains( $url, 's.w.org/images/core/emoji' );
			}
		)
	);
}
add_filter( 'wp_resource_hints', 'matech_resource_hints', 10, 2 );

// Load CSS only for core blocks actually present on the page.
add_filter( 'should_load_separate_core_block_assets', '__return_true' );

/**
 * Preloads the primary web font so text renders without a late swap.
 *
 * @return void
 */
function matech_preload_fonts() {
	$font = '/assets/fonts/inter/inter-latin-opsz-normal.woff2';

	if ( ! file_exists( MATECH_THEME_DIR . $font ) ) {
		return;
	}

	printf(
		'<link rel="preload" href="%s" as="font" type="font/woff2" crossorigin>' . "\n",
		esc_url( MATECH_THEME_URI . $font )
	);
}
add_action( 'wp_head', 'matech_preload_fonts', 1 );
