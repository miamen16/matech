<?php
/**
 * Fallback template for any request without a more specific template.
 *
 * @package Matech
 */

defined( 'ABSPATH' ) || exit;

get_header();

get_template_part(
	'template-parts/global/page-hero',
	null,
	array(
		'title' => is_home() && ! is_front_page() ? single_post_title( '', false ) : get_bloginfo( 'name' ),
	)
);

get_template_part( 'template-parts/content/loop' );

get_footer();
