<?php
/**
 * Read API for themes: partners, projects and products as plain arrays.
 *
 * Themes call these (guarded with function_exists) and fall back to their
 * own defaults when the plugin is inactive or a list is still empty.
 *
 * @package MatechCore
 */

defined( 'ABSPATH' ) || exit;

/**
 * Solution term names of a post.
 *
 * @param int $post_id Post ID.
 * @return string[]
 */
function matech_core_solution_names( $post_id ) {
	$terms = get_the_terms( $post_id, 'mt_solution' );

	return is_array( $terms ) ? wp_list_pluck( $terms, 'name' ) : array();
}

/**
 * Published partners, in menu order.
 *
 * @return array<int, array{id: int, slug: string, name: string, industry: string, description: string, logo_id: int, website: string, solutions: string[], url: string}>
 */
function matech_core_partners() {
	$posts = get_posts(
		array(
			'post_type'      => 'mt_partner',
			'post_status'    => 'publish',
			'posts_per_page' => 100,
			'orderby'        => array(
				'menu_order' => 'ASC',
				'title'      => 'ASC',
			),
			'no_found_rows'  => true,
		)
	);

	return array_map(
		static function ( $post ) {
			return array(
				'id'          => $post->ID,
				'slug'        => $post->post_name,
				'name'        => get_the_title( $post ),
				'industry'    => (string) matech_core_meta( $post->ID, 'industry' ),
				'description' => (string) matech_core_meta( $post->ID, 'description' ),
				'country'     => (string) matech_core_meta( $post->ID, 'country' ),
				'logo_id'     => (int) get_post_thumbnail_id( $post ),
				'website'     => (string) matech_core_meta( $post->ID, 'website' ),
				'solutions'   => matech_core_solution_names( $post->ID ),
				'url'         => home_url( '/partners/#' . $post->post_name ),
			);
		},
		$posts
	);
}

/**
 * Project data for a post.
 *
 * @param WP_Post|int $post Project.
 * @return array
 */
function matech_core_project_data( $post ) {
	$post       = get_post( $post );
	$categories = get_the_terms( $post->ID, 'mt_project_category' );

	return array(
		'id'         => $post->ID,
		'title'      => get_the_title( $post ),
		'url'        => get_permalink( $post ),
		'client'     => (string) matech_core_meta( $post->ID, 'client' ),
		'location'   => (string) matech_core_meta( $post->ID, 'location' ),
		'text'       => has_excerpt( $post ) ? get_the_excerpt( $post ) : wp_trim_words( wp_strip_all_tags( $post->post_content ), 24 ),
		'image_id'   => (int) get_post_thumbnail_id( $post ),
		'gallery'    => array_filter( array_map( 'absint', explode( ',', (string) matech_core_meta( $post->ID, 'gallery' ) ) ) ),
		'featured'   => '1' === matech_core_meta( $post->ID, 'featured' ),
		'categories' => is_array( $categories ) ? wp_list_pluck( $categories, 'name' ) : array(),
		'solutions'  => matech_core_solution_names( $post->ID ),
	);
}

/**
 * Published projects.
 *
 * @param array $args {
 *     Optional. Query arguments.
 *     @type string $category Project category slug.
 *     @type bool   $featured Only featured projects.
 *     @type int    $limit    Maximum number. Default 50.
 *     @type int    $exclude  Project ID to leave out.
 * }
 * @return array[]
 */
