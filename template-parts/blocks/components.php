<?php
/**
 * Block: Domain components (matech/components) — the "Components" field of
 * a solution domain page (this page by default) with quote links.
 *
 * @package Matech
 *
 * @param array $args { attributes, content, block }.
 */

defined( 'ABSPATH' ) || exit;

$attrs   = (array) ( $args['attributes'] ?? array() );
$page_id = absint( $attrs['page'] ?? 0 );
if ( ! $page_id && function_exists( 'matech_core_current_page_id' ) ) {
	$page_id = matech_core_current_page_id();
}

if ( ! $page_id ) {
	return;
}

$components  = matech_page_lines( 'components', $page_id );
$domain_item = matech_page_domain( $page_id );
$slug        = $domain_item ? $domain_item['slug'] : (string) get_post_field( 'post_name', $page_id );
$icon        = sanitize_key( matech_page_field( 'card_icon', $page_id ) );
$link_label  = trim( (string) ( $attrs['linkLabel'] ?? '' ) );

if ( ! $components ) {
	return;
}
?>
<ul class="c-component-grid" data-reveal-group>
	<?php foreach ( $components as $index => $component ) : ?>
		<li class="c-component" data-reveal>
			<span class="c-component__number" aria-hidden="true"><?php echo esc_html( sprintf( '%02d', $index + 1 ) ); ?></span>
			<?php if ( $icon ) : ?>
				<span class="c-component__icon"><?php matech_icon( $icon ); ?></span>
			<?php endif; ?>
			<h3 class="c-component__title"><?php echo esc_html( $component ); ?></h3>
			<?php if ( $link_label ) : ?>
				<a class="c-component__link" href="<?php echo esc_url( matech_get_quote_url( $slug ) ); ?>">
					<?php echo esc_html( $link_label ); ?>
					<span class="screen-reader-text"><?php echo esc_html( sprintf( /* translators: %s: component name. */ __( 'for %s', 'matech' ), $component ) ); ?></span>
					<?php matech_icon( 'arrow-right' ); ?>
				</a>
			<?php endif; ?>
		</li>
	<?php endforeach; ?>
</ul>
