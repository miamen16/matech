<?php
/**
 * Central company data (single source for every page).
 *
 * - Solution domains: defaults below; each domain page can override its
 *   core focus and components (Page content box), and pages link here.
 * - Partners, clients, featured project, team, equipment: Customizer →
 *   MATECH Site Settings. Defaults come from the Sitemap Specification.
 *
 * When matech-core adds custom post types, only these getters change.
 *
 * @package Matech
 */

defined( 'ABSPATH' ) || exit;

/**
 * The seven solution domains (Sitemap Specification §3.1), defaults.
 *
 * @return array<int, array{slug: string, title: string, path: string, icon: string, description: string, components: string[]}>
 */
function matech_solution_domains() {
	return array(
		array(
			'slug'        => 'structured-cabling',
			'title'       => __( 'Structured Cabling', 'matech' ),
			'path'        => '/solutions/structured-cabling/',
			'icon'        => 'cable',
			'description' => __( 'Copper cabling for voice, data, and video across offices, campuses, and facilities.', 'matech' ),
			'components'  => array( __( 'Copper cables', 'matech' ), __( 'Patch panels', 'matech' ), __( 'Jacks', 'matech' ), __( 'Patch cords', 'matech' ), __( 'Connectors', 'matech' ), __( 'Faceplates', 'matech' ), __( 'Consolidation points', 'matech' ), __( 'Cable organizers', 'matech' ) ),
		),
		array(
			'slug'        => 'fiber-optics',
			'title'       => __( 'Fiber Optics', 'matech' ),
			'path'        => '/solutions/fiber-optics/',
			'icon'        => 'fiber',
			'description' => __( 'High-speed optical fiber for campus and backbone networks with low-loss splicing.', 'matech' ),
			'components'  => array( __( 'Fiber cables', 'matech' ), __( 'Patch panels', 'matech' ), __( 'Pigtails', 'matech' ), __( 'Patch cords', 'matech' ), __( 'Adapters', 'matech' ), __( 'Splice trays', 'matech' ), __( 'Splitters', 'matech' ), __( 'Wall outlets', 'matech' ) ),
		),
		array(
			'slug'        => 'data-center-connectivity',
			'title'       => __( 'Data Center Connectivity', 'matech' ),
			'path'        => '/solutions/data-center-connectivity/',
			'icon'        => 'link',
			'description' => __( 'DC Link: factory-assembled, pre-tested plug-and-play copper and fiber cabling.', 'matech' ),
			'components'  => array( __( 'Module carriers', 'matech' ), __( 'Fiber modules', 'matech' ), __( 'Copper modules', 'matech' ), __( 'MTP trunks', 'matech' ), __( 'Splice modules', 'matech' ), __( 'Patch cords', 'matech' ), __( 'Complete links', 'matech' ), 'LC, MDC, MPO' ),
		),
		array(
			'slug'        => 'data-center-solutions',
			'title'       => __( 'Data Center Solutions', 'matech' ),
			'path'        => '/solutions/data-center-solutions/',
			'icon'        => 'server',
			'description' => __( 'Integrated racks, cooling, UPS power, and DCIM monitoring for scalable data centers.', 'matech' ),
			'components'  => array( __( 'Racks & cabinets', 'matech' ), __( 'Cooling systems', 'matech' ), __( 'UPS systems', 'matech' ), 'DCIM', __( 'Battery systems', 'matech' ), 'PDUs', __( 'Aisle containment', 'matech' ), __( 'Sensors', 'matech' ) ),
		),
		array(
			'slug'        => 'enterprise-datacom',
			'title'       => __( 'Enterprise Datacom', 'matech' ),
			'path'        => '/solutions/enterprise-datacom/',
			'icon'        => 'network',
			'description' => __( 'Dependable switching, routing, wireless, servers, and storage equipment.', 'matech' ),
			'components'  => array( __( 'Switches', 'matech' ), __( 'Routers', 'matech' ), __( 'Wireless access', 'matech' ), __( 'Servers', 'matech' ), __( 'Storage', 'matech' ), __( 'Firewalls', 'matech' ), __( 'Transceivers', 'matech' ), __( 'Network management', 'matech' ) ),
		),
		array(
			'slug'        => 'light-current-systems',
			'title'       => __( 'Light Current Systems', 'matech' ),
			'path'        => '/solutions/light-current-systems/',
			'icon'        => 'shield',
			'description' => __( 'Integrated CCTV, biometric identification, and access control security systems.', 'matech' ),
			'components'  => array( __( 'CCTV cameras', 'matech' ), __( 'Video recorders', 'matech' ), __( 'Biometric readers', 'matech' ), __( 'Access control', 'matech' ), __( 'Door locks', 'matech' ), __( 'Intercom', 'matech' ), __( 'Alarm systems', 'matech' ), __( 'Card readers', 'matech' ) ),
		),
		array(
			'slug'        => 'digital-power',
			'title'       => __( 'Digital Power', 'matech' ),
			'path'        => '/solutions/digital-power/',
			'icon'        => 'bolt',
			'description' => __( 'Smart solar and power systems delivering clean energy, storage, and monitoring.', 'matech' ),
			'components'  => array( __( 'Solar panels', 'matech' ), __( 'Inverters', 'matech' ), __( 'Battery storage', 'matech' ), __( 'DC power systems', 'matech' ), __( 'EV chargers', 'matech' ), __( 'Energy meters', 'matech' ), __( 'Optimizers', 'matech' ), __( 'Monitoring', 'matech' ) ),
		),
	);
}

