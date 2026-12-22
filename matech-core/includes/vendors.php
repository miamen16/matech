<?php
/**
 * Vendors — the brands MATECH supplies (distribution), shown in their own
 * homepage section and footer column. Separate from the Partners menu.
 *
 * - mt_vendor (no public URL) Name, logo (featured image), industry,
 *             description, website, display order; Draft = hidden.
 *
 * On the first run the vendor list of the previous website is created
 * (texts can be edited afterwards). A vendor that is also a partner reuses
 * the partner's logo and website when it has none of its own.
 *
 * @package MatechCore
 */

defined( 'ABSPATH' ) || exit;

/**
 * Registers the post type.
 *
 * @return void
 */
function matech_core_register_vendors() {
	$labels                          = matech_core_labels( __( 'Vendor', 'matech-core' ), __( 'Vendors', 'matech-core' ) );
	$labels['featured_image']        = __( 'Vendor logo', 'matech-core' );
	$labels['set_featured_image']    = __( 'Set vendor logo', 'matech-core' );
	$labels['remove_featured_image'] = __( 'Remove vendor logo', 'matech-core' );

	register_post_type(
		'mt_vendor',
		array(
			'labels'             => $labels,
			'description'        => __( 'Brands MATECH supplies (shown in the Vendors section and the footer).', 'matech-core' ),
			'public'             => false,
			'publicly_queryable' => false,
			'show_ui'            => true,
			'show_in_nav_menus'  => false,
			'menu_icon'          => 'dashicons-store',
			'menu_position'      => 22,
			'supports'           => array( 'title', 'thumbnail', 'page-attributes', 'custom-fields' ),
			'show_in_rest'       => true,
		)
	);
}
add_action( 'init', 'matech_core_register_vendors' );

/**
 * Vendor fields in the editor sidebar ("Vendor details").
 *
 * @param array $groups Field groups keyed by post type.
 * @return array
 */
function matech_core_vendor_fields( $groups ) {
	$groups['mt_vendor'] = array(
		'title'  => __( 'Vendor details', 'matech-core' ),
		'fields' => array(
			'industry'    => array(
				'label' => __( 'Industry / product range', 'matech-core' ),
				'type'  => 'text',
				'help'  => __( 'Short label, e.g. "Access control & identity".', 'matech-core' ),
			),
			'description' => array(
				'label' => __( 'Description', 'matech-core' ),
				'type'  => 'textarea',
				'help'  => __( 'One or two sentences.', 'matech-core' ),
			),
			'website'     => array(
				'label' => __( 'Website link', 'matech-core' ),
				'type'  => 'url',
			),
		),
	);

	return $groups;
}
add_filter( 'matech_core_field_groups', 'matech_core_vendor_fields' );

/**
 * Published vendors, in display order.
 *
 * @return array<int, array{id: int, slug: string, name: string, industry: string, description: string, website: string, logo_id: int, logo_alt: string}>
 */
function matech_core_vendors() {
	static $vendors = null;

	if ( null !== $vendors ) {
		return $vendors;
	}

	$posts = get_posts(
		array(
			'post_type'      => 'mt_vendor',
			'post_status'    => 'publish',
			'posts_per_page' => 100,
			'orderby'        => array(
				'menu_order' => 'ASC',
				'title'      => 'ASC',
			),
			'no_found_rows'  => true,
		)
	);

	$vendors = array_map(
		static function ( $post ) {
			$logo_id = (int) get_post_thumbnail_id( $post );
			$name    = get_the_title( $post );
			$alt     = $logo_id ? trim( (string) get_post_meta( $logo_id, '_wp_attachment_image_alt', true ) ) : '';

			return array(
				'id'          => $post->ID,
				'slug'        => $post->post_name ? $post->post_name : sanitize_title( $name ),
				'name'        => $name,
				'industry'    => (string) matech_core_meta( $post->ID, 'industry' ),
				'description' => (string) matech_core_meta( $post->ID, 'description' ),
				'website'     => (string) matech_core_meta( $post->ID, 'website' ),
				'logo_id'     => $logo_id,
				/* translators: %s: vendor name. */
				'logo_alt'    => '' !== $alt ? $alt : sprintf( __( '%s logo', 'matech-core' ), $name ),
			);
		},
		$posts
	);

	return $vendors;
}

