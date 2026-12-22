<?php
/**
 * Template tags: small output helpers used across templates.
 *
 * Functions prefixed "matech_get_" return a string; the others echo.
 * All returned markup is already escaped.
 *
 * @package Matech
 */

defined( 'ABSPATH' ) || exit;

/**
 * Loads a component template part with arguments.
 *
 * @param string               $name Component file name in template-parts/components.
 * @param array<string, mixed> $args Arguments passed to the part as $args.
 * @return void
 */
function matech_component( $name, $args = array() ) {
	// Slug check, not sanitize_file_name(): that rewrites names equal to a
	// known file extension (e.g. "pages" → "unnamed-file.pages").
	if ( ! preg_match( '/^[a-z0-9-]+$/', (string) $name ) ) {
		return;
	}

	get_template_part( 'template-parts/components/' . $name, null, $args );
}

/**
 * Inline HTML allowed in editable titles and short texts (block rich text):
 * bold, italic, line breaks, links and the gold highlight span.
 *
 * @return array<string, array<string, bool>>
 */
function matech_inline_kses() {
	return array(
		'span'   => array( 'class' => true ),
		'strong' => array(),
		'em'     => array(),
		'br'     => array(),
		'a'      => array(
			'href'   => true,
			'target' => true,
			'rel'    => true,
		),
	);
}

/**
 * Alt text for an informative image: the attachment's own alt text (set in
 * the Media Library), else a fallback such as the product or project name.
 *
 * @param int    $attachment_id Attachment ID.
 * @param string $fallback      Text used when the attachment has no alt.
 * @return string Plain text (escaped on output by wp_get_attachment_image()).
 */
function matech_image_alt( $attachment_id, $fallback = '' ) {
	$alt = trim( wp_strip_all_tags( (string) get_post_meta( (int) $attachment_id, '_wp_attachment_image_alt', true ) ) );

	return '' !== $alt ? $alt : wp_strip_all_tags( (string) $fallback );
}

/**
 * Returns an inline SVG icon that references the sprite printed in the body.
 *
 * Decorative by default (aria-hidden). Pass a label to expose it to
 * assistive technology.
 *
 * @param string $name  Icon id without the "icon-" prefix, e.g. 'phone'.
 * @param string $label Optional accessible label.
 * @param string $extra_class Optional extra CSS classes.
 * @return string
 */
function matech_get_icon( $name, $label = '', $extra_class = '' ) {
	$name    = sanitize_key( $name );
	$classes = trim( 'c-icon c-icon--' . $name . ' ' . $extra_class );

	$a11y = '' === $label
		? 'aria-hidden="true" focusable="false"'
		: sprintf( 'role="img" aria-label="%s"', esc_attr( $label ) );

	return sprintf(
		'<svg class="%1$s" %2$s><use href="#icon-%3$s"></use></svg>',
		esc_attr( $classes ),
		$a11y,
		esc_attr( $name )
	);
}

/**
 * Echoes an icon. See matech_get_icon().
 *
 * @param string $name  Icon id.
 * @param string $label Optional accessible label.
 * @param string $extra_class Optional extra CSS classes.
 * @return void
 */
