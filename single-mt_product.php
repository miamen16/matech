<?php
/**
 * Single product (matech-core): image, brand, category, availability,
 * description, specifications, datasheet download, Request a Quote and
 * related products.
 *
 * @package Matech
 */

defined( 'ABSPATH' ) || exit;

get_header();

while ( have_posts() ) :
	the_post();

	$matech_product = matech_core_product_data( get_the_ID() );
	$matech_quote   = matech_get_product_quote_url( $matech_product );
	$matech_actions = array(
		array(
			'label'   => __( 'Request a quote', 'matech' ),
			'url'     => $matech_quote,
			'variant' => 'accent',
			'icon'    => 'arrow-right',
		),
	);

	if ( $matech_product['datasheet'] ) {
		$matech_actions[] = array(
			'label'         => __( 'Download datasheet', 'matech' ),
			'url'           => $matech_product['datasheet']['url'],
			'variant'       => 'outline',
			'icon'          => 'download',
			'icon_position' => 'start',
			'attributes'    => array( 'download' => true ),
		);
	}

	get_template_part(
		'template-parts/global/page-hero',
		null,
		array(
			'eyebrow' => $matech_product['brand'] ? $matech_product['brand'] : __( 'Product', 'matech' ),
			'title'   => get_the_title(),
			'intro'   => $matech_product['text'],
			'actions' => $matech_actions,
			'visual'  => array(
				'part' => 'template-parts/products/media',
				'args' => array( 'product' => $matech_product ),
			),
		)
	);
	?>

	<section class="l-section" aria-label="<?php esc_attr_e( 'Product details', 'matech' ); ?>">
		<div class="l-container c-product-layout">
			<div class="c-product-layout__main">
				<?php if ( '' !== trim( get_the_content() ) ) : ?>
					<h2 class="t-h3"><?php esc_html_e( 'Description', 'matech' ); ?></h2>
					<div class="c-entry-content c-entry-content--inline"><?php the_content(); ?></div>
				<?php endif; ?>

				<?php if ( $matech_product['specs'] ) : ?>
					<h2 class="t-h3 c-product-layout__heading"><?php esc_html_e( 'Key specifications', 'matech' ); ?></h2>
					<table class="c-specs">
						<tbody>
							<?php foreach ( $matech_product['specs'] as $matech_spec ) : ?>
								<tr>
									<th scope="row"><?php echo esc_html( $matech_spec['label'] ); ?></th>
									<td><?php echo esc_html( $matech_spec['value'] ); ?></td>
								</tr>
							<?php endforeach; ?>
						</tbody>
					</table>
				<?php endif; ?>
			</div>

			<aside class="c-product-facts" aria-label="<?php esc_attr_e( 'Product summary', 'matech' ); ?>">
				<dl class="c-product-facts__list">
					<?php if ( $matech_product['stock_label'] ) : ?>
						<div>
							<dt><?php esc_html_e( 'Availability', 'matech' ); ?></dt>
							<dd>
							<?php
							matech_component(
								'badge',
								array(
									'label'   => $matech_product['stock_label'],
									'variant' => 'ready' === $matech_product['stock'] ? 'success' : 'info',
								)
							);
							?>
								</dd>
						</div>
					<?php endif; ?>
					<?php if ( $matech_product['brand'] ) : ?>
						<div>
							<dt><?php esc_html_e( 'Brand', 'matech' ); ?></dt>
							<dd><a href="<?php echo esc_url( home_url( '/partners/#' . $matech_product['brand_slug'] ) ); ?>"><?php echo esc_html( $matech_product['brand'] ); ?></a></dd>
						</div>
					<?php endif; ?>
					<?php if ( $matech_product['model'] ) : ?>
						<div>
							<dt><?php esc_html_e( 'Model / part number', 'matech' ); ?></dt>
							<dd><?php echo esc_html( $matech_product['model'] ); ?></dd>
						</div>
					<?php endif; ?>
					<?php if ( $matech_product['categories'] ) : ?>
						<div>
							<dt><?php esc_html_e( 'Category', 'matech' ); ?></dt>
							<dd>
								<?php if ( $matech_product['domain'] ) : ?>
									<a href="<?php echo esc_url( home_url( '/solutions/' . $matech_product['domain'] . '/' ) ); ?>"><?php echo esc_html( $matech_product['domain_name'] ); ?></a> ·
								<?php endif; ?>
								<?php echo esc_html( implode( ', ', array_diff( $matech_product['categories'], array( $matech_product['domain_name'] ) ) ) ); ?>
							</dd>
						</div>
					<?php endif; ?>
					<?php if ( $matech_product['datasheet'] ) : ?>
						<div>
							<dt><?php esc_html_e( 'Datasheet', 'matech' ); ?></dt>
							<dd>
								<a href="<?php echo esc_url( $matech_product['datasheet']['url'] ); ?>" download>
									<?php esc_html_e( 'PDF', 'matech' ); ?><?php echo $matech_product['datasheet']['size'] ? ' · ' . esc_html( $matech_product['datasheet']['size'] ) : ''; ?>
								</a>
							</dd>
						</div>
					<?php endif; ?>
				</dl>
				<?php
				matech_component(
					'button',
					array(
						'label'   => __( 'Request a quote', 'matech' ),
						'url'     => $matech_quote,
						'variant' => 'accent',
						'icon'    => 'arrow-right',
						'block'   => true,
					)
				);
				?>
			</aside>
		</div>
	</section>

	<?php
	$matech_related = matech_core_product_query(
		array(
			'category' => $matech_product['domain'],
			'per_page' => 4,
			'exclude'  => get_the_ID(),
		)
	);

	if ( $matech_product['domain'] && $matech_related->have_posts() ) :
		?>
		<section class="l-section l-section--subtle" aria-labelledby="related-products-title">
			<div class="l-container">
				<?php
				matech_component(
					'section-heading',
					array(
						'eyebrow'      => __( 'Related products', 'matech' ),
						/* translators: %s: domain name. */
						'title'        => sprintf( __( 'More in %s', 'matech' ), $matech_product['domain_name'] ),
						'id'           => 'related-products-title',
						'action_label' => __( 'View catalog', 'matech' ),
						'action_url'   => add_query_arg( 'category', $matech_product['domain'], home_url( '/products/' ) ) . '#catalog',
					)
				);
				?>
				<ul class="c-product-grid">
					<?php foreach ( $matech_related->posts as $matech_related_post ) : ?>
						<li><?php get_template_part( 'template-parts/products/card', null, array( 'product' => matech_core_product_data( $matech_related_post ) ) ); ?></li>
					<?php endforeach; ?>
				</ul>
			</div>
		</section>
	<?php endif; ?>

	<?php
	get_template_part(
		'template-parts/global/cta-quote',
		null,
		array(
			/* translators: %s: product name. */
			'title'    => sprintf( __( 'Request a quote for %s', 'matech' ), get_the_title() ),
			'solution' => $matech_product['domain'],
		)
	);
endwhile;

get_footer();
