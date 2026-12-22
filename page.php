<?php
/**
 * Default page template. Pages are built with blocks; see
 * template-parts/content/page-body.php.
 *
 * @package Matech
 */

defined( 'ABSPATH' ) || exit;

get_header();

while ( have_posts() ) :
	the_post();
	get_template_part( 'template-parts/content/page-body' );
endwhile;

get_footer();
