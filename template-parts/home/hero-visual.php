<?php
/**
 * Hero illustration: a 42U network rack — copper and fiber patch panels,
 * switches with live LEDs, patch cords carrying light pulses, servers and
 * a UPS. Original vector artwork; decorative (the floating cards next to
 * it carry the information). Animations stop for reduced motion.
 *
 * @package Matech
 */

defined( 'ABSPATH' ) || exit;

$port_w = 11;
$gap    = 14.6;
$x0     = 156;

/**
 * Shorthand for a numeric SVG attribute value.
 *
 * @param float $n Number.
 * @return string
 */
$num = static function ( $n ) {
	return rtrim( rtrim( number_format( (float) $n, 1, '.', '' ), '0' ), '.' );
};
?>
<svg class="c-rack" viewBox="0 0 480 560" aria-hidden="true" focusable="false">
	<defs>
		<linearGradient id="rack-frame" x1="0" y1="0" x2="1" y2="1">
			<stop offset="0" stop-color="#1d3a6e" />
			<stop offset="1" stop-color="#0a1a3a" />
		</linearGradient>
		<linearGradient id="rack-unit" x1="0" y1="0" x2="0" y2="1">
			<stop offset="0" stop-color="#22396a" />
			<stop offset="1" stop-color="#172c55" />
		</linearGradient>
		<radialGradient id="rack-glow" cx="0.5" cy="0.45" r="0.55">
			<stop offset="0" stop-color="#2b6cc4" stop-opacity="0.45" />
			<stop offset="1" stop-color="#2b6cc4" stop-opacity="0" />
		</radialGradient>
	</defs>

	<!-- Glow + floor shadow -->
	<ellipse cx="240" cy="270" rx="240" ry="270" fill="url(#rack-glow)" />
	<ellipse cx="240" cy="548" rx="150" ry="9" fill="#000" opacity="0.35" />

	<!-- Frame -->
	<rect x="110" y="14" width="260" height="530" rx="14" fill="url(#rack-frame)" stroke="rgba(255,255,255,0.14)" />
	<rect x="126" y="32" width="228" height="494" rx="6" fill="#050d20" />
	<rect x="110" y="14" width="260" height="10" rx="5" fill="#f2c200" opacity="0.9" />

	<!-- Mounting rails with holes -->
	<?php foreach ( array( 132, 340 ) as $rail_x ) : ?>
		<rect x="<?php echo esc_attr( $num( $rail_x ) ); ?>" y="36" width="8" height="486" rx="2" fill="#16284c" />
		<?php for ( $y = 44; $y < 518; $y += 11.6 ) : ?>
			<rect x="<?php echo esc_attr( $num( $rail_x + 2.5 ) ); ?>" y="<?php echo esc_attr( $num( $y ) ); ?>" width="3" height="3" rx="0.6" fill="#050d20" />
		<?php endfor; ?>
	<?php endforeach; ?>
	<text x="118" y="46" class="c-rack__label">42U</text>
	<text x="118" y="522" class="c-rack__label">1U</text>

	<!-- 1. Copper patch panel (24 ports) -->
	<rect x="146" y="46" width="188" height="32" rx="3" fill="url(#rack-unit)" />
	<?php for ( $row = 0; $row < 2; $row++ ) : ?>
		<?php for ( $i = 0; $i < 12; $i++ ) : ?>
			<rect x="<?php echo esc_attr( $num( $x0 + $i * $gap ) ); ?>" y="<?php echo esc_attr( $num( 51 + $row * 13 ) ); ?>" width="<?php echo esc_attr( $num( $port_w ) ); ?>" height="8" rx="1.2" fill="#08142c" stroke="#3a5b93" stroke-width="0.6" />
		<?php endfor; ?>
	<?php endfor; ?>

	<!-- 2. Cable manager -->
	<rect x="146" y="84" width="188" height="16" rx="3" fill="#11234a" />
	<?php for ( $i = 0; $i < 9; $i++ ) : ?>
		<rect x="<?php echo esc_attr( $num( 154 + $i * 20 ) ); ?>" y="88" width="12" height="8" rx="2" fill="#060f24" />
	<?php endfor; ?>

	<!-- 3. Switch with LEDs -->
	<rect x="146" y="106" width="188" height="36" rx="3" fill="url(#rack-unit)" />
	<rect x="152" y="112" width="18" height="24" rx="2" fill="#0c1b38" />
	<?php for ( $row = 0; $row < 2; $row++ ) : ?>
		<?php for ( $i = 0; $i < 10; $i++ ) : ?>
			<rect x="<?php echo esc_attr( $num( 178 + $i * 15 ) ); ?>" y="<?php echo esc_attr( $num( 116 + $row * 12 ) ); ?>" width="10" height="7" rx="1.2" fill="#08142c" stroke="#3a5b93" stroke-width="0.6" />
			<circle class="c-rack__led c-rack__led--<?php echo esc_attr( (string) ( ( $i + $row * 3 ) % 5 ) ); ?>" cx="<?php echo esc_attr( $num( 183 + $i * 15 ) ); ?>" cy="<?php echo esc_attr( $num( 112.5 + $row * 25 ) ); ?>" r="1.4" />
		<?php endfor; ?>
	<?php endfor; ?>

	<!-- 4. Fiber enclosure (LC adapters) -->
	<rect x="146" y="150" width="188" height="40" rx="3" fill="url(#rack-unit)" />
	<rect x="152" y="156" width="176" height="28" rx="2" fill="#0a1730" />
	<?php for ( $i = 0; $i < 12; $i++ ) : ?>
		<rect x="<?php echo esc_attr( $num( 158 + $i * 14 ) ); ?>" y="162" width="5" height="9" rx="1" fill="<?php echo esc_attr( 0 === $i % 3 ? '#f2c200' : '#5b8fd6' ); ?>" />
		<rect x="<?php echo esc_attr( $num( 164 + $i * 14 ) ); ?>" y="162" width="5" height="9" rx="1" fill="<?php echo esc_attr( 0 === $i % 3 ? '#f2c200' : '#5b8fd6' ); ?>" opacity="0.7" />
	<?php endfor; ?>
	<text x="158" y="181" class="c-rack__tiny">FIBER · LC</text>

	<!-- Patch cords: copper panel → switch, fiber enclosure → switch -->
	<g class="c-rack__cords">
		<?php
		$cords = array(
			array( 161, 73, 183, 116, '#f2c200' ),
			array( 190, 73, 213, 116, '#5b8fd6' ),
			array( 219, 73, 243, 116, '#f2c200' ),
			array( 263, 73, 288, 116, '#5b8fd6' ),
			array( 307, 73, 318, 116, '#f2c200' ),
			array( 202, 171, 228, 135, '#7fd3ff' ),
			array( 258, 171, 273, 135, '#7fd3ff' ),
		);
		foreach ( $cords as $cord ) :
			$cord_path = sprintf(
				'M%1$s %2$s C%1$s %3$s %4$s %5$s %4$s %6$s',
				$num( $cord[0] ),
				$num( $cord[1] ),
				$num( $cord[1] + ( $cord[3] > $cord[1] ? 30 : -24 ) ),
				$num( $cord[2] ),
				$num( $cord[3] + ( $cord[3] > $cord[1] ? -30 : 24 ) ),
				$num( $cord[3] )
			);
			?>
			<path d="<?php echo esc_attr( $cord_path ); ?>" stroke="<?php echo esc_attr( $cord[4] ); ?>" class="c-rack__cord" />
			<path d="<?php echo esc_attr( $cord_path ); ?>" class="c-rack__pulse" pathLength="100" />
		<?php endforeach; ?>
	</g>

	<!-- 5. Cable manager -->
	<rect x="146" y="198" width="188" height="16" rx="3" fill="#11234a" />
	<?php for ( $i = 0; $i < 9; $i++ ) : ?>
		<rect x="<?php echo esc_attr( $num( 154 + $i * 20 ) ); ?>" y="202" width="12" height="8" rx="2" fill="#060f24" />
	<?php endfor; ?>

	<!-- 6. Second switch -->
	<rect x="146" y="220" width="188" height="36" rx="3" fill="url(#rack-unit)" />
	<rect x="152" y="226" width="18" height="24" rx="2" fill="#0c1b38" />
	<?php for ( $row = 0; $row < 2; $row++ ) : ?>
		<?php for ( $i = 0; $i < 10; $i++ ) : ?>
			<rect x="<?php echo esc_attr( $num( 178 + $i * 15 ) ); ?>" y="<?php echo esc_attr( $num( 230 + $row * 12 ) ); ?>" width="10" height="7" rx="1.2" fill="#08142c" stroke="#3a5b93" stroke-width="0.6" />
			<circle class="c-rack__led c-rack__led--<?php echo esc_attr( (string) ( ( $i * 2 + $row ) % 5 ) ); ?>" cx="<?php echo esc_attr( $num( 183 + $i * 15 ) ); ?>" cy="<?php echo esc_attr( $num( 226.5 + $row * 25 ) ); ?>" r="1.4" />
		<?php endfor; ?>
	<?php endfor; ?>

	<!-- 7–8. Servers (2U each) -->
	<?php foreach ( array( 266, 316 ) as $server_y ) : ?>
		<rect x="146" y="<?php echo esc_attr( $num( $server_y ) ); ?>" width="188" height="44" rx="3" fill="url(#rack-unit)" />
		<?php for ( $i = 0; $i < 8; $i++ ) : ?>
			<rect x="<?php echo esc_attr( $num( 152 + $i * 18 ) ); ?>" y="<?php echo esc_attr( $num( $server_y + 7 ) ); ?>" width="15" height="30" rx="1.5" fill="#0c1b38" stroke="#2a4475" stroke-width="0.6" />
			<rect x="<?php echo esc_attr( $num( 156 + $i * 18 ) ); ?>" y="<?php echo esc_attr( $num( $server_y + 31 ) ); ?>" width="7" height="2" rx="1" class="c-rack__bay c-rack__bay--<?php echo esc_attr( (string) ( $i % 4 ) ); ?>" />
		<?php endfor; ?>
		<circle cx="306" cy="<?php echo esc_attr( $num( $server_y + 14 ) ); ?>" r="2.4" fill="#3fd68a" />
		<rect x="300" y="<?php echo esc_attr( $num( $server_y + 22 ) ); ?>" width="26" height="4" rx="2" fill="#0c1b38" />
		<rect x="300" y="<?php echo esc_attr( $num( $server_y + 30 ) ); ?>" width="18" height="4" rx="2" fill="#0c1b38" />
	<?php endforeach; ?>

	<!-- 9. Vented blank -->
	<rect x="146" y="368" width="188" height="44" rx="3" fill="#13254b" />
	<?php for ( $row = 0; $row < 4; $row++ ) : ?>
		<?php for ( $i = 0; $i < 22; $i++ ) : ?>
			<circle cx="<?php echo esc_attr( $num( 156 + $i * 8 + ( $row % 2 ) * 4 ) ); ?>" cy="<?php echo esc_attr( $num( 377 + $row * 8.5 ) ); ?>" r="1.3" fill="#060f24" />
		<?php endfor; ?>
	<?php endfor; ?>

	<!-- 10. UPS -->
	<rect x="146" y="420" width="188" height="96" rx="3" fill="url(#rack-unit)" />
	<rect x="156" y="432" width="74" height="40" rx="3" fill="#06122b" stroke="#2b6cc4" stroke-width="0.8" />
	<rect x="164" y="441" width="40" height="5" rx="1.5" fill="#f2c200" />
	<rect x="164" y="451" width="56" height="4" rx="1.5" fill="#5b8fd6" opacity="0.8" />
	<rect x="164" y="459" width="30" height="4" rx="1.5" fill="#5b8fd6" opacity="0.5" />
	<?php for ( $i = 0; $i < 3; $i++ ) : ?>
		<circle cx="<?php echo esc_attr( $num( 166 + $i * 14 ) ); ?>" cy="490" r="4.5" fill="#0c1b38" stroke="#3a5b93" stroke-width="0.8" />
	<?php endfor; ?>
	<?php for ( $i = 0; $i < 6; $i++ ) : ?>
		<rect x="244" y="<?php echo esc_attr( $num( 434 + $i * 12 ) ); ?>" width="80" height="4" rx="2" fill="#0c1b38" />
	<?php endfor; ?>
	<text x="244" y="508" class="c-rack__tiny">UPS</text>
</svg>
