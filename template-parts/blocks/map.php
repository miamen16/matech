<?php
/**
 * Block: Map (matech/map) — click-to-load map of the address in MATECH
 * Settings.
 *
 * @package Matech
 *
 * @param array $args { attributes, content, block }.
 */

defined( 'ABSPATH' ) || exit;

matech_enqueue_entry_script( 'matech-contact', 'contact' );
get_template_part( 'template-parts/contact/map', null, array( 'title' => wp_strip_all_tags( (string) ( $args['attributes']['title'] ?? '' ) ) ) );
