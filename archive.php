<?php
/**
 * Generic archive template (date, author, category, tag, post type).
 *
 * Specific archives (products catalog, solutions) get dedicated templates
 * in later stages.
 *
 * @package Matech
 */

defined( 'ABSPATH' ) || exit;

get_header();

get_template_part(
	'template-parts/global/page-hero',
	null,
	array(
		'title' => wp_strip_all_tags( get_the_archive_title() ),
		'intro' => get_the_archive_description(),
	)
);

get_template_part( 'template-parts/content/loop' );

get_footer();