/**
 * Solution domains, live from WordPress: the published pages that use the
 * "Solution Domain" template (normally children of the Solutions page), in
 * page order. Adding, editing, reordering or unpublishing such a page
 * updates every list of domains on the site (homepage, Solutions hub,
 * menus of related domains, product filters).
 *
 * Card data per page: title, link, "Core focus" text (else the excerpt),
 * "Card icon" field and "Components". Until the domain pages exist (e.g.
 * right after installation), the approved sitemap list is used.
 *
 * @return array<int, array{id: int, slug: string, title: string, path: string, url: string, icon: string, description: string, components: string[], number: string}>
 */
function matech_get_solution_domains() {
	static $domains = null;

	if ( null !== $domains ) {
		return $domains;
	}

	$pages = get_posts(
		array(
			'post_type'              => 'page',
			'post_status'            => 'publish',
			'posts_per_page'         => 50, // phpcs:ignore WordPress.WP.PostsPerPage.posts_per_page_posts_per_page -- A handful of domain pages.
			'orderby'                => array(
				'menu_order' => 'ASC',
				'title'      => 'ASC',
			),
			'no_found_rows'          => true,
			'update_post_term_cache' => false,
			'meta_key'               => '_wp_page_template', // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_meta_key -- Indexed key, few pages.
			'meta_value'             => matech_page_templates()['domain'], // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_meta_value -- See above.
		)
	);

	$domains = array();

	if ( ! $pages ) {
		// Not installed yet: the approved list, without links to missing pages.
		foreach ( matech_solution_domains() as $index => $domain ) {
			$domains[] = array_merge(
				$domain,
				array(
					'id'     => 0,
					'url'    => home_url( $domain['path'] ),
					'number' => sprintf( '%02d', $index + 1 ),
				)
			);
		}
		return $domains;
	}

	foreach ( $pages as $index => $page ) {
		$seed        = matech_page_domain( $page->ID );
		$description = trim( matech_page_field( 'core_focus', $page->ID ) );

		if ( '' === $description && has_excerpt( $page ) ) {
			$description = get_the_excerpt( $page );
		}

		$domains[] = array(
			'id'          => (int) $page->ID,
			'slug'        => $seed ? $seed['slug'] : $page->post_name,
			'title'       => get_the_title( $page ),
			'path'        => wp_make_link_relative( (string) get_permalink( $page ) ),
			'url'         => (string) get_permalink( $page ),
			'icon'        => sanitize_key( matech_page_field( 'card_icon', $page->ID ) ),
			'description' => $description,
			// Full introduction of the domain page (page excerpt), if any.
			'intro'       => has_excerpt( $page ) ? (string) get_the_excerpt( $page ) : '',
			'components'  => matech_page_lines( 'components', $page->ID ),
			'number'      => sprintf( '%02d', $index + 1 ),
		);
	}

	return $domains;
}

