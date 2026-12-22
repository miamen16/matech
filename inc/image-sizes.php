<?php
/**
 * Registered image sizes.
 *
 * Keep this list short: every size is generated for every upload.
 *
 * @package Matech
 */

defined( 'ABSPATH' ) || exit;

/**
 * Registers theme image sizes.
 *
 * @return void
 */
function matech_register_image_sizes() {
	set_post_thumbnail_size( 640, 400, true );

	add_image_size( 'matech-hero', 1920, 1080, false ); // Page and hero backgrounds.
	add_image_size( 'matech-card', 640, 400, true );    // Cards (solutions, products, projects).
	add_image_size( 'matech-feature', 1200, 800, true ); // Featured project, large media panels.
	add_image_size( 'matech-logo', 240, 120, false );   // Partner and client logos.
	add_image_size( 'matech-thumb', 320, 320, true );   // Small square thumbnails.
}
add_action( 'after_setup_theme', 'matech_register_image_sizes' );

/**
 * Exposes the card size in the editor's image size dropdown.
 *
 * @param array<string, string> $sizes Size names keyed by slug.
 * @return array<string, string>
 */
function matech_image_size_names( $sizes ) {
	$sizes['matech-card'] = __( 'Card (640 × 400)', 'matech' );

	return $sizes;
}
add_filter( 'image_size_names_choose', 'matech_image_size_names' );
