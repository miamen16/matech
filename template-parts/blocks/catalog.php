<?php
/**
 * Block: Product catalog (matech/catalog) — filters, results and paging.
 * Renders nothing until products are published.
 *
 * @package Matech
 *
 * @param array $args { attributes, content, block }.
 */

defined( 'ABSPATH' ) || exit;

if ( ! matech_has_catalog() ) {
	return;
}

get_template_part( 'template-parts/products/catalog' );