/**
 * Finds a domain by slug.
 *
 * @param string $slug Domain slug.
 * @return array|null
 */
function matech_get_solution_domain( $slug ) {
	foreach ( matech_get_solution_domains() as $domain ) {
		if ( $domain['slug'] === $slug ) {
			return $domain;
		}
	}

	return null;
}

/**
 * Splits text into trimmed, non-empty lines.
 *
 * @param string $text Multi-line text.
 * @return string[]
 */
function matech_split_lines( $text ) {
	$lines = preg_split( '/\r\n|\r|\n/', (string) $text );

	return array_values( array_filter( array_map( 'trim', (array) $lines ), 'strlen' ) );
}

/**
 * Splits "A | B | C" into trimmed parts.
 *
 * @param string $line  Line.
 * @param int    $count Number of parts to return (padded with '').
 * @return string[]
 */
function matech_split_parts( $line, $count ) {
	$parts = array_map( 'trim', explode( '|', (string) $line, $count ) );

	return array_pad( $parts, $count, '' );
}

/**
 * Technology partners (Customizer → Partners): name, industry, description,
 * logo and anchor URL on the Partners page.
 *
 * @return array<int, array{slug: string, name: string, industry: string, description: string, logo_id: int, url: string}>
 */
function matech_get_partners() {
	// Partners managed in WordPress (matech-core) take over once any exist.
	if ( function_exists( 'matech_core_partners' ) ) {
		$managed = (array) matech_core_partners();
		if ( $managed ) {
			return $managed;
		}
	}

	$partners = array();

	foreach ( matech_split_lines( (string) matech_theme_option( 'partners.list' ) ) as $line ) {
		list( $name, $industry, $description ) = matech_split_parts( $line, 3 );

		if ( '' === $name ) {
			continue;
		}

		$slug       = sanitize_title( $name );
		$partners[] = array(
			'slug'        => $slug,
			'name'        => $name,
			'industry'    => $industry,
			'description' => $description,
			'logo_id'     => absint( matech_theme_option( 'partner.' . str_replace( '-', '_', $slug ) ) ),
			'url'         => home_url( '/partners/#' . $slug ),
		);
	}

	return $partners;
}

/**
 * Vendors (Vendors menu, matech-core): the brands MATECH supplies. Empty
 * without the plugin.
 *
 * @return array<int, array{id: int, slug: string, name: string, industry: string, description: string, website: string, logo_id: int, logo_alt: string}>
 */
function matech_get_vendors() {
	return function_exists( 'matech_core_vendors' ) ? (array) matech_core_vendors() : array();
}

/**
 * Client portfolio as "Name (note)" lines. Clients managed in the Clients
 * menu (matech-core) take over once any exist; until then the client lists
 * from MATECH Settings / the defaults are used.
 *
 * @param string $group 'government' | 'enterprise'.
 * @return string[]
 */
function matech_get_clients( $group ) {
	return array_map(
		static fn( $client ) => '' !== $client['note'] ? $client['name'] . ' (' . $client['note'] . ')' : $client['name'],
		matech_get_client_items( $group )
	);
}

/**
 * Client portfolio with logos.
 *
 * @param string $group Client group slug ('government', 'enterprise', …).
 * @return array<int, array{name: string, note: string, website: string, logo_id: int, logo_alt: string}>
 */
