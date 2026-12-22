<?php
/**
 * Homepage: a regular WordPress page ("Home") built with blocks and set as
 * the front page (Settings → Reading). Every section is edited, reordered
 * and hidden in the block editor; dynamic sections (solution domains,
 * partners, projects, products) read live content.
 *
 * This file creates that page once:
 * - on existing sites, from the values that were set in the former
 *   Customizer "MATECH Homepage" panel (migration);
 * - on new installations, from the approved sitemap content.
 * After that, the page content in the database is the only source.
 *
 * @package Matech
 */

defined( 'ABSPATH' ) || exit;

/**
 * Converts *marked* words into the gold highlight span. Input is escaped.
 *
 * @param string $text Plain text with optional *highlight* markers.
 * @return string Safe HTML.
 */
function matech_format_highlight( $text ) {
	return (string) preg_replace( '/\*(.+?)\*/', '<span class="t-highlight">$1</span>', esc_html( (string) $text ) );
}

/**
 * Splits a multi-line setting into trimmed, non-empty lines.
 *
 * @param string $key Setting path.
 * @return string[]
 */
function matech_option_lines( $key ) {
	return matech_split_lines( (string) matech_theme_option( $key ) );
}

/**
 * Starting content for the homepage (approved sitemap texts). Only used to
 * build the Home page once; afterwards the page itself is edited.
 *
 * @return array<string, mixed>
 */
