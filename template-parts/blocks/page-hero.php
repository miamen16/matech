<?php
/**
 * Block: Page hero (matech/page-hero) — opening banner of an inner page,
 * rendered with the theme's page-hero component.
 *
 * Title: typed title, else the page title. Introduction: typed text, else
 * the page excerpt, else a solution domain's "Core focus".
 *
 * @package Matech
 *
 * @param array $args { attributes, content, block }.
 */

defined( 'ABSPATH' ) || exit;

$attrs   = (array) ( $args['attributes'] ?? array() );
$page_id = function_exists( 'matech_core_current_page_id' ) ? matech_core_current_page_id() : (int) get_the_ID();

$hero_title = trim( wp_strip_all_tags( (string) ( $attrs['title'] ?? '' ) ) );
if ( '' === $hero_title && $page_id ) {
	$hero_title = get_the_title( $page_id );
}

$intro = trim( (string) ( $attrs['intro'] ?? '' ) );
if ( '' === $intro && $page_id ) {
	$intro = has_excerpt( $page_id ) ? (string) get_the_excerpt( $page_id ) : '';
	if ( '' === $intro && get_page_template_slug( $page_id ) === matech_page_templates()['domain'] ) {
		$intro = matech_page_field( 'core_focus', $page_id );
	}
}

// Buttons.
$actions       = array();
$primary_label = trim( (string) ( $attrs['primaryLabel'] ?? '' ) );
$primary_url   = trim( (string) ( $attrs['primaryUrl'] ?? '' ) );
$primary_label = '' !== $primary_label ? $primary_label : ( ! empty( $attrs['primaryQuote'] ) ? (string) matech_theme_option( 'cta.button' ) : '' );
if ( '' === $primary_url && ! empty( $attrs['primaryQuote'] ) ) {
	$primary_url = matech_get_quote_url( sanitize_title( (string) ( $attrs['primarySolution'] ?? '' ) ) );
}
if ( $primary_label && $primary_url ) {
	$actions[] = array(
		'label'   => $primary_label,
		'url'     => $primary_url,
		'variant' => 'accent',
		'icon'    => 'arrow-right',
	);
}
$secondary_label = trim( (string) ( $attrs['secondaryLabel'] ?? '' ) );
$secondary_url   = trim( (string) ( $attrs['secondaryUrl'] ?? '' ) );
if ( $secondary_label && $secondary_url ) {
	$actions[] = array(
		'label'   => $secondary_label,
		'url'     => $secondary_url,
		'variant' => 'outline',
	);
}

// Background photo: the page's featured image.
$image_id = 'featured' === ( $attrs['background'] ?? 'pattern' ) && $page_id ? (int) get_post_thumbnail_id( $page_id ) : 0;

// Optional icon panel on the right (hidden when a photo is used).
$visual = array();
$panel  = $attrs['panel'] ?? 'none';
if ( ! $image_id && 'domain' === $panel && $page_id ) {
	$chips  = matech_page_lines( 'components', $page_id );
	$visual = array(
		'part' => 'template-parts/components/visual-panel',
		'args' => array(
			'icon'    => sanitize_key( matech_page_field( 'card_icon', $page_id ) ),
			'chips'   => $chips,
			/* translators: 1: domain name, 2: number of components. */
			'caption' => sprintf( __( '%1$s · %2$d components', 'matech' ), $hero_title, count( $chips ) ),
		),
	);
} elseif ( ! $image_id && 'services' === $panel ) {
	$visual = array(
		'part' => 'template-parts/components/visual-panel',
		'args' => array(
			'icon'    => sanitize_key( (string) ( $attrs['panelIcon'] ?? '' ) ) ? sanitize_key( (string) $attrs['panelIcon'] ) : 'tools',
			'chips'   => wp_list_pluck( matech_get_services(), 'title' ),
			'caption' => wp_strip_all_tags( (string) ( $attrs['panelCaption'] ?? '' ) ),
		),
	);
} elseif ( ! $image_id && 'lines' === $panel ) {
	$visual = array(
		'part' => 'template-parts/components/visual-panel',
		'args' => array(
			'icon'    => sanitize_key( (string) ( $attrs['panelIcon'] ?? '' ) ) ? sanitize_key( (string) $attrs['panelIcon'] ) : 'layers',
			'chips'   => matech_split_lines( (string) ( $attrs['panelLines'] ?? '' ) ),
			'caption' => wp_strip_all_tags( (string) ( $attrs['panelCaption'] ?? '' ) ),
		),
	);
}

get_template_part(
	'template-parts/global/page-hero',
	null,
	array(
		'eyebrow'          => wp_strip_all_tags( (string) ( $attrs['eyebrow'] ?? '' ) ),
		'title'            => $hero_title,
		'intro'            => $intro,
		'image_id'         => $image_id,
		'actions'          => $actions,
		'visual'           => $visual,
		'show_breadcrumbs' => ! empty( $attrs['showBreadcrumbs'] ),
		'pattern'          => 'none' !== ( $attrs['background'] ?? 'pattern' ),
	)
);
