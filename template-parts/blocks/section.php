<?php
/**
 * Block: Section (matech/section).
 *
 * @package Matech
 *
 * @param array $args {
 *     @type array    $attributes Block attributes.
 *     @type string   $content    Rendered inner blocks.
 *     @type WP_Block $block      Block instance.
 * }
 */

defined( 'ABSPATH' ) || exit;

$attrs      = (array) ( $args['attributes'] ?? array() );
$content    = (string) ( $args['content'] ?? '' );
$this_block = isset( $args['block'] ) && $args['block'] instanceof WP_Block ? $args['block'] : null;

// A section whose blocks all rendered nothing (e.g. a Product showcase
// before any product exists, or only hidden blocks) is not shown at all.
$is_preview = function_exists( 'matech_core_is_block_preview' ) && matech_core_is_block_preview();
if ( $this_block && count( $this_block->inner_blocks ) && '' === trim( $content ) && ! $is_preview ) {
	return;
}

$background  = array(
	'default' => '',
	'muted'   => 'l-section--subtle',
	'dark'    => 'l-section--dark',
	'deep'    => 'l-section--deep',
)[ $attrs['background'] ?? 'default' ] ?? '';
$spacing     = $attrs['spacing'] ?? 'default';
$bg_image    = absint( $attrs['backgroundImageId'] ?? 0 );
$block_title = trim( (string) ( $attrs['title'] ?? '' ) );
$heading_id  = $block_title ? wp_unique_id( 'section-title-' ) : '';

$classes = array_filter(
	array(
		'l-section',
		'c-block-section',
		$background,
		'small' === $spacing ? 'l-section--sm' : '',
		'tight' === $spacing ? 'l-section--tight' : '',
		'none' === $spacing ? 'c-block-section--flush' : '',
		$bg_image ? 'c-block-section--has-image' : '',
		! empty( $attrs['decoration'] ) ? 'c-block-section--pattern u-bg-grid' : '',
	)
);

$attributes = array(
	'class'           => implode( ' ', $classes ),
	'id'              => ! empty( $attrs['anchor'] ) ? sanitize_html_class( $attrs['anchor'] ) : null,
	'aria-labelledby' => $heading_id ? $heading_id : null,
);
?>
<section<?php echo matech_html_attributes( $attributes ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Escaped in matech_html_attributes(). ?>>
	<?php if ( $bg_image ) : ?>
		<div class="c-block-section__bg" aria-hidden="true">
			<?php
			echo wp_get_attachment_image(
				$bg_image,
				'matech-hero',
				false,
				array(
					'class'   => 'c-block-section__bg-image',
					'alt'     => '',
					'loading' => 'lazy',
					'sizes'   => '100vw',
				)
			);
			?>
		</div>
	<?php endif; ?>
	<?php
	if ( ! empty( $attrs['decoration'] ) ) {
		get_template_part( 'template-parts/components/tech-pattern' );
	}
	?>
	<div class="l-container c-block-section__inner">
		<?php if ( 'small' === ( $attrs['headingSize'] ?? 'default' ) && '' !== $block_title ) : ?>
			<h2 id="<?php echo esc_attr( $heading_id ); ?>" class="t-eyebrow c-explore__title"><?php echo esc_html( wp_strip_all_tags( $block_title ) ); ?></h2>
		<?php else : ?>
			<?php
			matech_component(
				'section-heading',
				array(
					'eyebrow'      => wp_strip_all_tags( (string) ( $attrs['eyebrow'] ?? '' ) ),
					'title'        => $block_title,
					'intro'        => (string) ( $attrs['intro'] ?? '' ),
					'tag'          => 'h' . min( 4, max( 2, (int) ( $attrs['headingLevel'] ?? 2 ) ) ),
					'align'        => $attrs['headingAlign'] ?? 'start',
					'id'           => $heading_id,
					'action_label' => (string) ( $attrs['actionLabel'] ?? '' ),
					'action_url'   => (string) ( $attrs['actionUrl'] ?? '' ),
				)
			);
			?>
		<?php endif; ?>
		<?php if ( '' !== trim( $content ) ) : ?>
			<div class="c-block-section__body">
				<?php echo $content; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Rendered inner blocks. ?>
			</div>
		<?php endif; ?>
	</div>
</section>