function matech_home_seed() {
	return array(
		'show_overview'        => true,
		'show_solutions'       => true,
		'show_capabilities'    => true,
		'show_sectors'         => true,
		'show_partners'        => true,
		'show_projects'        => true,

		'hero_eyebrow'         => __( 'Structured Cabling & Fiber Optic Solutions', 'matech' ),
		'hero_title'           => __( 'Reliable *digital infrastructure* for Egypt and the region', 'matech' ),
		'hero_text'            => __( 'MATECH Communication supplies structured cabling, fiber optic and data center products from real stock in Egypt, and delivers turnkey system integration for mega and strategic projects.', 'matech' ),
		'hero_secondary_label' => __( 'Explore solutions', 'matech' ),
		'hero_secondary_path'  => '/solutions/',
		'hero_image'           => 0,
		'stat_1_value'         => '2021',
		'stat_1_label'         => __( 'Established in Egypt', 'matech' ),
		'stat_2_value'         => '7',
		'stat_2_label'         => __( 'Solution domains', 'matech' ),
		'stat_3_value'         => '11',
		'stat_3_label'         => __( 'International technology partners', 'matech' ),
		'stat_4_value'         => '35',
		'stat_4_label'         => __( 'Member project team', 'matech' ),

		'about_eyebrow'        => __( 'About MATECH', 'matech' ),
		'about_title'          => __( 'An Egypt-based *digital infrastructure* company', 'matech' ),
		'about_text'           => __( 'MATECH Communication LLC is an Egypt-based company established in 2021, providing reliable digital infrastructure products and technical support. We serve the retail market, small and medium projects, contractors and EPCs, and the enterprise market — banks, hotels, hospitals and the private sector.', 'matech' ),
		'about_vision'         => __( 'Become one of Egypt’s largest datacom and structured cabling distributors and a regional leader.', 'matech' ),

		'solutions_eyebrow'    => __( 'Solutions', 'matech' ),
		'solutions_title'      => __( 'Seven core *infrastructure domains*', 'matech' ),
		'solutions_intro'      => __( 'From copper and fiber cabling to data centers, datacom, security and power — products, partner brands and technical support for every layer of the network.', 'matech' ),

		'cap_eyebrow'          => __( 'Core capabilities', 'matech' ),
		'cap_title'            => __( 'Distribution and *turnkey system integration*', 'matech' ),
		'cap_intro'            => __( 'Two complementary strengths: real stock on the ground, and a dedicated team that installs, tests and commissions.', 'matech' ),
		'cap_dist_title'       => __( 'Distribution', 'matech' ),
		'cap_dist_text'        => __( 'Real stock on the ground in Egypt — datacom cables, optical fiber, and racks and cabinets from 6U to 42U, ready to ship.', 'matech' ),
		'cap_dist_points'      => implode( "\n", array( __( 'Real stock in Egypt', 'matech' ), __( 'Datacom cables & optical fiber', 'matech' ), __( 'Racks & cabinets from 6U to 42U', 'matech' ), __( 'Browse by product category or partner brand', 'matech' ) ) ),
		'cap_si_title'         => __( 'System integration', 'matech' ),
		'cap_si_text'          => __( 'Turnkey installation, testing, and commissioning for mega and strategic projects, delivered by MATECH’s 35-member project team.', 'matech' ),
		'cap_si_points'        => implode( "\n", array( __( 'Turnkey project delivery', 'matech' ), __( 'Installation, testing & commissioning', 'matech' ), __( 'In-house fusion splicing, OTDR & light testing', 'matech' ), __( 'Presales: system design, BOQ support & consultation', 'matech' ) ) ),

		'sectors_eyebrow'      => __( 'Who we serve', 'matech' ),
		'sectors_title'        => __( 'Industries we serve', 'matech' ),
		'sectors_intro'        => __( 'We supply and support projects for public institutions, enterprises, contractors and the retail market.', 'matech' ),
		'sector_1_title'       => __( 'Government', 'matech' ),
		'sector_1_text'        => __( 'Ministries, authorities and public institutions.', 'matech' ),
		'sector_2_title'       => __( 'Enterprise', 'matech' ),
		'sector_2_text'        => __( 'Banks, hotels, hospitals and the private sector.', 'matech' ),
		'sector_3_title'       => __( 'Contractors & EPCs', 'matech' ),
		'sector_3_text'        => __( 'Supply and integration for mega and strategic projects.', 'matech' ),
		'sector_4_title'       => __( 'Retail', 'matech' ),
		'sector_4_text'        => __( 'The retail market, supplied from real stock on the ground.', 'matech' ),
		'sector_5_title'       => __( 'SMEs', 'matech' ),
		'sector_5_text'        => __( 'Small and medium projects.', 'matech' ),

		'partners_eyebrow'     => __( 'Technology partners', 'matech' ),
		'partners_title'       => __( 'Backed by *11 international* partners', 'matech' ),
		'partners_intro'       => __( 'Leading manufacturers of cabling, connectivity, ICT and power solutions.', 'matech' ),

		'projects_eyebrow'     => __( 'Projects', 'matech' ),
		'projects_title'       => __( 'Trusted by *government and enterprise*', 'matech' ),
		'projects_intro'       => __( 'A portfolio spanning ministries, public institutions and leading enterprises in Egypt and abroad.', 'matech' ),
	);
}

/**
 * A homepage value: what the former Customizer panel held (theme_mod
 * "matech_home_{key}"), else the starting content.
 *
 * @param string $key Seed key.
 * @return mixed
 */
function matech_home_value( $key ) {
	$mod = get_theme_mod( 'matech_home_' . $key, null );

	if ( null !== $mod && '' !== $mod ) {
		return $mod;
	}

	return matech_home_seed()[ $key ] ?? '';
}

/**
 * Parsed-block array for serialize_blocks().
 *
 * @param string $name   Block name.
 * @param array  $attrs  Attributes.
 * @param array  $inner  Inner blocks.
 * @param string $before HTML before the inner blocks (static blocks).
 * @param string $after  HTML after the inner blocks (static blocks).
 * @return array
 */
function matech_home_block( $name, $attrs = array(), $inner = array(), $before = '', $after = '' ) {
	$content = array();

	if ( '' !== $before || '' !== $after || ! $inner ) {
		$content[] = $before;
	}
	foreach ( $inner as $index => $child ) {
		$content[] = null;
		if ( $index < count( $inner ) - 1 && ( '' !== $before || '' !== $after ) ) {
			$content[] = '';
		}
	}
	if ( $inner && ( '' !== $before || '' !== $after ) ) {
		$content[] = $after;
	}

	return array(
		'blockName'    => $name,
		'attrs'        => $attrs,
		'innerBlocks'  => $inner,
		'innerHTML'    => $before . $after,
		'innerContent' => $content,
	);
}