/**
 * Vendors of the previous website (matechmea.com, "Vendors"), in its order:
 * name => [ industry, description, website ]. Texts are starting points to
 * be confirmed by MATECH.
 *
 * @return array<string, array{0: string, 1: string, 2: string}>
 */
function matech_core_seed_vendors() {
	return array(
		'Kerpen Datacom' => array( __( 'Data cables', 'matech-core' ), __( 'High-performance copper and fiber data cables with in-house compounds.', 'matech-core' ), 'https://kerpen-data.com/' ),
		'Leoni'          => array( __( 'Data & industrial cables', 'matech-core' ), __( 'Data, network and industrial cables and cable systems for infrastructure and industry.', 'matech-core' ), 'https://www.leoni.com/en/' ),
		'Studer Cables'  => array( __( 'Power & data cables', 'matech-core' ), __( 'Special cables for energy, infrastructure, rail, and e-mobility.', 'matech-core' ), 'https://studercables.com/en/studer-cables-home/' ),
		'HID Global'     => array( __( 'Access control & identity', 'matech-core' ), __( 'Secure identity and access-control solutions: readers, cards and credentials.', 'matech-core' ), 'https://www.hidglobal.com/' ),
		'IDCube'         => array( __( 'Access control & security', 'matech-core' ), __( 'Access-control, time-attendance and visitor-management systems.', 'matech-core' ), 'https://www.idcubesystems.com/' ),
		'AT&T Cabling'   => array( __( 'Structured cabling', 'matech-core' ), __( 'Copper and fiber structured cabling systems for enterprise networks.', 'matech-core' ), 'https://cabling.att.com/' ),
		'Canovate'       => array( __( 'Data center & fiber', 'matech-core' ), __( 'Data center infrastructure, racks and fiber-optic connectivity solutions.', 'matech-core' ), 'https://canovate.com/en/home/' ),
	);
}

/**
 * One-time creation of the vendor list. Existing vendors (same name) are
 * kept and only their empty fields are filled; a vendor without a logo gets
 * the logo of the partner with the same name, if any. Never runs again.
 *
 * @return int Number of vendors created.
 */
function matech_core_migrate_vendors() {
	if ( get_option( 'matech_vendors_migrated' ) || wp_installing() ) {
		return 0;
	}

	update_option( 'matech_vendors_migrated', time(), false );

	$created = 0;
	$order   = 0;

	foreach ( matech_core_seed_vendors() as $name => $fields ) {
		++$order;
		$find = static fn( $type ) => get_posts(
			array(
				'post_type'      => $type,
				'post_status'    => array( 'publish', 'draft', 'pending', 'private' ),
				'title'          => $name,
				'posts_per_page' => 1,
			)
		)[0] ?? null;

		$vendor = $find( 'mt_vendor' );

		if ( ! $vendor ) {
			$id = wp_insert_post(
				array(
					'post_type'   => 'mt_vendor',
					'post_status' => 'publish',
					'post_title'  => $name,
					'menu_order'  => $order,
				),
				true
			);

			if ( is_wp_error( $id ) || ! $id ) {
				continue;
			}

			$vendor = get_post( $id );
			++$created;
		} else {
			wp_update_post(
				array(
					'ID'         => $vendor->ID,
					'menu_order' => $order,
				)
			);
		}

		foreach ( array( 'industry', 'description', 'website' ) as $i => $key ) {
			if ( '' === (string) matech_core_meta( $vendor->ID, $key ) && '' !== $fields[ $i ] ) {
				update_post_meta( $vendor->ID, MATECH_CORE_META . $key, $fields[ $i ] );
			}
		}

		$partner = $find( 'mt_partner' );
		if ( $partner && ! has_post_thumbnail( $vendor ) && has_post_thumbnail( $partner ) ) {
			set_post_thumbnail( $vendor, get_post_thumbnail_id( $partner ) );
		}
	}

	return $created;
}
add_action( 'init', 'matech_core_migrate_vendors', 41 );

/**
 * Places the Vendors menu directly below Clients (or Partners).
 *
 * @param string[] $order Admin menu order (menu slugs).
 * @return string[]
 */
