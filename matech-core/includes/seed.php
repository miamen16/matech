<?php
/**
 * Import of the Sitemap Specification data (idempotent).
 *
 * Creates the 7 solution domains with their component categories, the
 * project categories, the 11 partners and the ZX Mall project. Existing
 * terms and posts (matched by slug) are never modified. No products are
 * created: the specification lists no individual products.
 *
 * Runs once on activation; can be re-run from the notice on the Partners,
 * Projects or Products screens.
 *
 * @package MatechCore
 */

defined( 'ABSPATH' ) || exit;

/**
 * Solution domains and their components (Sitemap §3.1).
 *
 * @return array<string, array{title: string, components: string[]}>
 */
function matech_core_seed_domains() {
	return array(
		'structured-cabling'       => array(
			'title'      => __( 'Structured Cabling', 'matech-core' ),
			'components' => array( 'Copper cables', 'Patch panels', 'Jacks', 'Patch cords', 'Connectors', 'Faceplates', 'Consolidation points', 'Cable organizers' ),
		),
		'fiber-optics'             => array(
			'title'      => __( 'Fiber Optics', 'matech-core' ),
			'components' => array( 'Fiber cables', 'Patch panels', 'Pigtails', 'Patch cords', 'Adapters', 'Splice trays', 'Splitters', 'Wall outlets' ),
		),
		'data-center-connectivity' => array(
			'title'      => __( 'Data Center Connectivity', 'matech-core' ),
			'components' => array( 'Module carriers', 'Fiber modules', 'Copper modules', 'MTP trunks', 'Splice modules', 'Patch cords', 'Complete links', 'LC / MDC / MPO' ),
		),
		'data-center-solutions'    => array(
			'title'      => __( 'Data Center Solutions', 'matech-core' ),
			'components' => array( 'Racks & cabinets (6U to 42U)', 'Cooling systems', 'UPS systems', 'DCIM', 'Battery systems', 'PDUs', 'Aisle containment', 'Sensors' ),
		),
		'enterprise-datacom'       => array(
			'title'      => __( 'Enterprise Datacom', 'matech-core' ),
			'components' => array( 'Switches', 'Routers', 'Wireless access', 'Servers', 'Storage', 'Firewalls', 'Transceivers', 'Network management' ),
		),
		'light-current-systems'    => array(
			'title'      => __( 'Light Current Systems', 'matech-core' ),
			'components' => array( 'CCTV cameras', 'Video recorders', 'Biometric readers', 'Access control', 'Door locks', 'Intercom', 'Alarm systems', 'Card readers' ),
		),
		'digital-power'            => array(
			'title'      => __( 'Digital Power', 'matech-core' ),
			'components' => array( 'Solar panels', 'Inverters', 'Battery storage', 'DC power systems', 'EV chargers', 'Energy meters', 'Optimizers', 'Monitoring' ),
		),
	);
}

/**
 * Partners (company presentation REV05): name => [ industry, description,
 * country ].
 *
 * @return array<string, array{0: string, 1: string, 2: string}>
 */