function matech_get_client_items( $group ) {
	$group = sanitize_key( $group );

	if ( function_exists( 'matech_core_has_clients' ) && matech_core_has_clients() ) {
		return matech_core_clients( $group );
	}

	$items = array();

	foreach ( matech_split_lines( (string) matech_theme_option( 'clients.' . $group ) ) as $line ) {
		$name = $line;
		$note = '';
		if ( preg_match( '/^(.*?)\s*\(([^()]+)\)$/', $line, $parts ) ) {
			$name = trim( $parts[1] );
			$note = trim( $parts[2] );
		}
		$items[] = array(
			'name'        => $name,
			'note'        => $note,
			'sector'      => '',
			'description' => '',
			'country'     => '',
			'subgroup'    => '',
			'website'     => '',
			'logo_id'     => 0,
			/* translators: %s: client name. */
			'logo_alt'    => sprintf( __( '%s logo', 'matech' ), $name ),
		);
	}

	return $items;
}

/**
 * Featured project, live: the newest project marked as featured, else the
 * newest project (Projects menu). Without the matech-core plugin, the
 * Customizer values (Projects & clients) are used.
 *
 * @param string $category Optional project category slug.
 * @return array{label: string, title: string, client: string, text: string, tags: string[], image_id: int, url: string}
 */
function matech_get_featured_project( $category = '' ) {
	// Live projects (matech-core): the newest project marked "Feature this
	// project", else the newest project; none published → no featured card.
	if ( function_exists( 'matech_core_projects' ) ) {
		$featured = matech_core_projects(
			array(
				'featured' => true,
				'limit'    => 1,
				'category' => $category,
			)
		);

		if ( ! $featured ) {
			$featured = matech_core_projects(
				array(
					'limit'    => 1,
					'category' => $category,
				)
			);
		}

		if ( ! $featured ) {
			return array(
				'label'    => '',
				'title'    => '',
				'client'   => '',
				'text'     => '',
				'tags'     => array(),
				'image_id' => 0,
				'url'      => '',
			);
		}

		if ( $featured ) {
			$project = $featured[0];

			return array(
				'label'    => (string) matech_theme_option( 'projects.featured_label' ),
				'title'    => $project['title'],
				'client'   => $project['client'],
				'text'     => $project['text'],
				'tags'     => $project['solutions'],
				'image_id' => $project['image_id'],
				'url'      => $project['url'],
			);
		}
	}

	return array(
		'label'    => (string) matech_theme_option( 'projects.featured_label' ),
		'title'    => (string) matech_theme_option( 'projects.featured_title' ),
		'client'   => (string) matech_theme_option( 'projects.featured_client' ),
		'text'     => (string) matech_theme_option( 'projects.featured_text' ),
		'tags'     => array_values( array_filter( array_map( 'trim', explode( ',', (string) matech_theme_option( 'projects.featured_tags' ) ) ) ) ),
		'image_id' => absint( matech_theme_option( 'projects.featured_image' ) ),
		'url'      => home_url( (string) matech_theme_option( 'projects.featured_path' ) ),
	);
}

/**
 * Turnkey mega & strategic projects: "Title | Description" lines.
 *
 * @return array<int, array{title: string, content: string}>
 */
function matech_get_turnkey_projects() {
	$items = array();

	// Projects in the "turnkey" category (matech-core) take over once any exist.
	if ( function_exists( 'matech_core_projects' ) ) {
		foreach ( matech_core_projects( array( 'category' => 'turnkey' ) ) as $project ) {
			$meta = array_filter( array( $project['client'], $project['location'] ) );

			$items[] = array(
				'title'   => $project['title'],
				'content' => ( $meta ? '<strong>' . esc_html( implode( ' · ', $meta ) ) . '</strong><br>' : '' )
					. esc_html( $project['text'] )
					. ' <a href="' . esc_url( $project['url'] ) . '">' . esc_html__( 'View project', 'matech' ) . '</a>',
			);
		}

		if ( $items ) {
			return $items;
		}
	}

	foreach ( matech_split_lines( (string) matech_theme_option( 'projects.turnkey' ) ) as $line ) {
		list( $title, $content ) = matech_split_parts( $line, 2 );

		if ( '' !== $title ) {
			$items[] = array(
				'title'   => $title,
				'content' => $content,
			);
		}
	}

	return $items;
}

