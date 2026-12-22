<?php
/**
 * Block: Hero (matech/hero).
 *
 * The statistics strip comes from an inner Statistics block (rendered as the
 * hero's figure row through block context).
 *
 * @package Matech
 *
 * @param array $args { attributes, content, block }.
 */

defined( 'ABSPATH' ) || exit;

$attrs       = (array) ( $args['attributes'] ?? array() );
$content     = (string) ( $args['content'] ?? '' );
$block_title = trim( (string) ( $attrs['title'] ?? '' ) );
$level       = min( 3, max( 1, (int) ( $attrs['headingLevel'] ?? 1 ) ) );
$visual      = $attrs['visual'] ?? 'illustration';
$image_id    = absint( $attrs['imageId'] ?? 0 );
$badges      = array_slice( array_filter( (array) ( $attrs['badges'] ?? array() ), 'is_array' ), 0, 2 );

if ( '' === $block_title ) {
	return;
}

$heading_id = wp_unique_id( 'hero-title-' );

$primary_label = trim( (string) ( $attrs['primaryLabel'] ?? '' ) );
$primary_label = '' !== $primary_label ? $primary_label : (string) matech_theme_option( 'cta.button' );
$primary_url   = trim( (string) ( $attrs['primaryUrl'] ?? '' ) );
if ( '' === $primary_url && ! empty( $attrs['primaryQuote'] ) ) {
	$primary_url = matech_get_quote_url();
}

$secondary_label = trim( (string) ( $attrs['secondaryLabel'] ?? '' ) );
$secondary_url   = trim( (string) ( $attrs['secondaryUrl'] ?? '' ) );

$has_visual = ( 'illustration' === $visual ) || ( 'image' === $visual && $image_id );
$classes    = 'c-home-hero c-block-hero u-bg-grid' . ( $has_visual ? '' : ' c-block-hero--text-only' );
$attributes = array(
	'class'           => $classes,
	'id'              => ! empty( $attrs['anchor'] ) ? sanitize_html_class( $attrs['anchor'] ) : null,
	'aria-labelledby' => $heading_id,
);
?>
<section<?php echo matech_html_attributes( $attributes ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Escaped in matech_html_attributes(). ?>>
	<div class="l-container c-home-hero__inner">

		<div class="c-home-hero__content">
			<?php if ( ! empty( $attrs['eyebrow'] ) ) : ?>
				<p class="c-home-hero__eyebrow">
					<span class="c-home-hero__signal" aria-hidden="true"></span>
					<?php echo esc_html( wp_strip_all_tags( (string) $attrs['eyebrow'] ) ); ?>
				</p>
			<?php endif; ?>

			<h<?php echo (int) $level; ?> id="<?php echo esc_attr( $heading_id ); ?>" class="c-home-hero__title">
				<?php echo wp_kses( $block_title, matech_inline_kses() ); ?>
			</h<?php echo (int) $level; ?>>

			<?php if ( ! empty( $attrs['text'] ) ) : ?>
				<p class="c-home-hero__text"><?php echo wp_kses( (string) $attrs['text'], matech_inline_kses() ); ?></p>
			<?php endif; ?>

			<?php if ( ( $primary_label && $primary_url ) || ( $secondary_label && $secondary_url ) ) : ?>
				<div class="c-home-hero__actions">
					<?php
					if ( $primary_label && $primary_url ) {
						matech_component(
							'button',
							array(
								'label'   => $primary_label,
								'url'     => $primary_url,
								'variant' => 'accent',
								'size'    => 'large',
								'icon'    => 'arrow-right',
							)
						);
					}
					if ( $secondary_label && $secondary_url ) {
						matech_component(
							'button',
							array(
								'label'   => $secondary_label,
								'url'     => $secondary_url,
								'variant' => 'outline',
								'size'    => 'large',
							)
						);
					}
					?>
				</div>
			<?php endif; ?>
		</div>

		<?php if ( $has_visual ) : ?>
			<div class="c-home-hero__visual">
				<?php if ( 'image' === $visual ) : ?>
					<div class="c-home-hero__photo">
						<?php
						echo wp_get_attachment_image(
							$image_id,
							'large',
							false,
							array(
								'class'         => 'c-home-hero__image',
								'loading'       => 'eager',
								'fetchpriority' => 'high',
								'decoding'      => 'async',
								'sizes'         => '(min-width: 1024px) 560px, 100vw',
							)
						);
						?>
					</div>
				<?php else : ?>
					<?php get_template_part( 'template-parts/home/hero-visual' ); ?>
				<?php endif; ?>

				<?php foreach ( $badges as $index => $badge ) : ?>
					<?php
					$badge_title = trim( (string) ( $badge['title'] ?? '' ) );
					if ( '' === $badge_title ) {
						continue;
					}
					?>
					<div class="c-float-card c-float-card--<?php echo 0 === $index ? 'top' : 'bottom'; ?>">
						<?php if ( ! empty( $badge['icon'] ) ) : ?>
							<span class="c-float-card__icon"><?php matech_icon( sanitize_key( (string) $badge['icon'] ) ); ?></span>
						<?php endif; ?>
						<span class="c-float-card__text">
							<strong><?php echo esc_html( $badge_title ); ?></strong>
							<?php if ( ! empty( $badge['text'] ) ) : ?>
								<span><?php echo esc_html( (string) $badge['text'] ); ?></span>
							<?php endif; ?>
						</span>
					</div>
				<?php endforeach; ?>
			</div>
		<?php endif; ?>

	</div>

	<?php if ( '' !== trim( $content ) ) : ?>
		<div class="l-container">
			<?php echo $content; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Rendered inner blocks. ?>
		</div>
	<?php endif; ?>
</section>
