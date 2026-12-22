<?php
/**
 * Logo grid for partners and clients. Falls back to the name as text
 * when an item has no logo, so lists remain complete before logos are
 * uploaded.
 *
 * @package Matech
 *
 * @param array $args {
 *     @type array  $items   List of [ 'name' => string, 'logo_id' => int, 'url' => string, 'note' => string ].
 *     @type string $variant default | compact (strip). Default default.
 * }
 */

defined( 'ABSPATH' ) || exit;

$grid = wp_parse_args(
	$args,
	array(
		'items'   => array(),
		'variant' => 'default',
	)
);

if ( empty( $grid['items'] ) || ! is_array( $grid['items'] ) ) {
	return;
}

$variant = 'compact' === $grid['variant'] ? 'compact' : 'default';
?>
<ul class="c-logo-grid c-logo-grid--<?php echo esc_attr( $variant ); ?>">
	<?php foreach ( $grid['items'] as $item ) : ?>
		<?php
		$name    = isset( $item['name'] ) ? (string) $item['name'] : '';
		$logo_id = isset( $item['logo_id'] ) ? absint( $item['logo_id'] ) : 0;
		$url     = isset( $item['url'] ) ? (string) $item['url'] : '';
		$note    = isset( $item['note'] ) ? (string) $item['note'] : '';

		if ( '' === $name ) {
			continue;
		}

		$visual = $logo_id
			? wp_get_attachment_image(
				$logo_id,
				'matech-logo',
				false,
				array(
					'class'   => 'c-logo-grid__logo',
					'alt'     => $name,
					'loading' => 'lazy',
				)
			)
			: '<span class="c-logo-grid__name">' . esc_html( $name ) . '</span>';
		?>
		<li class="c-logo-grid__item">
			<?php if ( $url ) : ?>
				<a class="c-logo-grid__link" href="<?php echo esc_url( $url ); ?>">
					<?php echo $visual; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Core-escaped <img> or esc_html() text built above. ?>
				</a>
			<?php else : ?>
				<?php echo $visual; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Core-escaped <img> or esc_html() text built above. ?>
			<?php endif; ?>

			<?php if ( $note ) : ?>
				<span class="c-logo-grid__note"><?php echo esc_html( $note ); ?></span>
			<?php endif; ?>
		</li>
	<?php endforeach; ?>
</ul>
