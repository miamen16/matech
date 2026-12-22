<?php
/**
 * Block: Equipment (matech/equipment) — the equipment list from MATECH
 * Settings as numbered feature cards.
 *
 * @package Matech
 *
 * @param array $args { attributes, content, block }.
 */

defined( 'ABSPATH' ) || exit;

$equipment = matech_option_lines( 'company.equipment' );
$columns   = min( 4, max( 2, absint( $args['attributes']['columns'] ?? 3 ) ) );
$icons     = array( 'fiber', 'gauge', 'check-circle' );

if ( ! $equipment ) {
	return;
}
?>
<ul class="l-grid l-grid--<?php echo (int) $columns; ?> c-plain-list" data-reveal-group>
	<?php foreach ( $equipment as $index => $item ) : ?>
		<li data-reveal>
			<?php
			matech_component(
				'card',
				array(
					'title'   => $item,
					'icon'    => $icons[ $index % count( $icons ) ],
					'number'  => sprintf( '%02d', $index + 1 ),
					'variant' => 'feature',
				)
			);
			?>
		</li>
	<?php endforeach; ?>
</ul>
