<?php
/**
 * Template Name: Design System (internal)
 *
 * Living style guide. Access, noindex and assets: inc/design-system.php.
 *
 * @package Matech
 */

defined( 'ABSPATH' ) || exit;

get_header();

get_template_part(
	'template-parts/global/page-hero',
	null,
	array(
		'eyebrow' => __( 'MATECH · Internal reference', 'matech' ),
		'title'   => __( 'Design System', 'matech' ),
		'intro'   => __( 'Tokens, typography, layout and components used across the MATECH Communication website. Every example on this page is rendered by the production template parts.', 'matech' ),
	)
);

get_template_part( 'template-parts/design-system/content' );

get_footer();
