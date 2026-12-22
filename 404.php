<?php
/**
 * Page not found.
 *
 * @package Matech
 */

defined( 'ABSPATH' ) || exit;

get_header();

get_template_part(
	'template-parts/global/page-hero',
	null,
	array(
		'eyebrow' => '404',
		'title'   => __( 'Page not found', 'matech' ),
		'intro'   => __( 'The page you are looking for does not exist or has been moved.', 'matech' ),
	)
);
?>

<div class="l-container l-section">
	<?php
	matech_component(
		'empty-state',
		array(
			'title'        => __( 'Let us get you back on track', 'matech' ),
			'text'         => __( 'Search the website or return to the home page.', 'matech' ),
			'action_label' => __( 'Back to home', 'matech' ),
			'action_url'   => home_url( '/' ),
			'show_search'  => true,
		)
	);
	?>
</div>

<?php
get_footer();
