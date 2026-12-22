<?php
/**
 * Decorative "fiber light" pattern: converging fiber strands with light
 * pulses travelling along them. Purely decorative (aria-hidden), placed
 * absolutely inside a positioned parent. Pulses are static when the
 * visitor prefers reduced motion.
 *
 * @package Matech
 *
 * @param array $args {
 *     @type string $class Extra CSS classes (e.g. position modifiers).
 * }
 */

defined( 'ABSPATH' ) || exit;

$pattern_class = trim( 'c-tech-pattern ' . ( $args['class'] ?? '' ) );

// Fiber strands: shared by the base lines and the light pulses.
$strands = array(
	'M-20 470 C260 470 380 300 620 300 S980 140 1220 140',
	'M-20 520 C300 520 420 340 640 340 S1000 220 1220 220',
	'M-20 420 C220 420 360 260 600 260 S960 60 1220 60',
	'M-20 565 C340 565 460 380 660 380 S1020 300 1220 300',
	'M-20 375 C180 375 340 220 580 220 S940 -10 1220 -10',
);

$nodes = array(
	array( 620, 300 ),
	array( 640, 340 ),
	array( 600, 260 ),
	array( 660, 380 ),
);
?>
<svg class="<?php echo esc_attr( $pattern_class ); ?>" viewBox="0 0 1200 600" preserveAspectRatio="xMidYMid slice" aria-hidden="true" focusable="false">
	<g class="c-tech-pattern__lines">
		<?php foreach ( $strands as $strand ) : ?>
			<path d="<?php echo esc_attr( $strand ); ?>" pathLength="1000" />
		<?php endforeach; ?>
	</g>
	<g class="c-tech-pattern__pulses">
		<?php foreach ( $strands as $strand ) : ?>
			<path d="<?php echo esc_attr( $strand ); ?>" pathLength="1000" />
		<?php endforeach; ?>
	</g>
	<g class="c-tech-pattern__nodes">
		<?php foreach ( $nodes as $node ) : ?>
			<circle class="c-tech-pattern__ring" cx="<?php echo esc_attr( (string) $node[0] ); ?>" cy="<?php echo esc_attr( (string) $node[1] ); ?>" r="9" />
			<circle class="c-tech-pattern__dot" cx="<?php echo esc_attr( (string) $node[0] ); ?>" cy="<?php echo esc_attr( (string) $node[1] ); ?>" r="3" />
		<?php endforeach; ?>
	</g>
</svg>
