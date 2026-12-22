<?php
/**
 * Site header: logo, primary navigation (dynamic WordPress menu),
 * Request a Quote button and the mobile menu toggle.
 *
 * Desktop (≥ 1024px): horizontal menu, dropdowns + Solutions mega panel.
 * Tablet (768–1023px): logo · quote button · hamburger.
 * Mobile (< 768px):    logo · hamburger; quote + contact inside the panel.
 *
 * Without JavaScript the menu renders expanded, so it is always reachable.
 *
 * @package Matech
 */

defined( 'ABSPATH' ) || exit;
?>
<header class="c-site-header" data-site-header>
	<div class="l-container c-site-header__inner">

		<div class="c-brand">
			<?php matech_site_branding( 'header' ); ?>
		</div>

		<button
			type="button"
			class="c-menu-toggle"
			aria-expanded="false"
			aria-controls="primary-navigation"
			data-menu-toggle
		>
			<span class="c-menu-toggle__bars" aria-hidden="true"><span></span><span></span><span></span></span>
			<span class="screen-reader-text" data-menu-toggle-label><?php esc_html_e( 'Open menu', 'matech' ); ?></span>
		</button>

		<nav id="primary-navigation" class="c-nav" aria-label="<?php esc_attr_e( 'Primary', 'matech' ); ?>" data-nav>
			<?php
			wp_nav_menu(
				array(
					'theme_location' => 'primary',
					'container'      => false,
					'menu_class'     => 'c-nav__menu',
					'depth'          => 3,
					'walker'         => new Matech_Nav_Walker(),
					'fallback_cb'    => 'matech_primary_menu_fallback',
					'item_spacing'   => 'discard',
				)
			);

			get_template_part( 'template-parts/global/mobile-nav' );
			?>
		</nav>

		<div class="c-site-header__actions">
			<?php
			matech_component(
				'button',
				array(
					'label'   => matech_theme_option( 'cta.button' ),
					'url'     => matech_get_quote_url(),
					'variant' => 'accent',
					'size'    => 'small',
					'icon'    => 'arrow-right',
					'class'   => 'c-site-header__quote',
				)
			);
			?>
		</div>

	</div>
</header>
