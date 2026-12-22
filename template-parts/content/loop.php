<?php
/**
 * Generic post loop rendered as a card grid, with pagination or an
 * empty state. Used by index.php, archive.php and search.php.
 *
 * @package Matech
 *
 * @param array $args {
 *     @type string $empty_title Heading shown when there are no posts.
 *     @type string $empty_text  Text shown when there are no posts.
 * }
 */

defined( 'ABSPATH' ) || exit;

$loop = wp_parse_args(
	$args,
	array(
		'empty_title' => __( 'Nothing here yet', 'matech' ),
		'empty_text'  => __( 'There is no content to show on this page.', 'matech' ),
	)
);
?>
<div class="l-container l-section">
	<?php if ( have_posts() ) : ?>
		<div class="l-grid l-grid--3">
			<?php
			while ( have_posts() ) :
				the_post();

				matech_component(
					'card',
					array(
						'title'       => get_the_title(),
						'url'         => get_permalink(),
						'text'        => get_the_excerpt(),
						'image_id'    => get_post_thumbnail_id(),
						'heading_tag' => 'h2', // Directly below the page h1.
					)
				);
			endwhile;
			?>
		</div>

		<?php matech_component( 'pagination' ); ?>
	<?php else : ?>
		<?php
		matech_component(
			'empty-state',
			array(
				'title'        => $loop['empty_title'],
				'text'         => $loop['empty_text'],
				'action_label' => __( 'Back to home', 'matech' ),
				'action_url'   => home_url( '/' ),
			)
		);
		?>
	<?php endif; ?>
</div>
