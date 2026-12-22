<?php
/**
 * Customizer: "MATECH Site Settings" and "MATECH Homepage" panels.
 *
 * Editable content without a plugin. Every setting is a theme_mod read
 * through matech_theme_option(), so the matech-core plugin can take over
 * later without template changes. Modules add fields through the
 * "matech_customizer_fields" filter (see inc/home.php).
 *
 * @package Matech
 */

defined( 'ABSPATH' ) || exit;

/**
 * Panels and their sections.
 *
 * @return array<string, array{title: string, priority: int, sections: array<string, string>}>
 */
function matech_customizer_panels() {
	return array(
		'matech' => array(
			'title'    => __( 'MATECH Site Settings', 'matech' ),
			'priority' => 30,
			'sections' => array(
				'matech_header'   => __( 'Header', 'matech' ),
				'matech_contact'  => __( 'Contact details', 'matech' ),
				'matech_company'  => __( 'Company facts (team & equipment)', 'matech' ),
				'matech_partners' => __( 'Partners', 'matech' ),
				'matech_projects' => __( 'Projects & clients', 'matech' ),
				'matech_social'   => __( 'Social media', 'matech' ),
				'matech_cta'      => __( 'Quote call-to-action', 'matech' ),
				'matech_footer'   => __( 'Footer', 'matech' ),
			),
		),
	);
}

/**
 * Setting definitions: key => [ section, label, control type, description ].
 *
 * @return array<string, array{0: string, 1: string, 2: string, 3?: string}>
 */
function matech_customizer_fields() {
	$fields = array(
		'company.intro'         => array( 'matech_footer', __( 'Company introduction', 'matech' ), 'textarea', __( 'Shown in the footer under the logo.', 'matech' ) ),
		'footer.logo_light'     => array( 'matech_footer', __( 'Light logo (for the dark footer)', 'matech' ), 'media', __( 'White or light version of the logo for the navy footer. If empty, the MATECH wordmark is shown. The header logo is set in Site Identity.', 'matech' ) ),
		'footer.copyright'      => array( 'matech_footer', __( 'Copyright text', 'matech' ), 'text', __( '{year} is replaced with the current year.', 'matech' ) ),

		'contact.phone'         => array( 'matech_contact', __( 'Phone', 'matech' ), 'text' ),
		'contact.email'         => array( 'matech_contact', __( 'Email', 'matech' ), 'email' ),
		'contact.address'       => array( 'matech_contact', __( 'Full address', 'matech' ), 'textarea', __( 'Used on the Contact page and in structured data.', 'matech' ) ),
		'contact.address_short' => array( 'matech_contact', __( 'Short address', 'matech' ), 'text', __( 'Shown in the header top bar and footer.', 'matech' ) ),
		'contact.map_url'       => array( 'matech_contact', __( 'Map / directions link', 'matech' ), 'url' ),

		'social.linkedin'       => array( 'matech_social', 'LinkedIn', 'url' ),
		'social.facebook'       => array( 'matech_social', 'Facebook', 'url' ),
		'social.instagram'      => array( 'matech_social', 'Instagram', 'url' ),
		'social.x'              => array( 'matech_social', 'X (Twitter)', 'url' ),
		'social.youtube'        => array( 'matech_social', 'YouTube', 'url' ),
		'social.whatsapp'       => array( 'matech_social', 'WhatsApp', 'url', __( 'Use a wa.me link, e.g. https://wa.me/201020111267', 'matech' ) ),

		'header.topbar'         => array( 'matech_header', __( 'Show the top contact bar (desktop)', 'matech' ), 'checkbox' ),
		'cta.button'            => array( 'matech_header', __( 'Quote button label', 'matech' ), 'text' ),
		'quote.path'            => array( 'matech_header', __( 'Quote page path', 'matech' ), 'text', __( 'Relative path of the page holding the quote form, e.g. /contact-us/', 'matech' ) ),

		'cta.title'             => array( 'matech_cta', __( 'Title', 'matech' ), 'text' ),
		'cta.text'              => array( 'matech_cta', __( 'Text', 'matech' ), 'textarea' ),
	);

	/**
	 * Filters the Customizer field definitions.
	 *
	 * @param array $fields key => [ section, label, type, description ].
	 */
	return (array) apply_filters( 'matech_customizer_fields', $fields );
}

/**
 * Sanitizes a value according to its control type.
 *
 * @param mixed  $value Raw value.
 * @param string $type  Control type.
 * @return mixed
 */
function matech_customizer_sanitize( $value, $type ) {
	switch ( $type ) {
		case 'checkbox':
			return (bool) $value;
		case 'email':
			return sanitize_email( $value );
		case 'url':
			return esc_url_raw( (string) $value, array( 'http', 'https' ) );
		case 'media':
		case 'number':
			return absint( $value );
		case 'textarea':
			return sanitize_textarea_field( $value );
		default:
			return sanitize_text_field( $value );
	}
}

/**
 * Registers panels, sections, settings and controls.
 *
 * @param WP_Customize_Manager $wp_customize Customizer manager.
 * @return void
 */
function matech_customize_register( $wp_customize ) {
	$fields = matech_customizer_fields();
	$used   = array_flip( array_column( $fields, 0 ) );

	// Only sections that still have settings (with the matech-core plugin,
	// all of them live in MATECH Settings and the panel is not shown).
	foreach ( matech_customizer_panels() as $panel_id => $panel ) {
		$sections = array_intersect_key( $panel['sections'], $used );

		if ( ! $sections ) {
			continue;
		}

		$wp_customize->add_panel(
			$panel_id,
			array(
				'title'    => $panel['title'],
				'priority' => $panel['priority'],
			)
		);

		foreach ( $sections as $section_id => $title ) {
			$wp_customize->add_section(
				$section_id,
				array(
					'title' => $title,
					'panel' => $panel_id,
				)
			);
		}
	}

	$defaults = matech_theme_defaults();

	foreach ( $fields as $key => $field ) {
		$setting = matech_theme_mod_name( $key );
		$type    = $field[2];

		$wp_customize->add_setting(
			$setting,
			array(
				'default'           => $defaults[ $key ] ?? '',
				'capability'        => 'edit_theme_options',
				'sanitize_callback' => static function ( $value ) use ( $type ) {
					return matech_customizer_sanitize( $value, $type );
				},
			)
		);

		$control = array(
			'label'       => $field[1],
			'description' => $field[3] ?? '',
			'section'     => $field[0],
		);

		if ( 'media' === $type ) {
			$wp_customize->add_control(
				new WP_Customize_Media_Control(
					$wp_customize,
					$setting,
					$control + array( 'mime_type' => 'image' )
				)
			);
		} else {
			$wp_customize->add_control( $setting, $control + array( 'type' => $type ) );
		}
	}
}
add_action( 'customize_register', 'matech_customize_register' );