/**
 * All projects managed in WordPress (matech-core).
 *
 * @param int $exclude Project ID to leave out.
 * @return array[] Empty without the plugin.
 */
function matech_get_projects( $exclude = 0 ) {
	return function_exists( 'matech_core_projects' ) ? matech_core_projects( array( 'exclude' => $exclude ) ) : array();
}

/**
 * Whether the product catalog is available and has products.
 *
 * @return bool
 */
function matech_has_catalog() {
	return function_exists( 'matech_core_product_count' ) && matech_core_product_count() > 0;
}

/**
 * Icon for a solution domain slug.
 *
 * @param string $slug Domain slug.
 * @return string
 */
function matech_domain_icon( $slug ) {
	foreach ( matech_solution_domains() as $domain ) {
		if ( $domain['slug'] === $slug ) {
			return $domain['icon'];
		}
	}

	return 'box';
}

/**
 * Quote URL pre-filled for a product (its domain + the product).
 *
 * @param array $product Product data from matech_core_product_data().
 * @return string Unescaped URL.
 */
function matech_get_product_quote_url( $product ) {
	$url = matech_get_quote_url( $product['domain'] ? $product['domain'] : 'distribution' );
	$url = strtok( $url, '#' );

	return add_query_arg( 'product', (int) $product['id'], $url ) . '#quote';
}

/**
 * Project team composition.
 *
 * @return array<int, array{key: string, label: string, value: int}>
 */
function matech_get_team() {
	return array(
		array(
			'key'   => 'engineers',
			'label' => __( 'Engineers', 'matech' ),
			'value' => absint( matech_theme_option( 'company.team_engineers' ) ),
		),
		array(
			'key'   => 'supervisors',
			'label' => __( 'Supervisors', 'matech' ),
			'value' => absint( matech_theme_option( 'company.team_supervisors' ) ),
		),
		array(
			'key'   => 'technicians',
			'label' => __( 'Technicians', 'matech' ),
			'value' => absint( matech_theme_option( 'company.team_technicians' ) ),
		),
	);
}

/**
 * Site-wide data defaults.
 *
 * @param array<string, mixed> $defaults Existing defaults.
 * @return array<string, mixed>
 */