function matech_core_vendor_menu_order( $order ) {
	$vendors = 'edit.php?post_type=mt_vendor';

	if ( ! in_array( $vendors, $order, true ) ) {
		return $order;
	}

	$order = array_values( array_diff( $order, array( $vendors ) ) );
	$after = array_search( 'edit.php?post_type=mt_client', $order, true );
	$after = false !== $after ? $after : array_search( 'edit.php?post_type=mt_partner', $order, true );

	if ( false === $after ) {
		$order[] = $vendors;
		return $order;
	}

	array_splice( $order, (int) $after + 1, 0, array( $vendors ) );

	return $order;
}
add_filter( 'custom_menu_order', '__return_true' );
add_filter( 'menu_order', 'matech_core_vendor_menu_order', 30 );

// --- Admin list ------------------------------------------------------------------

/**
 * List columns: logo before the name; industry, website and order after it.
 *
 * @param array<string, string> $columns Columns.
 * @return array<string, string>
 */
function matech_core_vendor_columns( $columns ) {
	$out = array();

	foreach ( $columns as $key => $label ) {
		if ( 'title' === $key ) {
			$out['mt_logo'] = __( 'Logo', 'matech-core' );
		}
		$out[ $key ] = $label;
		if ( 'title' === $key ) {
			$out['mt_industry'] = __( 'Industry', 'matech-core' );
			$out['mt_website']  = __( 'Website', 'matech-core' );
			$out['mt_order']    = __( 'Order', 'matech-core' );
		}
	}
	unset( $out['date'] );

	return $out;
}
add_filter( 'manage_mt_vendor_posts_columns', 'matech_core_vendor_columns' );

/**
 * Renders the vendor list columns.
 *
 * @param string $column  Column.
 * @param int    $post_id Vendor ID.
 * @return void
 */
function matech_core_vendor_column( $column, $post_id ) {
	switch ( $column ) {
		case 'mt_logo':
			echo has_post_thumbnail( $post_id )
				? get_the_post_thumbnail( $post_id, array( 96, 48 ), array( 'style' => 'max-width:96px;height:auto;object-fit:contain' ) )
				: '<span aria-hidden="true">—</span><span class="screen-reader-text">' . esc_html__( 'No logo yet', 'matech-core' ) . '</span>';
			break;
		case 'mt_industry':
			$industry = (string) matech_core_meta( $post_id, 'industry' );
			echo '' !== $industry ? esc_html( $industry ) : '—';
			break;
		case 'mt_website':
			$website = (string) matech_core_meta( $post_id, 'website' );
			echo '' !== $website ? esc_html( (string) wp_parse_url( $website, PHP_URL_HOST ) ) : '—';
			break;
		case 'mt_order':
			echo (int) get_post_field( 'menu_order', $post_id );
			break;
	}
}
add_action( 'manage_mt_vendor_posts_custom_column', 'matech_core_vendor_column', 10, 2 );

/**
 * The Order column can be sorted.
 *
 * @param array $columns Sortable columns.
 * @return array
 */
function matech_core_vendor_sortable( $columns ) {
	$columns['mt_order'] = 'menu_order';

	return $columns;
}
add_filter( 'manage_edit-mt_vendor_sortable_columns', 'matech_core_vendor_sortable' );

/**
 * The vendor list shows vendors in display order unless sorted otherwise.
 *
 * @param WP_Query $query Query.
 * @return void
 */
function matech_core_vendor_list_order( $query ) {
	// phpcs:ignore WordPress.Security.NonceVerification.Recommended -- Read-only list sorting.
	if ( is_admin() && $query->is_main_query() && 'mt_vendor' === $query->get( 'post_type' ) && empty( $_GET['orderby'] ) ) {
		$query->set(
			'orderby',
			array(
				'menu_order' => 'ASC',
				'title'      => 'ASC',
			)
		);
	}
}
add_action( 'pre_get_posts', 'matech_core_vendor_list_order' );

/**
 * Explains ordering, visibility and where vendors appear.
 *
 * @param string[] $views List views.
 * @return string[]
 */
function matech_core_vendor_list_help( $views ) {
	echo '<p class="description" style="margin:8px 0 4px">' . esc_html__( 'Vendors appear in the Vendors section of the homepage and in the footer, in the "Order" number order (Quick Edit → Order; lower first). To hide a vendor without deleting it, set it to Draft. Technology partners are managed separately in the Partners menu.', 'matech-core' ) . '</p>';

	return $views;
}
add_filter( 'views_edit-mt_vendor', 'matech_core_vendor_list_help' );
