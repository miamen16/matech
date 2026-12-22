<?php
/**
 * Theme setup: supports, menus, text domain.
 *
 * @package Matech
 */

defined( 'ABSPATH' ) || exit;

/**
 * Registers theme supports and navigation menus.
 *
 * @return void
 */
function matech_setup() {
	load_theme_textdomain( 'matech', MATECH_THEME_DIR . '/languages' );

	add_theme_support( 'title-tag' );
	add_theme_support( 'automatic-feed-links' );
	add_theme_support( 'post-thumbnails' );
	add_theme_support( 'responsive-embeds' );
	add_theme_support( 'align-wide' );
	add_theme_support(
		'html5',
		array(
			'search-form',
			'gallery',
			'caption',
			'style',
			'script',
			'navigation-widgets',
		)
	);
	add_theme_support(
		'custom-logo',
		array(
			'height'               => 80,
			'width'                => 260,
			'flex-height'          => true,
			'flex-width'           => true,
			'unlink-homepage-logo' => false,
		)
	);

	// Editor gets the same look as the front end.
	add_theme_support( 'editor-styles' );
	add_editor_style( 'build/editor.css' );

	// Curated patterns only; no core/remote pattern library.
	remove_theme_support( 'core-block-patterns' );

	// Pages use the excerpt as the hero intro text.
	add_post_type_support( 'page', 'excerpt' );

	register_nav_menus(
		array(
			'primary'          => __( 'Primary navigation (header)', 'matech' ),
			'footer'           => __( 'Footer: quick links', 'matech' ),
			'footer-solutions' => __( 'Footer: solutions', 'matech' ),
			'legal'            => __( 'Footer: legal links', 'matech' ),
		)
	);
}
add_action( 'after_setup_theme', 'matech_setup' );

/**
 * Sets the content width used by embeds and media.
 *
 * @return void
 */
function matech_content_width() {
	$GLOBALS['content_width'] = (int) apply_filters( 'matech_content_width', 760 ); // phpcs:ignore WordPress.WP.GlobalVariablesOverride.Prohibited -- Core global designed to be set by themes.
}
add_action( 'after_setup_theme', 'matech_content_width', 0 );