/**
 * Core paragraph block.
 *
 * @param string $html      Paragraph HTML (escaped).
 * @param string $classname Optional block style class.
 * @return array
 */
function matech_home_paragraph( $html, $classname = '' ) {
	$attrs = $classname ? array( 'className' => $classname ) : array();
	$class = $classname ? ' class="' . esc_attr( $classname ) . '"' : '';

	return matech_home_block( 'core/paragraph', $attrs, array(), '<p' . $class . '>' . $html . '</p>' );
}

/**
 * Core buttons block with one button.
 *
 * @param string $label Button text.
 * @param string $url   Link.
 * @param string $style Block style name (e.g. matech-primary).
 * @return array
 */
function matech_home_button( $label, $url, $style ) {
	$button = matech_home_block(
		'core/button',
		array( 'className' => 'is-style-' . $style ),
		array(),
		'<div class="wp-block-button is-style-' . esc_attr( $style ) . '"><a class="wp-block-button__link wp-element-button" href="' . esc_url( $url ) . '">' . esc_html( $label ) . '</a></div>'
	);

	return matech_home_block( 'core/buttons', array(), array( $button ), '<div class="wp-block-buttons">', '</div>' );
}

/**
 * Link to a page by path, with a safe fallback.
 *
 * @param string $path Page path.
 * @return string
 */
function matech_home_url( $path ) {
	$page = get_page_by_path( trim( $path, '/' ) );

	return $page instanceof WP_Post ? (string) get_permalink( $page ) : home_url( $path );
}

/**
 * Turns a fixed number into a live count placeholder when it still equals
 * the original figure (so edited values are kept as they are).
 *
 * @param string $value    Current value.
 * @param string $original Original figure.
 * @param string $token    Placeholder, e.g. {partners}.
 * @return string
 */
function matech_home_live( $value, $original, $token ) {
	return (string) $value === $original ? $token : (string) $value;
}

/**
 * Block content of the homepage, from the former settings or the seed.
 *
 * @return string Serialized blocks.
 */
