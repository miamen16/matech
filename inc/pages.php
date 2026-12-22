<?php
/**
 * Creates the site pages from the approved sitemap, with the right
 * template, parent and order, at the URLs the menus link to.
 *
 * - Runs when the theme is activated (missing pages only).
 * - Can be run again from Pages via the "Create MATECH pages" notice.
 * - Never modifies or overwrites existing pages.
 *
 * @package Matech
 */

defined( 'ABSPATH' ) || exit;

/**
 * Page definitions (parents before children).
 *
 * @return array<int, array{path: string, title: string, template: string, order: int, meta?: array}>
 */
function matech_default_pages() {
	$t     = matech_page_templates();
	$pages = array(
		array(
			'path'     => 'about-us',
			'title'    => __( 'About Us', 'matech' ),
			'template' => $t['about'],
			'order'    => 1,
		),
		array(
			'path'     => 'solutions',
			'title'    => __( 'Solutions', 'matech' ),
			'template' => $t['solutions'],
			'order'    => 2,
		),
	);

	foreach ( matech_solution_domains() as $index => $domain ) {
		$pages[] = array(
			'path'     => trim( $domain['path'], '/' ),
			'title'    => $domain['title'],
			'template' => $t['domain'],
			'order'    => $index + 1,
			'meta'     => array( MATECH_FIELD_PREFIX . 'domain' => $domain['slug'] ),
		);
	}

	return array_merge(
		$pages,
		array(
			array(
				'path'     => 'solutions/system-integration',
				'title'    => __( 'System Integration', 'matech' ),
				'template' => $t['system-integration'],
				'order'    => 8,
			),
			array(
				'path'     => 'products',
				'title'    => __( 'Products & Stock', 'matech' ),
				'template' => $t['products'],
				'order'    => 3,
			),
			array(
				'path'     => 'partners',
				'title'    => __( 'Partners', 'matech' ),
				'template' => $t['partners'],
				'order'    => 4,
			),
			array(
				'path'     => 'projects',
				'title'    => __( 'Projects', 'matech' ),
				'template' => $t['projects'],
				'order'    => 5,
			),
			array(
				'path'     => 'contact-us',
				'title'    => __( 'Contact Us', 'matech' ),
				'template' => $t['contact'],
				'order'    => 6,
			),
		)
	);
}

/**
 * Paths of default pages that do not exist yet.
 *
 * @return string[]
 */
function matech_missing_pages() {
	$missing = array();

	foreach ( matech_default_pages() as $page ) {
		if ( ! get_page_by_path( $page['path'] ) ) {
			$missing[] = $page['path'];
		}
	}

	return $missing;
}

/**
 * Creates missing pages. Existing pages are left untouched.
 *
 * @return int Number of pages created.
 */
function matech_create_default_pages() {
	$created = 0;

	foreach ( matech_default_pages() as $page ) {
		if ( get_page_by_path( $page['path'] ) ) {
			continue;
		}

		$parts     = explode( '/', $page['path'] );
		$slug      = array_pop( $parts );
		$parent    = $parts ? get_page_by_path( implode( '/', $parts ) ) : null;
		$parent_id = $parent instanceof WP_Post ? $parent->ID : 0;

		$page_id = wp_insert_post(
			array(
				'post_type'     => 'page',
				'post_status'   => 'publish',
				'post_title'    => $page['title'],
				'post_name'     => $slug,
				'post_parent'   => $parent_id,
				'menu_order'    => $page['order'],
				'post_content'  => '',
				'page_template' => $page['template'],
			),
			true
		);

		if ( is_wp_error( $page_id ) ) {
			continue;
		}

		foreach ( $page['meta'] ?? array() as $key => $value ) {
			update_post_meta( $page_id, $key, $value );
		}

		++$created;
	}

	return $created;
}
add_action( 'after_switch_theme', 'matech_create_default_pages', 5 );

/**
 * Notice on the Pages screen when sitemap pages are missing.
 *
 * @return void
 */
function matech_default_pages_notice() {
	$screen = get_current_screen();

	if ( ! $screen || 'edit-page' !== $screen->id || ! current_user_can( 'publish_pages' ) ) {
		return;
	}

	$missing = matech_missing_pages();

	if ( ! $missing ) {
		return;
	}

	$url = wp_nonce_url( admin_url( 'admin-post.php?action=matech_create_pages' ), 'matech_create_pages' );

	printf(
		'<div class="notice notice-warning"><p>%1$s <code>%2$s</code></p><p><a class="button button-primary" href="%3$s">%4$s</a></p></div>',
		esc_html__( 'MATECH: these sitemap pages are missing:', 'matech' ),
		esc_html( implode( ', ', array_map( static fn( $p ) => '/' . $p . '/', $missing ) ) ),
		esc_url( $url ),
		esc_html__( 'Create MATECH pages', 'matech' )
	);
}
add_action( 'admin_notices', 'matech_default_pages_notice' );

/**
 * Handles the "Create MATECH pages" button.
 *
 * @return void
 */
function matech_handle_create_pages() {
	if ( ! current_user_can( 'publish_pages' ) ) {
		wp_die( esc_html__( 'You are not allowed to create pages.', 'matech' ), 403 );
	}

	check_admin_referer( 'matech_create_pages' );

	matech_create_default_pages();

	wp_safe_redirect( admin_url( 'edit.php?post_type=page' ) );
	exit;
}
add_action( 'admin_post_matech_create_pages', 'matech_handle_create_pages' );

/**
 * Loads the internal-pages stylesheet on the theme's page templates, and
 * the contact script (form + map) on the Contact page.
 *
 * @return void
 */
function matech_pages_assets() {
	// Product and project pages (matech-core) share the internal-pages styles.
	if ( is_singular( array( 'mt_product', 'mt_project' ) ) ) {
		matech_enqueue_entry_style( 'matech-pages', 'pages' );
		return;
	}

	// Block pages load their styles with the blocks (build/blocks.css).
	if ( ! is_page() || matech_is_block_page( get_queried_object_id() ) ) {
		return;
	}

	$template = (string) get_page_template_slug( get_queried_object_id() );

	if ( ! in_array( $template, matech_page_templates(), true ) ) {
		return;
	}

	matech_enqueue_entry_style( 'matech-pages', 'pages' );

	if ( matech_page_templates()['contact'] === $template ) {
		matech_enqueue_entry_script( 'matech-contact', 'contact' );
	}
}
add_action( 'wp_enqueue_scripts', 'matech_pages_assets', 20 );
