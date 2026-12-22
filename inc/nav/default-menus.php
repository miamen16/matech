<?php
/**
 * Default navigation menus built from the approved sitemap.
 *
 * - Created automatically when the theme is activated, for any menu
 *   location that has no menu yet.
 * - Can be (re)created from Appearance → Menus via a notice button.
 * - Afterwards they are ordinary WordPress menus, fully editable.
 *
 * Items are custom links to the planned URLs, so they keep working when
 * the pages are created with those slugs.
 *
 * @package Matech
 */

defined( 'ABSPATH' ) || exit;

/**
 * Default menus keyed by location.
 *
 * Item keys: title, path, description, icon, mega (bool), featured (bool), children.
 *
 * @return array<string, array{name: string, items: array}>
 */
function matech_default_menus() {
	$domains = matech_solution_domains();

	$solutions_children = array_merge(
		$domains,
		array(
			array(
				'title'       => __( 'System Integration', 'matech' ),
				'path'        => '/solutions/system-integration/',
				'icon'        => 'tools',
				'featured'    => true,
				'description' => __( 'Turnkey installation, testing, and commissioning for mega and strategic projects.', 'matech' ),
			),
			array(
				'title'       => __( 'Products & Stock', 'matech' ),
				'path'        => '/products/',
				'icon'        => 'box',
				'featured'    => true,
				'description' => __( 'Ready-to-ship stock in Egypt: datacom cables, optical fiber, and 6U to 42U racks & cabinets.', 'matech' ),
			),
		)
	);

	return array(
		'primary'          => array(
			'name'  => __( 'Primary navigation', 'matech' ),
			'items' => array(
				array(
					'title' => __( 'Home', 'matech' ),
					'path'  => '/',
				),
				array(
					'title'    => __( 'About Us', 'matech' ),
					'path'     => '/about-us/',
					'children' => array(
						array(
							'title' => __( 'Company Profile', 'matech' ),
							'path'  => '/about-us/#company-profile',
						),
						array(
							'title' => __( 'Vision & Mission', 'matech' ),
							'path'  => '/about-us/#vision-mission',
						),
						array(
							'title' => __( 'Who We Serve', 'matech' ),
							'path'  => '/about-us/#who-we-serve',
						),
						array(
							'title' => __( 'Engineering & Project Team', 'matech' ),
							'path'  => '/about-us/#team',
						),
						array(
							'title' => __( 'Own Equipment', 'matech' ),
							'path'  => '/about-us/#equipment',
						),
					),
				),
				array(
					'title'       => __( 'Solutions', 'matech' ),
					'path'        => '/solutions/',
					'mega'        => true,
					'description' => __( 'Seven core infrastructure domains, turnkey system integration and ready-to-ship distribution stock.', 'matech' ),
					'children'    => $solutions_children,
				),
				array(
					'title' => __( 'Partners', 'matech' ),
					'path'  => '/partners/',
				),
				array(
					'title' => __( 'Projects', 'matech' ),
					'path'  => '/projects/',
				),
				array(
					'title'    => __( 'Contact Us', 'matech' ),
					'path'     => '/contact-us/',
					'children' => array(
						array(
							'title' => __( 'Request a Quote', 'matech' ),
							'path'  => '/contact-us/#quote',
						),
						array(
							'title' => __( 'Sales & Presales Inquiry', 'matech' ),
							'path'  => '/contact-us/#inquiry',
						),
						array(
							'title' => __( 'Direct Phone & Email', 'matech' ),
							'path'  => '/contact-us/#contact-details',
						),
						array(
							'title' => __( 'Cairo HQ Map', 'matech' ),
							'path'  => '/contact-us/#map',
						),
					),
				),
			),
		),
		'footer'           => array(
			'name'  => __( 'Footer: quick links', 'matech' ),
			'items' => array(
				array(
					'title' => __( 'Home', 'matech' ),
					'path'  => '/',
				),
				array(
					'title' => __( 'About Us', 'matech' ),
					'path'  => '/about-us/',
				),
				array(
					'title' => __( 'Solutions', 'matech' ),
					'path'  => '/solutions/',
				),
				array(
					'title' => __( 'Partners', 'matech' ),
					'path'  => '/partners/',
				),
				array(
					'title' => __( 'Projects', 'matech' ),
					'path'  => '/projects/',
				),
				array(
					'title' => __( 'Contact Us', 'matech' ),
					'path'  => '/contact-us/',
				),
			),
		),
		'footer-solutions' => array(
			'name'  => __( 'Footer: solutions', 'matech' ),
			'items' => array_map(
				static function ( $domain ) {
					return array(
						'title' => $domain['title'],
						'path'  => $domain['path'],
					);
				},
				$domains
			),
		),
	);
}

