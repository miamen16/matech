<?php
/**
 * Taxonomies.
 *
 * - mt_solution          Hierarchical: 7 solution domains → component
 *                        subcategories. Used as the product category, and
 *                        for related solutions on projects and partners.
 *                        Domain landing pages are WordPress pages, so the
 *                        taxonomy has no public archives.
 * - mt_project_category  Featured / Turnkey Mega & Strategic.
 *
 * @package MatechCore
 */

defined( 'ABSPATH' ) || exit;

/**
 * Registers the taxonomies.
 *
 * @return void
 */
function matech_core_register_taxonomies() {
	register_taxonomy(
		'mt_solution',
		array( 'mt_product', 'mt_project', 'mt_partner' ),
		array(
			'labels'            => array(
				'name'          => __( 'Solutions', 'matech-core' ),
				'singular_name' => __( 'Solution', 'matech-core' ),
				'menu_name'     => __( 'Solutions & categories', 'matech-core' ),
				'all_items'     => __( 'All solutions', 'matech-core' ),
				'edit_item'     => __( 'Edit solution', 'matech-core' ),
				'add_new_item'  => __( 'Add solution or component category', 'matech-core' ),
				'parent_item'   => __( 'Solution domain', 'matech-core' ),
				'search_items'  => __( 'Search solutions', 'matech-core' ),
			),
			'hierarchical'      => true,
			'public'            => false,
			'show_ui'           => true,
			'show_admin_column' => true,
			'show_in_rest'      => true,
			'query_var'         => false,
			'rewrite'           => false,
		)
	);

	register_taxonomy(
		'mt_project_category',
		array( 'mt_project' ),
		array(
			'labels'            => array(
				'name'          => __( 'Project categories', 'matech-core' ),
				'singular_name' => __( 'Project category', 'matech-core' ),
				'all_items'     => __( 'All categories', 'matech-core' ),
				'edit_item'     => __( 'Edit category', 'matech-core' ),
				'add_new_item'  => __( 'Add category', 'matech-core' ),
			),
			'hierarchical'      => true,
			'public'            => false,
			'show_ui'           => true,
			'show_admin_column' => true,
			'show_in_rest'      => true,
			'query_var'         => false,
			'rewrite'           => false,
		)
	);
}
add_action( 'init', 'matech_core_register_taxonomies' );

/**
 * Top-level solution domains (term objects), ordered as created.
 *
 * @return WP_Term[]
 */
function matech_core_domains() {
	$terms = get_terms(
		array(
			'taxonomy'   => 'mt_solution',
			'parent'     => 0,
			'hide_empty' => false,
			'orderby'    => 'term_id',
		)
	);

	return is_array( $terms ) ? $terms : array();
}

/**
 * Domain (top-level term) of a solution term.
 *
 * @param WP_Term $term Term.
 * @return WP_Term
 */
function matech_core_domain_of( $term ) {
	$ancestors = get_ancestors( $term->term_id, 'mt_solution', 'taxonomy' );

	if ( $ancestors ) {
		$root = get_term( (int) end( $ancestors ), 'mt_solution' );
		if ( $root instanceof WP_Term ) {
			return $root;
		}
	}

	return $term;
}