function matech_home_content() {
	$v = 'matech_home_value';

	// 1. Hero (+ statistics strip).
	$stats = array();
	for ( $n = 1; $n <= 4; $n++ ) {
		$value = (string) $v( "stat_{$n}_value" );
		if ( '' === $value ) {
			continue;
		}
		if ( 2 === $n ) {
			$value = matech_home_live( $value, '7', '{solutions}' );
		} elseif ( 3 === $n ) {
			$value = matech_home_live( $value, '11', '{partners}' );
		}
		$stats[] = matech_home_block(
			'matech/stat',
			array(
				'value' => $value,
				'label' => (string) $v( "stat_{$n}_label" ),
			)
		);
	}

	$hero_image = absint( $v( 'hero_image' ) );
	$blocks     = array(
		matech_home_block(
			'matech/hero',
			array(
				'eyebrow'        => (string) $v( 'hero_eyebrow' ),
				'title'          => matech_format_highlight( $v( 'hero_title' ) ),
				'text'           => esc_html( $v( 'hero_text' ) ),
				'secondaryLabel' => (string) $v( 'hero_secondary_label' ),
				'secondaryUrl'   => matech_home_url( (string) $v( 'hero_secondary_path' ) ),
				'visual'         => $hero_image ? 'image' : 'illustration',
				'imageId'        => $hero_image,
				'badges'         => array(
					array(
						'icon'  => 'box',
						'title' => __( 'Real stock in Egypt', 'matech' ),
						'text'  => __( 'Racks & cabinets 6U–42U', 'matech' ),
					),
					array(
						'icon'  => 'tools',
						'title' => __( 'In-house testing', 'matech' ),
						'text'  => __( 'Fusion splicing · OTDR', 'matech' ),
					),
				),
			),
			$stats ? array( matech_home_block( 'matech/stats', array(), $stats ) ) : array()
		),
	);

	// 2. Company overview (Image & text with the team card).
	$overview = array( matech_home_paragraph( esc_html( $v( 'about_text' ) ), 'is-style-matech-lead' ) );
	$vision   = (string) $v( 'about_vision' );
	if ( '' !== $vision ) {
		$overview[] = matech_home_block(
			'core/quote',
			array( 'className' => 'is-style-matech-statement' ),
			array( matech_home_paragraph( esc_html( $vision ) ) ),
			'<blockquote class="wp-block-quote is-style-matech-statement">',
			'<cite>' . esc_html__( 'Our vision', 'matech' ) . '</cite></blockquote>'
		);
	}
	$overview[] = matech_home_button( __( 'More about MATECH', 'matech' ), matech_home_url( '/about-us/' ), 'matech-primary' );

	$blocks[] = matech_home_block(
		'matech/media-text',
		array(
			'eyebrow' => (string) $v( 'about_eyebrow' ),
			'title'   => matech_format_highlight( $v( 'about_title' ) ),
			'media'   => 'team',
			'hidden'  => ! $v( 'show_overview' ),
		),
		$overview
	);

	// 3. Solution domains (live).
	$blocks[] = matech_home_block(
		'matech/section',
		array(
			'eyebrow'     => (string) $v( 'solutions_eyebrow' ),
			'title'       => str_replace( 'Seven ', '{solutions} ', matech_format_highlight( $v( 'solutions_title' ) ) ),
			'intro'       => esc_html( $v( 'solutions_intro' ) ),
			'background'  => 'muted',
			'actionLabel' => __( 'View all solutions', 'matech' ),
			'actionUrl'   => matech_home_url( '/solutions/' ),
			'hidden'      => ! $v( 'show_solutions' ),
		),
		array(
			matech_home_block(
				'matech/solutions',
				array(
					'introLabel'    => __( 'Solution domains', 'matech' ),
					'introText'     => __( 'Plus turnkey system integration and ready-to-ship distribution stock.', 'matech' ),
					'introLinks'    => array(
						array(
							'label' => __( 'System integration', 'matech' ),
							'url'   => matech_home_url( '/solutions/system-integration/' ),
						),
						array(
							'label' => __( 'Products & stock', 'matech' ),
							'url'   => matech_home_url( '/products/' ),
						),
					),
					'cardLinkLabel' => __( 'Explore', 'matech' ),
				)
			),
		)
	);

	// 4. Core capabilities.
	$blocks[] = matech_home_block(
		'matech/section',
		array(
			'eyebrow'      => (string) $v( 'cap_eyebrow' ),
			'title'        => matech_format_highlight( $v( 'cap_title' ) ),
			'intro'        => esc_html( $v( 'cap_intro' ) ),
			'background'   => 'deep',
			'headingAlign' => 'center',
			'decoration'   => true,
			'hidden'       => ! $v( 'show_capabilities' ),
		),
		array(
			matech_home_block(
				'matech/cards',
				array(
					'columns' => 2,
					'variant' => 'capability',
				),
				array(
					matech_home_block(
						'matech/card',
						array(
							'icon'       => 'box',
							'title'      => (string) $v( 'cap_dist_title' ),
							'text'       => (string) $v( 'cap_dist_text' ),
							'points'     => (string) $v( 'cap_dist_points' ),
							'rangeStart' => '6U',
							'rangeEnd'   => '42U',
							'url'        => matech_home_url( '/products/' ),
							'linkLabel'  => __( 'Browse products & stock', 'matech' ),
						)
					),
					matech_home_block(
						'matech/card',
						array(
							'icon'      => 'tools',
							'title'     => (string) $v( 'cap_si_title' ),
							'text'      => (string) $v( 'cap_si_text' ),
							'points'    => (string) $v( 'cap_si_points' ),
							'url'       => matech_home_url( '/solutions/system-integration/' ),
							'linkLabel' => __( 'System integration', 'matech' ),
						)
					),
				)
			),
		)
	);

	// 5. Industries we serve.
	$sector_icons = array( 'landmark', 'building', 'hardhat', 'store', 'briefcase' );
	$sectors      = array();
	foreach ( $sector_icons as $index => $icon ) {
		$n     = $index + 1;
		$title = (string) $v( "sector_{$n}_title" );
		if ( '' !== $title ) {
			$sectors[] = matech_home_block(
				'matech/card',
				array(
					'icon'  => $icon,
					'title' => $title,
					'text'  => (string) $v( "sector_{$n}_text" ),
				)
			);
		}
	}
	$blocks[] = matech_home_block(
		'matech/section',
		array(
			'eyebrow'      => (string) $v( 'sectors_eyebrow' ),
			'title'        => matech_format_highlight( $v( 'sectors_title' ) ),
			'intro'        => esc_html( $v( 'sectors_intro' ) ),
			'headingAlign' => 'center',
			'hidden'       => ! $v( 'show_sectors' ),
		),
		array( matech_home_block( 'matech/cards', array( 'variant' => 'sector' ), $sectors ) )
	);

	// 6. Technology partners (live).
	$blocks[] = matech_home_block(
		'matech/section',
		array(
			'eyebrow'     => (string) $v( 'partners_eyebrow' ),
			'title'       => matech_format_highlight( str_replace( '*11 ', '*{partners} ', (string) $v( 'partners_title' ) ) ),
			'intro'       => esc_html( $v( 'partners_intro' ) ),
			'background'  => 'muted',
			'actionLabel' => __( 'View all partners', 'matech' ),
			'actionUrl'   => matech_home_url( '/partners/' ),
			'hidden'      => ! $v( 'show_partners' ),
		),
		array( matech_home_block( 'matech/partners' ) )
	);

	// 6b. Vendors (live, Vendors menu).
	$blocks[] = matech_home_vendors_section();

	// 7. Featured project + client portfolio (live).
	$blocks[] = matech_home_block(
		'matech/section',
		array(
			'eyebrow'     => (string) $v( 'projects_eyebrow' ),
			'title'       => matech_format_highlight( $v( 'projects_title' ) ),
			'intro'       => esc_html( $v( 'projects_intro' ) ),
			'actionLabel' => __( 'View all projects', 'matech' ),
			'actionUrl'   => matech_home_url( '/projects/' ),
			'hidden'      => ! $v( 'show_projects' ),
		),
		array(
			matech_home_block(
				'matech/projects',
				array(
					'governmentTitle' => __( 'Government & institutional clients', 'matech' ),
					'enterpriseTitle' => __( 'Enterprise clients', 'matech' ),
				)
			),
		)
	);

	// 8. Product showcase (live; hidden until products are published).
	$blocks[] = matech_home_block(
		'matech/section',
		array(
			'eyebrow'     => __( 'Products & Stock', 'matech' ),
			'title'       => matech_format_highlight( __( 'Ready-to-ship *stock in Egypt*', 'matech' ) ),
			'background'  => 'muted',
			'actionLabel' => __( 'Browse the catalog', 'matech' ),
			'actionUrl'   => matech_home_url( '/products/' ),
		),
		array( matech_home_block( 'matech/products', array( 'limit' => 4 ) ) )
	);

	// 9. Call to action (texts from MATECH Settings).
	$blocks[] = matech_home_block( 'matech/cta' );

	return serialize_blocks( $blocks );
}

