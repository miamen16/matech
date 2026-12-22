<?php
/**
 * MATECH Communication theme bootstrap.
 *
 * This file only defines constants and loads the modules in /inc.
 * Each module hooks itself into WordPress; no logic lives here.
 *
 * @package Matech
 */

defined( 'ABSPATH' ) || exit;

define( 'MATECH_THEME_VERSION', '1.0.0' );
define( 'MATECH_THEME_DIR', get_template_directory() );
define( 'MATECH_THEME_URI', get_template_directory_uri() );

/**
 * Theme modules, loaded in order.
 *
 * - compat:             defaults + fallbacks when matech-core plugin is inactive.
 * - setup:              theme supports, menus, text domain.
 * - image-sizes:        registered image sizes.
 * - enqueue:            front-end assets.
 * - editor:             block editor configuration.
 * - performance:        head cleanup, font preload.
 * - template-tags:      output helpers used in templates.
 * - template-functions: filters that adjust core output.
 * - breadcrumbs:        breadcrumb trail builder (fallback until matech-core).
 * - nav:                accessible menu walker, menu-item fields (mega, icon,
 *                       highlight), default menus from the sitemap.
 * - customizer:         "MATECH Site Settings" (contact, social, header, footer).
 * - page-fields:        "Page content" box framework for page templates.
 * - data:               company data getters (domains, partners, clients…).
 * - page-content:       editable fields + defaults per page template.
 * - home:               homepage sections and texts.
 * - pages:              creates the sitemap pages; internal-page assets.
 * (The quote form handler lives in the matech-core plugin.)
 * - design-system:      internal living style guide (access, noindex, assets).
 */
$matech_modules = array(
	'inc/compat.php',
	'inc/setup.php',
	'inc/image-sizes.php',
	'inc/enqueue.php',
	'inc/editor.php',
	'inc/performance.php',
	'inc/template-tags.php',
	'inc/template-functions.php',
	'inc/breadcrumbs.php',
	'inc/seo.php',
	'inc/blocks.php',
	'inc/page-fields.php',
	'inc/data.php',
	'inc/page-content.php',
	'inc/nav/class-matech-nav-walker.php',
	'inc/nav/menu-fields.php',
	'inc/nav/default-menus.php',
	'inc/customizer.php',
	'inc/home.php',
	'inc/pages.php',
	'inc/pages-migrate.php',
	'inc/design-system.php',
);

foreach ( $matech_modules as $matech_module ) {
	require_once MATECH_THEME_DIR . '/' . $matech_module;
}

unset( $matech_modules, $matech_module );
