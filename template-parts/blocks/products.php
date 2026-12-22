<?php
/**
 * Block: Product showcase (matech/products) — newest products from the
 * Products menu, optionally one category (solution domain) or brand.
 * Renders nothing while no product matches.
 *
 * @package Matech
 *
 * @param array $args { attributes, content, block }.
 */

defined( 'ABSPATH' ) || exit;

if ( ! function_exists( 'matech_core_product_query' ) ) {
	return;
}

$attrs    = (array) ( $args['attributes'] ?? array() );
$columns  = min( 4, max( 2, absint( $attrs['columns'] ?? 4 ) ) );
$category = sanitize_title( (string) ( $attrs['category'] ?? '' ) );

// "This page's solution domain" (on a Solution Domain page).
if ( ! empty( $attrs['currentDomain'] ) && function_exists( 'matech_core_current_page_id' ) ) {
	$domain_item = matech_page_domain( matech_core_current_page_id() );
	$category    = $domain_item ? $domain_item['slug'] : (string) get_post_field( 'post_name', matech_core_current_page_id() );
}
$products = matech_core_product_query(
	array(
		'category' => $category,
		'brand'    => sanitize_title( (string) ( $attrs['brand'] ?? '' ) ),
		'per_page' => min( 12, max( 1, absint( $attrs['limit'] ?? 4 ) ) ),
		'orderby'  => 'date',
	)
);

if ( ! $products->have_posts() ) {
	return;
}
?>
<ul class="c-product-grid c-product-grid--<?php echo (int) $columns; ?>"<?php echo ! empty( $attrs['anchor'] ) ? ' id="' . esc_attr( sanitize_html_class( $attrs['anchor'] ) ) . '"' : ''; ?>>
	<?php foreach ( $products->posts as $product_post ) : ?>
		<li><?php get_template_part( 'template-parts/products/card', null, array( 'product' => matech_core_product_data( $product_post ) ) ); ?></li>
	<?php endforeach; ?>
</ul>
