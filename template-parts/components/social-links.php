<?php
/**
 * Social media icon links. Renders nothing until at least one profile URL
 * is set (Customizer → MATECH Site Settings → Social media).
 *
 * @package Matech
 *
 * @param array $args {
 *     @type string $class Extra CSS classes (e.g. size/context modifiers).
 * }
 */

defined( 'ABSPATH' ) || exit;

$links = matech_get_social_links();

if ( empty( $links ) ) {
	return;
}

$list_class = trim( 'c-social ' . ( $args['class'] ?? '' ) );
?>
<ul class="<?php echo esc_attr( $list_class ); ?>">
	<?php foreach ( $links as $social ) : ?>
		<li>
			<a class="c-social__link" href="<?php echo esc_url( $social['url'] ); ?>" target="_blank" rel="noopener noreferrer me">
				<?php matech_icon( 'social-' . $social['network'] ); ?>
				<span class="screen-reader-text">
					<?php
					echo esc_html(
						sprintf(
							/* translators: %s: social network name. */
							__( 'MATECH on %s (opens in a new tab)', 'matech' ),
							$social['label']
						)
					);
					?>
				</span>
			</a>
		</li>
	<?php endforeach; ?>
</ul>