function matech_data_defaults( $defaults ) {
	$partners = array(
		'Kerpen Datacom | Data cables | High-performance copper and fiber data cables with in-house compounds.',
		'Studer Cables | Power & data cables | Special cables for energy, infrastructure, rail, and e-mobility.',
		'HARTING | Industrial connectivity | Han heavy-duty connectors carrying data, signal, and power.',
		'Huawei | ICT & smart devices | Global ICT infrastructure and smart devices provider.',
		'ZTT | Optical fiber & cables | Optical fiber communications, smart grid, and renewable energy.',
		'TBEA | Power transmission | Energy-efficient transformers, switchgear, wires, and cables.',
		'H3C | Digital & AI solutions | Computing, storage, networking, security, and terminal devices.',
		'Elegar Kerpen | Industrial wires & cables | Transportation, solar, wind, and process industry cables.',
		'HCS | Structured cabling | Copper and fiber structured cabling for LANs (Century Lifetime Warranty).',
		'Belden | Connection solutions | Complete data infrastructure connection solutions.',
		'Corning | Glass science & optical | Optical fiber, cable, and connectivity hardware.',
	);

	$government = array(
		'Ministry of Justice',
		'Judicial Information Center',
		'State Lawsuits Authority',
		'Public Prosecution',
		'Administrative Prosecution',
		'Administrative Control Authority',
		'Central Public Health Laboratories (Ministry of Health and Population)',
		'Ministry of Communications and Information Technology (MCIT)',
		'Creativa Innovation Hubs',
		'Arab Organization for Industrialization (AOI)',
		'Ministry of Higher Education and Scientific Research (115 state university hospitals and medical centers)',
		'Ministry of Investment and Foreign Trade (GAFI)',
		'Federation of Egyptian Chambers of Commerce (FEDCOC)',
	);

	$enterprise = array(
		'WE (Telecom Egypt)',
		'TeleTech',
		'Smart Technology Services',
		'El Delta Electronic Systems',
		'PES (Professional Engineering Services)',
		'SELCOTEC',
		'PTS',
		'Energya Industries (Elsewedy Helal)',
		'Infrateq (UAE)',
		'TMG Holding',
		'Capital Hills Developments',
		'Egyptians for Health Care Services (CapitalMed)',
		'REDCON Construction',
		'Projects House',
		'Firecrown Premium',
		'Siemens (Germany)',
		'EMAK (Al Kharafi Group)',
		'DoubleTree by Hilton (USA)',
	);

	$data = array(
		'company.website'          => 'www.matechmea.com',
		'company.team_engineers'   => 6,
		'company.team_supervisors' => 6,
		'company.team_technicians' => 23,
		'company.departments'      => implode( "\n", array( __( 'Engineering', 'matech' ), __( 'Presales', 'matech' ), __( 'Technical Support', 'matech' ) ) ),
		'company.equipment'        => implode( "\n", array( __( 'Fusion splicing machines', 'matech' ), __( 'OTDR testing equipment', 'matech' ), __( 'Light testing equipment', 'matech' ) ) ),

		'partners.list'            => implode( "\n", $partners ),

		'projects.featured_label'  => __( 'Featured project', 'matech' ),
		'projects.featured_title'  => __( 'ZX Mall Project', 'matech' ),
		'projects.featured_client' => 'Firecrown Premium',
		'projects.featured_text'   => __( 'Fiber and copper cabling deployment.', 'matech' ),
		'projects.featured_tags'   => __( 'Fiber Optics, Structured Cabling', 'matech' ),
		'projects.featured_image'  => 0,
		'projects.featured_path'   => '/projects/',
		'projects.turnkey'         => '',
		'clients.government'       => implode( "\n", $government ),
		'clients.enterprise'       => implode( "\n", $enterprise ),
		'clients.highlight'        => __( '115 state university hospitals and medical centers', 'matech' ),
	);

	foreach ( matech_partner_logo_fields() as $slug => $name ) {
		$data[ 'partner.' . $slug ] = 0;
	}

	return array_merge( $defaults, $data );
}
add_filter( 'matech_theme_defaults', 'matech_data_defaults' );

/**
 * Partner logo setting keys => names (Customizer).
 *
 * @return array<string, string>
 */
function matech_partner_logo_fields() {
	return array(
		'kerpen_datacom' => 'Kerpen Datacom',
		'studer_cables'  => 'Studer Cables',
		'harting'        => 'HARTING',
		'huawei'         => 'Huawei',
		'ztt'            => 'ZTT',
		'tbea'           => 'TBEA',
		'h3c'            => 'H3C',
		'elegar_kerpen'  => 'Elegar Kerpen',
		'hcs'            => 'HCS',
		'belden'         => 'Belden',
		'corning'        => 'Corning',
	);
}

/**
 * Site-wide data fields in the Customizer.
 *
 * @param array $fields Existing fields.
 * @return array
 */