function matech_core_seed_partners() {
	return array(
		'Kerpen Datacom' => array( 'Data cables', 'Family-owned German maker of high-performance copper and fiber data cables, producing since 1919. It makes its own cable compounds in-house.', 'Germany' ),
		'Studer Cables'  => array( 'Power & data cables', 'Swiss maker of technically demanding special cables for energy, infrastructure, rail and e-mobility, supplying cables since 1939.', 'Switzerland' ),
		'HARTING'        => array( 'Industrial connectivity', 'Family-owned provider of industrial connectivity, known for its Han® heavy-duty connectors that carry data, signal and power.', 'Germany' ),
		'Huawei'         => array( 'ICT & smart devices', 'Global provider of ICT infrastructure and smart devices, founded in 1987, in 170+ countries and regions.', 'China' ),
		'ZTT'            => array( 'Optical fiber & cables', 'In optical fiber communications since 1992, later smart grid and renewable energy. Reached 160 countries and regions by 2020.', 'China' ),
		'TBEA'           => array( 'Power transmission', 'Pioneer in energy-efficient power transmission and distribution, with transformers, switchgear, wires and cables.', 'China' ),
		'H3C'            => array( 'Digital & AI solutions', 'Provider of digital and AI solutions across computing, storage, networking, security and terminal devices.', 'China' ),
		'Elegar Kerpen'  => array( 'Industrial wires & cables', 'India-based wires and cables maker, "German by DNA", for transportation, solar, wind and process industry.', 'India' ),
		'HCS'            => array( 'Structured cabling', 'Turkish maker of copper and fiber structured cabling for LANs, backed by its Century Lifetime Warranty.', 'Turkey' ),
		'Belden'         => array( 'Connection solutions', 'Complete connection solutions that bring data infrastructure into alignment, with more than 120 years of history.', 'USA' ),
		'Corning'        => array( 'Glass science & optical', '175 years of glass, ceramics and optical physics expertise, including optical fiber, cable and hardware.', 'USA' ),
	);
}

/**
 * Creates a term unless one with the slug exists.
 *
 * @param string $name     Term name.
 * @param string $slug     Term slug.
 * @param string $taxonomy Taxonomy.
 * @param int    $parent_id Parent term ID.
 * @return int Term ID (0 on failure).
 */
function matech_core_seed_term( $name, $slug, $taxonomy, $parent_id = 0 ) {
	$existing = get_term_by( 'slug', $slug, $taxonomy );

	if ( $existing instanceof WP_Term ) {
		return (int) $existing->term_id;
	}

	$result = wp_insert_term(
		$name,
		$taxonomy,
		array(
			'slug'   => $slug,
			'parent' => $parent_id,
		)
	);

	return is_wp_error( $result ) ? 0 : (int) $result['term_id'];
}

/**
 * Creates a post unless one with the slug exists.
 *
 * @param array $args wp_insert_post() args (post_name required).
 * @param array $meta Field values (keys without prefix).
 * @return int Post ID (0 if it already existed or failed).
 */
function matech_core_seed_post( $args, $meta = array() ) {
	if ( get_page_by_path( $args['post_name'], OBJECT, $args['post_type'] ) ) {
		return 0;
	}

	$id = wp_insert_post( wp_parse_args( $args, array( 'post_status' => 'publish' ) ), true );

	if ( is_wp_error( $id ) ) {
		return 0;
	}

	foreach ( $meta as $key => $value ) {
		update_post_meta( $id, MATECH_CORE_META . $key, $value );
	}

	return (int) $id;
}

/**
 * Runs the import.
 *
 * @return array{terms: int, posts: int} Counts of created items.
 */
