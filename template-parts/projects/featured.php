<?php
/**
 * Featured project card (homepage + Projects page).
 * Data: Customize → MATECH Site Settings → Projects & clients.
 *
 * @package Matech
 *
 * @param array $args {
 *     @type bool   $link        Link the card to the project URL. Default true.
 *     @type string $heading_tag h2 | h3. Default h3.
 *     @type array  $project     Project data (default: matech_get_featured_project()).
 * }
 */

defined( 'ABSPATH' ) || exit;

$project = isset( $args['project'] ) && is_array( $args['project'] ) ? $args['project'] : matech_get_featured_project();

if ( '' === $project['title'] ) {
	return;
}

$opts        = wp_parse_args(
	$args,
	array(
		'link'        => true,
		'heading_tag' => 'h3',
	)
);
$heading_tag = 'h2' === $opts['heading_tag'] ? 'h2' : 'h3';
?>
<article class="c-project-feature is-dark<?php echo $opts['link'] ? '' : ' c-project-feature--static'; ?>" data-reveal>
	<div class="c-project-feature__media<?php echo $project['image_id'] ? '' : ' u-bg-grid'; ?>">
		<?php if ( $project['image_id'] ) : ?>
			<?php
			echo wp_get_attachment_image(
				$project['image_id'],
				'matech-feature',
				false,
				array(
					'class'   => 'c-project-feature__image',
					'alt'     => matech_image_alt( (int) $project['image_id'], (string) ( $project['title'] ?? '' ) ),
					'loading' => 'lazy',
					'sizes'   => '(min-width: 1024px) 620px, 100vw',
				)
			);
			?>
		<?php else : ?>
			<?php get_template_part( 'template-parts/components/tech-pattern' ); ?>
			<span class="c-project-feature__glyph"><?php matech_icon( 'fiber' ); ?></span>
		<?php endif; ?>
		<?php if ( $project['label'] ) : ?>
			<span class="c-project-feature__label"><?php echo esc_html( $project['label'] ); ?></span>
		<?php endif; ?>
	</div>

	<div class="c-project-feature__body">
		<?php if ( $project['client'] ) : ?>
			<p class="c-project-feature__client"><?php echo esc_html( $project['client'] ); ?></p>
		<?php endif; ?>

		<<?php echo tag_escape( $heading_tag ); ?> class="c-project-feature__title">
			<?php if ( $opts['link'] ) : ?>
				<a class="c-project-feature__link" href="<?php echo esc_url( $project['url'] ); ?>"><?php echo esc_html( $project['title'] ); ?></a>
			<?php else : ?>
				<?php echo esc_html( $project['title'] ); ?>
			<?php endif; ?>
		</<?php echo tag_escape( $heading_tag ); ?>>

		<?php if ( $project['text'] ) : ?>
			<p class="c-project-feature__text"><?php echo esc_html( $project['text'] ); ?></p>
		<?php endif; ?>

		<?php if ( $project['tags'] ) : ?>
			<ul class="c-project-feature__tags">
				<?php foreach ( $project['tags'] as $project_tag ) : ?>
					<li><?php matech_component( 'badge', array( 'label' => $project_tag ) ); ?></li>
				<?php endforeach; ?>
			</ul>
		<?php endif; ?>

		<?php if ( $opts['link'] ) : ?>
			<span class="c-project-feature__cta" aria-hidden="true"><?php esc_html_e( 'View project', 'matech' ); ?><?php matech_icon( 'arrow-right' ); ?></span>
		<?php endif; ?>
	</div>
</article>
