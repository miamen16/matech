<?php
/**
 * Button component. Renders <a> when a URL is given, otherwise <button>.
 *
 * @package Matech
 *
 * @param array $args {
 *     @type string $label         Visible text. Required.
 *     @type string $url           Link target. Empty renders a <button>.
 *     @type string $variant       accent | primary | secondary | outline | light | link. Default primary.
 *                                 (See DESIGN-SYSTEM.md for when to use each.)
 *     @type string $size          small | medium | large. Default medium.
 *     @type string $icon          Optional icon id (see assets/icons/sprite.svg).
 *     @type string $icon_position start | end. Default end.
 *     @type bool   $icon_only     Square icon button; label becomes screen-reader text.
 *     @type bool   $block         Full width. Default false.
 *     @type bool   $new_tab       Open link in a new tab. Default false.
 *     @type string $type          button | submit (for <button>). Default button.
 *     @type string $class         Extra CSS classes.
 *     @type array  $attributes    Extra HTML attributes (e.g. data-*).
 * }
 */

defined( 'ABSPATH' ) || exit;

$button = wp_parse_args(
	$args,
	array(
		'label'         => '',
		'url'           => '',
		'variant'       => 'primary',
		'size'          => 'medium',
		'icon'          => '',
		'icon_position' => 'end',
		'icon_only'     => false,
		'block'         => false,
		'new_tab'       => false,
		'type'          => 'button',
		'class'         => '',
		'attributes'    => array(),
	)
);

if ( '' === (string) $button['label'] ) {
	return;
}

$variants = array( 'accent', 'primary', 'secondary', 'outline', 'light', 'link' );
$sizes    = array( 'small', 'medium', 'large' );
$variant  = 'ghost' === $button['variant'] ? 'link' : $button['variant']; // Stage 3 alias.
$variant  = in_array( $variant, $variants, true ) ? $variant : 'primary';
$size     = in_array( $button['size'], $sizes, true ) ? $button['size'] : 'medium';

$classes = array( 'c-button', 'c-button--' . $variant );
if ( 'medium' !== $size ) {
	$classes[] = 'c-button--' . $size;
}
if ( $button['icon_only'] && $button['icon'] ) {
	$classes[] = 'c-button--icon';
}
if ( $button['block'] ) {
	$classes[] = 'c-button--block';
}
if ( $button['class'] ) {
	$classes[] = $button['class'];
}

$attributes          = (array) $button['attributes'];
$attributes['class'] = implode( ' ', array_map( 'sanitize_html_class', explode( ' ', implode( ' ', $classes ) ) ) );

if ( $button['url'] ) {
	$element            = 'a';
	$attributes['href'] = esc_url( $button['url'] );
	if ( $button['new_tab'] ) {
		$attributes['target'] = '_blank';
		$attributes['rel']    = 'noopener noreferrer';
	}
} else {
	$element            = 'button';
	$attributes['type'] = 'submit' === $button['type'] ? 'submit' : 'button';
}

$icon = $button['icon'] ? matech_get_icon( $button['icon'] ) : '';
$text = sprintf(
	'<span class="%1$s">%2$s</span>',
	( $button['icon_only'] && $icon ) ? 'screen-reader-text' : 'c-button__label',
	esc_html( $button['label'] )
);

if ( $button['new_tab'] ) {
	$text .= '<span class="screen-reader-text">' . esc_html__( '(opens in a new tab)', 'matech' ) . '</span>';
}

$inner = 'start' === $button['icon_position'] ? $icon . $text : $text . $icon;

printf(
	'<%1$s%2$s>%3$s</%1$s>',
	tag_escape( $element ),
	matech_html_attributes( $attributes ), // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Escaped in matech_html_attributes().
	wp_kses( $inner, array_merge( matech_icon_kses(), array( 'span' => array( 'class' => true ) ) ) )
);
