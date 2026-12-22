<?php
/**
 * Custom post types.
 *
 * - mt_project  /projects/{slug}/   Projects (title, description, image + gallery,
 *                                   client, location, category, solutions).
 * - mt_partner  (no public URL)     Partners directory (logo, description,
 *                                   industry, website, related solutions).
 * - mt_product  /products/{slug}/   Product catalog (image, category, brand,
 *                                   description, datasheet, stock status).
 * - mt_inquiry  (private)           Stored quote / inquiry submissions.
 *
 * The /projects/ and /products/ index pages are regular WordPress pages
 * rendered by the theme, so the post types have no archives.
 *
 * @package MatechCore
 */

defined( 'ABSPATH' ) || exit;

/**
 * Builds the label set for a post type.
 *
 * @param string $singular Singular name.
 * @param string $plural   Plural name.
 * @return array<string, string>
 */
function matech_core_labels( $singular, $plural ) {
	return array(
		'name'                  => $plural,
		'singular_name'         => $singular,
		'menu_name'             => $plural,
		/* translators: %s: singular item name. */
		'add_new_item'          => sprintf( __( 'Add %s', 'matech-core' ), $singular ),
		/* translators: %s: singular item name. */
		'edit_item'             => sprintf( __( 'Edit %s', 'matech-core' ), $singular ),
		/* translators: %s: singular item name. */
		'new_item'              => sprintf( __( 'New %s', 'matech-core' ), $singular ),
		/* translators: %s: singular item name. */
		'view_item'             => sprintf( __( 'View %s', 'matech-core' ), $singular ),
		/* translators: %s: plural item name. */
		'search_items'          => sprintf( __( 'Search %s', 'matech-core' ), $plural ),
		/* translators: %s: plural item name. */
		'not_found'             => sprintf( __( 'No %s found.', 'matech-core' ), strtolower( $plural ) ),
		/* translators: %s: plural item name. */
		'all_items'             => sprintf( __( 'All %s', 'matech-core' ), $plural ),
		'featured_image'        => __( 'Featured image', 'matech-core' ),
		'set_featured_image'    => __( 'Set featured image', 'matech-core' ),
		'remove_featured_image' => __( 'Remove featured image', 'matech-core' ),
	);
}

/**
 * Registers the post types.
 *
 * @return void
 */
function matech_core_register_post_types() {
	register_post_type(
		'mt_project',
		array(
			'labels'        => matech_core_labels( __( 'Project', 'matech-core' ), __( 'Projects', 'matech-core' ) ),
			'public'        => true,
			'has_archive'   => false,
			'rewrite'       => array(
				'slug'       => 'projects',
				'with_front' => false,
			),
			'menu_icon'     => 'dashicons-portfolio',
			'menu_position' => 21,
			'supports'      => array( 'title', 'editor', 'excerpt', 'thumbnail', 'page-attributes', 'custom-fields' ),
			'show_in_rest'  => true,
		)
	);

	$partner_labels                       = matech_core_labels( __( 'Partner', 'matech-core' ), __( 'Partners', 'matech-core' ) );
	$partner_labels['featured_image']     = __( 'Logo', 'matech-core' );
	$partner_labels['set_featured_image'] = __( 'Set logo', 'matech-core' );

	register_post_type(
		'mt_partner',
		array(
			'labels'             => $partner_labels,
			'public'             => false,
			'publicly_queryable' => false,
			'show_ui'            => true,
			'show_in_nav_menus'  => false,
			'menu_icon'          => 'dashicons-groups',
			'menu_position'      => 22,
			'supports'           => array( 'title', 'thumbnail', 'page-attributes', 'custom-fields' ),
			'show_in_rest'       => true,
		)
	);

	$product_labels                       = matech_core_labels( __( 'Product', 'matech-core' ), __( 'Products', 'matech-core' ) );
	$product_labels['featured_image']     = __( 'Product image', 'matech-core' );
	$product_labels['set_featured_image'] = __( 'Set product image', 'matech-core' );

	register_post_type(
		'mt_product',
		array(
			'labels'        => $product_labels,
			'public'        => true,
			'has_archive'   => false,
			'rewrite'       => array(
				'slug'       => 'products',
				'with_front' => false,
			),
			'menu_icon'     => 'dashicons-products',
			'menu_position' => 23,
			'supports'      => array( 'title', 'editor', 'excerpt', 'thumbnail', 'custom-fields' ),
			'show_in_rest'  => true,
		)
	);

	register_post_type(
		'mt_inquiry',
		array(
			'labels'              => matech_core_labels( __( 'Inquiry', 'matech-core' ), __( 'Inquiries', 'matech-core' ) ),
			'public'              => false,
			'show_ui'             => true,
			'show_in_menu'        => true,
			'show_in_rest'        => false,
			'exclude_from_search' => true,
			'menu_icon'           => 'dashicons-email-alt',
			'menu_position'       => 24,
			'supports'            => array( 'title' ),
			'capability_type'     => 'post',
			'capabilities'        => array( 'create_posts' => 'do_not_allow' ),
			'map_meta_cap'        => true,
		)
	);
}
add_action( 'init', 'matech_core_register_post_types' );

/**
 * Keeps plugin post types out of the core XML sitemap where they have no
 * public page (partners, inquiries).
 *
 * @param array<string, WP_Post_Type> $post_types Post types in the sitemap.
 * @return array<string, WP_Post_Type>
 */
function matech_core_sitemap_post_types( $post_types ) {
	unset( $post_types['mt_partner'], $post_types['mt_inquiry'] );

	return $post_types;
}
add_filter( 'wp_sitemaps_post_types', 'matech_core_sitemap_post_types' );
