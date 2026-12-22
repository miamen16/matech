<?php
/**
 * Editable content fields per page template, with defaults taken from the
 * approved Sitemap Specification.
 *
 * @package Matech
 */

defined( 'ABSPATH' ) || exit;

/**
 * Template file paths used by the theme's pages.
 *
 * @return array<string, string> Key => template file.
 */
function matech_page_templates() {
	return array(
		'about'              => 'page-templates/about.php',
		'solutions'          => 'page-templates/solutions-hub.php',
		'domain'             => 'page-templates/solution-domain.php',
		'system-integration' => 'page-templates/system-integration.php',
		'products'           => 'page-templates/products.php',
		'partners'           => 'page-templates/partners.php',
		'projects'           => 'page-templates/projects.php',
		'contact'            => 'page-templates/contact.php',
	);
}

/**
 * Solution domain a page represents (field, else the page slug).
 *
 * @param int $post_id Page ID.
 * @return array|null Domain data from matech_solution_domains().
 */
function matech_page_domain( $post_id ) {
	$slug = (string) get_post_meta( $post_id, MATECH_FIELD_PREFIX . 'domain', true );

	if ( '' === $slug ) {
		$slug = (string) get_post_field( 'post_name', $post_id );
	}

	foreach ( matech_solution_domains() as $domain ) {
		if ( $domain['slug'] === $slug ) {
			return $domain;
		}
	}

	return null;
}

/**
 * Field groups for the theme templates.
 *
 * @param array $groups Existing groups.
 * @return array
 */
