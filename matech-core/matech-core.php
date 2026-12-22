<?php
/**
 * Plugin Name:       MATECH Core
 * Plugin URI:        https://www.matechmea.com
 * Description:       Content and business logic for the MATECH Communication website: Projects, Partners and Products catalogs, solution taxonomy, and the Request a Quote / inquiry system (storage, routing, notifications).
 * Version:           1.0.0
 * Requires at least: 6.6
 * Tested up to:      7.1
 * Requires PHP:      8.1
 * Author:            MATECH Communication LLC
 * License:           Proprietary
 * Text Domain:       matech-core
 *
 * @package MatechCore
 */

defined( 'ABSPATH' ) || exit;

define( 'MATECH_CORE_VERSION', '1.0.0' );
define( 'MATECH_CORE_FILE', __FILE__ );
define( 'MATECH_CORE_DIR', plugin_dir_path( __FILE__ ) );
define( 'MATECH_CORE_URL', plugin_dir_url( __FILE__ ) );

/**
 * Modules, loaded in order.
 *
 * - helpers:     meta/option helpers, matech_option() for the theme.
 * - post-types:  mt_project, mt_partner, mt_product, mt_inquiry.
 * - taxonomies:  mt_solution (domains → components), mt_project_category.
 * - fields:      meta field framework + field definitions per post type.
 * - api:         read API used by the theme (partners, projects, products).
 * - inquiries:   form handler, storage, notifications, privacy, retention.
 * - settings:    inquiry form settings (rendered in the MATECH Settings Inquiries tab).
 * - site-settings: MATECH Settings dashboard page (company, contact, social, header/footer).
 * - blocks:      MATECH content blocks (registration; markup comes from the theme).
 * - editor:      block editor integration (sidebar fields for projects, products, partners).
 * - admin:       list columns, filters, inquiry inbox, CSV export.
 * - seed:        one-click import of the Sitemap Specification data.
 * - hardening:   private REST users list, front-end security headers.
 */
foreach ( array( 'helpers', 'post-types', 'taxonomies', 'fields', 'api', 'inquiries', 'settings', 'admin', 'seed', 'hardening', 'site-settings', 'clients', 'vendors', 'blocks', 'editor' ) as $matech_core_module ) {
	require_once MATECH_CORE_DIR . 'includes/' . $matech_core_module . '.php';
}
unset( $matech_core_module );

/**
 * Loads translations.
 *
 * @return void
 */
function matech_core_load_textdomain() {
	load_plugin_textdomain( 'matech-core', false, dirname( plugin_basename( __FILE__ ) ) . '/languages' );
}
add_action( 'init', 'matech_core_load_textdomain', 0 );

/**
 * Activation: register content types, refresh permalinks, schedule
 * the inquiry retention job and import the sitemap data once.
 *
 * @return void
 */
function matech_core_activate() {
	matech_core_register_post_types();
	matech_core_register_taxonomies();
	flush_rewrite_rules();

	if ( ! wp_next_scheduled( 'matech_core_inquiry_retention' ) ) {
		wp_schedule_event( time() + HOUR_IN_SECONDS, 'daily', 'matech_core_inquiry_retention' );
	}

	if ( ! get_option( 'matech_core_seeded' ) ) {
		matech_core_seed();
	}
}
register_activation_hook( __FILE__, 'matech_core_activate' );

/**
 * Deactivation: unschedule jobs and refresh permalinks. Content is kept.
 *
 * @return void
 */
function matech_core_deactivate() {
	wp_clear_scheduled_hook( 'matech_core_inquiry_retention' );

	// Drop the plugin's URL rules: unregister first, otherwise the flush
	// keeps /projects/… and /products/… rules that then serve the home page.
	foreach ( array( 'mt_project', 'mt_partner', 'mt_product', 'mt_inquiry' ) as $post_type ) {
		unregister_post_type( $post_type );
	}
	foreach ( array( 'mt_solution', 'mt_project_category' ) as $taxonomy ) {
		unregister_taxonomy( $taxonomy );
	}

	flush_rewrite_rules();
}
register_deactivation_hook( __FILE__, 'matech_core_deactivate' );
