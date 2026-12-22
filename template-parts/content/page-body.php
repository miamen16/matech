<?php
/**
 * Body of a page (inside the loop): used by page.php and every page
 * template.
 *
 * - Block pages (built with MATECH blocks): the blocks render full width.
 *   A page that opens with a Hero or Page hero block gets no separate page
 *   header; otherwise a header with the title and excerpt is added.
 * - Other pages: title header + the content in a reading column.
 *
 * @package Matech
 */

defined( 'ABSPATH' ) || exit;

if ( ! matech_page_starts_with_hero() ) {
	get_template_part(
		'template-parts/global/page-hero',
		null,
		array(
			'title'    => get_the_title(),
			'intro'    => has_excerpt() ? get_the_excerpt() : '',
			'image_id' => get_post_thumbnail_id(),
		)
	);
}

if ( matech_is_block_page() ) {
	echo '<div class="c-block-page">';
	the_content();
	echo '</div>';
} else {
	get_template_part( 'template-parts/content/entry-content' );
}