/**
 * Creates the Home page and makes it the front page, once.
 *
 * Skipped when the site already uses another page as its front page (an
 * administrator's choice is never overridden).
 *
 * @return int Home page ID (0 if not created).
 */
function matech_create_homepage() {
	if ( get_option( 'matech_home_page_created' ) ) {
		return 0;
	}

	update_option( 'matech_home_page_created', time(), false );

	if ( 'page' === get_option( 'show_on_front' ) && (int) get_option( 'page_on_front' ) ) {
		return 0;
	}

	// The content is generated here from trusted values; saving it without
	// the HTML filter keeps characters such as "&" intact in block settings
	// (otherwise they would show as "&amp;" in the editor's text fields).
	// Every block template escapes its output.
	$kses_active = false !== has_filter( 'content_save_pre', 'wp_filter_post_kses' );
	if ( $kses_active ) {
		kses_remove_filters();
	}

	$page_id = wp_insert_post(
		array(
			'post_type'    => 'page',
			'post_status'  => 'publish',
			'post_title'   => __( 'Home', 'matech' ),
			'post_name'    => 'home',
			'post_content' => wp_slash( matech_home_content() ),
			'menu_order'   => 0,
		),
		true
	);

	if ( $kses_active ) {
		kses_init_filters();
	}

	if ( is_wp_error( $page_id ) || ! $page_id ) {
		return 0;
	}

	update_option( 'show_on_front', 'page' );
	update_option( 'page_on_front', (int) $page_id );

	return (int) $page_id;
}
add_action( 'after_switch_theme', 'matech_create_homepage', 6 );

