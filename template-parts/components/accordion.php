<?php
/**
 * Accordion built on native <details>/<summary>: keyboard and screen
 * reader support with no JavaScript.
 *
 * @package Matech
 *
 * @param array $args {
 *     @type array  $items      List of [ 'title' => string, 'content' => string (HTML allowed) ].
 *     @type bool   $open_first Expand the first item. Default false.
 *     @type string $name       Optional group name: only one item open at a time
 *                              (browsers that support <details name>).
 * }
 */

defined( 'ABSPATH' ) || exit;

$accordion = wp_parse_args(
	$args,
	array(
		'items'      => array(),
		'open_first' => false,
		'name'       => '',
	)
);

if ( empty( $accordion['items'] ) || ! is_array( $accordion['items'] ) ) {
	return;
}
?>
<div class="c-accordion">
	<?php foreach ( $accordion['items'] as $index => $item ) : ?>
		<?php
		if ( empty( $item['title'] ) ) {
			continue;
		}
		?>
		<details
			class="c-accordion__item"
			<?php echo $accordion['name'] ? 'name="' . esc_attr( $accordion['name'] ) . '"' : ''; ?>
			<?php echo ( 0 === $index && $accordion['open_first'] ) ? 'open' : ''; ?>
		>
			<summary class="c-accordion__summary">
				<span class="c-accordion__title"><?php echo esc_html( $item['title'] ); ?></span>
				<?php matech_icon( 'chevron-down', '', 'c-accordion__icon' ); ?>
			</summary>
			<div class="c-accordion__panel">
				<?php echo wp_kses_post( wpautop( $item['content'] ?? '' ) ); ?>
			</div>
		</details>
	<?php endforeach; ?>
</div>