function matech_core_seed() {
	matech_core_register_post_types();
	matech_core_register_taxonomies();

	$terms = 0;
	$posts = 0;

	// Solution domains → components. Component slugs are prefixed with the
	// domain so shared names ("Patch panels") stay unique.
	$domain_ids = array();
	foreach ( matech_core_seed_domains() as $slug => $domain ) {
		$before              = (bool) get_term_by( 'slug', $slug, 'mt_solution' );
		$domain_ids[ $slug ] = matech_core_seed_term( $domain['title'], $slug, 'mt_solution' );
		$terms              += $before ? 0 : 1;

		foreach ( $domain['components'] as $component ) {
			$child_slug = $slug . '-' . sanitize_title( $component );
			$before     = (bool) get_term_by( 'slug', $child_slug, 'mt_solution' );
			matech_core_seed_term( $component, $child_slug, 'mt_solution', $domain_ids[ $slug ] );
			$terms += $before ? 0 : 1;
		}
	}

	// Project categories.
	$categories = array(
		'featured' => __( 'Featured projects', 'matech-core' ),
		'turnkey'  => __( 'Turnkey Mega & Strategic Projects', 'matech-core' ),
	);
	foreach ( $categories as $slug => $name ) {
		$before = (bool) get_term_by( 'slug', $slug, 'mt_project_category' );
		matech_core_seed_term( $name, $slug, 'mt_project_category' );
		$terms += $before ? 0 : 1;
	}

	// Partners, in the specification's order.
	$order = 0;
	foreach ( matech_core_seed_partners() as $name => $partner ) {
		$created = matech_core_seed_post(
			array(
				'post_type'  => 'mt_partner',
				'post_title' => $name,
				'post_name'  => sanitize_title( $name ),
				'menu_order' => ++$order,
			),
			array(
				'industry'    => $partner[0],
				'description' => $partner[1],
				'country'     => $partner[2] ?? '',
			)
		);
		$posts  += $created ? 1 : 0;
	}

	// The featured project named in the specification.
	$project = matech_core_seed_post(
		array(
			'post_type'    => 'mt_project',
			'post_title'   => 'ZX Mall Project',
			'post_name'    => 'zx-mall-project',
			'post_excerpt' => 'Fiber and copper cabling deployment.',
			'post_content' => '<!-- wp:paragraph --><p>Fiber and copper cabling deployment.</p><!-- /wp:paragraph -->',
		),
		array(
			'client'   => 'Firecrown Premium',
			'featured' => '1',
		)
	);
	if ( $project ) {
		wp_set_object_terms( $project, array( 'featured' ), 'mt_project_category' );
		wp_set_object_terms( $project, array( 'fiber-optics', 'structured-cabling' ), 'mt_solution' );
		++$posts;
	}

	update_option( 'matech_core_seeded', time(), false );

	return array(
		'terms' => $terms,
		'posts' => $posts,
	);
}

/**
 * Notice with an import button on the plugin's list screens.
 *
 * @return void
 */
function matech_core_seed_notice() {
	$screen = get_current_screen();

	if ( ! $screen || 'edit' !== $screen->base || ! in_array( $screen->post_type, array( 'mt_partner', 'mt_project', 'mt_product' ), true ) || ! current_user_can( 'manage_options' ) ) {
		return;
	}

	// phpcs:ignore WordPress.Security.NonceVerification.Recommended -- Display-only flag after redirect.
	if ( isset( $_GET['matech_seeded'] ) ) {
		printf( '<div class="notice notice-success is-dismissible"><p>%s</p></div>', esc_html__( 'Sitemap data imported. Existing items were left unchanged.', 'matech-core' ) );
		return;
	}

	$has_partners = (int) ( wp_count_posts( 'mt_partner' )->publish ?? 0 );

	if ( $has_partners && get_option( 'matech_core_seeded' ) ) {
		return;
	}

	printf(
		'<div class="notice notice-info"><p>%1$s</p><p><a class="button button-primary" href="%2$s">%3$s</a></p></div>',
		esc_html__( 'Import the solution domains and components, project categories, the 11 partners and the ZX Mall project from the approved sitemap. Existing items are not changed.', 'matech-core' ),
		esc_url( wp_nonce_url( admin_url( 'admin-post.php?action=matech_core_seed&back=' . $screen->post_type ), 'matech_core_seed' ) ),
		esc_html__( 'Import sitemap data', 'matech-core' )
	);
}
add_action( 'admin_notices', 'matech_core_seed_notice' );

/**
 * Handles the import button.
 *
 * @return void
 */
function matech_core_handle_seed() {
	if ( ! current_user_can( 'manage_options' ) ) {
		wp_die( esc_html__( 'You are not allowed to import data.', 'matech-core' ), 403 );
	}

	check_admin_referer( 'matech_core_seed' );
	matech_core_seed();

	$back = isset( $_GET['back'] ) ? sanitize_key( wp_unslash( $_GET['back'] ) ) : 'mt_partner';
	$back = in_array( $back, array( 'mt_partner', 'mt_project', 'mt_product' ), true ) ? $back : 'mt_partner';

	wp_safe_redirect( admin_url( 'edit.php?post_type=' . $back . '&matech_seeded=1' ) );
	exit;
}
add_action( 'admin_post_matech_core_seed', 'matech_core_handle_seed' );
