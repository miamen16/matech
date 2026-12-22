<?php
/**
 * Search results.
 *
 * @package Matech
 */

defined( 'ABSPATH' ) || exit;

get_header();

get_template_part(
	'template-parts/global/page-hero',
	null,
	array(
		/* translators: %s: search query. */
		'title' => sprintf( __( 'Search results for "%s"', 'matech' ), get_search_query( false ) ),
	)
);
?>

<div class="l-container l-section l-section--tight">
	<?php get_search_form(); ?>
</div>

<?php
get_template_part(
	'template-parts/content/loop',
	null,
	array(
		'empty_title' => __( 'No results found', 'matech' ),
		'empty_text'  => __( 'Try different keywords, or browse the main menu.', 'matech' ),
	)
);

get_footer();
