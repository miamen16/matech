<?php
/**
 * Template Name: Partners Directory
 *
 * The page is built with blocks (edit it in the block editor). The template
 * identifies the page's role for the site: its page content fields, and
 * lists such as the solution domains or the services.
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
