<?php
/**
 * Living style guide ("Design System" page template).
 *
 * Internal review tool: visible only to users who can edit pages, never
 * indexed, excluded from the XML sitemap, and its stylesheet is loaded
 * only on that page.
 *
 * @package Matech
 */

defined( 'ABSPATH' ) || exit;

const MATECH_DESIGN_SYSTEM_TEMPLATE = 'page-templates/design-system.php';

/**
 * Whether the current request is the style guide page.
 *
 * @return bool
 */
function matech_is_design_system() {
	return is_page_template( MATECH_DESIGN_SYSTEM_TEMPLATE );
}

/**
 * Returns a 404 to visitors who cannot edit pages.
 *
 * @return void
 */
function matech_design_system_access() {
	if ( ! matech_is_design_system() || current_user_can( 'edit_pages' ) ) {
		return;
	}

	global $wp_query;
	$wp_query->set_404();
	status_header( 404 );
	nocache_headers();
}
add_action( 'template_redirect', 'matech_design_system_access' );

/**
 * Adds noindex to the style guide.
 *
 * @param array<string, bool|string> $robots Robots directives.
 * @return array<string, bool|string>
 */
function matech_design_system_robots( $robots ) {
	if ( matech_is_design_system() ) {
		$robots['noindex']  = true;
		$robots['nofollow'] = true;
	}

	return $robots;
}
add_filter( 'wp_robots', 'matech_design_system_robots' );

/**
 * Excludes style guide pages from the core XML sitemap.
 *
 * @param array<string, mixed> $args      WP_Query arguments.
 * @param string               $post_type Post type being listed.
 * @return array<string, mixed>
 */
function matech_design_system_sitemap( $args, $post_type ) {
	if ( 'page' !== $post_type ) {
		return $args;
	}

	// phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_meta_query -- Sitemap generation is cached and infrequent.
	$args['meta_query']   = isset( $args['meta_query'] ) ? (array) $args['meta_query'] : array();
	$args['meta_query'][] = array(
		'relation' => 'OR',
		array(
			'key'     => '_wp_page_template',
			'value'   => MATECH_DESIGN_SYSTEM_TEMPLATE,
			'compare' => '!=',
		),
		array(
			'key'     => '_wp_page_template',
			'compare' => 'NOT EXISTS',
		),
	);

	return $args;
}
add_filter( 'wp_sitemaps_posts_query_args', 'matech_design_system_sitemap', 10, 2 );

/**
 * Loads the style guide's own stylesheet on that page only.
 *
 * @return void
 */
function matech_design_system_assets() {
	if ( matech_is_design_system() ) {
		matech_enqueue_entry_style( 'matech-design-system', 'design-system' );
	}
}
add_action( 'wp_enqueue_scripts', 'matech_design_system_assets', 20 );
