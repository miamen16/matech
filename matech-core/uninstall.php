<?php
/**
 * Uninstall: removes plugin options only. Projects, partners, products and
 * inquiries are content and are kept, so reinstalling restores everything.
 *
 * @package MatechCore
 */

defined( 'WP_UNINSTALL_PLUGIN' ) || exit;

delete_option( 'matech_core_settings' );
delete_option( 'matech_core_seeded' );
delete_option( 'matech_core_mail_failed' );
wp_clear_scheduled_hook( 'matech_core_inquiry_retention' );
