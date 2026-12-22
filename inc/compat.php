<?php
/**
 * Site settings resolution and theme defaults.
 *
 * Lookup order for every setting:
 *   1. matech-core plugin: MATECH Settings dashboard page (matech_option()).
 *   2. Customizer value (theme_mod "matech_{group}_{key}"), see inc/customizer.php.
 *   3. Defaults below, taken from the approved Sitemap Specification.
 *
 * @package Matech
 */

defined( 'ABSPATH' ) || exit;

/**
 * Default values for every editable setting.
 *
 * @return array<string, mixed>
 */
function matech_theme_defaults() {
	$address = '1 Oasis Square, 10th District, Nasr City, Cairo, Egypt';

	$defaults = array(
		// Company.
		'company.name'          => 'MATECH Communication LLC',
		'company.founded'       => '2021',
		'company.tagline'       => __( 'Structured Cabling & Fiber Optic Solutions', 'matech' ),
		'company.intro'         => __( 'MATECH Communication LLC is an Egypt-based company established in 2021, providing reliable digital infrastructure products and technical support across Egypt and the region.', 'matech' ),

		// Contact.
		'contact.phone'         => '+20 10 20 111 267',
		'contact.email'         => 'info@matechme.com',
		'contact.address'       => $address,
		'contact.address_short' => __( 'Nasr City, Cairo, Egypt', 'matech' ),
		'contact.map_url'       => 'https://www.google.com/maps/search/?api=1&query=' . rawurlencode( $address ),

		// Social profiles: empty until provided; empty links are not shown.
		'social.linkedin'       => '',
		'social.facebook'       => '',
		'social.instagram'      => '',
		'social.x'              => '',
		'social.youtube'        => '',
		'social.whatsapp'       => '',

		// Header.
		'header.topbar'         => true,
		'quote.path'            => '/contact-us/',

		// Footer.
		'footer.logo_light'     => 0,
		'footer.vendors'        => true,
		'footer.vendors_title'  => __( 'Vendors', 'matech' ),
		/* translators: {year} is replaced with the current year. */
		'footer.copyright'      => __( '© {year} Matech. All rights reserved. Designed and Created By <a href="https://icons.technology" rel="noopener" target="_blank">ICONS</a>', 'matech' ),

		// Quote call-to-action.
		'cta.eyebrow'           => __( 'Sales & Presales', 'matech' ),
		'cta.title'             => __( 'Request a Quote', 'matech' ),
		'cta.text'              => __( 'Tell us about your project. Your request is routed to our Inside Sales and Presales teams.', 'matech' ),
		'cta.button'            => __( 'Request a Quote', 'matech' ),
	);

	/**
	 * Filters the theme's fallback settings.
	 *
	 * @param array<string, mixed> $defaults Default values keyed by setting path.
	 */
	return (array) apply_filters( 'matech_theme_defaults', $defaults );
}

/**
 * Customizer (theme_mod) name for a setting path.
 *
 * @param string $key Setting path, e.g. 'contact.phone'.
 * @return string e.g. 'matech_contact_phone'.
 */
function matech_theme_mod_name( $key ) {
	return 'matech_' . str_replace( '.', '_', $key );
}

/**
 * Reads a site setting (plugin → Customizer → default).
 *
 * Values are returned raw; escape on output.
 *
 * @param string $key      Setting path, e.g. 'contact.phone'.
 * @param mixed  $fallback Value returned when nothing is found.
 * @return mixed
 */
function matech_theme_option( $key, $fallback = '' ) {
	if ( function_exists( 'matech_option' ) ) {
		$value = matech_option( $key );
		// A value saved in MATECH Settings wins, even when emptied on purpose
		// (e.g. a removed social profile must not fall back to an old value).
		if ( null !== $value ) {
			return $value;
		}
	}

	$mod = get_theme_mod( matech_theme_mod_name( $key ), null );
	if ( null !== $mod && '' !== $mod ) {
		return $mod;
	}

	$defaults = matech_theme_defaults();

	return $defaults[ $key ] ?? $fallback;
}

/**
 * Whether the companion plugin is active.
 *
 * @return bool
 */
function matech_core_active() {
	return defined( 'MATECH_CORE_VERSION' );
}

/**
 * Shows admin notices on the Themes screen about missing build assets
 * or the inactive companion plugin.
 *
 * @return void
 */
function matech_admin_notices() {
	if ( ! current_user_can( 'switch_themes' ) ) {
		return;
	}

	$screen = get_current_screen();
	if ( ! $screen || ! in_array( $screen->id, array( 'themes', 'dashboard', 'plugins' ), true ) ) {
		return;
	}

	if ( ! file_exists( MATECH_THEME_DIR . '/build/main.asset.php' ) ) {
		printf(
			'<div class="notice notice-error"><p>%s</p></div>',
			esc_html__( 'MATECH theme: compiled assets are missing. Run "npm install && npm run build" in the theme folder.', 'matech' )
		);
	}

	if ( ! matech_core_active() ) {
		printf(
			'<div class="notice notice-warning"><p><strong>%1$s</strong> %2$s</p><p><a class="button button-primary" href="%3$s">%4$s</a></p></div>',
			esc_html__( 'MATECH theme: the MATECH Core plugin is not active.', 'matech' ),
			esc_html__( 'It is required to manage Projects, Partners and Products and to receive Request a Quote inquiries. Until it is active, the Contact page shows the phone number and email address instead of the form.', 'matech' ),
			esc_url( admin_url( 'plugins.php' ) ),
			esc_html__( 'Go to Plugins', 'matech' )
		);
	}
}
add_action( 'admin_notices', 'matech_admin_notices' );
