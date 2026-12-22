<?php
/**
 * "Request a Quote" call-to-action panel, used at the bottom of most pages.
 *
 * @package Matech
 *
 * @param array $args {
 *     @type string $eyebrow    Small label above the title.
 *     @type string $title      Heading. Defaults to the site setting.
 *     @type string $text       Supporting text. Defaults to the site setting.
 *     @type string $button     Button label. Defaults to the site setting.
 *     @type string $solution   Optional solution slug to pre-select in the form.
 *     @type bool   $show_phone Show a secondary "call us" button. Default true.
 * }
 */

defined( 'ABSPATH' ) || exit;

$cta = wp_parse_args(
	$args,
	array(
		'eyebrow'    => matech_theme_option( 'cta.eyebrow' ),
		'title'      => matech_theme_option( 'cta.title' ),
		'text'       => matech_theme_option( 'cta.text' ),
		'button'     => matech_theme_option( 'cta.button' ),
		'solution'   => '',
		'url'        => '',
		'show_phone' => true,
	)
);

$phone      = (string) matech_theme_option( 'contact.phone' );
$heading_id = wp_unique_id( 'cta-quote-' );
?>
<section class="c-cta" aria-labelledby="<?php echo esc_attr( $heading_id ); ?>">
	<div class="l-container">
		<div class="c-cta__panel u-bg-grid" data-reveal="scale">
			<?php get_template_part( 'template-parts/components/tech-pattern' ); ?>

			<div class="c-cta__inner">
				<div class="c-cta__content">
					<?php if ( $cta['eyebrow'] ) : ?>
						<p class="c-cta__eyebrow"><?php echo esc_html( $cta['eyebrow'] ); ?></p>
					<?php endif; ?>
					<h2 id="<?php echo esc_attr( $heading_id ); ?>" class="c-cta__title"><?php echo esc_html( $cta['title'] ); ?></h2>
					<?php if ( $cta['text'] ) : ?>
						<p class="c-cta__text"><?php echo esc_html( $cta['text'] ); ?></p>
					<?php endif; ?>
				</div>

				<div class="c-cta__action">
					<?php
					matech_component(
						'button',
						array(
							'label'   => $cta['button'],
							'url'     => $cta['url'] ? $cta['url'] : matech_get_quote_url( (string) $cta['solution'] ),
							'variant' => 'accent',
							'size'    => 'large',
							'icon'    => 'arrow-right',
						)
					);

					if ( $cta['show_phone'] && $phone ) {
						matech_component(
							'button',
							array(
								'label'         => $phone,
								'url'           => matech_get_phone_href( $phone ),
								'variant'       => 'outline',
								'size'          => 'large',
								'icon'          => 'phone',
								'icon_position' => 'start',
							)
						);
					}
					?>
				</div>
			</div>
		</div>
	</div>
</section>
