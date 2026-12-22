<?php
/**
 * Internal pages → blocks (one-time migration and new installations).
 *
 * Every page that uses a theme template (About, Solutions, the solution
 * domain pages, System Integration, Products & Stock, Partners, Projects,
 * Contact) is given block content built from its current page fields
 * (saved values, else the approved sitemap texts). After that the blocks
 * in the page are the content; the templates only identify each page's
 * role. Content an editor had added to a page is kept (placed after the
 * first section). The page excerpt receives the former hero introduction
 * when it is empty, so search-engine descriptions do not change.
 *
 * Shared sections of the solution domain pages are created once as synced
 * patterns (Appearance → Patterns) and referenced by every domain page.
 *
 * @package Matech
 */

defined( 'ABSPATH' ) || exit;

/**
 * Core heading block.
 *
 * @param string $text  Heading text (plain).
 * @param int    $level Level.
 * @return array
 */
function matech_migrate_heading( $text, $level = 2 ) {
	$attrs = 2 === $level ? array() : array( 'level' => $level );

	return matech_home_block( 'core/heading', $attrs, array(), '<h' . $level . ' class="wp-block-heading">' . esc_html( $text ) . '</h' . $level . '>' );
}

/**
 * Core list block.
 *
 * @param string[] $items Items (plain text).
 * @param string   $style Block style name, e.g. matech-checklist.
 * @return array
 */
function matech_migrate_list( $items, $style = '' ) {
	$children = array();
	foreach ( $items as $item ) {
		$children[] = matech_home_block( 'core/list-item', array(), array(), '<li>' . esc_html( $item ) . '</li>' );
	}
	$attrs = $style ? array( 'className' => 'is-style-' . $style ) : array();
	$class = 'wp-block-list' . ( $style ? ' is-style-' . $style : '' );

	return matech_home_block( 'core/list', $attrs, $children, '<ul class="' . esc_attr( $class ) . '">', '</ul>' );
}

/**
 * Core columns block (two columns).
 *
 * @param array $left  Blocks of the first column.
 * @param array $right Blocks of the second column.
 * @return array
 */
function matech_migrate_columns( $left, $right ) {
	$column = static fn( $inner ) => matech_home_block( 'core/column', array(), $inner, '<div class="wp-block-column">', '</div>' );

	return matech_home_block( 'core/columns', array(), array( $column( $left ), $column( $right ) ), '<div class="wp-block-columns">', '</div>' );
}

/**
 * "Explore further" section with related-link cards.
 *
 * @param string[] $keys       Links: about, solutions, system-integration, products, partners, projects.
 * @param string   $background Section background.
 * @return array
 */
function matech_migrate_explore( $keys, $background = 'muted' ) {
	$links = array(
		'about'              => array( __( 'About MATECH', 'matech' ), __( 'Company profile, vision, team and equipment.', 'matech' ), '/about-us/', 'building' ),
		'solutions'          => array( __( 'Solutions', 'matech' ), __( 'Seven core infrastructure domains and their components.', 'matech' ), '/solutions/', 'layers' ),
		'system-integration' => array( __( 'System Integration', 'matech' ), __( 'Turnkey installation, testing and commissioning.', 'matech' ), '/solutions/system-integration/', 'tools' ),
		'products'           => array( __( 'Products & Stock', 'matech' ), __( 'Ready-to-ship stock by category and partner brand.', 'matech' ), '/products/', 'box' ),
		'partners'           => array( __( 'Partners', 'matech' ), __( 'Our international technology partners and suppliers.', 'matech' ), '/partners/', 'link' ),
		'projects'           => array( __( 'Projects', 'matech' ), __( 'Featured projects and our client portfolio.', 'matech' ), '/projects/', 'landmark' ),
	);

	$cards = array();
	foreach ( $keys as $key ) {
		list( $title, $text, $path, $icon ) = $links[ $key ];

		$cards[] = matech_home_block(
			'matech/card',
			array(
				'icon'  => $icon,
				'title' => $title,
				'text'  => $text,
				'url'   => matech_home_url( $path ),
			)
		);
	}

	return matech_home_block(
		'matech/section',
		array(
			'title'       => __( 'Explore further', 'matech' ),
			'headingSize' => 'small',
			'spacing'     => 'small',
			'background'  => $background,
		),
		array(
			matech_home_block(
				'matech/cards',
				array(
					'variant' => 'related',
					'columns' => 3,
				),
				$cards
			),
		)
	);
}

