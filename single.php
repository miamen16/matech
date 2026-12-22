<?php
/**
 * Generic single-post template.
 *
 * Products, projects and partners get dedicated single templates in later
 * stages; until then they fall back to this one.
 *
 * @package Matech
 */

defined( 'ABSPATH' ) || exit;

get_header();

while ( have_posts() ) :
	the_post();

	get_template_part(
		'template-parts/global/page-hero',
		null,
		array(
			'title' => get_the_title(),
			'intro' => has_excerpt() ? get_the_excerpt() : '',
		)
	);

	get_template_part( 'template-parts/content/entry-content', null, array( 'show_thumbnail' => true ) );
endwhile;

get_footer();
