<?php
/**
 * Small status label (e.g. "Ready to ship", country tags).
 *
 * @package Matech
 *
 * @param array $args {
 *     @type string $label   Text. Required.
 *     @type string $variant neutral | info | success | accent | outline. Default neutral.
 *     @type string $icon    Optional icon id.
 * }
 */

defined( 'ABSPATH' ) || exit;

$badge = wp_parse_args(
	$args,
	array(
		'label'   => '',
		'variant' => 'neutral',
		'icon'    => '',
	)
);

if ( '' === (string) $badge['label'] ) {
	return;
}

$variant = in_array( $badge['variant'], array( 'neutral', 'success', 'accent', 'info', 'outline' ), true ) ? $badge['variant'] : 'neutral';
?>
<span class="c-badge c-badge--<?php echo esc_attr( $variant ); ?>">
	<?php
	if ( $badge['icon'] ) {
		matech_icon( $badge['icon'] );
	}
	echo esc_html( $badge['label'] );
	?>
</span>
