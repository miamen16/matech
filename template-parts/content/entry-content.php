<?php
/**
 * Editor content of the current post/page inside a readable column.
 * Must be called inside the loop.
 *
 * @package Matech
 *
 * @param array $args {
 *     @type bool $show_thumbnail Show the featured image above the content. Default false.
 * }
 */

defined( 'ABSPATH' ) || exit;

$entry = wp_parse_args( $args, array( 'show_thumbnail' => false ) );
?>
<article id="post-<?php the_ID(); ?>" <?php post_class( 'l-section' ); ?>>
	<div class="l-container">
		<?php if ( $entry['show_thumbnail'] && has_post_thumbnail() ) : ?>
			<figure class="c-entry-thumbnail">
				<?php the_post_thumbnail( 'large', array( 'loading' => 'eager' ) ); ?>
			</figure>
		<?php endif; ?>

		<div class="c-entry-content">
			<?php
			the_content();

			wp_link_pages(
				array(
					'before' => '<nav class="c-page-links" aria-label="' . esc_attr__( 'Page sections', 'matech' ) . '">',
					'after'  => '</nav>',
				)
			);
			?>
		</div>
	</div>
</article>
