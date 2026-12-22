<?php
/**
 * Site footer.
 *
 * Columns: company (logo, introduction, quote button, social links) ·
 * quick links menu · solutions menu · vendors (Vendors menu; MATECH
 * Settings → Header, footer & quote) · contact details.
 * Bottom bar: copyright, legal menu, back-to-top.
 *
 * Menus: Appearance → Menus ("Footer: quick links", "Footer: solutions",
 * "Footer: legal links"). Texts and contact details: Customizer →
 * MATECH Site Settings.
 *
 * @package Matech
 */

defined( 'ABSPATH' ) || exit;

$intro   = (string) matech_theme_option( 'company.intro' );
$phone   = (string) matech_theme_option( 'contact.phone' );
$email   = (string) matech_theme_option( 'contact.email' );
$address = (string) matech_theme_option( 'contact.address_short' );
$map_url = (string) matech_theme_option( 'contact.map_url' );

$vendors = matech_theme_option( 'footer.vendors' ) ? matech_get_vendors() : array();

$menu_columns = array(
	'footer'           => __( 'Quick links', 'matech' ),
	'footer-solutions' => __( 'Solutions', 'matech' ),
);
?>
<footer class="c-site-footer u-bg-grid">
	<div class="l-container c-site-footer__grid">

		<div class="c-site-footer__company">
			<div class="c-brand c-brand--footer">
				<?php matech_site_branding( 'footer' ); ?>
			</div>

			<?php if ( $intro ) : ?>
				<p class="c-site-footer__intro"><?php echo esc_html( $intro ); ?></p>
			<?php endif; ?>

			<div class="c-site-footer__actions">
				<?php
				matech_component(
					'button',
					array(
						'label'   => matech_theme_option( 'cta.button' ),
						'url'     => matech_get_quote_url(),
						'variant' => 'accent',
						'size'    => 'small',
						'icon'    => 'arrow-right',
					)
				);
				?>
				<?php get_template_part( 'template-parts/components/social-links' ); ?>
			</div>
		</div>

		<?php foreach ( $menu_columns as $location => $heading ) : ?>
			<?php if ( has_nav_menu( $location ) ) : ?>
				<nav class="c-site-footer__nav" aria-labelledby="<?php echo esc_attr( 'footer-heading-' . $location ); ?>">
					<h2 class="c-site-footer__heading" id="<?php echo esc_attr( 'footer-heading-' . $location ); ?>"><?php echo esc_html( $heading ); ?></h2>
					<?php
					wp_nav_menu(
						array(
							'theme_location' => $location,
							'container'      => false,
							'menu_class'     => 'c-site-footer__menu',
							'depth'          => 1,
							'fallback_cb'    => false,
							'item_spacing'   => 'discard',
						)
					);
					?>
				</nav>
			<?php endif; ?>
		<?php endforeach; ?>

		<?php if ( $vendors ) : ?>
			<nav class="c-site-footer__nav c-site-footer__vendors" aria-labelledby="footer-heading-vendors">
				<h2 class="c-site-footer__heading" id="footer-heading-vendors"><?php echo esc_html( (string) matech_theme_option( 'footer.vendors_title' ) ); ?></h2>
				<ul class="c-site-footer__menu">
					<?php foreach ( $vendors as $vendor ) : ?>
						<li>
							<?php if ( $vendor['website'] ) : ?>
								<a href="<?php echo esc_url( $vendor['website'] ); ?>" target="_blank" rel="noopener noreferrer"><?php echo esc_html( $vendor['name'] ); ?><span class="screen-reader-text"> <?php esc_html_e( '(opens in a new tab)', 'matech' ); ?></span></a>
							<?php else : ?>
								<span><?php echo esc_html( $vendor['name'] ); ?></span>
							<?php endif; ?>
						</li>
					<?php endforeach; ?>
				</ul>
			</nav>
		<?php endif; ?>

		<div class="c-site-footer__contact">
			<h2 class="c-site-footer__heading"><?php esc_html_e( 'Contact', 'matech' ); ?></h2>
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
				<?php if ( $address ) : ?>
					<li class="c-contact-list__item">
						<span class="c-contact-list__icon"><?php matech_icon( 'map-pin' ); ?></span>
						<span>
							<span class="c-contact-list__label"><?php esc_html_e( 'Head office', 'matech' ); ?></span>
							<?php if ( $map_url ) : ?>
								<a href="<?php echo esc_url( $map_url ); ?>" target="_blank" rel="noopener noreferrer"><?php echo esc_html( $address ); ?><span class="screen-reader-text"> <?php esc_html_e( '(opens map in a new tab)', 'matech' ); ?></span></a>
							<?php else : ?>
								<address><?php echo esc_html( $address ); ?></address>
							<?php endif; ?>
						</span>
					</li>
				<?php endif; ?>
			</ul>
		</div>

	</div>

	<div class="c-site-footer__bottom">
		<div class="l-container c-site-footer__bottom-inner">
			<p class="c-site-footer__copyright"><?php echo matech_get_copyright(); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Filtered with wp_kses in matech_get_copyright(). ?></p>

			<div class="c-site-footer__bottom-end">
				<?php
				// Core privacy link: shown only once the Privacy Policy page is published
				// (Settings → Privacy), so it can never point to a draft.
				the_privacy_policy_link( '<span class="c-site-footer__privacy">', '</span>' );
				?>

				<?php if ( has_nav_menu( 'legal' ) ) : ?>
					<nav aria-label="<?php esc_attr_e( 'Legal', 'matech' ); ?>">
						<?php
						wp_nav_menu(
							array(
								'theme_location' => 'legal',
								'container'      => false,
								'menu_class'     => 'c-site-footer__legal',
								'depth'          => 1,
								'fallback_cb'    => false,
								'item_spacing'   => 'discard',
							)
						);
						?>
					</nav>
				<?php endif; ?>

				<a class="c-site-footer__top" href="#page-top">
					<?php esc_html_e( 'Back to top', 'matech' ); ?>
					<?php matech_icon( 'arrow-up' ); ?>
				</a>
			</div>
		</div>
	</div>
</footer>
