<?php
/**
 * Statistic: a number with a label (e.g. "35 — Project team members").
 *
 * The final number is rendered server-side; counters.js animates it on
 * scroll only when motion is allowed, so it is correct without JS.
 *
 * @package Matech
 *
 * @param array $args {
 *     @type int    $value  Number. Required.
 *     @type string $prefix Text before the number (e.g. "+").
 *     @type string $suffix Text after the number (e.g. "U").
 *     @type string $label  Description. Required.
 * }
 */

defined( 'ABSPATH' ) || exit;

$stat = wp_parse_args(
	$args,
	array(
		'value'  => null,
		'prefix' => '',
		'suffix' => '',
		'label'  => '',
	)
);

if ( null === $stat['value'] || '' === (string) $stat['label'] ) {
	return;
}

$value = absint( $stat['value'] );
?>
<div class="c-stat">
	<p class="c-stat__value">
		<?php echo esc_html( $stat['prefix'] ); ?><span data-count-to="<?php echo esc_attr( (string) $value ); ?>"><?php echo esc_html( number_format_i18n( $value ) ); ?></span><?php echo esc_html( $stat['suffix'] ); ?>
	</p>
	<p class="c-stat__label"><?php echo esc_html( $stat['label'] ); ?></p>
</div>
