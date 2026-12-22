<?php
/**
 * Block: Key facts (matech/facts) — label/value pairs.
 *
 * @package Matech
 *
 * @param array $args { attributes, content, block }.
 */

defined( 'ABSPATH' ) || exit;

$items = array_filter(
	(array) ( $args['attributes']['items'] ?? array() ),
	static fn( $item ) => is_array( $item ) && '' !== trim( (string) ( $item['label'] ?? '' ) ) && '' !== trim( (string) ( $item['value'] ?? '' ) )
);

if ( ! $items ) {
	return;
}
?>
<dl class="c-facts" data-reveal>
	<?php foreach ( $items as $item ) : ?>
		<div class="c-facts__item">
			<dt><?php echo esc_html( wp_strip_all_tags( (string) $item['label'] ) ); ?></dt>
			<dd><?php echo esc_html( wp_strip_all_tags( html_entity_decode( (string) $item['value'], ENT_QUOTES ) ) ); ?></dd>
		</div>
	<?php endforeach; ?>
</dl>