/**
 * The homepage Vendors section (live list from the Vendors menu). The anchor
 * keeps the previous website's /#vendors link working.
 *
 * @return array Block.
 */
function matech_home_vendors_section() {
	return matech_home_block(
		'matech/section',
		array(
			'anchor'       => 'vendors',
			'eyebrow'      => __( 'Vendors', 'matech' ),
			'title'        => matech_format_highlight( __( 'Brands we *supply*', 'matech' ) ),
			'intro'        => esc_html__( 'Leading manufacturers whose products MATECH supplies, from data cables and structured cabling to access control and data center infrastructure.', 'matech' ),
			'background'   => 'dark',
			'headingAlign' => 'center',
		),
		array( matech_home_block( 'matech/vendors' ) )
	);
}

/**
 * Adds the Vendors section to an existing block homepage, right after the
 * technology partners section. Runs once; a homepage that already has a
 * Vendors block is left as it is.
 *
 * @return void
 */
function matech_maybe_add_home_vendors() {
	if ( get_option( 'matech_home_vendors_added' ) || wp_installing() || ! function_exists( 'matech_core_vendors' ) ) {
		return;
	}

	update_option( 'matech_home_vendors_added', time(), false );

	$page_id = 'page' === get_option( 'show_on_front' ) ? (int) get_option( 'page_on_front' ) : 0;
	$page    = $page_id ? get_post( $page_id ) : null;

	if ( ! $page || ! has_blocks( $page->post_content ) || has_block( 'matech/vendors', $page ) ) {
		return;
	}

	$blocks   = parse_blocks( $page->post_content );
	$position = null;

	foreach ( $blocks as $index => $block ) {
		if ( 'matech/section' === $block['blockName'] && false !== strpos( serialize_blocks( array( $block ) ), '<!-- wp:matech/partners' ) ) {
			$position = $index + 1;
			break;
		}
	}

	if ( null === $position ) {
		return;
	}

	array_splice( $blocks, $position, 0, array( matech_home_vendors_section() ) );

	$filters = has_filter( 'content_save_pre', 'wp_filter_post_kses' );
	if ( $filters ) {
		kses_remove_filters();
	}

	wp_update_post(
		array(
			'ID'           => $page->ID,
			'post_content' => wp_slash( serialize_blocks( $blocks ) ),
		)
	);

	if ( $filters ) {
		kses_init_filters();
	}
}
add_action( 'init', 'matech_maybe_add_home_vendors', 42 );

/**
 * Migration for sites created before the block homepage: runs once on the
 * first request after the update.
 *
 * @return void
 */
function matech_maybe_migrate_homepage() {
	if ( ! get_option( 'matech_home_page_created' ) && ! wp_installing() ) {
		matech_create_homepage();
	}
}
add_action( 'init', 'matech_maybe_migrate_homepage', 30 );