/**
 * Blocks already in a page (editor content), kept during the migration.
 *
 * @param int $page_id Page ID.
 * @return array Parsed blocks (empty when there is no content).
 */
function matech_migrate_existing( $page_id ) {
	$content = trim( (string) get_post_field( 'post_content', $page_id ) );

	if ( '' === $content ) {
		return array();
	}

	$blocks = array_values( array_filter( parse_blocks( $content ), static fn( $block ) => ! empty( $block['blockName'] ) || '' !== trim( (string) $block['innerHTML'] ) ) );

	if ( ! $blocks ) {
		return array();
	}

	// Classic (non-block) content becomes a Classic block.
	foreach ( $blocks as $index => $block ) {
		if ( empty( $block['blockName'] ) ) {
			$blocks[ $index ]['blockName'] = 'core/freeform';
		}
	}

	return array( matech_home_block( 'matech/section', array( 'spacing' => 'tight' ), $blocks ) );
}

/**
 * ID of a synced pattern created by the theme (created on first use).
 *
 * @param string $key   Pattern key.
 * @param string $title Pattern title.
 * @param array  $block Root block of the pattern.
 * @return int
 */
function matech_migrate_synced_pattern( $key, $title, $block ) {
	$ids = (array) get_option( 'matech_synced_patterns', array() );

	if ( ! empty( $ids[ $key ] ) && 'wp_block' === get_post_type( (int) $ids[ $key ] ) ) {
		return (int) $ids[ $key ];
	}

	$id = wp_insert_post(
		array(
			'post_type'    => 'wp_block',
			'post_status'  => 'publish',
			'post_title'   => $title,
			'post_content' => wp_slash( serialize_blocks( array( $block ) ) ),
		),
		true
	);

	if ( is_wp_error( $id ) || ! $id ) {
		return 0;
	}

	$ids[ $key ] = (int) $id;
	update_option( 'matech_synced_patterns', $ids, false );

	return (int) $id;
}

/**
 * Page hero block.
 *
 * @param string $eyebrow Eyebrow.
 * @param array  $extra   More attributes.
 * @return array
 */
function matech_migrate_hero( $eyebrow, $extra = array() ) {
	return matech_home_block( 'matech/page-hero', array_merge( array( 'eyebrow' => $eyebrow ), $extra ) );
}

/**
 * Blocks for a page, by its template.
 *
 * @param WP_Post $page Page.
 * @param string  $role Template key (see matech_page_templates()).
 * @return array
 */
