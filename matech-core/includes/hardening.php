<?php
/**
 * Small, safe hardening defaults for the public site.
 *
 * - The REST users list is not public (it reveals login names, which the
 *   theme already hides by redirecting author archives).
 * - Basic security headers on front-end responses.
 *
 * Server-level settings (HTTPS, directory listing, file permissions) are
 * covered in the deployment guide.
 *
 * @package MatechCore
 */

defined( 'ABSPATH' ) || exit;

/**
 * Removes the users endpoints for visitors who are not logged in. The block
 * editor (logged in) keeps full access.
 *
 * @param array<string, mixed> $endpoints REST routes.
 * @return array<string, mixed>
 */
function matech_core_rest_hide_users( $endpoints ) {
	if ( is_user_logged_in() ) {
		return $endpoints;
	}

	foreach ( array_keys( $endpoints ) as $route ) {
		if ( 0 === strpos( $route, '/wp/v2/users' ) ) {
			unset( $endpoints[ $route ] );
		}
	}

	return $endpoints;
}
add_filter( 'rest_endpoints', 'matech_core_rest_hide_users' );

/**
 * Security headers for front-end pages (wp-admin sets its own).
 *
 * @return void
 */
function matech_core_security_headers() {
	if ( headers_sent() ) {
		return;
	}

	header( 'X-Content-Type-Options: nosniff' );
	header( 'Referrer-Policy: strict-origin-when-cross-origin' );
	header( 'X-Frame-Options: SAMEORIGIN' );
	header( 'Permissions-Policy: camera=(), microphone=(), geolocation=(), payment=()' );
}
add_action( 'send_headers', 'matech_core_security_headers' );