function matech_core_projects( $args = array() ) {
	$args  = wp_parse_args(
		$args,
		array(
			'category' => '',
			'featured' => false,
			'limit'    => 50,
			'exclude'  => 0,
		)
	);
	$query = array(
		'post_type'      => 'mt_project',
		'post_status'    => 'publish',
		'posts_per_page' => min( 100, absint( $args['limit'] ) ),
		'orderby'        => array(
			'menu_order' => 'ASC',
			'date'       => 'DESC',
		),
		'no_found_rows'  => true,
	);

	if ( $args['exclude'] ) {
		$query['post__not_in'] = array( absint( $args['exclude'] ) );
	}
	if ( $args['category'] ) {
		$query['tax_query'] = array( // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_tax_query -- Small, bounded catalog.
			array(
				'taxonomy' => 'mt_project_category',
				'field'    => 'slug',
				'terms'    => sanitize_title( $args['category'] ),
			),
		);
	}
	if ( $args['featured'] ) {
		$query['meta_key']   = MATECH_CORE_META . 'featured'; // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_meta_key -- Small, bounded catalog.
		$query['meta_value'] = '1'; // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_meta_value -- Small, bounded catalog.
	}

	return array_map( 'matech_core_project_data', get_posts( $query ) );
}

/**
 * Product data for a post.
 *
 * @param WP_Post|int $post Product.
 * @return array
 */
function matech_core_product_data( $post ) {
	$post       = get_post( $post );
	$partner_id = absint( matech_core_meta( $post->ID, 'partner' ) );
	$datasheet  = absint( matech_core_meta( $post->ID, 'datasheet' ) );
	$stock      = (string) matech_core_meta( $post->ID, 'stock' );
	$choices    = matech_core_stock_choices();
	$terms      = get_the_terms( $post->ID, 'mt_solution' );
	$terms      = is_array( $terms ) ? $terms : array();
	$domain     = $terms ? matech_core_domain_of( $terms[0] ) : null;
	$file       = $datasheet ? get_attached_file( $datasheet ) : '';

	return array(
		'id'          => $post->ID,
		'title'       => get_the_title( $post ),
		'url'         => get_permalink( $post ),
		'text'        => has_excerpt( $post ) ? get_the_excerpt( $post ) : wp_trim_words( wp_strip_all_tags( $post->post_content ), 22 ),
		'image_id'    => (int) get_post_thumbnail_id( $post ),
		'gallery'     => array_filter( array_map( 'absint', explode( ',', (string) matech_core_meta( $post->ID, 'gallery' ) ) ) ),
		'model'       => (string) matech_core_meta( $post->ID, 'model' ),
		'stock'       => $stock,
		'stock_label' => '' !== $stock ? ( $choices[ $stock ] ?? '' ) : '',
		'brand'       => $partner_id ? get_the_title( $partner_id ) : '',
		'brand_id'    => $partner_id,
		'brand_slug'  => $partner_id ? (string) get_post_field( 'post_name', $partner_id ) : '',
		'brand_logo'  => $partner_id ? (int) get_post_thumbnail_id( $partner_id ) : 0,
		'categories'  => wp_list_pluck( $terms, 'name' ),
		'domain'      => $domain ? $domain->slug : '',
		'domain_name' => $domain ? $domain->name : '',
		'datasheet'   => $datasheet ? array(
			'url'  => (string) wp_get_attachment_url( $datasheet ),
			'size' => $file && file_exists( $file ) ? size_format( (int) filesize( $file ) ) : '',
		) : null,
		'specs'       => matech_core_pairs( (string) matech_core_meta( $post->ID, 'specs' ) ),
	);
}

/**
 * Catalog query with whitelisted filters.
 *
 * @param array $args {
 *     Optional. Query arguments.
 *     @type string $category Solution term slug (domain or component).
 *     @type string $brand    Partner slug.
 *     @type string $search   Search text.
 *     @type int    $paged    Page number.
 *     @type int    $per_page Items per page. Default 12.
 *     @type int    $exclude  Product ID to leave out.
 *     @type string $orderby  "title" (A–Z, default) or "date" (newest first).
 * }
 * @return WP_Query
 */