function matech_migrate_page_blocks( $page, $role ) {
	$id       = (int) $page->ID;
	$f        = static fn( $key ) => matech_page_field( $key, $id );
	$existing = matech_migrate_existing( $id );
	$blocks   = array();

	switch ( $role ) {
		case 'about':
			$serve_icons = array( 'store', 'briefcase', 'hardhat', 'building', 'landmark' );
			$serve       = array();
			foreach ( matech_page_items( 'serve_items', $id ) as $index => $item ) {
				$serve[] = matech_home_block(
					'matech/card',
					array(
						'icon'  => $serve_icons[ $index % count( $serve_icons ) ],
						'title' => $item['title'],
						'text'  => $item['text'],
					)
				);
			}

			$blocks = array(
				matech_migrate_hero(
					__( 'Company', 'matech' ),
					array(
						'secondaryLabel' => __( 'Our solutions', 'matech' ),
						'secondaryUrl'   => matech_home_url( '/solutions/' ),
					)
				),
				matech_home_block(
					'matech/section',
					array( 'anchor' => 'company-profile' ),
					array(
						matech_migrate_columns(
							array(
								matech_home_paragraph( esc_html__( 'Company profile', 'matech' ), 'is-style-matech-eyebrow' ),
								matech_migrate_heading( __( 'MATECH Communication LLC', 'matech' ) ),
								matech_home_paragraph( esc_html( $f( 'profile_text' ) ), 'is-style-matech-lead' ),
							),
							array(
								matech_home_block(
									'matech/facts',
									array(
										'items' => array(
											array(
												'label' => __( 'Established', 'matech' ),
												'value' => '{year_founded}',
											),
											array(
												'label' => __( 'Headquarters', 'matech' ),
												'value' => '{headquarters}',
											),
											array(
												'label' => __( 'Focus', 'matech' ),
												'value' => '{tagline}',
											),
											array(
												'label' => __( 'Market', 'matech' ),
												'value' => __( 'Egypt and the region', 'matech' ),
											),
										),
									)
								),
							)
						),
					)
				),
				matech_home_block(
					'matech/section',
					array(
						'anchor'       => 'vision-mission',
						'eyebrow'      => __( 'Vision & mission', 'matech' ),
						'title'        => esc_html__( 'Where we are heading — and how we deliver today', 'matech' ),
						'background'   => 'muted',
						'headingAlign' => 'center',
					),
					array(
						matech_home_block(
							'matech/cards',
							array(
								'variant' => 'pillar',
								'columns' => 2,
							),
							array(
								matech_home_block(
									'matech/card',
									array(
										'icon'        => 'gauge',
										'title'       => __( 'Our vision', 'matech' ),
										'pointsStyle' => 'rows',
										'points'      => __( 'Distribution', 'matech' ) . ': ' . $f( 'vision_distribution' ) . "\n" . __( 'Manufacturing', 'matech' ) . ': ' . $f( 'vision_manufacturing' ),
									)
								),
								matech_home_block(
									'matech/card',
									array(
										'icon'        => 'check-circle',
										'title'       => __( 'Our mission', 'matech' ),
										'pointsStyle' => 'rows',
										'points'      => __( 'Distribution', 'matech' ) . ': ' . $f( 'mission_distribution' ) . "\n" . __( 'System integration', 'matech' ) . ': ' . $f( 'mission_integration' ),
									)
								),
							)
						),
					)
				),
			);

			if ( $serve ) {
				$blocks[] = matech_home_block(
					'matech/section',
					array(
						'anchor'  => 'who-we-serve',
						'eyebrow' => __( 'Who we serve', 'matech' ),
						'title'   => esc_html__( 'Markets we serve', 'matech' ),
					),
					array(
						matech_home_block(
							'matech/cards',
							array(
								'variant' => 'sector',
								'columns' => 4,
							),
							$serve
						),
					)
				);
			}

			$blocks[] = matech_home_block(
				'matech/media-text',
				array(
					'anchor'        => 'team',
					'eyebrow'       => __( 'Engineering & project team', 'matech' ),
					'title'         => esc_html__( 'The people behind every delivery', 'matech' ),
					'intro'         => $f( 'team_intro' ),
					'media'         => 'team',
					'teamEquipment' => false,
					'background'    => 'muted',
				),
				array(
					matech_home_block( 'matech/departments', array( 'extra' => __( 'Project Team', 'matech' ) ) ),
				)
			);
			$blocks[] = matech_home_block(
				'matech/section',
				array(
					'anchor'  => 'equipment',
					'eyebrow' => __( 'Own equipment', 'matech' ),
					'title'   => esc_html__( 'In-house splicing & testing', 'matech' ),
					'intro'   => esc_html( $f( 'equipment_intro' ) ),
				),
				array( matech_home_block( 'matech/equipment' ) )
			);
			$blocks[] = matech_migrate_explore( array( 'solutions', 'projects', 'partners' ), 'default' );
			$blocks[] = matech_home_block( 'matech/cta' );
			break;

		case 'solutions':
			$services = wp_list_pluck( matech_get_services(), 'title' );
			$products = get_page_by_path( 'products' );
			$stock    = $products ? matech_page_lines( 'stock_items', $products->ID ) : array();

			$blocks = array(
				matech_migrate_hero(
					__( 'Solutions', 'matech' ),
					array(
						'secondaryLabel' => __( 'Products & stock', 'matech' ),
						'secondaryUrl'   => matech_home_url( '/products/' ),
					)
				),
				matech_home_block(
					'matech/section',
					array(
						'anchor'  => 'domains',
						'eyebrow' => __( 'Solution domains', 'matech' ),
						'title'   => esc_html__( '{solutions} core infrastructure domains', 'matech' ),
						'intro'   => esc_html( $f( 'domains_intro' ) ),
					),
					array(
						matech_home_block(
							'matech/solutions',
							array(
								'layout'         => 'rows',
								'showIntro'      => false,
								'cardLinkLabel'  => __( 'Explore', 'matech' ),
								'quoteLinkLabel' => __( 'Request a quote', 'matech' ),
							)
						),
					)
				),
				matech_home_block(
					'matech/section',
					array(
						'eyebrow'      => __( 'Beyond products', 'matech' ),
						'title'        => esc_html__( 'System integration and distribution stock', 'matech' ),
						'background'   => 'deep',
						'headingAlign' => 'center',
						'decoration'   => true,
					),
					array(
						matech_home_block(
							'matech/cards',
							array(
								'variant' => 'pillar-dark',
								'columns' => 2,
							),
							array(
								matech_home_block(
									'matech/card',
									array(
										'icon'      => 'tools',
										'title'     => __( 'System Integration & Technical Services', 'matech' ),
										'text'      => $f( 'si_text' ),
										'points'    => implode( "\n", $services ),
										'url'       => matech_home_url( '/solutions/system-integration/' ),
										'linkLabel' => __( 'System integration', 'matech' ),
									)
								),
								matech_home_block(
									'matech/card',
									array(
										'icon'      => 'box',
										'title'     => __( 'Products — Distribution Catalog', 'matech' ),
										'text'      => $f( 'products_text' ),
										'points'    => implode( "\n", $stock ),
										'url'       => matech_home_url( '/products/' ),
										'linkLabel' => __( 'Products & stock', 'matech' ),
									)
								),
							)
						),
					)
				),
				matech_home_block( 'matech/cta' ),
			);
			break;

		case 'domain':
			$domain = matech_page_domain( $id );
			$slug   = $domain ? $domain['slug'] : $page->post_name;

			$services_ref = matech_migrate_synced_pattern(
				'domain-services',
				__( 'Technical services (solution domain pages)', 'matech' ),
				matech_home_block(
					'matech/section',
					array(
						'eyebrow'     => __( 'System integration & technical services', 'matech' ),
						'title'       => esc_html__( 'From design to commissioning', 'matech' ),
						'background'  => 'deep',
						'decoration'  => true,
						'actionLabel' => __( 'System integration', 'matech' ),
						'actionUrl'   => matech_home_url( '/solutions/system-integration/' ),
					),
					array( matech_home_block( 'matech/services', array( 'layout' => 'tiles' ) ) )
				)
			);
			$related_ref  = matech_migrate_synced_pattern(
				'related-domains',
				__( 'Related solution domains (solution domain pages)', 'matech' ),
				matech_home_block(
					'matech/section',
					array(
						'eyebrow'     => __( 'Related solutions', 'matech' ),
						'title'       => esc_html__( 'Explore other solution domains', 'matech' ),
						'background'  => 'muted',
						'actionLabel' => __( 'All solutions', 'matech' ),
						'actionUrl'   => matech_home_url( '/solutions/' ),
					),
					array( matech_home_block( 'matech/solutions', array( 'layout' => 'links' ) ) )
				)
			);

			$blocks   = array(
				matech_migrate_hero(
					__( 'Solution domain {domain_number} / {domain_total}', 'matech' ),
					array(
						'primaryLabel'    => __( 'Request a quote', 'matech' ),
						'primarySolution' => $slug,
						'secondaryLabel'  => __( 'View components', 'matech' ),
						'secondaryUrl'    => '#components',
						'panel'           => 'domain',
					)
				),
				matech_home_block(
					'matech/section',
					array(
						'anchor'  => 'components',
						'eyebrow' => __( 'Components', 'matech' ),
						'title'   => esc_html__( '{title} components', 'matech' ),
						'intro'   => esc_html__( 'Product and component categories within this domain. Request datasheets and quotes for any of them.', 'matech' ),
					),
					array( matech_home_block( 'matech/components', array( 'linkLabel' => __( 'Request a quote', 'matech' ) ) ) )
				),
			);
			$blocks   = array_merge( $blocks, $existing );
			$existing = array();
			$blocks[] = matech_home_block(
				'matech/section',
				array(
					'anchor'      => 'products',
					'eyebrow'     => __( 'Product catalog', 'matech' ),
					'title'       => esc_html__( '{title} products', 'matech' ),
					'background'  => 'muted',
					'actionLabel' => __( 'View all in catalog', 'matech' ),
					'actionUrl'   => add_query_arg( 'category', $slug, matech_home_url( '/products/' ) ) . '#catalog',
				),
				array(
					matech_home_block(
						'matech/products',
						array(
							'currentDomain' => true,
							'limit'         => 8,
						)
					),
				)
			);
			if ( $services_ref ) {
				$blocks[] = matech_home_block( 'core/block', array( 'ref' => $services_ref ) );
			}
			if ( $related_ref ) {
				$blocks[] = matech_home_block( 'core/block', array( 'ref' => $related_ref ) );
			}
			$blocks[] = matech_home_block(
				'matech/cta',
				array(
					'title'    => __( 'Request a quote for {title}', 'matech' ),
					'solution' => $slug,
				)
			);
			break;

		case 'system-integration':
			$blocks   = array(
				matech_migrate_hero(
					__( 'Solutions', 'matech' ),
					array(
						'primaryLabel'    => __( 'Discuss a turnkey project', 'matech' ),
						'primarySolution' => 'turnkey',
						'secondaryLabel'  => __( 'Our projects', 'matech' ),
						'secondaryUrl'    => matech_home_url( '/projects/' ),
						'panel'           => 'services',
						'panelIcon'       => 'tools',
						'panelCaption'    => __( 'Turnkey project delivery', 'matech' ),
					)
				),
				matech_home_block(
					'matech/section',
					array(
						'anchor'  => 'services',
						'eyebrow' => __( 'Technical services', 'matech' ),
						'title'   => esc_html__( 'System integration & technical services', 'matech' ),
					),
					array(
						matech_home_block(
							'matech/services',
							array(
								'layout'  => 'cards',
								'columns' => 2,
							)
						),
					)
				),
			);
			$blocks   = array_merge( $blocks, $existing );
			$existing = array();
			$blocks[] = matech_home_block(
				'matech/media-text',
				array(
					'anchor'     => 'team',
					'eyebrow'    => __( 'Project team', 'matech' ),
					'title'      => esc_html__( 'Installation, testing & commissioning in-house', 'matech' ),
					'intro'      => __( 'End-to-end execution by MATECH’s project team, with its own fiber fusion splicing, OTDR testing and light testing equipment.', 'matech' ),
					'media'      => 'team',
					'background' => 'muted',
				),
				array(
					matech_home_button( __( 'About our team', 'matech' ), matech_home_url( '/about-us/' ) . '#team', 'matech-primary' ),
				)
			);
			$blocks[] = matech_home_block(
				'matech/section',
				array(
					'eyebrow'     => __( 'Related solutions', 'matech' ),
					'title'       => esc_html__( 'Solution domains', 'matech' ),
					'actionLabel' => __( 'All solutions', 'matech' ),
					'actionUrl'   => matech_home_url( '/solutions/' ),
				),
				array( matech_home_block( 'matech/solutions', array( 'layout' => 'links' ) ) )
			);
			$blocks[] = matech_home_block(
				'matech/cta',
				array(
					'title'    => __( 'Plan a turnkey project with MATECH', 'matech' ),
					'solution' => 'turnkey',
				)
			);
			break;

		case 'products':
			$stock     = matech_page_lines( 'stock_items', $id );
			$brand_ids = array();
			foreach ( matech_page_lines( 'brands', $id ) as $brand ) {
				foreach ( matech_get_partners() as $partner ) {
					if ( ! empty( $partner['id'] ) && 0 === strcasecmp( $partner['name'], $brand ) ) {
						$brand_ids[] = (int) $partner['id'];
					}
				}
			}

			$blocks = array(
				matech_migrate_hero(
					__( 'Distribution catalog', 'matech' ),
					array(
						'primaryLabel'    => __( 'Request stock & pricing', 'matech' ),
						'primarySolution' => 'distribution',
						'secondaryLabel'  => __( 'Browse by category', 'matech' ),
						'secondaryUrl'    => '#categories',
						'panel'           => 'lines',
						'panelIcon'       => 'box',
						'panelLines'      => implode( "\n", $stock ),
						'panelCaption'    => __( 'Ready-to-ship stock in Egypt', 'matech' ),
					)
				),
				matech_home_block( 'matech/catalog' ),
				matech_home_block(
					'matech/section',
					array(
						'anchor' => 'stock',
					),
					array(
						matech_migrate_columns(
							array(
								matech_home_paragraph( esc_html__( 'Ready-to-ship stock', 'matech' ), 'is-style-matech-eyebrow' ),
								matech_migrate_heading( __( 'Real stock on the ground', 'matech' ) ),
								matech_home_paragraph( esc_html( $f( 'stock_text' ) ) ),
								matech_migrate_list( $stock, 'matech-checklist' ),
							),
							array(
								matech_home_block(
									'matech/cards',
									array( 'variant' => 'info' ),
									array(
										matech_home_block(
											'matech/card',
											array(
												'icon'     => 'server',
												'meta'     => __( 'Racks & cabinets', 'matech' ),
												'title'    => __( 'From 6U to 42U', 'matech' ),
												'rangeStart' => '6U',
												'rangeEnd' => '42U',
												'url'      => matech_get_quote_url( 'distribution' ),
												'linkLabel' => __( 'Request datasheets & quotes', 'matech' ),
											)
										),
									)
								),
							)
						),
					)
				),
				matech_home_block(
					'matech/section',
					array(
						'anchor'     => 'categories',
						'eyebrow'    => __( 'Browse by product category', 'matech' ),
						'title'      => esc_html__( 'Product categories', 'matech' ),
						'intro'      => esc_html( $f( 'categories_intro' ) ),
						'background' => 'muted',
					),
					array(
						matech_home_block(
							'matech/solutions',
							array(
								'layout'        => 'categories',
								'showIntro'     => false,
								'cardLinkLabel' => __( 'View components', 'matech' ),
							)
						),
					)
				),
				matech_home_block(
					'matech/section',
					array(
						'anchor'      => 'brands',
						'eyebrow'     => __( 'Browse by partner brand', 'matech' ),
						'title'       => esc_html__( 'Partner brands', 'matech' ),
						'intro'       => esc_html( $f( 'brands_intro' ) ),
						'actionLabel' => __( 'All partners', 'matech' ),
						'actionUrl'   => matech_home_url( '/partners/' ),
					),
					array( matech_home_block( 'matech/partners', array( 'include' => array_values( array_unique( $brand_ids ) ) ) ) )
				),
				matech_migrate_explore( array( 'solutions', 'system-integration', 'partners' ) ),
				matech_home_block(
					'matech/cta',
					array(
						'title'    => __( 'Check stock and request a quote', 'matech' ),
						'solution' => 'distribution',
					)
				),
			);
			break;

		case 'partners':
			$blocks   = array(
				matech_migrate_hero(
					__( 'Partners', 'matech' ),
					array(
						'secondaryLabel' => __( 'Products & stock', 'matech' ),
						'secondaryUrl'   => matech_home_url( '/products/' ) . '#brands',
					)
				),
			);
			$blocks   = array_merge( $blocks, $existing );
			$existing = array();
			$blocks[] = matech_home_block(
				'matech/section',
				array(
					'anchor'  => 'directory',
					'eyebrow' => __( 'Technology partners & suppliers', 'matech' ),
					'title'   => esc_html__( '{partners} international partners', 'matech' ),
				),
				array( matech_home_block( 'matech/partners', array( 'layout' => 'directory' ) ) )
			);
			$blocks[] = matech_migrate_explore( array( 'products', 'solutions', 'projects' ) );
			$blocks[] = matech_home_block( 'matech/cta' );
			break;

		case 'projects':
			$blocks   = array(
				matech_migrate_hero(
					__( 'Projects', 'matech' ),
					array(
						'primaryLabel'    => __( 'Discuss your project', 'matech' ),
						'primarySolution' => 'turnkey',
					)
				),
				matech_home_block(
					'matech/page-nav',
					array(
						'items' => array(
							array(
								'label'  => __( 'Featured projects', 'matech' ),
								'anchor' => 'featured',
								'count'  => '',
							),
							array(
								'label'  => __( 'Government & institutional', 'matech' ),
								'anchor' => 'government',
								'count'  => '{government_clients}',
							),
							array(
								'label'  => __( 'Enterprise', 'matech' ),
								'anchor' => 'enterprise',
								'count'  => '{enterprise_clients}',
							),
						),
					)
				),
				matech_home_block(
					'matech/section',
					array(
						'anchor'  => 'featured',
						'eyebrow' => __( 'Featured projects', 'matech' ),
						'title'   => esc_html__( 'Selected deliveries', 'matech' ),
					),
					array(
						matech_home_block(
							'matech/projects',
							array(
								'layout'           => 'turnkey',
								'linkFeatured'     => false,
								'featuredLabel'    => (string) matech_theme_option( 'projects.featured_label' ),
								'turnkeyTitle'     => __( 'Turnkey mega & strategic projects', 'matech' ),
								'turnkeyIntro'     => $f( 'turnkey_intro' ),
								'turnkeyPoints'    => implode( "\n", array( __( 'Turnkey project delivery', 'matech' ), __( 'Installation, testing & commissioning', 'matech' ), __( 'In-house fusion splicing, OTDR & light testing', 'matech' ) ) ),
								'turnkeyLinkLabel' => __( 'System integration', 'matech' ),
								'turnkeyLinkUrl'   => matech_home_url( '/solutions/system-integration/' ),
							)
						),
					)
				),
			);
			$blocks   = array_merge( $blocks, $existing );
			$existing = array();
			$blocks[] = matech_home_block(
				'matech/section',
				array(
					'anchor'  => 'all-projects',
					'eyebrow' => __( 'Project portfolio', 'matech' ),
					'title'   => esc_html__( 'All projects', 'matech' ),
					'spacing' => 'small',
				),
				array(
					matech_home_block(
						'matech/projects',
						array(
							'layout' => 'grid',
							'limit'  => 12,
						)
					),
				)
			);
			$blocks[] = matech_home_block(
				'matech/section',
				array(
					'anchor'     => 'government',
					'eyebrow'    => __( 'Portfolio', 'matech' ),
					'title'      => esc_html__( 'Government & institutional portfolio ({government_clients})', 'matech' ),
					'background' => 'muted',
				),
				array( matech_home_block( 'matech/clients', array( 'group' => 'government' ) ) )
			);
			$blocks[] = matech_home_block(
				'matech/section',
				array(
					'anchor'  => 'enterprise',
					'eyebrow' => __( 'Portfolio', 'matech' ),
					'title'   => esc_html__( 'Enterprise portfolio ({enterprise_clients})', 'matech' ),
				),
				array( matech_home_block( 'matech/clients', array( 'group' => 'enterprise' ) ) )
			);
			$blocks[] = matech_migrate_explore( array( 'system-integration', 'solutions', 'partners' ) );
			$blocks[] = matech_home_block( 'matech/cta' );
			break;

		case 'contact':
			$blocks   = array(
				matech_migrate_hero( __( 'Contact', 'matech' ), array( 'primaryQuote' => false ) ),
				matech_home_block(
					'matech/contact',
					array(
						'formTitle'    => $f( 'form_title' ),
						'formIntro'    => $f( 'form_intro' ),
						'detailsTitle' => $f( 'details_title' ),
					)
				),
			);
			$blocks   = array_merge( $blocks, $existing );
			$existing = array();
			$blocks[] = matech_home_block( 'matech/map', array( 'title' => $f( 'map_title' ) ) );
			break;
	}

	// Content that had no specific place: after the first section.
	if ( $existing && count( $blocks ) > 1 ) {
		array_splice( $blocks, 2, 0, $existing );
	}

	return $blocks;
}

