<?php
/**
 * Inner-page hero: breadcrumbs, eyebrow, title, intro, action buttons and
 * an optional side visual. The page's featured image becomes the
 * background photo when set.
 *
 * @package Matech
 *
 * @param array $args {
 *     @type string $eyebrow          Small label above the title.
 *     @type string $title            Page title (H1).
 *     @type string $intro            Intro text. Basic inline HTML allowed.
 *     @type int    $image_id         Optional background image attachment ID.
 *     @type array  $actions          Button component args (each an array).
 *     @type array  $visual           [ 'part' => template part slug, 'args' => array ] shown beside the text.
 *     @type bool   $show_breadcrumbs Default true.
 * }
 */

defined( 'ABSPATH' ) || exit;

$hero = wp_parse_args(
	$args,
	array(
		'eyebrow'          => '',
		'title'            => '',
		'intro'            => '',
		'image_id'         => 0,
		'actions'          => array(),
		'visual'           => array(),
		'show_breadcrumbs' => true,
		'pattern'          => true,
	)
);

$image_id   = absint( $hero['image_id'] );
$has_visual = ! empty( $hero['visual']['part'] );
$classes    = 'c-page-hero u-bg-grid' . ( $image_id ? ' c-page-hero--has-image' : '' ) . ( $has_visual ? ' c-page-hero--split' : '' );
?>
<section class="<?php echo esc_attr( $classes ); ?>">
	<?php
	if ( ! $image_id && ! $has_visual && $hero['pattern'] ) {
		get_template_part( 'template-parts/components/tech-pattern' );
	}
	?>

	<?php if ( $image_id ) : ?>
		<div class="c-page-hero__media">
			<?php
			echo wp_get_attachment_image(
				$image_id,
				'matech-hero',
				false,
				array(
					'class'         => 'c-page-hero__image',
					'alt'           => '',
					'loading'       => 'eager',
					'fetchpriority' => 'high',
					'sizes'         => '100vw',
				)
			);
			?>
		</div>
	<?php endif; ?>

	<div class="l-container c-page-hero__inner">
		<div class="c-page-hero__content">
			<?php
			if ( $hero['show_breadcrumbs'] ) {
				get_template_part( 'template-parts/global/breadcrumbs' );
			}
			?>

			<?php if ( $hero['eyebrow'] ) : ?>
				<p class="c-page-hero__eyebrow"><?php echo esc_html( $hero['eyebrow'] ); ?></p>
			<?php endif; ?>

			<?php if ( $hero['title'] ) : ?>
				<h1 class="c-page-hero__title"><?php echo esc_html( wp_strip_all_tags( $hero['title'] ) ); ?></h1>
			<?php endif; ?>

			<?php if ( $hero['intro'] ) : ?>
				<div class="c-page-hero__intro"><?php echo wp_kses_post( wpautop( $hero['intro'] ) ); ?></div>
			<?php endif; ?>

			<?php if ( $hero['actions'] ) : ?>
				<div class="c-page-hero__actions">
					<?php
					foreach ( (array) $hero['actions'] as $hero_action ) {
						matech_component( 'button', (array) $hero_action );
					}
					?>
				</div>
			<?php endif; ?>
		</div>

		<?php if ( $has_visual ) : ?>
			<div class="c-page-hero__visual">
				<?php get_template_part( (string) $hero['visual']['part'], null, (array) ( $hero['visual']['args'] ?? array() ) ); ?>
			</div>
		<?php endif; ?>
	</div>
</section>
