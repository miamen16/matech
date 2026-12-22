<?php
/**
 * Related content: other solution domains as compact cards.
 *
 * @package Matech
 *
 * @param array $args {
 *     @type string $exclude Domain slug to leave out (the current page).
 *     @type string $title   Section title.
 *     @type string $class   Extra section classes.
 * }
 */

defined( 'ABSPATH' ) || exit;

$section = wp_parse_args(
	$args,
	array(
		'exclude' => '',
		'title'   => __( 'Explore other solution domains', 'matech' ),
		'class'   => 'l-section--subtle',
	)
);

$domains = array_filter(
	matech_get_solution_domains(),
	static fn( $d ) => $d['slug'] !== $section['exclude']
);
?>
<section class="<?php echo esc_attr( trim( 'l-section ' . $section['class'] ) ); ?>" aria-labelledby="related-domains-title">
	<div class="l-container">
		<?php
		matech_component(
			'section-heading',
			array(
				'eyebrow'      => __( 'Related solutions', 'matech' ),
				'title'        => $section['title'],
				'id'           => 'related-domains-title',
				'action_label' => __( 'All solutions', 'matech' ),
				'action_url'   => home_url( '/solutions/' ),
			)
		);
		?>
		<ul class="c-related-grid" data-reveal-group>
			<?php foreach ( $domains as $related ) : ?>
				<li data-reveal>
					<a class="c-related-link" href="<?php echo esc_url( $related['url'] ); ?>">
						<span class="c-related-link__icon"><?php matech_icon( $related['icon'] ); ?></span>
						<span class="c-related-link__text">
							<span class="c-related-link__title"><?php echo esc_html( $related['title'] ); ?></span>
							<span class="c-related-link__meta">
								<?php
								/* translators: %d: number of components. */
								echo esc_html( sprintf( _n( '%d component', '%d components', count( $related['components'] ), 'matech' ), count( $related['components'] ) ) );
								?>
							</span>
						</span>
						<?php matech_icon( 'arrow-right', '', 'c-related-link__arrow' ); ?>
					</a>
				</li>
			<?php endforeach; ?>
		</ul>
	</div>
</section>