/**
 * Converts the theme's template pages to blocks (pages already built with
 * MATECH blocks are left alone).
 *
 * @param bool $force Run even if the migration already ran (new install).
 * @return int Number of pages converted.
 */
function matech_migrate_pages( $force = false ) {
	if ( ! $force && get_option( 'matech_pages_migrated' ) ) {
		return 0;
	}

	update_option( 'matech_pages_migrated', time(), false );

	$roles     = array_flip( matech_page_templates() );
	$converted = 0;
	$pages     = get_posts(
		array(
			'post_type'      => 'page',
			'post_status'    => array( 'publish', 'draft', 'pending', 'private', 'future' ),
			'posts_per_page' => 100, // phpcs:ignore WordPress.WP.PostsPerPage.posts_per_page_posts_per_page -- The theme's handful of template pages.
			'no_found_rows'  => true,
			'meta_key'       => '_wp_page_template', // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_meta_key -- One-time migration.
			'meta_value'     => array_keys( $roles ), // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_meta_value -- One-time migration.
			'meta_compare'   => 'IN',
		)
	);

	matech_migrate_turnkey_list();

	// Trusted, generated content: saved without the HTML filter so "&"
	// stays intact in block settings (templates escape all output).
	$kses_active = false !== has_filter( 'content_save_pre', 'wp_filter_post_kses' );
	if ( $kses_active ) {
		kses_remove_filters();
	}

	foreach ( $pages as $page ) {
		$role = $roles[ get_page_template_slug( $page ) ] ?? '';

		if ( '' === $role || 'design-system' === $role || matech_is_block_page( $page->ID ) ) {
			continue;
		}

		$blocks = matech_migrate_page_blocks( $page, $role );

		if ( ! $blocks ) {
			continue;
		}

		$update = array(
			'ID'           => $page->ID,
			'post_content' => wp_slash( serialize_blocks( $blocks ) ),
		);

		// The former hero introduction becomes the excerpt (used by the Page
		// hero block and for the search-engine description).
		if ( ! has_excerpt( $page ) && 'domain' !== $role ) {
			$intro = trim( matech_page_intro( $page->ID ) );
			if ( '' !== $intro ) {
				$update['post_excerpt'] = $intro;
			}
		}

		if ( ! is_wp_error( wp_update_post( $update, true ) ) ) {
			++$converted;
		}
	}

	if ( $kses_active ) {
		kses_init_filters();
	}

	return $converted;
}

