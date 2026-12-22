<?php
/**
 * Section heading: eyebrow (or index number), title, intro and an
 * optional action link aligned to the end.
 *
 * Colours adapt automatically inside dark sections.
 *
 * @package Matech
 *
 * @param array $args {
 *     @type string $eyebrow      Small label above the title.
 *     @type string $number       Index label shown before the eyebrow, e.g. "01".
 *     @type string $title        Heading text. Required. Allows <span class="t-highlight">, <em>, <br>.
 *     @type string $intro        Supporting paragraph.
 *     @type string $tag          h1 | h2 | h3. Default h2.
 *     @type string $size         default | large. Default default.
 *     @type string $align        start | center. Default start.
 *     @type string $id           Optional id on the heading (for aria-labelledby).
 *     @type string $action_label Optional link label (e.g. "View all solutions").
 *     @type string $action_url   Optional link URL.
 * }
 */

defined( 'ABSPATH' ) || exit;

$heading = wp_parse_args(
	$args,
	array(
		'eyebrow'      => '',
		'number'       => '',
		'title'        => '',
		'intro'        => '',
		'tag'          => 'h2',
		'size'         => 'default',
		'align'        => 'start',
		'id'           => '',
		'action_label' => '',
		'action_url'   => '',
	)
);

if ( '' === (string) $heading['title'] ) {
	return;
}

$heading_tag = in_array( $heading['tag'], array( 'h1', 'h2', 'h3' ), true ) ? $heading['tag'] : 'h2';
$align       = 'center' === $heading['align'] ? 'center' : 'start';
$has_action  = $heading['action_label'] && $heading['action_url'] && 'center' !== $align;

$classes = array( 'c-section-heading', 'c-section-heading--' . $align );
if ( 'large' === $heading['size'] ) {
	$classes[] = 'c-section-heading--large';
}
if ( $has_action ) {
	$classes[] = 'c-section-heading--split';
}

$title_html = matech_inline_kses();
?>
<header class="<?php echo esc_attr( implode( ' ', $classes ) ); ?>">
	<div class="c-section-heading__text">
		<?php if ( $heading['eyebrow'] || $heading['number'] ) : ?>
			<p class="c-section-heading__eyebrow">
				<?php if ( $heading['number'] ) : ?>
					<span class="c-section-heading__number"><?php echo esc_html( $heading['number'] ); ?></span>
				<?php endif; ?>
				<?php echo esc_html( $heading['eyebrow'] ); ?>
			</p>
		<?php endif; ?>

		<<?php echo tag_escape( $heading_tag ); ?> class="c-section-heading__title"<?php echo $heading['id'] ? ' id="' . esc_attr( $heading['id'] ) . '"' : ''; ?>>
			<?php echo wp_kses( $heading['title'], $title_html ); ?>
		</<?php echo tag_escape( $heading_tag ); ?>>

		<?php if ( $heading['intro'] ) : ?>
			<p class="c-section-heading__intro"><?php echo wp_kses( $heading['intro'], matech_inline_kses() ); ?></p>
		<?php endif; ?>
	</div>

	<?php if ( $has_action ) : ?>
		<div class="c-section-heading__action">
			<?php
			matech_component(
				'button',
				array(
					'label'   => $heading['action_label'],
					'url'     => $heading['action_url'],
					'variant' => 'link',
					'icon'    => 'arrow-right',
				)
			);
			?>
		</div>
	<?php endif; ?>
</header>
