<?php
/**
 * Product catalog: filters (category, brand, search), results grid and
 * pagination. Works without JavaScript (GET form). Requires matech-core.
 *
 * Query string: ?category=<domain slug>&brand=<partner slug>&q=<text>&pg=<n>
 *
 * @package Matech
 */

defined( 'ABSPATH' ) || exit;

if ( ! function_exists( 'matech_core_product_query' ) ) {
	return;
}

// phpcs:disable WordPress.Security.NonceVerification.Recommended -- Read-only catalog filters; values are whitelisted below.
$filters     = matech_core_catalog_filters();
$cat_slug    = isset( $_GET['category'] ) ? sanitize_title( wp_unslash( $_GET['category'] ) ) : '';
$brand       = isset( $_GET['brand'] ) ? sanitize_title( wp_unslash( $_GET['brand'] ) ) : '';
$search_text = isset( $_GET['q'] ) ? sanitize_text_field( wp_unslash( $_GET['q'] ) ) : '';
$current     = isset( $_GET['pg'] ) ? max( 1, absint( $_GET['pg'] ) ) : 1;
// phpcs:enable

$cat_slug = isset( $filters['categories'][ $cat_slug ] ) ? $cat_slug : '';
$brand    = isset( $filters['brands'][ $brand ] ) ? $brand : '';

$query_args = array(
	'category' => $cat_slug,
	'brand'    => $brand,
	'search'   => $search_text,
	'paged'    => $current,
);
$products   = matech_core_product_query( $query_args );

// A page number past the end (stale link, edited URL) falls back to page 1
// so the count and results stay truthful.
if ( $current > 1 && ! $products->have_posts() ) {
	$current             = 1;
	$query_args['paged'] = 1;
	$products            = matech_core_product_query( $query_args );
}

$filtered    = $cat_slug || $brand || '' !== $search_text;
$form_action = strtok( (string) get_permalink(), '?' );
?>
<section id="catalog" class="l-section" aria-labelledby="catalog-title">
	<div class="l-container">
		<?php
		matech_component(
			'section-heading',
			array(
				'eyebrow' => __( 'Product catalog', 'matech' ),
				'title'   => __( 'Browse products', 'matech' ),
				'intro'   => __( 'Filter by solution domain or partner brand, then request datasheets and quotes.', 'matech' ),
				'id'      => 'catalog-title',
			)
		);
		?>

		<form class="c-catalog-filters" method="get" action="<?php echo esc_url( $form_action ); ?>#catalog" role="search" data-catalog-filters>
			<div class="c-catalog-filters__field">
				<label for="catalog-category"><?php esc_html_e( 'Category', 'matech' ); ?></label>
				<select id="catalog-category" name="category">
					<option value=""><?php esc_html_e( 'All categories', 'matech' ); ?></option>
					<?php foreach ( $filters['categories'] as $slug => $label ) : ?>
						<option value="<?php echo esc_attr( $slug ); ?>" <?php selected( $cat_slug, $slug ); ?>><?php echo esc_html( $label ); ?></option>
					<?php endforeach; ?>
				</select>
			</div>
			<div class="c-catalog-filters__field">
				<label for="catalog-brand"><?php esc_html_e( 'Brand', 'matech' ); ?></label>
				<select id="catalog-brand" name="brand">
					<option value=""><?php esc_html_e( 'All brands', 'matech' ); ?></option>
					<?php foreach ( $filters['brands'] as $slug => $label ) : ?>
						<option value="<?php echo esc_attr( $slug ); ?>" <?php selected( $brand, $slug ); ?>><?php echo esc_html( $label ); ?></option>
					<?php endforeach; ?>
				</select>
			</div>
			<div class="c-catalog-filters__field c-catalog-filters__field--search">
				<label for="catalog-search"><?php esc_html_e( 'Search', 'matech' ); ?></label>
				<input type="search" id="catalog-search" name="q" value="<?php echo esc_attr( $search_text ); ?>" maxlength="80" placeholder="<?php esc_attr_e( 'Product name or model', 'matech' ); ?>" />
			</div>
			<div class="c-catalog-filters__actions">
				<?php
				matech_component(
					'button',
					array(
						'label'   => __( 'Apply', 'matech' ),
						'type'    => 'submit',
						'variant' => 'primary',
					)
				);
				if ( $filtered ) {
					matech_component(
						'button',
						array(
							'label'   => __( 'Reset', 'matech' ),
							'url'     => $form_action . '#catalog',
							'variant' => 'link',
						)
					);
				}
				?>
			</div>
		</form>

		<p class="c-catalog-count" role="status">
			<?php
			echo esc_html(
				sprintf(
					/* translators: %s: number of products. */
					_n( '%s product', '%s products', (int) $products->found_posts, 'matech' ),
					number_format_i18n( (int) $products->found_posts )
				)
			);
			?>
		</p>

		<?php if ( $products->have_posts() ) : ?>
			<ul class="c-product-grid">
				<?php foreach ( $products->posts as $product_post ) : ?>
					<li><?php get_template_part( 'template-parts/products/card', null, array( 'product' => matech_core_product_data( $product_post ) ) ); ?></li>
				<?php endforeach; ?>
			</ul>

			<?php
			matech_component(
				'pagination',
				array(
					'query'   => $products,
					'param'   => 'pg',
					'current' => $current,
				)
			);
			?>
		<?php else : ?>
			<?php
			matech_component(
				'empty-state',
				array(
					'title'        => __( 'No products match these filters', 'matech' ),
					'text'         => __( 'Try another category or brand — or ask us directly: our team can check stock and alternatives.', 'matech' ),
					'action_label' => __( 'Request stock & pricing', 'matech' ),
					'action_url'   => matech_get_quote_url( 'distribution' ),
				)
			);
			?>
		<?php endif; ?>
	</div>
</section>
