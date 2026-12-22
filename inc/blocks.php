<?php
/**
 * Theme side of the MATECH content blocks (registered by matech-core):
 * design only.
 *
 * - Markup: template-parts/blocks/{name}.php (loaded by the plugin).
 * - Styles: build/blocks.css, loaded on pages that contain MATECH blocks
 *   and in the editor, so the canvas looks like the website.
 * - Icons: the sprite's icon names for the blocks' icon picker.
 * - Core Button block: MATECH button styles (Gold, Navy, Outline, White,
 *   Text link) rendered with the theme's button classes.
 *
 * @package Matech
 */

defined( 'ABSPATH' ) || exit;

/**
 * Icon names available in assets/icons/sprite.svg.
 *
 * @return string[]
 */
function matech_icon_names() {
	static $names = null;

	if ( null !== $names ) {
		return $names;
	}

	$sprite = MATECH_THEME_DIR . '/assets/icons/sprite.svg';
	$names  = array();

	if ( is_readable( $sprite ) ) {
		preg_match_all( '/id="icon-([a-z0-9-]+)"/', (string) file_get_contents( $sprite ), $matches ); // phpcs:ignore WordPress.WP.AlternativeFunctions.file_get_contents_file_get_contents -- Local theme file.
		// Social network logos belong to the social links, not to content.
		$names = array_values( array_filter( $matches[1], static fn( $name ) => 0 !== strpos( $name, 'social-' ) ) );
	}

	return $names;
}
add_filter( 'matech_core_icon_names', 'matech_icon_names' );

/**
 * Sprite URL for icon previews in the editor.
 *
 * @return string
 */
function matech_icon_sprite_url() {
	return MATECH_THEME_URI . '/assets/icons/sprite.svg';
}
add_filter( 'matech_core_icon_sprite_url', 'matech_icon_sprite_url' );

/**
 * Attaches build/blocks.css to every MATECH block. WordPress loads it only
 * on pages that use one of them (and in the editor).
 *
 * @return void
 */
function matech_register_block_styles() {
	$meta = matech_get_asset_meta( 'blocks' );
	$file = MATECH_THEME_DIR . '/build/blocks.css';

	if ( ! $meta || ! file_exists( $file ) ) {
		return;
	}

	$slugs = function_exists( 'matech_core_block_slugs' ) ? matech_core_block_slugs() : array();

	foreach ( $slugs as $slug ) {
		wp_enqueue_block_style(
			'matech/' . $slug,
			array(
				'handle' => 'matech-blocks',
				'src'    => MATECH_THEME_URI . '/build/blocks.css',
				'path'   => $file,
				'ver'    => $meta['version'],
			)
		);
	}

	// Text styles for core blocks used in MATECH sections.
	register_block_style(
		'core/paragraph',
		array(
			'name'  => 'matech-lead',
			'label' => __( 'Lead (larger intro text)', 'matech' ),
		)
	);
	register_block_style(
		'core/paragraph',
		array(
			'name'  => 'matech-eyebrow',
			'label' => __( 'Eyebrow (small label above a title)', 'matech' ),
		)
	);
	register_block_style(
		'core/list',
		array(
			'name'  => 'matech-checklist',
			'label' => __( 'Checklist', 'matech' ),
		)
	);
	register_block_style(
		'core/quote',
		array(
			'name'  => 'matech-statement',
			'label' => __( 'Statement (e.g. company vision)', 'matech' ),
		)
	);

	// Core button styles (see matech_core_button_classes()).
	$styles = array(
		'accent'  => __( 'Gold', 'matech' ),
		'primary' => __( 'Navy', 'matech' ),
		'outline' => __( 'Outline', 'matech' ),
		'light'   => __( 'White (on navy)', 'matech' ),
		'link'    => __( 'Text link', 'matech' ),
	);
	foreach ( $styles as $name => $label ) {
		register_block_style(
			'core/button',
			array(
				'name'       => 'matech-' . $name,
				'label'      => $label,
				'is_default' => 'primary' === $name,
			)
		);
	}
}
add_action( 'init', 'matech_register_block_styles' );

/**
 * Front-end design in the editor canvas (selectors are scoped to the
 * editor by WordPress), so blocks look as they will on the website.
 *
 * @return void
 */
function matech_block_editor_styles() {
	if ( file_exists( MATECH_THEME_DIR . '/build/main.css' ) ) {
		add_editor_style( 'build/main.css' );
	}
}
add_action( 'after_setup_theme', 'matech_block_editor_styles', 20 );

/**
 * Top-level blocks of a post (cached per request).
 *
 * @param int $post_id Post ID (default: current post).
 * @return array<int, array> Parsed blocks without empty separators.
 */
function matech_top_level_blocks( $post_id = 0 ) {
	static $cache = array();

	$post_id = $post_id ? (int) $post_id : (int) get_the_ID();

	if ( ! isset( $cache[ $post_id ] ) ) {
		$blocks            = parse_blocks( (string) get_post_field( 'post_content', $post_id ) );
		$cache[ $post_id ] = array_values( array_filter( $blocks, static fn( $block ) => ! empty( $block['blockName'] ) ) );
	}

	return $cache[ $post_id ];
}

/**
 * Whether the page is built with MATECH blocks (any top-level matech/*).
 *
 * @param int $post_id Post ID (default: current post).
 * @return bool
 */
function matech_is_block_page( $post_id = 0 ) {
	foreach ( matech_top_level_blocks( $post_id ) as $block ) {
		if ( 0 === strpos( (string) $block['blockName'], 'matech/' ) ) {
			return true;
		}
	}

	return false;
}

/**
 * Whether the page opens with a visible Hero or Page hero block.
 *
 * @param int $post_id Post ID (default: current post).
 * @return bool
 */
function matech_page_starts_with_hero( $post_id = 0 ) {
	foreach ( matech_top_level_blocks( $post_id ) as $block ) {
		if ( ! empty( $block['attrs']['hidden'] ) ) {
			continue;
		}

		return in_array( $block['blockName'], array( 'matech/hero', 'matech/page-hero' ), true );
	}

	return false;
}

/**
 * Renders core/button links with the theme's button classes.
 *
 * Style names map to variants: matech-accent → c-button--accent, …
 * Core's own "Outline" style maps to outline; no style → primary (navy).
 * Gold, navy and text-link buttons get the arrow icon like the rest of the site.
 *
 * @param string $html  Block HTML.
 * @param array  $block Parsed block.
 * @return string
 */
function matech_core_button_classes( $html, $block ) {
	$class   = (string) ( $block['attrs']['className'] ?? '' );
	$variant = 'primary';

	if ( preg_match( '/is-style-matech-(accent|primary|outline|light|link)/', $class, $match ) ) {
		$variant = $match[1];
	} elseif ( false !== strpos( $class, 'is-style-outline' ) ) {
		$variant = 'outline';
	}

	$tags = new WP_HTML_Tag_Processor( $html );

	if ( ! $tags->next_tag( array( 'class_name' => 'wp-block-button__link' ) ) ) {
		return $html;
	}

	$tags->add_class( 'c-button' );
	$tags->add_class( 'c-button--' . $variant );
	$html = $tags->get_updated_html();

	if ( in_array( $variant, array( 'accent', 'primary', 'link' ), true ) ) {
		$html = preg_replace( '#(</a>)#', matech_get_icon( 'arrow-right' ) . '$1', $html, 1 );
	}

	return (string) $html;
}
add_filter( 'render_block_core/button', 'matech_core_button_classes', 10, 2 );
