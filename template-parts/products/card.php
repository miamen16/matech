<?php
/**
 * Product card: image (or domain icon), brand, title, category,
 * availability, and two actions — details (whole card) and Request a Quote.
 *
 * @package Matech
 *
 * @param array $args {
 *     @type array  $product     Product data from matech_core_product_data().
 *     @type string $heading_tag h2 | h3. Default h3.
 * }
 */

defined( 'ABSPATH' ) || exit;

$product = $args['product'] ?? null;

if ( ! is_array( $product ) ) {
	return;
}

$heading_tag = 'h2' === ( $args['heading_tag'] ?? '' ) ? 'h2' : 'h3';
$category    = $product['categories'][0] ?? $product['domain_name'];
?>
<article class="c-product-card">
	<div class="c-product-card__media">
		<?php if ( $product['image_id'] ) : ?>
			<?php
			echo wp_get_attachment_image(
				$product['image_id'],
				'matech-card',
				false,
				array(
					'class'   => 'c-product-card__image',
					'alt'     => '', // Decorative: the product name is the card's link text.
					'loading' => 'lazy',
					'sizes'   => '(min-width: 1024px) 300px, (min-width: 640px) 50vw, 100vw',
				)
			);
			?>
		<?php else : ?>
			<span class="c-product-card__placeholder"><?php matech_icon( matech_domain_icon( $product['domain'] ) ); ?></span>
		<?php endif; ?>

		<?php if ( 'ready' === $product['stock'] ) : ?>
			<span class="c-product-card__badge">
				<?php
				matech_component(
					'badge',
					array(
						'label'   => __( 'In stock', 'matech' ),
						'variant' => 'success',
					)
				);
				?>
			</span>
		<?php endif; ?>
	</div>

	<div class="c-product-card__body">
		<?php if ( $product['brand'] ) : ?>
			<p class="c-product-card__brand"><?php echo esc_html( $product['brand'] ); ?></p>
		<?php endif; ?>

		<<?php echo tag_escape( $heading_tag ); ?> class="c-product-card__title">
			<a class="c-product-card__link" href="<?php echo esc_url( $product['url'] ); ?>"><?php echo esc_html( $product['title'] ); ?></a>
		</<?php echo tag_escape( $heading_tag ); ?>>

		<?php if ( $product['model'] ) : ?>
			<p class="c-product-card__model"><?php echo esc_html( $product['model'] ); ?></p>
		<?php endif; ?>

		<?php if ( $category ) : ?>
			<p class="c-product-card__category"><?php echo esc_html( $category ); ?></p>
		<?php endif; ?>

		<div class="c-product-card__actions">
			<a class="c-product-card__quote" href="<?php echo esc_url( matech_get_product_quote_url( $product ) ); ?>">
				<?php esc_html_e( 'Request a quote', 'matech' ); ?>
				<span class="screen-reader-text"><?php echo esc_html( sprintf( /* translators: %s: product name. */ __( 'for %s', 'matech' ), $product['title'] ) ); ?></span>
			</a>
			<?php if ( $product['datasheet'] ) : ?>
				<a class="c-product-card__datasheet" href="<?php echo esc_url( $product['datasheet']['url'] ); ?>" download>
					<?php matech_icon( 'download' ); ?>
					<span><?php esc_html_e( 'Datasheet', 'matech' ); ?></span>
				</a>
			<?php endif; ?>
		</div>
	</div>
</article>
