<?php
/**
 * Direct contact details card: phone, email, website, headquarters.
 * Data: Customize → MATECH Site Settings → Contact details.
 *
 * @package Matech
 *
 * @param array $args {
 *     @type string $title Card title.
 * }
 */

defined( 'ABSPATH' ) || exit;

$card_title = $args['title'] ?? '';
$phone      = (string) matech_theme_option( 'contact.phone' );
$email      = (string) matech_theme_option( 'contact.email' );
$website    = (string) matech_theme_option( 'company.website' );
$address    = (string) matech_theme_option( 'contact.address' );
$map_url    = (string) matech_theme_option( 'contact.map_url' );
?>
<aside class="c-contact-card is-dark u-bg-glow" id="contact-details" aria-labelledby="contact-details-title">
	<h2 class="c-contact-card__title" id="contact-details-title"><?php echo esc_html( $card_title ); ?></h2>

	<ul class="c-contact-list">
		<?php if ( $phone ) : ?>
			<li class="c-contact-list__item">
				<span class="c-contact-list__icon"><?php matech_icon( 'phone' ); ?></span>
				<span>
					<span class="c-contact-list__label"><?php esc_html_e( 'Phone', 'matech' ); ?></span>
					<a href="<?php echo esc_url( matech_get_phone_href( $phone ) ); ?>"><?php echo esc_html( $phone ); ?></a>
				</span>
			</li>
		<?php endif; ?>
		<?php if ( $email && is_email( $email ) ) : ?>
			<li class="c-contact-list__item">
				<span class="c-contact-list__icon"><?php matech_icon( 'mail' ); ?></span>
				<span>
					<span class="c-contact-list__label"><?php esc_html_e( 'Email', 'matech' ); ?></span>
					<a href="mailto:<?php echo esc_attr( antispambot( $email ) ); ?>"><?php echo esc_html( antispambot( $email ) ); ?></a>
				</span>
			</li>
		<?php endif; ?>
		<?php if ( $website ) : ?>
			<li class="c-contact-list__item">
				<span class="c-contact-list__icon"><?php matech_icon( 'globe' ); ?></span>
				<span>
					<span class="c-contact-list__label"><?php esc_html_e( 'Website', 'matech' ); ?></span>
					<a href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php echo esc_html( $website ); ?></a>
				</span>
			</li>
		<?php endif; ?>
		<?php if ( $address ) : ?>
			<li class="c-contact-list__item">
				<span class="c-contact-list__icon"><?php matech_icon( 'map-pin' ); ?></span>
				<span>
					<span class="c-contact-list__label"><?php esc_html_e( 'Headquarters', 'matech' ); ?></span>
					<address><?php echo esc_html( $address ); ?></address>
				</span>
			</li>
		<?php endif; ?>
	</ul>

	<div class="c-contact-card__actions">
		<?php
		if ( $phone ) {
			matech_component(
				'button',
				array(
					'label'         => __( 'Call now', 'matech' ),
					'url'           => matech_get_phone_href( $phone ),
					'variant'       => 'accent',
					'icon'          => 'phone',
					'icon_position' => 'start',
					'size'          => 'small',
				)
			);
		}
		if ( $map_url ) {
			matech_component(
				'button',
				array(
					'label'   => __( 'Get directions', 'matech' ),
					'url'     => $map_url,
					'variant' => 'outline',
					'icon'    => 'external',
					'size'    => 'small',
					'new_tab' => true,
				)
			);
		}
		?>
	</div>

	<?php get_template_part( 'template-parts/components/social-links' ); ?>
</aside>
