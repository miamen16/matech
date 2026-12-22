<?php
/**
 * MATECH content blocks.
 *
 * Separation of concerns:
 * - This plugin owns the blocks' CONTENT: block.json attributes (stored in
 *   the post), editor controls (assets/src/editor) and registration.
 * - The active theme owns the DESIGN: each block is rendered by the theme
 *   template "template-parts/blocks/{name}.php" and styled by its CSS.
 *
 * If no theme template exists (e.g. another theme is active), a minimal,
 * readable fallback is rendered so content is never lost.
 *
 * @package MatechCore
 */

defined( 'ABSPATH' ) || exit;

/**
 * Block slugs (folders in /blocks, names "matech/{slug}").
 *
 * @return string[]
 */
function matech_core_block_slugs() {
	return array(
		'section',
		'hero',
		'page-hero',
		'cards',
		'card',
		'stats',
		'stat',
		'facts',
		'cta',
		'media-text',
		'solutions',
		'partners',
		'vendors',
		'projects',
		'products',
		'catalog',
		'components',
		'services',
		'departments',
		'equipment',
		'clients',
		'contact',
		'map',
		'page-nav',
	);
}

/**
 * Registers the blocks (server side: attributes + rendering).
 *
 * @return void
 */
function matech_core_register_blocks() {
	foreach ( matech_core_block_slugs() as $slug ) {
		register_block_type(
			MATECH_CORE_DIR . 'blocks/' . $slug,
			array(
				'render_callback' => static function ( $attributes, $content, $block ) use ( $slug ) {
					return matech_core_render_block( $slug, (array) $attributes, (string) $content, $block );
				},
			)
		);
	}
}
add_action( 'init', 'matech_core_register_blocks' );

/**
 * Renders a block through the theme template, or the plugin fallback.
 *
 * @param string   $slug       Block slug.
 * @param array    $attributes Block attributes.
 * @param string   $content    Rendered inner blocks.
 * @param WP_Block $block      Block instance.
 * @return string
 */
function matech_core_render_block( $slug, $attributes, $content, $block ) {
	$preview = matech_core_is_block_preview();

	// Hidden blocks are skipped on the website; the editor preview still
	// shows them (faded, with a notice) so they can be edited.
	if ( ! empty( $attributes['hidden'] ) && ! $preview ) {
		return '';
	}

	$attributes = matech_core_replace_tokens( $attributes );
	$template   = locate_template( 'template-parts/blocks/' . $slug . '.php' );

	ob_start();

	if ( $template ) {
		load_template(
			$template,
			false,
			array(
				'attributes' => $attributes,
				'content'    => $content,
				'block'      => $block,
			)
		);
	} else {
		matech_core_render_block_fallback( $slug, $attributes, $content );
	}

	$html = (string) ob_get_clean();

	if ( '' === trim( $html ) && $preview ) {
		$html = matech_core_block_empty_notice( $slug );
	}

	return $html;
}

/**
 * Whether the request is the editor's live preview of a dynamic block.
 *
 * @return bool
 */
function matech_core_is_block_preview() {
	return defined( 'REST_REQUEST' ) && REST_REQUEST && current_user_can( 'edit_posts' );
}

/**
 * Editor-only message for a block that has nothing to show (it renders
 * nothing on the website).
 *
 * @param string $slug Block slug.
 * @return string
 */
function matech_core_block_empty_notice( $slug ) {
	$messages = array(
		'solutions' => __( 'No published solution domain pages yet. Add a page under Solutions that uses the "Solution Domain" template.', 'matech-core' ),
		'partners'  => __( 'No published partners yet. Add them in the Partners menu.', 'matech-core' ),
		'projects'  => __( 'No published projects yet. Add them in the Projects menu.', 'matech-core' ),
		'products'  => __( 'No published products match these settings yet. This block stays hidden on the website until there are products.', 'matech-core' ),
	);

	$message = $messages[ $slug ] ?? __( 'Nothing to show yet: fill in the block or its settings.', 'matech-core' );

	return '<div class="matech-block-empty"><p>' . esc_html( $message ) . '</p></div>';
}

/**
 * The page a block is rendered for (front end, or the editor preview).
 *
 * @return int
 */
function matech_core_current_page_id() {
	if ( ! wp_doing_ajax() && ! ( defined( 'REST_REQUEST' ) && REST_REQUEST ) && is_singular() ) {
		return (int) get_queried_object_id();
	}

	return (int) get_the_ID();
}

/**
 * Values for text placeholders, e.g. {partners} → 11. Computed once per
 * request, only when a placeholder is used.
 *
 * @return array<string, string>
 */
