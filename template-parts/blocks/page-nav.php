<?php
/**
 * Block: On-page links (matech/page-nav) — links to sections of this page
 * (their HTML anchors), with optional counts.
 *
 * @package Matech
 *
 * @param array $args { attributes, content, block }.
 */

defined( 'ABSPATH' ) || exit;

$items = array_filter(
	(array) ( $args['attributes']['items'] ?? array() ),
	static fn( $item ) => is_array( $item ) && '' !== trim( (string) ( $item['label'] ?? '' ) ) && '' !== trim( (string) ( $item['anchor'] ?? '' ) )
);

if ( ! $items ) {
	return;
}
?>
<nav class="c-subnav" aria-label="<?php esc_attr_e( 'On this page', 'matech' ); ?>">
	<ul class="l-container c-subnav__list">
		<?php foreach ( $items as $item ) : ?>
			<li>
				<a href="#<?php echo esc_attr( sanitize_html_class( ltrim( (string) $item['anchor'], '#' ) ) ); ?>">
					<?php echo esc_html( wp_strip_all_tags( (string) $item['label'] ) ); ?>
					<?php if ( '' !== trim( (string) ( $item['count'] ?? '' ) ) ) : ?>
						<span class="c-subnav__count"><?php echo esc_html( wp_strip_all_tags( (string) $item['count'] ) ); ?></span>
					<?php endif; ?>
				</a>
			</li>
		<?php endforeach; ?>
	</ul>
</nav>
