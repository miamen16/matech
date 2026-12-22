<?php
/**
 * Block editor configuration.
 *
 * Editors get a focused set of blocks that the theme styles. Layout-level
 * sections are rendered by PHP templates, not built freely in the editor.
 *
 * @package Matech
 */

defined( 'ABSPATH' ) || exit;

/**
 * Blocks allowed in the editor, per post type.
 *
 * Post types not listed keep the default (all blocks). Custom post types
 * from matech-core add their own lists through the filter.
 *
 * @return array<string, string[]>
 */
function matech_allowed_blocks_map() {
	$content_blocks = array(
		'core/paragraph',
		'core/heading',
		'core/list',
		'core/list-item',
		'core/quote',
		'core/table',
		'core/image',
		'core/gallery',
		'core/file',
		'core/embed',
		'core/media-text',
		'core/buttons',
		'core/button',
		'core/columns',
		'core/column',
		'core/group',
		'core/details',
		'core/block',
		'core/separator',
		'core/spacer',
	);

	/**
	 * Filters the allowed block lists per post type.
	 *
	 * @param array<string, string[]> $map Block names keyed by post type.
	 */
	return (array) apply_filters(
		'matech_allowed_blocks',
		array(
			'page' => $content_blocks,
			'post' => $content_blocks,
		)
	);
}

/**
 * Restricts the block inserter per post type.
 *
 * @param bool|string[]           $allowed Current allowed blocks.
 * @param WP_Block_Editor_Context $context Editor context.
 * @return bool|string[]
 */
function matech_allowed_block_types( $allowed, $context ) {
	if ( empty( $context->post ) ) {
		return $allowed;
	}

	$map = matech_allowed_blocks_map();

	return $map[ $context->post->post_type ] ?? $allowed;
}
add_filter( 'allowed_block_types_all', 'matech_allowed_block_types', 10, 2 );

// No patterns or blocks pulled from WordPress.org at runtime.
add_filter( 'should_load_remote_block_patterns', '__return_false' );
remove_action( 'enqueue_block_editor_assets', 'wp_enqueue_editor_block_directory_assets' );