/**
 * The former Customizer list of turnkey projects (one "Title | Description"
 * per line) becomes projects in the "Turnkey" category, once.
 *
 * @return void
 */
function matech_migrate_turnkey_list() {
	$lines = matech_split_lines( (string) get_theme_mod( matech_theme_mod_name( 'projects.turnkey' ), '' ) );

	if ( ! $lines || ! post_type_exists( 'mt_project' ) || get_option( 'matech_turnkey_migrated' ) ) {
		return;
	}

	update_option( 'matech_turnkey_migrated', time(), false );

	foreach ( $lines as $line ) {
		list( $title, $text ) = matech_split_parts( $line, 2 );

		if ( '' === $title ) {
			continue;
		}

		$id = wp_insert_post(
			array(
				'post_type'    => 'mt_project',
				'post_status'  => 'publish',
				'post_title'   => $title,
				'post_excerpt' => $text,
			),
			true
		);

		if ( ! is_wp_error( $id ) && $id ) {
			wp_set_object_terms( $id, array( 'turnkey' ), 'mt_project_category' );
		}
	}
}

/**
 * Existing sites: convert on the first request after the update (the
 * matech-core blocks must be available).
 *
 * @return void
 */
function matech_maybe_migrate_pages() {
	if ( ! get_option( 'matech_pages_migrated' ) && ! wp_installing() && function_exists( 'matech_core_block_slugs' ) ) {
		matech_migrate_pages();
	}
}
add_action( 'init', 'matech_maybe_migrate_pages', 32 );

/**
 * New installations: the pages are created on theme activation (priority
 * 5); give them their block content right away.
 *
 * @return void
 */
function matech_migrate_pages_on_activation() {
	matech_migrate_pages( true );
}
add_action( 'after_switch_theme', 'matech_migrate_pages_on_activation', 7 );
