<?php
/**
 * Breadcrumb navigation.
 *
 * Accepts an optional pre-built trail in $args['items'], otherwise uses
 * matech_get_breadcrumbs(). Renders nothing on the front page.
 *
 * @package Matech
 */

defined( 'ABSPATH' ) || exit;

$items = isset( $args['items'] ) && is_array( $args['items'] ) ? $args['items'] : matech_get_breadcrumbs();

if ( count( $items ) < 2 ) {
	return;
}

$last = count( $items ) - 1;
?>
<nav class="c-breadcrumbs" aria-label="<?php esc_attr_e( 'Breadcrumb', 'matech' ); ?>">
	<ol class="c-breadcrumbs__list">
		<?php foreach ( $items as $index => $item ) : ?>
			<li class="c-breadcrumbs__item">
				<?php if ( $index < $last && ! empty( $item['url'] ) ) : ?>
					<a class="c-breadcrumbs__link" href="<?php echo esc_url( $item['url'] ); ?>"><?php echo esc_html( $item['label'] ); ?></a>
				<?php else : ?>
					<span aria-current="page"><?php echo esc_html( $item['label'] ); ?></span>
				<?php endif; ?>
			</li>
		<?php endforeach; ?>
	</ol>
</nav>
