<?php
/**
 * Hero visual panel: a large icon in signal rings with labelled chips
 * around it (e.g. a solution domain and its components). Decorative —
 * the same information is listed in the page body.
 *
 * @package Matech
 *
 * @param array $args {
 *     @type string   $icon    Icon id.
 *     @type string   $caption Caption under the panel (e.g. "Domain 01 / 07").
 *     @type string[] $chips   Up to 6 short labels.
 * }
 */

defined( 'ABSPATH' ) || exit;

$panel = wp_parse_args(
	$args,
	array(
		'icon'    => 'layers',
		'caption' => '',
		'chips'   => array(),
	)
);

$chips = array_slice( array_values( array_filter( (array) $panel['chips'] ) ), 0, 6 );
?>
<div class="c-visual-panel" aria-hidden="true">
	<?php get_template_part( 'template-parts/components/tech-pattern' ); ?>

	<div class="c-visual-panel__core">
		<span class="c-visual-panel__ring c-visual-panel__ring--outer"></span>
		<span class="c-visual-panel__ring"></span>
		<span class="c-visual-panel__icon"><?php matech_icon( $panel['icon'] ); ?></span>
	</div>

	<?php if ( $chips ) : ?>
		<ul class="c-visual-panel__chips">
			<?php foreach ( $chips as $index => $chip ) : ?>
				<li class="c-visual-panel__chip c-visual-panel__chip--<?php echo esc_attr( (string) ( $index + 1 ) ); ?>">
					<span class="c-visual-panel__dot"></span><span class="c-visual-panel__label"><?php echo esc_html( $chip ); ?></span>
				</li>
			<?php endforeach; ?>
		</ul>
	<?php endif; ?>

	<?php if ( $panel['caption'] ) : ?>
		<p class="c-visual-panel__caption"><?php echo esc_html( $panel['caption'] ); ?></p>
	<?php endif; ?>
</div>