/**
 * Adds menu items recursively.
 *
 * @param int   $menu_id   Menu term ID.
 * @param array $items     Item definitions.
 * @param int   $parent_id Parent menu item ID.
 * @return void
 */
function matech_add_menu_items( $menu_id, $items, $parent_id = 0 ) {
	foreach ( $items as $position => $item ) {
		$item_id = wp_update_nav_menu_item(
			$menu_id,
			0,
			array(
				'menu-item-title'       => $item['title'],
				'menu-item-url'         => home_url( $item['path'] ),
				'menu-item-description' => $item['description'] ?? '',
				'menu-item-type'        => 'custom',
				'menu-item-status'      => 'publish',
				'menu-item-parent-id'   => $parent_id,
				'menu-item-position'    => $position + 1,
			)
		);

		if ( is_wp_error( $item_id ) ) {
			continue;
		}

		if ( ! empty( $item['mega'] ) ) {
			update_post_meta( $item_id, MATECH_MEGA_META_KEY, '1' );
		}
		if ( ! empty( $item['featured'] ) ) {
			update_post_meta( $item_id, MATECH_FEATURED_META_KEY, '1' );
		}
		if ( ! empty( $item['icon'] ) ) {
			update_post_meta( $item_id, MATECH_ICON_META_KEY, sanitize_key( $item['icon'] ) );
		}

		if ( ! empty( $item['children'] ) ) {
			matech_add_menu_items( $menu_id, $item['children'], $item_id );
		}
	}
}

/**
 * Creates default menus for every location that has no menu assigned.
 *
 * Existing menus and assignments are never changed.
 *
 * @return string[] Locations that received a new menu.
 */
function matech_create_default_menus() {
	$locations = (array) get_theme_mod( 'nav_menu_locations', array() );
	$created   = array();

	foreach ( matech_default_menus() as $location => $menu ) {
		if ( ! empty( $locations[ $location ] ) && wp_get_nav_menu_object( $locations[ $location ] ) ) {
			continue;
		}

		$existing = wp_get_nav_menu_object( $menu['name'] );
		$menu_id  = $existing ? (int) $existing->term_id : wp_create_nav_menu( $menu['name'] );

		if ( is_wp_error( $menu_id ) || ! $menu_id ) {
			continue;
		}

		if ( ! $existing ) {
			matech_add_menu_items( $menu_id, $menu['items'] );
		}

		$locations[ $location ] = $menu_id;
		$created[]              = $location;
	}

	set_theme_mod( 'nav_menu_locations', $locations );

	return $created;
}
add_action( 'after_switch_theme', 'matech_create_default_menus' );

/**
 * Notice on Appearance → Menus when a theme location is empty.
 *
 * @return void
 */
function matech_default_menus_notice() {
	$screen = get_current_screen();

	if ( ! $screen || 'nav-menus' !== $screen->id || ! current_user_can( 'edit_theme_options' ) ) {
		return;
	}

	$locations = (array) get_theme_mod( 'nav_menu_locations', array() );
	$missing   = array_diff( array_keys( matech_default_menus() ), array_keys( array_filter( $locations ) ) );

	if ( empty( $missing ) ) {
		return;
	}

	$url = wp_nonce_url( admin_url( 'admin-post.php?action=matech_create_menus' ), 'matech_create_menus' );

	printf(
		'<div class="notice notice-warning"><p>%1$s <a class="button button-primary" href="%2$s">%3$s</a></p></div>',
		esc_html__( 'MATECH: some menu locations have no menu. Create the default menus from the approved sitemap?', 'matech' ),
		esc_url( $url ),
		esc_html__( 'Create default menus', 'matech' )
	);
}
add_action( 'admin_notices', 'matech_default_menus_notice' );

/**
 * Handles the "Create default menus" button.
 *
 * @return void
 */
function matech_handle_create_menus() {
	if ( ! current_user_can( 'edit_theme_options' ) ) {
		wp_die( esc_html__( 'You are not allowed to manage menus.', 'matech' ), 403 );
	}

	check_admin_referer( 'matech_create_menus' );

	matech_create_default_menus();

	wp_safe_redirect( admin_url( 'nav-menus.php?action=locations' ) );
	exit;
}
add_action( 'admin_post_matech_create_menus', 'matech_handle_create_menus' );
