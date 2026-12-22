<?php
/**
 * Block: Call to action (matech/cta). Uses the global texts from MATECH
 * Settings unless the block has its own.
 *
 * @package Matech
 *
 * @param array $args { attributes, content, block }.
 */

defined( 'ABSPATH' ) || exit;

$attrs   = (array) ( $args['attributes'] ?? array() );
$eyebrow = trim( wp_strip_all_tags( (string) ( $attrs['eyebrow'] ?? '' ) ) );
$cta     = array(
	'solution'   => sanitize_title( (string) ( $attrs['solution'] ?? '' ) ),
	'show_phone' => ! empty( $attrs['showPhone'] ),
);

// Own eyebrow, or none for custom texts; global texts keep the global eyebrow.
if ( '' !== $eyebrow || empty( $attrs['useGlobal'] ) ) {
	$cta['eyebrow'] = $eyebrow;
}

// Global texts, with an optional title for this page (e.g. "Request a
// quote for {title}").
if ( ! empty( $attrs['useGlobal'] ) && '' !== trim( (string) ( $attrs['title'] ?? '' ) ) ) {
	$cta['title'] = wp_strip_all_tags( (string) $attrs['title'] );
}

if ( empty( $attrs['useGlobal'] ) ) {
	$cta['title']  = wp_strip_all_tags( (string) ( $attrs['title'] ?? '' ) );
	$cta['text']   = wp_strip_all_tags( (string) ( $attrs['text'] ?? '' ) );
	$cta['button'] = trim( (string) ( $attrs['buttonLabel'] ?? '' ) );
	$cta['url']    = trim( (string) ( $attrs['buttonUrl'] ?? '' ) );

	if ( '' === $cta['button'] ) {
		unset( $cta['button'] );
	}
}

get_template_part( 'template-parts/global/cta-quote', null, $cta );