function matech_icon( $name, $label = '', $extra_class = '' ) {
	echo matech_get_icon( $name, $label, $extra_class ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Escaped in matech_get_icon().
}

/**
 * Allowed markup for strings that contain theme icons.
 *
 * @return array<string, array<string, bool>>
 */
function matech_icon_kses() {
	return array(
		'svg' => array(
			'class'       => true,
			'aria-hidden' => true,
			'aria-label'  => true,
			'role'        => true,
			'focusable'   => true,
		),
		'use' => array(
			'href' => true,
		),
	);
}

/**
 * Prints the SVG icon sprite once, at the top of <body>.
 *
 * Inlining avoids cross-origin issues with external sprites on CDNs.
 *
 * @return void
 */
function matech_print_icon_sprite() {
	$sprite = MATECH_THEME_DIR . '/assets/icons/sprite.svg';

	if ( is_readable( $sprite ) ) {
		// phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped, WordPress.WP.AlternativeFunctions.file_get_contents_file_get_contents -- Trusted static file shipped with the theme.
		echo file_get_contents( $sprite );
	}
}
add_action( 'wp_body_open', 'matech_print_icon_sprite' );

/**
 * Prints the site logo.
 *
 * Header: the Customizer logo (Site Identity), else the MATECH wordmark.
 * Footer: the light logo setting, else the wordmark (a dark logo would
 * disappear on the navy footer).
 *
 * @param string $context 'header' | 'footer'.
 * @return void
 */
function matech_site_branding( $context = 'header' ) {
	$home  = home_url( '/' );
	$label = sprintf(
		/* translators: %s: company name. */
		__( '%s — home', 'matech' ),
		(string) matech_theme_option( 'company.name' )
	);

	if ( 'footer' === $context ) {
		$light_logo = absint( matech_theme_option( 'footer.logo_light' ) );

		if ( $light_logo ) {
			printf(
				'<a class="c-brand__logo-link" href="%1$s" rel="home">%2$s</a>',
				esc_url( $home ),
				wp_get_attachment_image(
					$light_logo,
					'medium',
					false,
					array(
						'class' => 'c-brand__logo',
						'alt'   => $label,
					)
				)
			);
			return;
		}
	} elseif ( has_custom_logo() ) {
		the_custom_logo();
		return;
	}

	// The accessible name starts with the visible text (WCAG 2.5.3 Label in
	// Name); "home" is added for screen readers only.
	printf(
		'<a class="c-brand__wordmark" href="%1$s" rel="home"><span class="c-brand__mark">MATECH</span> <span class="c-brand__sub">communication</span><span class="screen-reader-text"> — %2$s</span></a>',
		esc_url( $home ),
		esc_html__( 'home', 'matech' )
	);
}

/**
 * Social profiles that have a URL set, in display order.
 *
 * @return array<int, array{network: string, label: string, url: string}>
 */
function matech_get_social_links() {
	$networks = array(
		'linkedin'  => 'LinkedIn',
		'facebook'  => 'Facebook',
		'instagram' => 'Instagram',
		'x'         => 'X',
		'youtube'   => 'YouTube',
		'whatsapp'  => 'WhatsApp',
	);

	$links = array();

	foreach ( $networks as $network => $label ) {
		$url = (string) matech_theme_option( 'social.' . $network );

		if ( '' !== $url ) {
			$links[] = array(
				'network' => $network,
				'label'   => $label,
				'url'     => $url,
			);
		}
	}

	return $links;
}

/**
 * Formats the copyright line, replacing {year}.
 *
 * The line may contain links (e.g. the designer credit); the result is
 * filtered to links and simple emphasis, so it is safe to print.
 *
 * @return string Safe HTML.
 */
function matech_get_copyright() {
	$allowed = array(
		'a'      => array(
			'href'   => true,
			'rel'    => true,
			'target' => true,
			'title'  => true,
		),
		'strong' => array(),
		'em'     => array(),
	);

	return wp_kses( str_replace( '{year}', wp_date( 'Y' ), (string) matech_theme_option( 'footer.copyright' ) ), $allowed );
}

/**
 * Builds a tel: link target from a display phone number.
 *
 * @param string $phone Phone number as displayed.
 * @return string
 */
function matech_get_phone_href( $phone ) {
	return 'tel:' . preg_replace( '/[^0-9+]/', '', (string) $phone );
}

/**
 * Returns the Request a Quote URL, optionally pre-selecting a solution.
 *
 * @param string $solution Optional solution slug for the form selector.
 * @return string Unescaped URL.
 */
function matech_get_quote_url( $solution = '' ) {
	$url = home_url( (string) matech_theme_option( 'quote.path', '/contact-us/' ) );

	if ( '' !== $solution ) {
		$url = add_query_arg( 'solution', sanitize_title( $solution ), $url );
	}

	return $url . '#quote';
}

/**
 * Normalises an array of HTML attributes into a string.
 *
 * Keys are sanitised; values are escaped. Boolean true outputs the bare
 * attribute; false/null skips it.
 *
 * @param array<string, scalar|null> $attributes Attributes.
 * @return string
 */
function matech_html_attributes( $attributes ) {
	$html = '';

	foreach ( $attributes as $key => $value ) {
		$key = preg_replace( '/[^a-z0-9_\-:]/', '', strtolower( (string) $key ) );

		if ( '' === $key || null === $value || false === $value ) {
			continue;
		}

		$html .= true === $value
			? ' ' . $key
			: sprintf( ' %s="%s"', $key, esc_attr( (string) $value ) );
	}

	return $html;
}
