<?php
/**
 * Clients — the company's client portfolio, separate from the technology
 * partners (manufacturers).
 *
 * - mt_client          (no public URL) Name, logo (featured image), note,
 *                      website, display order; Draft = hidden.
 * - mt_client_group    Government & institutional / Enterprise (editable,
 *                      more groups can be added).
 *
 * The client lists that used to be typed in MATECH Settings (one client per
 * line) are converted into clients once; the settings fields are then
 * retired.
 *
 * @package MatechCore
 */

defined( 'ABSPATH' ) || exit;

/**
 * Default client groups (slug => name).
 *
 * @return array<string, string>
 */
function matech_core_client_groups() {
	return array(
		'government' => __( 'Government & institutional', 'matech-core' ),
		'enterprise' => __( 'Enterprise', 'matech-core' ),
	);
}

/**
 * Registers the post type and the group taxonomy.
 *
 * @return void
 */
function matech_core_register_clients() {
	$labels                          = matech_core_labels( __( 'Client', 'matech-core' ), __( 'Clients', 'matech-core' ) );
	$labels['featured_image']        = __( 'Client logo', 'matech-core' );
	$labels['set_featured_image']    = __( 'Set client logo', 'matech-core' );
	$labels['remove_featured_image'] = __( 'Remove client logo', 'matech-core' );

	register_post_type(
		'mt_client',
		array(
			'labels'             => $labels,
			'description'        => __( 'Client portfolio (not the technology partners).', 'matech-core' ),
			'public'             => false,
			'publicly_queryable' => false,
			'show_ui'            => true,
			'show_in_nav_menus'  => false,
			'menu_icon'          => 'dashicons-building',
			'menu_position'      => 22,
			'supports'           => array( 'title', 'thumbnail', 'page-attributes', 'custom-fields' ),
			'show_in_rest'       => true,
		)
	);

	register_taxonomy(
		'mt_client_group',
		array( 'mt_client' ),
		array(
			'labels'            => array(
				'name'          => __( 'Client groups', 'matech-core' ),
				'singular_name' => __( 'Client group', 'matech-core' ),
				'menu_name'     => __( 'Groups', 'matech-core' ),
				'all_items'     => __( 'All groups', 'matech-core' ),
				'edit_item'     => __( 'Edit group', 'matech-core' ),
				'add_new_item'  => __( 'Add group', 'matech-core' ),
			),
			'hierarchical'      => true,
			'public'            => false,
			'show_ui'           => true,
			'show_admin_column' => true,
			'show_in_rest'      => true,
			'query_var'         => false,
			'rewrite'           => false,
		)
	);
}
add_action( 'init', 'matech_core_register_clients' );

/**
 * Client fields in the editor sidebar ("Client details").
 *
 * @param array $groups Field groups keyed by post type.
 * @return array
 */
function matech_core_client_fields( $groups ) {
	$groups['mt_client'] = array(
		'title'  => __( 'Client details', 'matech-core' ),
		'fields' => array(
			'note'        => array(
				'label' => __( 'Note under the name (optional)', 'matech-core' ),
				'type'  => 'text',
				'help'  => __( 'E.g. "115 state university hospitals and medical centers".', 'matech-core' ),
			),
			'sector'      => array(
				'label' => __( 'Sector / type', 'matech-core' ),
				'type'  => 'text',
				'help'  => __( 'E.g. "Government, justice" or "Telecom".', 'matech-core' ),
			),
			'description' => array(
				'label' => __( 'Description', 'matech-core' ),
				'type'  => 'textarea',
			),
			'country'     => array(
				'label' => __( 'Country (optional)', 'matech-core' ),
				'type'  => 'text',
				'help'  => __( 'E.g. "Egypt".', 'matech-core' ),
			),
			'website'     => array(
				'label' => __( 'Website link (optional)', 'matech-core' ),
				'type'  => 'url',
			),
		),
	);

	return $groups;
}
add_filter( 'matech_core_field_groups', 'matech_core_client_fields' );

/**
 * Published clients, in display order.
 *
 * @param string $group Group slug, or '' for all.
 * @return array<int, array{id: int, name: string, note: string, sector: string, description: string, country: string, website: string, logo_id: int, logo_alt: string, groups: string[], subgroup: string}>
 */