function matech_page_content_groups( $groups ) {
	$t     = matech_page_templates();
	$hero  = __( 'Hero introduction', 'matech' );
	$items = __( 'One item per line: Title | Description', 'matech' );

	$domain_choices = array();
	foreach ( matech_solution_domains() as $domain ) {
		$domain_choices[ $domain['slug'] ] = $domain['title'];
	}

	$groups[ $t['about'] ] = array(
		'title'  => __( 'About page content', 'matech' ),
		'fields' => array(
			'hero_intro'           => array(
				'label'   => $hero,
				'type'    => 'textarea',
				'default' => __( 'Structured Cabling & Fiber Optic Solutions: digital infrastructure products and technical support across Egypt and the region.', 'matech' ),
			),
			'profile_text'         => array(
				'label'   => __( 'Company profile', 'matech' ),
				'type'    => 'textarea',
				'default' => __( 'MATECH Communication LLC is an Egypt-based company established in 2021, providing reliable digital infrastructure products and support.', 'matech' ),
			),
			'vision_distribution'  => array(
				'label'   => __( 'Vision — distribution', 'matech' ),
				'type'    => 'textarea',
				'default' => __( 'Become one of Egypt’s largest datacom and structured cabling distributors and a regional leader.', 'matech' ),
			),
			'vision_manufacturing' => array(
				'label'   => __( 'Vision — manufacturing', 'matech' ),
				'type'    => 'textarea',
				'default' => __( 'Become a cable manufacturer in Egypt and the Arab world.', 'matech' ),
			),
			'mission_distribution' => array(
				'label'   => __( 'Mission — distribution', 'matech' ),
				'type'    => 'textarea',
				'default' => __( 'Real stock on the ground: datacom cables, fiber, racks and cabinets from 6U to 42U.', 'matech' ),
			),
			'mission_integration'  => array(
				'label'   => __( 'Mission — system integration', 'matech' ),
				'type'    => 'textarea',
				'default' => __( 'Turnkey installation, testing, and commissioning for mega and strategic projects.', 'matech' ),
			),
			'serve_items'          => array(
				'label'   => __( 'Who we serve', 'matech' ),
				'type'    => 'lines',
				'help'    => $items,
				'default' => implode(
					"\n",
					array(
						__( 'Retail market', 'matech' ),
						__( 'Small and medium projects', 'matech' ),
						__( 'Contractors and EPCs', 'matech' ),
						__( 'Enterprise market | Banks, hotels, hospitals, private sector.', 'matech' ),
					)
				),
			),
			'team_intro'           => array(
				'label'   => __( 'Engineering & project team — introduction', 'matech' ),
				'type'    => 'textarea',
				'default' => __( 'Engineering, Presales and Technical Support teams, together with a dedicated project team for installation, testing and commissioning.', 'matech' ),
			),
			'equipment_intro'      => array(
				'label'   => __( 'Own equipment — introduction', 'matech' ),
				'type'    => 'textarea',
				'default' => __( 'In-house fiber fusion splicing and testing equipment.', 'matech' ),
			),
		),
	);

	$groups[ $t['solutions'] ] = array(
		'title'  => __( 'Solutions page content', 'matech' ),
		'fields' => array(
			'hero_intro'    => array(
				'label'   => $hero,
				'type'    => 'textarea',
				'default' => __( 'Seven core infrastructure domains with their component subcategories, alongside turnkey system integration and ready-to-ship distribution stock.', 'matech' ),
			),
			'domains_intro' => array(
				'label'   => __( 'Solution domains — introduction', 'matech' ),
				'type'    => 'textarea',
				'default' => __( 'Each domain lists its components. Choose a domain for details, or request a quote directly.', 'matech' ),
			),
			'si_text'       => array(
				'label'   => __( 'System integration — summary', 'matech' ),
				'type'    => 'textarea',
				'default' => __( 'Turnkey installation, testing, and commissioning for mega and strategic projects, with in-house testing and splicing, presales and technical support.', 'matech' ),
			),
			'products_text' => array(
				'label'   => __( 'Products & stock — summary', 'matech' ),
				'type'    => 'textarea',
				'default' => __( 'Real stock in Egypt covering datacom cables, optical fiber, and 6U to 42U racks & cabinets.', 'matech' ),
			),
		),
	);

	$groups[ $t['domain'] ] = array(
		'title'  => __( 'Solution domain content', 'matech' ),
		'fields' => array(
			'domain'     => array(
				'label'   => __( 'Solution domain', 'matech' ),
				'type'    => 'select',
				'choices' => $domain_choices,
				'help'    => __( 'Default: matched from the page slug.', 'matech' ),
			),
			'card_icon'  => array(
				'label'   => __( 'Card icon', 'matech' ),
				'type'    => 'select',
				'choices' => array_combine( matech_icon_names(), matech_icon_names() ),
				'help'    => __( 'Icon on the solution cards (homepage, Solutions page).', 'matech' ),
				'default' => static function ( $post_id ) {
					$domain = matech_page_domain( $post_id );
					return $domain ? $domain['icon'] : 'layers';
				},
			),
			'core_focus' => array(
				'label'   => __( 'Core focus', 'matech' ),
				'type'    => 'textarea',
				'default' => static function ( $post_id ) {
					$domain = matech_page_domain( $post_id );
					return $domain ? $domain['description'] : '';
				},
			),
			'components' => array(
				'label'   => __( 'Components (subcategories)', 'matech' ),
				'type'    => 'lines',
				'default' => static function ( $post_id ) {
					$domain = matech_page_domain( $post_id );
					return $domain ? implode( "\n", $domain['components'] ) : '';
				},
			),
		),
	);

	$groups[ $t['system-integration'] ] = array(
		'title'  => __( 'System integration content', 'matech' ),
		'fields' => array(
			'hero_intro' => array(
				'label'   => $hero,
				'type'    => 'textarea',
				'default' => __( 'Turnkey installation, testing, and commissioning for mega and strategic projects, delivered by MATECH’s 35-member project team.', 'matech' ),
			),
			'services'   => array(
				'label'   => __( 'Services', 'matech' ),
				'type'    => 'lines',
				'help'    => $items,
				'default' => implode(
					"\n",
					array(
						__( 'Turnkey Project Delivery | Dedicated to mega and strategic projects.', 'matech' ),
						__( 'Installation, Testing & Commissioning | End-to-end execution by MATECH’s 35-member project team.', 'matech' ),
						__( 'In-House Testing & Splicing | Fiber fusion splicing, OTDR testing, and light testing equipment.', 'matech' ),
						__( 'Presales & Technical Support | System design, BOQ support, and technical consultation.', 'matech' ),
					)
				),
			),
		),
	);

	$groups[ $t['products'] ] = array(
		'title'  => __( 'Products page content', 'matech' ),
		'fields' => array(
			'hero_intro'       => array(
				'label'   => $hero,
				'type'    => 'textarea',
				'default' => __( 'Ready-to-ship stock in Egypt, organized by solution domain and partner brand.', 'matech' ),
			),
			'stock_text'       => array(
				'label'   => __( 'Ready-to-ship stock — text', 'matech' ),
				'type'    => 'textarea',
				'default' => __( 'Real stock in Egypt covering datacom cables, optical fiber, and 6U to 42U racks & cabinets.', 'matech' ),
			),
			'stock_items'      => array(
				'label'   => __( 'Stock highlights', 'matech' ),
				'type'    => 'lines',
				'default' => implode( "\n", array( __( 'Datacom cables', 'matech' ), __( 'Optical fiber', 'matech' ), __( 'Racks & cabinets from 6U to 42U', 'matech' ) ) ),
			),
			'categories_intro' => array(
				'label'   => __( 'Browse by product category — text', 'matech' ),
				'type'    => 'textarea',
				'default' => __( 'The catalog mirrors the seven solution domains. Request datasheets and quotes per category.', 'matech' ),
			),
			'brands_intro'     => array(
				'label'   => __( 'Browse by partner brand — text', 'matech' ),
				'type'    => 'textarea',
				'default' => __( 'Find products by manufacturer: Kerpen Datacom, Huawei, Corning, Belden, HCS, and more.', 'matech' ),
			),
			'brands'           => array(
				'label'   => __( 'Featured brands', 'matech' ),
				'type'    => 'lines',
				'default' => implode( "\n", array( 'Kerpen Datacom', 'Huawei', 'Corning', 'Belden', 'HCS' ) ),
			),
		),
	);

	$groups[ $t['partners'] ] = array(
		'title'  => __( 'Partners page content', 'matech' ),
		'fields' => array(
			'hero_intro' => array(
				'label'   => $hero,
				'type'    => 'textarea',
				'help'    => __( 'Partner names, descriptions and logos are edited in Customize → MATECH Site Settings → Partners.', 'matech' ),
				'default' => __( 'A directory of MATECH Communication’s international technology partners and suppliers.', 'matech' ),
			),
		),
	);

	$groups[ $t['projects'] ] = array(
		'title'  => __( 'Projects page content', 'matech' ),
		'fields' => array(
			'hero_intro'    => array(
				'label'   => $hero,
				'type'    => 'textarea',
				'help'    => __( 'Projects and client lists are edited in Customize → MATECH Site Settings → Projects & clients.', 'matech' ),
				'default' => __( 'Featured projects and our government, institutional and enterprise client portfolio.', 'matech' ),
			),
			'turnkey_intro' => array(
				'label'   => __( 'Turnkey mega & strategic projects — introduction', 'matech' ),
				'type'    => 'textarea',
				'default' => __( 'Major installation, testing, and commissioning deliveries for mega and strategic projects.', 'matech' ),
			),
		),
	);

	$groups[ $t['contact'] ] = array(
		'title'  => __( 'Contact page content', 'matech' ),
		'fields' => array(
			'hero_intro'    => array(
				'label'   => $hero,
				'type'    => 'textarea',
				'help'    => __( 'Phone, email and address are edited in Customize → MATECH Site Settings → Contact details.', 'matech' ),
				'default' => __( 'Request a quote or send an inquiry to our Inside Sales and Presales teams.', 'matech' ),
			),
			'form_title'    => array(
				'label'   => __( 'Form title', 'matech' ),
				'type'    => 'text',
				'default' => __( 'Request a quote', 'matech' ),
			),
			'form_intro'    => array(
				'label'   => __( 'Form introduction', 'matech' ),
				'type'    => 'textarea',
				'default' => __( 'Choose a solution domain, or a distribution or turnkey inquiry, and tell us about your project.', 'matech' ),
			),
			'details_title' => array(
				'label'   => __( 'Direct contact — title', 'matech' ),
				'type'    => 'text',
				'default' => __( 'Direct phone & email', 'matech' ),
			),
			'map_title'     => array(
				'label'   => __( 'Map — title', 'matech' ),
				'type'    => 'text',
				'default' => __( 'Cairo headquarters', 'matech' ),
			),
		),
	);

	// Content of these pages now lives in their blocks; System Integration
	// keeps only its Services list (shared by the Services block). Solution
	// domain pages keep their structured fields (card icon, core focus,
	// components), used across the site.
	foreach ( array( 'about', 'solutions', 'products', 'partners', 'projects', 'contact', 'system-integration' ) as $key ) {
		foreach ( $groups[ $t[ $key ] ]['fields'] ?? array() as $field_key => $field ) {
			if ( 'system-integration' !== $key || 'services' !== $field_key ) {
				$groups[ $t[ $key ] ]['fields'][ $field_key ]['legacy'] = true;
			}
		}
	}

	return $groups;
}
add_filter( 'matech_page_field_groups', 'matech_page_content_groups' );
