<?php
/**
 * Product media panel (hero visual): main image + gallery thumbnails, or
 * the domain icon panel when the product has no image yet.
 *
 * @package Matech
 *
 * @param array $args {
 *     @type array $product Product data from matech_core_product_data().
 * }
 */

defined( 'ABSPATH' ) || exit;

$product = $args['product'] ?? array();

if ( empty( $product['image_id'] ) ) {
	get_template_part(
		'template-parts/components/visual-panel',
		null,
		array(
			'icon'    => matech_domain_icon( $product['domain'] ?? '' ),
			'chips'   => array_slice( (array) ( $product['categories'] ?? array() ), 0, 4 ),
			'caption' => (string) ( $product['brand'] ?? '' ),
		)
	);
	return;
}
?>
<div class="c-product-media">
	<div class="c-product-media__main">
		<?php
		echo wp_get_attachment_image(
			(int) $product['image_id'],
			'large',
			false,
			array(
				'class'         => 'c-product-media__image',
				'alt'           => matech_image_alt( (int) $product['image_id'], (string) $product['title'] ),
				'loading'       => 'eager',
				'fetchpriority' => 'high',
				'sizes'         => '(min-width: 1024px) 448px, 100vw',
			)
		);
		?>
	</div>
	<?php if ( ! empty( $product['gallery'] ) ) : ?>
		<ul class="c-product-media__thumbs">
			<?php foreach ( array_slice( $product['gallery'], 0, 4 ) as $index => $image_id ) : ?>
				<li>
					<a href="<?php echo esc_url( (string) wp_get_attachment_image_url( $image_id, 'large' ) ); ?>" aria-label="<?php echo esc_attr( sprintf( /* translators: 1: image number, 2: product name. */ __( 'View image %1$d of %2$s', 'matech' ), $index + 1, $product['title'] ) ); ?>">
						<?php
						echo wp_get_attachment_image(
							$image_id,
							'matech-thumb',
							false,
							array(
								'class'   => 'c-product-media__thumb',
								'alt'     => '',
								'loading' => 'eager', // In the hero, above the fold.
								'sizes'   => '112px',
							)
						);
						?>
					</a>
				</li>
			<?php endforeach; ?>
		</ul>
	<?php endif; ?>
</div>