function matech_core_clients( $group = '' ) {
	$args = array(
		'post_type'      => 'mt_client',
		'post_status'    => 'publish',
		'posts_per_page' => 200, // phpcs:ignore WordPress.WP.PostsPerPage.posts_per_page_posts_per_page -- A bounded client list.
		'orderby'        => array(
			'menu_order' => 'ASC',
			'title'      => 'ASC',
		),
		'no_found_rows'  => true,
	);

	if ( '' !== $group ) {
		$args['tax_query'] = array( // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_tax_query -- Small list, by group.
			array(
				'taxonomy' => 'mt_client_group',
				'field'    => 'slug',
				'terms'    => sanitize_title( $group ),
			),
		);
	}

	return array_map(
		static function ( $post ) {
			$logo_id = (int) get_post_thumbnail_id( $post );
			$name    = get_the_title( $post );
			$alt     = $logo_id ? trim( (string) get_post_meta( $logo_id, '_wp_attachment_image_alt', true ) ) : '';
			$terms   = get_the_terms( $post, 'mt_client_group' );

			$subgroup = null;
			foreach ( is_array( $terms ) ? $terms : array() as $term ) {
				if ( $term->parent ) {
					$subgroup = $term;
					break;
				}
			}

			return array(
				'id'          => $post->ID,
				'name'        => $name,
				'note'        => (string) matech_core_meta( $post->ID, 'note' ),
				'sector'      => (string) matech_core_meta( $post->ID, 'sector' ),
				'description' => (string) matech_core_meta( $post->ID, 'description' ),
				'country'     => (string) matech_core_meta( $post->ID, 'country' ),
				'website'     => (string) matech_core_meta( $post->ID, 'website' ),
				'logo_id'     => $logo_id,
				/* translators: %s: client name. */
				'logo_alt'    => '' !== $alt ? $alt : sprintf( __( '%s logo', 'matech-core' ), $name ),
				'groups'      => is_array( $terms ) ? wp_list_pluck( $terms, 'slug' ) : array(),
				'subgroup'    => $subgroup ? $subgroup->name : '',
			);
		},
		get_posts( $args )
	);
}

/**
 * Whether clients are managed in the Clients menu (any client exists, in
 * any status). Until then the theme uses its fallback lists.
 *
 * @return bool
 */
function matech_core_has_clients() {
	static $has = null;

	if ( null === $has ) {
		$counts = wp_count_posts( 'mt_client' );
		$has    = ( (int) ( $counts->publish ?? 0 ) + (int) ( $counts->draft ?? 0 ) + (int) ( $counts->private ?? 0 ) + (int) ( $counts->pending ?? 0 ) ) > 0;
	}

	return $has;
}

/**
 * Splits a former settings line "Name (note)" into name and note.
 *
 * @param string $line Line.
 * @return array{0: string, 1: string}
 */
function matech_core_client_line( $line ) {
	$line = trim( $line );

	if ( preg_match( '/^(.*?)\s*\(([^()]+)\)$/', $line, $parts ) ) {
		return array( trim( $parts[1] ), trim( $parts[2] ) );
	}

	return array( $line, '' );
}

/**
 * One-time conversion of the client lists (MATECH Settings, else the theme
 * defaults from the approved sitemap) into clients. Never runs again once
 * done, and never when clients already exist.
 *
 * @return int Number of clients created.
 */
function matech_core_migrate_clients() {
	if ( get_option( 'matech_clients_migrated' ) || wp_installing() ) {
		return 0;
	}

	update_option( 'matech_clients_migrated', time(), false );

	foreach ( matech_core_client_groups() as $slug => $name ) {
		if ( ! term_exists( $slug, 'mt_client_group' ) ) {
			wp_insert_term( $name, 'mt_client_group', array( 'slug' => $slug ) );
		}
	}

	if ( matech_core_has_clients() || ! function_exists( 'matech_theme_option' ) ) {
		return 0;
	}

	$created = 0;
	$order   = 0;

	foreach ( array_keys( matech_core_client_groups() ) as $group ) {
		$lines = preg_split( '/\R/', (string) matech_theme_option( 'clients.' . $group ) );

		foreach ( array_filter( array_map( 'trim', $lines ) ) as $line ) {
			list( $name, $note ) = matech_core_client_line( $line );

			if ( '' === $name ) {
				continue;
			}

			$id = wp_insert_post(
				array(
					'post_type'   => 'mt_client',
					'post_status' => 'publish',
					'post_title'  => $name,
					'menu_order'  => ++$order,
				),
				true
			);

			if ( is_wp_error( $id ) || ! $id ) {
				continue;
			}

			wp_set_object_terms( $id, array( $group ), 'mt_client_group' );
			if ( '' !== $note ) {
				update_post_meta( $id, MATECH_CORE_META . 'note', $note );
			}
			++$created;
		}
	}

	return $created;
}
add_action( 'init', 'matech_core_migrate_clients', 40 );

/**
 * The client list textareas are retired from MATECH Settings once clients
 * are managed in the Clients menu (the saved text stays in the database).
 *
 * @param array $tabs Settings tabs.
 * @return array
 */
function matech_core_client_settings_fields( $tabs ) {
	if ( isset( $tabs['company']['fields'] ) && did_action( 'init' ) && matech_core_has_clients() ) {
		unset( $tabs['company']['fields']['clients.government'], $tabs['company']['fields']['clients.enterprise'] );
		$tabs['company']['title'] = __( 'Team & clients', 'matech-core' );
	}

	return $tabs;
}
add_filter( 'matech_core_site_fields', 'matech_core_client_settings_fields' );

/**
 * Keeps the client lists out of the Customizer as well.
 *
 * @param array $fields Customizer fields.
 * @return array
 */
function matech_core_client_customizer_fields( $fields ) {
	if ( matech_core_has_clients() ) {
		unset( $fields['clients.government'], $fields['clients.enterprise'] );
	}

	return $fields;
}
add_filter( 'matech_customizer_fields', 'matech_core_client_customizer_fields', 21 );

