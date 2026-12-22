<?php
/**
 * Block: Card grid (matech/cards). Cards come from the inner blocks.
 *
 * @package Matech
 *
 * @param array $args { attributes, content, block }.
 */

defined( 'ABSPATH' ) || exit;

$attrs   = (array) ( $args['attributes'] ?? array() );
$content = (string) ( $args['content'] ?? '' );
$columns = min( 4, max( 2, (int) ( $attrs['columns'] ?? 3 ) ) );

if ( '' === trim( $content ) ) {
	return;
}

$variant = (string) ( $attrs['variant'] ?? 'default' );

// Capability panels and industry tiles have their own grid layouts.
if ( 'capability' === $variant ) {
	$classes = array( 'c-capabilities', 'c-block-cards' );
} elseif ( 'sector' === $variant ) {
	$classes = array( 'c-sectors', 4 === $columns ? 'c-sectors--4' : '', 'c-block-cards' );
} elseif ( 'service' === $variant ) {
	$classes = array( 'c-service-grid', 'c-block-cards' );
} elseif ( 'related' === $variant ) {
	$classes = array( 'c-related-grid', 3 === $columns ? 'c-related-grid--3' : '', 'c-block-cards' );
} elseif ( 'info' === $variant ) {
	$classes = array( 'c-block-cards', 'c-block-cards--single' );
} else {
	$classes = array( 'l-grid', 'l-grid--' . $columns, 'c-block-cards' );
}
if ( ! empty( $attrs['numbered'] ) ) {
	$classes[] = 'c-block-cards--numbered';
}

// Compact links are a list of links.
$grid_tag = 'related' === $variant ? 'ul' : 'div';

$attributes = array(
	'class'             => implode( ' ', $classes ),
	'data-reveal-group' => true,
	'id'                => ! empty( $attrs['anchor'] ) ? sanitize_html_class( $attrs['anchor'] ) : null,
);
?>
<<?php echo tag_escape( $grid_tag ); ?><?php echo matech_html_attributes( $attributes ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Escaped in matech_html_attributes(). ?>>
	<?php echo $content; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Rendered inner blocks. ?>
</<?php echo tag_escape( $grid_tag ); ?>>