function matech_core_product_query( $args = array() ) {
	$args  = wp_parse_args(
		$args,
		array(
			'category' => '',
			'brand'    => '',
			'search'   => '',
			'paged'    => 1,
			'per_page' => 12,
			'exclude'  => 0,
			'orderby'  => 'title',
		)
	);
	$query = array(
		'post_type'      => 'mt_product',
		'post_status'    => 'publish',
		'posts_per_page' => min( 48, max( 1, absint( $args['per_page'] ) ) ),
		'paged'          => max( 1, absint( $args['paged'] ) ),
		'orderby'        => 'date' === $args['orderby'] ? 'date' : 'title',
		'order'          => 'date' === $args['orderby'] ? 'DESC' : 'ASC',
	);

	$category = sanitize_title( (string) $args['category'] );
	if ( '' !== $category && term_exists( $category, 'mt_solution' ) ) {
		$query['tax_query'] = array( // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_tax_query -- Indexed taxonomy query.
			array(
				'taxonomy'         => 'mt_solution',
				'field'            => 'slug',
				'terms'            => $category,
				'include_children' => true,
			),
		);
	}

	$brand = sanitize_title( (string) $args['brand'] );
	if ( '' !== $brand ) {
		$partner = get_page_by_path( $brand, OBJECT, 'mt_partner' );
		// Unknown brand → no results rather than an unfiltered list.
		$query['meta_query'] = array( // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_meta_query -- Small, bounded catalog.
			array(
				'key'   => MATECH_CORE_META . 'partner',
				'value' => $partner ? (string) $partner->ID : '-1',
			),
		);
	}

	if ( $args['exclude'] ) {
		$query['post__not_in'] = array( absint( $args['exclude'] ) );
	}

	$search = mb_substr( sanitize_text_field( (string) $args['search'] ), 0, 80 );
	if ( '' !== $search ) {
		$query['post__in'] = matech_core_product_search_ids( $query, $search );
	}

	return new WP_Query( $query );
}

/**
 * IDs of products whose title/content or model number match the text,
 * within the other active filters. Two bounded ID-only queries instead
 * of hand-written SQL.
 *
 * @param array  $query  Catalog query arguments (filters).
 * @param string $search Sanitized search text.
 * @return int[] Matching IDs, or [0] when nothing matches.
 */
function matech_core_product_search_ids( $query, $search ) {
	$base = array_merge(
		$query,
		array(
			'fields'         => 'ids',
			'posts_per_page' => 500, // phpcs:ignore WordPress.WP.PostsPerPage.posts_per_page_posts_per_page -- ID-only lookup over a bounded catalog.
			'paged'          => 1,
			'no_found_rows'  => true,
		)
	);

	$by_text = get_posts( array_merge( $base, array( 's' => $search ) ) );

	$by_model = get_posts(
		array_merge(
			$base,
			array(
				'meta_query' => array_merge( // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_meta_query -- Small, bounded catalog.
					(array) ( $query['meta_query'] ?? array() ),
					array(
						array(
							'key'     => MATECH_CORE_META . 'model',
							'value'   => $search,
							'compare' => 'LIKE',
						),
					),
				),
			)
		)
	);

	$ids = array_values( array_unique( array_map( 'absint', array_merge( $by_text, $by_model ) ) ) );

	return $ids ? $ids : array( 0 );
}

/**
 * Filter choices for the catalog: domains and brands that have products.
 *
 * @return array{categories: array<string, string>, brands: array<string, string>}
 */
function matech_core_catalog_filters() {
	$categories = array();
	foreach ( matech_core_domains() as $term ) {
		$categories[ $term->slug ] = $term->name;
	}

	$brands = array();
	foreach ( matech_core_partners() as $partner ) {
		$brands[ $partner['slug'] ] = $partner['name'];
	}

	return array(
		'categories' => $categories,
		'brands'     => $brands,
	);
}

/**
 * Number of published products (cached per request).
 *
 * @return int
 */
function matech_core_product_count() {
	$counts = wp_count_posts( 'mt_product' );

	return isset( $counts->publish ) ? (int) $counts->publish : 0;
}