/**
 * A short pointer on the Team & clients settings tab.
 *
 * @return void
 */
function matech_core_client_settings_notice() {
	$screen = get_current_screen();

	// phpcs:ignore WordPress.Security.NonceVerification.Recommended -- Read-only tab check.
	if ( ! $screen || 'toplevel_page_matech-settings' !== $screen->id || 'company' !== sanitize_key( wp_unslash( $_GET['tab'] ?? '' ) ) || ! matech_core_has_clients() ) {
		return;
	}

	printf(
		'<div class="notice notice-info"><p>%1$s <a href="%2$s">%3$s</a></p></div>',
		esc_html__( 'Clients (names, logos, groups, order) are managed in the Clients menu.', 'matech-core' ),
		esc_url( admin_url( 'edit.php?post_type=mt_client' ) ),
		esc_html__( 'Open Clients', 'matech-core' )
	);
}
add_action( 'admin_notices', 'matech_core_client_settings_notice' );

/**
 * Places the Clients menu directly below Partners.
 *
 * @param string[] $order Admin menu order (menu slugs).
 * @return string[]
 */
function matech_core_client_menu_order( $order ) {
	$clients  = 'edit.php?post_type=mt_client';
	$partners = array_search( 'edit.php?post_type=mt_partner', $order, true );

	if ( false === $partners || ! in_array( $clients, $order, true ) ) {
		return $order;
	}

	$order = array_values( array_diff( $order, array( $clients ) ) );
	array_splice( $order, (int) array_search( 'edit.php?post_type=mt_partner', $order, true ) + 1, 0, array( $clients ) );

	return $order;
}
add_filter( 'custom_menu_order', '__return_true' );
add_filter( 'menu_order', 'matech_core_client_menu_order', 20 );

// --- Admin list ------------------------------------------------------------------

/**
 * List columns: logo before the name, note and order after it.
 *
 * @param array<string, string> $columns Columns.
 * @return array<string, string>
 */
function matech_core_client_columns( $columns ) {
	$out = array();

	foreach ( $columns as $key => $label ) {
		if ( 'title' === $key ) {
			$out['mt_logo'] = __( 'Logo', 'matech-core' );
		}
		$out[ $key ] = $label;
		if ( 'title' === $key ) {
			$out['mt_note']  = __( 'Note', 'matech-core' );
			$out['mt_order'] = __( 'Order', 'matech-core' );
		}
	}
	unset( $out['date'] );

	return $out;
}
add_filter( 'manage_mt_client_posts_columns', 'matech_core_client_columns' );

/**
 * Renders the client list columns.
 *
 * @param string $column  Column.
 * @param int    $post_id Client ID.
 * @return void
 */
function matech_core_client_column( $column, $post_id ) {
	switch ( $column ) {
		case 'mt_logo':
			echo has_post_thumbnail( $post_id )
				? get_the_post_thumbnail( $post_id, array( 96, 48 ), array( 'style' => 'max-width:96px;height:auto;object-fit:contain' ) )
				: '<span aria-hidden="true">—</span><span class="screen-reader-text">' . esc_html__( 'No logo yet', 'matech-core' ) . '</span>';
			break;
		case 'mt_note':
			$note = (string) matech_core_meta( $post_id, 'note' );
			echo '' !== $note ? esc_html( $note ) : '—';
			break;
		case 'mt_order':
			echo (int) get_post_field( 'menu_order', $post_id );
			break;
	}
}
add_action( 'manage_mt_client_posts_custom_column', 'matech_core_client_column', 10, 2 );

/**
 * The Order column can be sorted.
 *
 * @param array $columns Sortable columns.
 * @return array
 */
function matech_core_client_sortable( $columns ) {
	$columns['mt_order'] = 'menu_order';

	return $columns;
}
add_filter( 'manage_edit-mt_client_sortable_columns', 'matech_core_client_sortable' );

/**
 * The client list shows clients in display order unless sorted otherwise.
 *
 * @param WP_Query $query Query.
 * @return void
 */
function matech_core_client_list_order( $query ) {
	// phpcs:ignore WordPress.Security.NonceVerification.Recommended -- Read-only list sorting.
	if ( is_admin() && $query->is_main_query() && 'mt_client' === $query->get( 'post_type' ) && empty( $_GET['orderby'] ) ) {
		$query->set(
			'orderby',
			array(
				'menu_order' => 'ASC',
				'title'      => 'ASC',
			)
		);
	}
}
add_action( 'pre_get_posts', 'matech_core_client_list_order' );

/**
 * Explains ordering and visibility above the client list.
 *
 * @param string[] $views List views.
 * @return string[]
 */
function matech_core_client_list_help( $views ) {
	echo '<p class="description" style="margin:8px 0 4px">' . esc_html__( 'Clients are shown in the "Order" number order (Quick Edit → Order; lower first). To hide a client without deleting it, set it to Draft. Technology partners are managed separately in the Partners menu.', 'matech-core' ) . '</p>';

	return $views;
}
add_filter( 'views_edit-mt_client', 'matech_core_client_list_help' );
