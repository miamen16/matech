<?php
/**
 * Block: Statistic (matech/stat).
 *
 * Whole numbers up to 999 count up (main.js, data-count-to) unless the
 * parent turns animation off; other values are shown as typed.
 *
 * @package Matech
 *
 * @param array $args { attributes, content, block }.
 */

defined( 'ABSPATH' ) || exit;

$attrs   = (array) ( $args['attributes'] ?? array() );
$context = isset( $args['block'] ) && $args['block'] instanceof WP_Block ? (array) $args['block']->context : array();
$value   = trim( wp_strip_all_tags( (string) ( $attrs['value'] ?? '' ) ) );
$label   = trim( wp_strip_all_tags( (string) ( $attrs['label'] ?? '' ) ) );
$prefix  = (string) ( $attrs['prefix'] ?? '' );
$suffix  = (string) ( $attrs['suffix'] ?? '' );

if ( '' === $value || '' === $label ) {
	return;
}

$animate = ( $context['matech/statsAnimate'] ?? true ) && ctype_digit( $value ) && strlen( $value ) < 4;
$number  = $animate
	? '<span data-count-to="' . esc_attr( $value ) . '">' . esc_html( $value ) . '</span>'
	: esc_html( $value );
$figure  = esc_html( $prefix ) . $number . esc_html( $suffix );

if ( ! empty( $context['matech/inHero'] ) ) : ?>
	<div class="c-home-hero__stat">
		<dt><?php echo esc_html( $label ); ?></dt>
		<dd><?php echo $figure; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Escaped above. ?></dd>
	</div>
<?php else : ?>
	<div class="c-stat">
		<p class="c-stat__value"><?php echo $figure; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Escaped above. ?></p>
		<p class="c-stat__label"><?php echo esc_html( $label ); ?></p>
	</div>
	<?php
endif;
