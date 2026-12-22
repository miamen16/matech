<?php
/**
 * Block: Image & text (matech/media-text).
 *
 * @package Matech
 *
 * @param array $args { attributes, content, block }.
 */

defined( 'ABSPATH' ) || exit;

$attrs       = (array) ( $args['attributes'] ?? array() );
$content     = (string) ( $args['content'] ?? '' );
$block_title = trim( (string) ( $attrs['title'] ?? '' ) );
$image_id    = absint( $attrs['imageId'] ?? 0 );
$team_card   = 'team' === ( $attrs['media'] ?? 'image' );
$position    = 'left' === ( $attrs['imagePosition'] ?? 'right' ) ? 'left' : 'right';
$background  = array(
	'default' => '',
	'muted'   => 'l-section--subtle',
	'dark'    => 'l-section--dark',
)[ $attrs['background'] ?? 'default' ] ?? '';
$heading_id  = $block_title ? wp_unique_id( 'media-text-title-' ) : '';

if ( '' === $block_title && '' === trim( $content ) && ! $image_id && ! $team_card ) {
	return;
}

$attributes = array(
	'class'           => trim( 'l-section c-media-text ' . $background ),
	'id'              => ! empty( $attrs['anchor'] ) ? sanitize_html_class( $attrs['anchor'] ) : null,
	'aria-labelledby' => $heading_id ? $heading_id : null,
);
?>
<section<?php echo matech_html_attributes( $attributes ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Escaped in matech_html_attributes(). ?>>
	<div class="l-container l-split c-media-text__inner c-media-text--image-<?php echo esc_attr( $position ); ?><?php echo ( $image_id || $team_card ) ? '' : ' c-media-text--no-image'; ?>">
		<div class="c-media-text__content" data-reveal>
			<?php
			matech_component(
				'section-heading',
				array(
					'eyebrow' => wp_strip_all_tags( (string) ( $attrs['eyebrow'] ?? '' ) ),
					'title'   => $block_title,
					'intro'   => wp_strip_all_tags( (string) ( $attrs['intro'] ?? '' ) ),
					'tag'     => 'h' . min( 4, max( 2, (int) ( $attrs['headingLevel'] ?? 2 ) ) ),
					'id'      => $heading_id,
				)
			);
			?>
			<div class="c-media-text__body">
				<?php echo $content; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Rendered inner blocks. ?>
			</div>
		</div>
		<?php if ( $team_card ) : ?>
			<?php get_template_part( 'template-parts/components/team-card', null, array( 'show_equipment' => ! isset( $attrs['teamEquipment'] ) || ! empty( $attrs['teamEquipment'] ) ) ); ?>
		<?php elseif ( $image_id ) : ?>
			<div class="c-media-text__media">
				<?php
				echo wp_get_attachment_image(
					$image_id,
					'large',
					false,
					array(
						'class'   => 'c-media-text__image',
						'alt'     => matech_image_alt( $image_id ),
						'loading' => 'lazy',
						'sizes'   => '(min-width: 1024px) 560px, 100vw',
					)
				);
				?>
			</div>
		<?php endif; ?>
	</div>
</section>
