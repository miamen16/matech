<?php
/**
 * Filters that adjust WordPress core output for this theme.
 *
 * @package Matech
 */

defined( 'ABSPATH' ) || exit;

/**
 * Adds contextual body classes.
 *
 * @param string[] $classes Body classes.
 * @return string[]
 */
function matech_body_classes( $classes ) {
	if ( is_page() ) {
		$classes[] = 'page-' . sanitize_html_class( get_post_field( 'post_name', get_queried_object_id() ) );
	}

	if ( ! is_front_page() ) {
		$classes[] = 'is-inner-page';
	}

	return $classes;
}
add_filter( 'body_class', 'matech_body_classes' );

// Archive titles without the "Category:" / "Archives:" prefix.
add_filter( 'get_the_archive_title_prefix', '__return_empty_string' );

/**
 * Shortens auto-generated excerpts for cards.
 *
 * @return int
 */
function matech_excerpt_length() {
	return 24;
}
add_filter( 'excerpt_length', 'matech_excerpt_length' );

/**
 * Replaces the default "[...]" excerpt suffix.
 *
 * @return string
 */
function matech_excerpt_more() {
	return '&hellip;';
}
add_filter( 'excerpt_more', 'matech_excerpt_more' );

/**
 * Fallback for the primary menu when no menu is assigned.
 *
 * Visitors see nothing; administrators see a link to assign one.
 *
 * @return void
 */
function matech_primary_menu_fallback() {
	if ( ! current_user_can( 'edit_theme_options' ) ) {
		return;
	}

	printf(
		'<ul class="c-nav__menu"><li class="c-nav__item"><a class="c-nav__link" href="%1$s">%2$s</a></li></ul>',
		esc_url( admin_url( 'nav-menus.php?action=locations' ) ),
		esc_html__( 'Assign a primary menu', 'matech' )
	);
}

/**
 * Adds the BEM link class to primary-menu links.
 *
 * @param array<string, string> $atts Link attributes.
 * @param WP_Post               $item Menu item.
 * @param stdClass              $args wp_nav_menu() arguments.
 * @param int                   $depth Item depth.
 * @return array<string, string>
 */
function matech_nav_link_attributes( $atts, $item, $args, $depth ) {
	if ( isset( $args->walker ) && $args->walker instanceof Matech_Nav_Walker ) {
		$atts['class'] = 0 === $depth ? 'c-nav__link' : 'c-nav__sublink';

		if ( $args->walker->is_mega_child( $depth ) ) {
			$atts['class'] .= ' c-mega__link';
		}
	}

	return $atts;
}
add_filter( 'nav_menu_link_attributes', 'matech_nav_link_attributes', 10, 4 );

/**
 * Mega-panel links: icon tile + title + description.
 *
 * @param string   $title Item title (already filtered by core).
 * @param WP_Post  $item  Menu item.
 * @param stdClass $args  wp_nav_menu() arguments.
 * @param int      $depth Item depth.
 * @return string
 */
function matech_nav_item_title( $title, $item, $args, $depth ) {
	if ( ! isset( $args->walker ) || ! $args->walker instanceof Matech_Nav_Walker || ! $args->walker->is_mega_child( $depth ) ) {
		return $title;
	}

	$icon        = matech_menu_item_icon( (int) $item->ID );
	$description = isset( $item->description ) ? trim( (string) $item->description ) : '';

	$html = '';
	if ( $icon ) {
		$html .= '<span class="c-mega__icon">' . matech_get_icon( $icon ) . '</span>';
	}

	$html .= '<span class="c-mega__text"><span class="c-mega__title">' . $title . '</span>';
	if ( '' !== $description ) {
		$html .= '<span class="c-mega__desc">' . esc_html( $description ) . '</span>';
	}
	$html .= '</span>';

	return $html;
}
add_filter( 'nav_menu_item_title', 'matech_nav_item_title', 10, 4 );