function matech_data_customizer_fields( $fields ) {
	$list = __( 'One item per line.', 'matech' );

	$data = array(
		'company.website'          => array( 'matech_company', __( 'Website (as displayed)', 'matech' ), 'text' ),
		'company.departments'      => array( 'matech_company', __( 'Departments', 'matech' ), 'textarea', $list ),
		'company.team_engineers'   => array( 'matech_company', __( 'Project team — engineers', 'matech' ), 'number' ),
		'company.team_supervisors' => array( 'matech_company', __( 'Project team — supervisors', 'matech' ), 'number' ),
		'company.team_technicians' => array( 'matech_company', __( 'Project team — technicians', 'matech' ), 'number' ),
		'company.equipment'        => array( 'matech_company', __( 'Own equipment', 'matech' ), 'textarea', $list ),

		'partners.list'            => array( 'matech_partners', __( 'Partners', 'matech' ), 'textarea', __( 'One partner per line: Name | Industry | Description. Used until partners are added in the Partners menu (MATECH Core plugin).', 'matech' ) ),
	);

	foreach ( matech_partner_logo_fields() as $slug => $name ) {
		/* translators: %s: partner name. */
		$data[ 'partner.' . $slug ] = array( 'matech_partners', sprintf( __( '%s logo', 'matech' ), $name ), 'media', 'kerpen_datacom' === $slug ? __( 'Upload logos only with the partner’s permission. SVG or transparent PNG, about 240 × 120px. Without a logo the name is shown.', 'matech' ) : '' );
	}

	$data += array(
		'projects.featured_label'  => array( 'matech_projects', __( 'Featured project — label', 'matech' ), 'text' ),
		'projects.featured_title'  => array( 'matech_projects', __( 'Featured project — title', 'matech' ), 'text' ),
		'projects.featured_client' => array( 'matech_projects', __( 'Featured project — client', 'matech' ), 'text' ),
		'projects.featured_text'   => array( 'matech_projects', __( 'Featured project — description', 'matech' ), 'textarea' ),
		'projects.featured_tags'   => array( 'matech_projects', __( 'Featured project — tags', 'matech' ), 'text', __( 'Comma separated.', 'matech' ) ),
		'projects.featured_image'  => array( 'matech_projects', __( 'Featured project — photo', 'matech' ), 'media' ),
		'projects.featured_path'   => array( 'matech_projects', __( 'Featured project — link (path)', 'matech' ), 'text' ),
		'projects.turnkey'         => array( 'matech_projects', __( 'Turnkey mega & strategic projects', 'matech' ), 'textarea', __( 'One project per line: Title | Description. Shown as an expandable list on the Projects page.', 'matech' ) ),
		'clients.government'       => array( 'matech_projects', __( 'Government & institutional clients', 'matech' ), 'textarea', $list ),
		'clients.highlight'        => array( 'matech_projects', __( 'Government highlight (homepage)', 'matech' ), 'text' ),
		'clients.enterprise'       => array( 'matech_projects', __( 'Enterprise clients', 'matech' ), 'textarea', $list ),
	);

	return array_merge( $fields, $data );
}
add_filter( 'matech_customizer_fields', 'matech_data_customizer_fields' );

/**
 * Technical services: the "Services" field of the System Integration page
 * (the published page using the System Integration template), so the list
 * is maintained in one place.
 *
 * @return array<int, array{title: string, text: string}>
 */
function matech_get_services() {
	static $services = null;

	if ( null !== $services ) {
		return $services;
	}

	$pages = get_posts(
		array(
			'post_type'              => 'page',
			'post_status'            => 'publish',
			'posts_per_page'         => 1,
			'no_found_rows'          => true,
			'update_post_term_cache' => false,
			'meta_key'               => '_wp_page_template', // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_meta_key -- Indexed key, single page.
			'meta_value'             => matech_page_templates()['system-integration'], // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_meta_value -- See above.
		)
	);

	$services = $pages ? matech_page_items( 'services', $pages[0]->ID ) : array();

	return $services;
}
