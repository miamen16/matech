<?php
/**
 * Empty state: message with an optional action and search form.
 *
 * @package Matech
 *
 * @param array $args {
 *     @type string $title        Heading. Required.
 *     @type string $text         Supporting text.
 *     @type string $action_label Button label.
 *     @type string $action_url   Button URL.
 *     @type bool   $show_search  Show the search form. Default false.
 * }
 */

defined( 'ABSPATH' ) || exit;

$empty = wp_parse_args(
	$args,
	array(
		'title'        => '',
		'text'         => '',
		'action_label' => '',
		'action_url'   => '',
		'show_search'  => false,
	)
);

if ( '' === (string) $empty['title'] ) {
	return;
}
?>
<div class="c-empty-state">
	<h2 class="c-empty-state__title"><?php echo esc_html( $empty['title'] ); ?></h2>

	<?php if ( $empty['text'] ) : ?>
		<p class="c-empty-state__text"><?php echo esc_html( $empty['text'] ); ?></p>
	<?php endif; ?>

	<?php if ( $empty['show_search'] ) : ?>
		<div class="c-empty-state__search"><?php get_search_form(); ?></div>
	<?php endif; ?>

	<?php
	if ( $empty['action_label'] && $empty['action_url'] ) {
		matech_component(
			'button',
			array(
				'label'   => $empty['action_label'],
				'url'     => $empty['action_url'],
				'variant' => 'outline',
			)
		);
	}
	?>
</div>
