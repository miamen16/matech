<?php
/**
 * Top contact bar (desktop only, ≥ 1024px). Scrolls away; the main header
 * below it stays sticky. Toggle: Customizer → MATECH Site Settings → Header.
 *
 * @package Matech
 */

defined( 'ABSPATH' ) || exit;

if ( ! matech_theme_option( 'header.topbar', true ) ) {
	return;
}

$tagline = (string) matech_theme_option( 'company.tagline' );
$address = (string) matech_theme_option( 'contact.address_short' );
$map_url = (string) matech_theme_option( 'contact.map_url' );
$phone   = (string) matech_theme_option( 'contact.phone' );
$email   = (string) matech_theme_option( 'contact.email' );
?>
<aside class="c-topbar" aria-label="<?php esc_attr_e( 'Contact information', 'matech' ); ?>">
	<div class="l-container c-topbar__inner">
		<p class="c-topbar__tagline"><?php echo esc_html( $tagline ); ?></p>

		<ul class="c-topbar__contact">
			<?php if ( $address ) : ?>
				<li>
					<?php if ( $map_url ) : ?>
						<a href="<?php echo esc_url( $map_url ); ?>" target="_blank" rel="noopener noreferrer">
							<?php matech_icon( 'map-pin' ); ?>
							<span><?php echo esc_html( $address ); ?></span>
						</a>
					<?php else : ?>
						<?php matech_icon( 'map-pin' ); ?>
						<span><?php echo esc_html( $address ); ?></span>
					<?php endif; ?>
				</li>
			<?php endif; ?>
			<?php if ( $phone ) : ?>
				<li>
					<a href="<?php echo esc_url( matech_get_phone_href( $phone ) ); ?>">
						<?php matech_icon( 'phone' ); ?>
						<span><?php echo esc_html( $phone ); ?></span>
					</a>
				</li>
			<?php endif; ?>
			<?php if ( $email && is_email( $email ) ) : ?>
				<li>
					<a href="mailto:<?php echo esc_attr( antispambot( $email ) ); ?>">
						<?php matech_icon( 'mail' ); ?>
						<span><?php echo esc_html( antispambot( $email ) ); ?></span>
					</a>
				</li>
			<?php endif; ?>
		</ul>

		<?php get_template_part( 'template-parts/components/social-links', null, array( 'class' => 'c-social--small' ) ); ?>
	</div>
</aside>
