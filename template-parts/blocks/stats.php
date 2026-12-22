<?php
/**
 * Block: Statistics (matech/stats). Inside a Hero it becomes the hero's
 * figure strip; elsewhere a grid.
 *
 * @package Matech
 *
 * @param array $args { attributes, content, block }.
 */

defined( 'ABSPATH' ) || exit;

$attrs   = (array) ( $args['attributes'] ?? array() );
$content = (string) ( $args['content'] ?? '' );
$context = isset( $args['block'] ) && $args['block'] instanceof WP_Block ? (array) $args['block']->context : array();

if ( '' === trim( $content ) ) {
	return;
}

if ( ! empty( $context['matech/inHero'] ) ) {
	echo '<dl class="c-home-hero__stats">' . $content . '</dl>'; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Rendered inner blocks.
	return;
}

$columns    = min( 4, max( 2, (int) ( $attrs['columns'] ?? 4 ) ) );
$attributes = array(
	'class' => 'l-grid l-grid--' . $columns . ' c-block-stats',
	'id'    => ! empty( $attrs['anchor'] ) ? sanitize_html_class( $attrs['anchor'] ) : null,
);
?>
<div<?php echo matech_html_attributes( $attributes ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Escaped in matech_html_attributes(). ?>>
	<?php echo $content; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Rendered inner blocks. ?>
</div>