function matech_core_placeholder_values() {
	static $values = null;

	if ( null !== $values ) {
		return $values;
	}

	$option   = static fn( $key ) => function_exists( 'matech_theme_option' ) ? (string) matech_theme_option( $key ) : (string) matech_option( $key );
	$lines    = static fn( $key ) => count( matech_core_lines( $option( $key ) ) );
	$clients  = static fn( $group ) => function_exists( 'matech_core_has_clients' ) && matech_core_has_clients() ? count( matech_core_clients( $group ) ) : $lines( 'clients.' . $group );
	$projects = wp_count_posts( 'mt_project' );
	$domains  = function_exists( 'matech_get_solution_domains' ) ? matech_get_solution_domains() : array();
	$page_id  = matech_core_current_page_id();
	$number   = '';

	foreach ( $domains as $domain ) {
		if ( ! empty( $domain['id'] ) && (int) $domain['id'] === $page_id ) {
			$number = (string) $domain['number'];
		}
	}

	$values = array(
		'solutions'          => number_format_i18n( $domains ? count( $domains ) : count( matech_core_domains() ) ),
		'partners'           => number_format_i18n( count( matech_core_partners() ) ),
		'vendors'            => number_format_i18n( function_exists( 'matech_core_vendors' ) ? count( matech_core_vendors() ) : 0 ),
		'projects'           => number_format_i18n( isset( $projects->publish ) ? (int) $projects->publish : 0 ),
		'products'           => number_format_i18n( matech_core_product_count() ),
		'government_clients' => number_format_i18n( $clients( 'government' ) ),
		'enterprise_clients' => number_format_i18n( $clients( 'enterprise' ) ),
		'year_founded'       => $option( 'company.founded' ),
		'headquarters'       => $option( 'contact.address_short' ),
		'tagline'            => $option( 'company.tagline' ),
		'title'              => $page_id ? wp_strip_all_tags( get_the_title( $page_id ) ) : '',
		'domain_number'      => $number,
		'domain_total'       => sprintf( '%02d', $domains ? count( $domains ) : count( matech_core_domains() ) ),
	);

	return $values;
}

/**
 * Replaces placeholders in block texts:
 * {solutions} {partners} {projects} {products} — live numbers of published
 * items; {government_clients} {enterprise_clients} — client counts;
 * {year_founded} {headquarters} {tagline} — from MATECH Settings;
 * {title} — the page title; {domain_number} — a domain page's number (01…);
 * {domain_total} — the number of domains, two digits (07).
 * Titles such as "Backed by {partners} partners" stay correct automatically.
 *
 * @param mixed $value Attribute value (strings and arrays are processed).
 * @return mixed
 */
function matech_core_replace_tokens( $value ) {
	if ( is_array( $value ) ) {
		return array_map( 'matech_core_replace_tokens', $value );
	}

	$pattern = '/\{(solutions|partners|vendors|projects|products|government_clients|enterprise_clients|year_founded|headquarters|tagline|title|domain_number|domain_total)\}/';

	if ( ! is_string( $value ) || false === strpos( $value, '{' ) || ! preg_match( $pattern, $value ) ) {
		return $value;
	}

	$values = matech_core_placeholder_values();

	return (string) preg_replace_callback(
		$pattern,
		static fn( $found ) => esc_html( $values[ $found[1] ] ),
		$value
	);
}

/**
 * "MATECH" category at the top of the block inserter.
 *
 * @param array $categories Block categories.
 * @return array
 */
function matech_core_block_category( $categories ) {
	array_unshift(
		$categories,
		array(
			'slug'  => 'matech',
			'title' => __( 'MATECH', 'matech-core' ),
			'icon'  => null,
		)
	);

	return $categories;
}
add_filter( 'block_categories_all', 'matech_core_block_category' );

/**
 * Makes the MATECH blocks available on pages when the theme restricts the
 * inserter (see the theme's matech_allowed_blocks filter).
 *
 * @param array<string, string[]> $map Allowed blocks per post type.
 * @return array<string, string[]>
 */
function matech_core_allowed_blocks( $map ) {
	$ours = array_map( static fn( $slug ) => 'matech/' . $slug, matech_core_block_slugs() );

	if ( isset( $map['page'] ) && is_array( $map['page'] ) ) {
		$map['page'] = array_values( array_unique( array_merge( $map['page'], $ours ) ) );
	}

	return $map;
}
add_filter( 'matech_allowed_blocks', 'matech_core_allowed_blocks' );
