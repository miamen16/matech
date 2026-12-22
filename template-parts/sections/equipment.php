<?php
/**
 * "Own equipment" section: in-house splicing and testing equipment.
 * Data: Customize → MATECH Site Settings → Company facts.
 *
 * @package Matech
 *
 * @param array $args {
 *     @type string $id      Section anchor id. Default "equipment".
 *     @type string $eyebrow Eyebrow.
 *     @type string $title   Title.
 *     @type string $intro   Introduction.
 *     @type string $class   Extra section classes.
 * }
 */

defined( 'ABSPATH' ) || exit;

$section   = wp_parse_args(
	$args,
	array(
		'id'      => 'equipment',
		'eyebrow' => __( 'Own equipment', 'matech' ),
		'title'   => __( 'In-house splicing & testing', 'matech' ),
		'intro'   => '',
		'class'   => '',
	)
);
$equipment = matech_option_lines( 'company.equipment' );
$icons     = array( 'fiber', 'gauge', 'check-circle' );

if ( ! $equipment ) {
	return;
}
?>
<section id="<?php echo esc_attr( $section['id'] ); ?>" class="<?php echo esc_attr( trim( 'l-section ' . $section['class'] ) ); ?>" aria-labelledby="<?php echo esc_attr( $section['id'] . '-title' ); ?>">
	<div class="l-container">
		<?php
		matech_component(
			'section-heading',
			array(
				'eyebrow' => $section['eyebrow'],
				'title'   => $section['title'],
				'intro'   => $section['intro'],
				'id'      => $section['id'] . '-title',
			)
		);
		?>
		<ul class="l-grid l-grid--3 c-plain-list" data-reveal-group>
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
	</div>
</section>
