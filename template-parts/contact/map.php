<?php
/**
 * Headquarters map with a click-to-load facade: no Google request (and no
 * third-party cookies) until the visitor asks for the interactive map.
 * Without JavaScript the "Open in Google Maps" link still works.
 *
 * @package Matech
 *
 * @param array $args {
 *     @type string $title Section title.
 * }
 */

defined( 'ABSPATH' ) || exit;

$map_title = $args['title'] ?? '';
$address   = (string) matech_theme_option( 'contact.address' );
$map_url   = (string) matech_theme_option( 'contact.map_url' );
$embed     = 'https://maps.google.com/maps?q=' . rawurlencode( $address ) . '&z=15&output=embed';
?>
<section id="map" class="l-section l-section--subtle" aria-labelledby="map-title">
	<div class="l-container">
		<?php
		matech_component(
			'section-heading',
			array(
				'eyebrow' => __( 'Headquarters & map', 'matech' ),
				'title'   => $map_title,
				'id'      => 'map-title',
			)
		);
		?>

		<div class="c-map u-bg-grid is-dark" data-map data-map-src="<?php echo esc_url( $embed ); ?>" data-map-title="<?php echo esc_attr( sprintf( /* translators: %s: address. */ __( 'Map: %s', 'matech' ), $address ) ); ?>">
			<?php get_template_part( 'template-parts/components/tech-pattern' ); ?>
			<div class="c-map__facade">
				<span class="c-map__pin"><?php matech_icon( 'map-pin' ); ?></span>
				<p class="c-map__address"><?php echo esc_html( $address ); ?></p>
				<p class="c-map__note"><?php esc_html_e( 'The interactive map is loaded from Google Maps when you choose to show it.', 'matech' ); ?></p>
				<div class="c-map__actions">
					<button type="button" class="c-button c-button--accent c-map__load" data-map-load hidden>
						<?php matech_icon( 'map-pin' ); ?>
						<span class="c-button__label"><?php esc_html_e( 'Show interactive map', 'matech' ); ?></span>
					</button>
					<?php
					if ( $map_url ) {
						matech_component(
							'button',
							array(
								'label'   => __( 'Open in Google Maps', 'matech' ),
								'url'     => $map_url,
								'variant' => 'outline',
								'icon'    => 'external',
								'new_tab' => true,
							)
						);
					}
					?>
				</div>
			</div>
		</div>
	</div>
</section>
