<?php
/**
 * Related content: "Explore further" links to other main sections.
 *
 * @package Matech
 *
 * @param array $args {
 *     @type string[] $items Keys of links to show: about, solutions, products, partners, projects, system-integration.
 *     @type string   $class Extra section classes.
 * }
 */

defined( 'ABSPATH' ) || exit;

$section = wp_parse_args(
	$args,
	array(
		'items' => array( 'solutions', 'projects', 'partners' ),
		'class' => '',
	)
);

$links = array(
	'about'              => array( __( 'About MATECH', 'matech' ), __( 'Company profile, vision, team and equipment.', 'matech' ), '/about-us/', 'building' ),
	'solutions'          => array( __( 'Solutions', 'matech' ), __( 'Seven core infrastructure domains and their components.', 'matech' ), '/solutions/', 'layers' ),
	'system-integration' => array( __( 'System Integration', 'matech' ), __( 'Turnkey installation, testing and commissioning.', 'matech' ), '/solutions/system-integration/', 'tools' ),
	'products'           => array( __( 'Products & Stock', 'matech' ), __( 'Ready-to-ship stock by category and partner brand.', 'matech' ), '/products/', 'box' ),
	'partners'           => array( __( 'Partners', 'matech' ), __( 'Our international technology partners and suppliers.', 'matech' ), '/partners/', 'link' ),
	'projects'           => array( __( 'Projects', 'matech' ), __( 'Featured projects and our client portfolio.', 'matech' ), '/projects/', 'landmark' ),
);
?>
<section class="<?php echo esc_attr( trim( 'l-section l-section--sm ' . $section['class'] ) ); ?>" aria-labelledby="explore-title">
	<div class="l-container">
		<h2 id="explore-title" class="t-eyebrow c-explore__title"><?php esc_html_e( 'Explore further', 'matech' ); ?></h2>
		<ul class="c-related-grid c-related-grid--3" data-reveal-group>
			<?php foreach ( (array) $section['items'] as $key ) : ?>
				<?php
				if ( ! isset( $links[ $key ] ) ) {
					continue;
				}
				list( $link_title, $text, $link_path, $icon ) = $links[ $key ];
				?>
				<li data-reveal>
					<a class="c-related-link" href="<?php echo esc_url( home_url( $link_path ) ); ?>">
						<span class="c-related-link__icon"><?php matech_icon( $icon ); ?></span>
						<span class="c-related-link__text">
							<span class="c-related-link__title"><?php echo esc_html( $link_title ); ?></span>
							<span class="c-related-link__meta"><?php echo esc_html( $text ); ?></span>
						</span>
						<?php matech_icon( 'arrow-right', '', 'c-related-link__arrow' ); ?>
					</a>
				</li>
			<?php endforeach; ?>
		</ul>
	</div>
</section>
