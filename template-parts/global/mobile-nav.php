<?php
/**
 * Bottom of the mobile navigation panel: quote button, direct contact
 * links and social profiles. Hidden on desktop (the header and top bar
 * show the same information there).
 *
 * @package Matech
 */

defined( 'ABSPATH' ) || exit;

$phone = (string) matech_theme_option( 'contact.phone' );
$email = (string) matech_theme_option( 'contact.email' );
?>
<div class="c-nav__extras">
	<?php
	matech_component(
		'button',
		array(
			'label'   => matech_theme_option( 'cta.button' ),
			'url'     => matech_get_quote_url(),
			'variant' => 'accent',
			'icon'    => 'arrow-right',
			'block'   => true,
		)
	);
	?>

	<ul class="c-nav__contact">
		<?php if ( $phone ) : ?>
			<li>
				<a href="<?php echo esc_url( matech_get_phone_href( $phone ) ); ?>">
					<?php matech_icon( 'phone' ); ?>
					<span><?php echo esc_html( $phone ); ?></span>
				</a>
			</li>
		<?php endif; ?>

		<?php if ( $email && is_email( $email ) ) : ?>
			<li>
				<a href="mailto:<?php echo esc_attr( antispambot( $email ) ); ?>">
					<?php matech_icon( 'mail' ); ?>
					<span><?php echo esc_html( antispambot( $email ) ); ?></span>
				</a>
			</li>
		<?php endif; ?>
	</ul>

	<?php get_template_part( 'template-parts/components/social-links' ); ?>
</div>
