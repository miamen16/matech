<?php
/**
 * Admin UI: list columns and filters, inquiry inbox (details, status,
 * CSV export), menu badge.
 *
 * @package MatechCore
 */

defined( 'ABSPATH' ) || exit;

/**
 * Loads the admin stylesheet on the plugin's list screens.
 *
 * @return void
 */
function matech_core_admin_list_assets() {
	$screen = get_current_screen();

	if ( $screen && in_array( $screen->post_type, array( 'mt_project', 'mt_partner', 'mt_product', 'mt_inquiry' ), true ) ) {
		wp_enqueue_style( 'matech-core-admin', MATECH_CORE_URL . 'assets/admin/admin.css', array(), MATECH_CORE_VERSION );
	}
}
add_action( 'admin_enqueue_scripts', 'matech_core_admin_list_assets' );

// --- Columns ------------------------------------------------------------------

/**
 * Column definitions per post type.
 *
 * @return array<string, array<string, string>>
 */
function matech_core_columns() {
	return array(
		'mt_project' => array(
			'mt_thumb'    => '',
			'mt_client'   => __( 'Client', 'matech-core' ),
			'mt_location' => __( 'Location', 'matech-core' ),
			'mt_featured' => __( 'Featured', 'matech-core' ),
		),
		'mt_partner' => array(
			'mt_thumb'    => __( 'Logo', 'matech-core' ),
			'mt_industry' => __( 'Industry', 'matech-core' ),
			'mt_website'  => __( 'Website', 'matech-core' ),
		),
		'mt_product' => array(
			'mt_thumb'     => '',
			'mt_brand'     => __( 'Brand', 'matech-core' ),
			'mt_model'     => __( 'Model', 'matech-core' ),
			'mt_stock'     => __( 'Availability', 'matech-core' ),
			'mt_datasheet' => __( 'Datasheet', 'matech-core' ),
		),
		'mt_inquiry' => array(
			'mt_status'  => __( 'Status', 'matech-core' ),
			'mt_contact' => __( 'Contact', 'matech-core' ),
			'mt_routed'  => __( 'Routed to', 'matech-core' ),
		),
	);
}

/**
 * Adds the columns (thumbnail first, after the checkbox).
 *
 * @param array<string, string> $columns Existing columns.
 * @return array<string, string>
 */
function matech_core_add_columns( $columns ) {
	$screen = get_current_screen();
	$extra  = matech_core_columns()[ $screen->post_type ?? '' ] ?? array();
	$out    = array();

	foreach ( $columns as $key => $label ) {
		if ( 'title' === $key && isset( $extra['mt_thumb'] ) ) {
			$out['mt_thumb'] = $extra['mt_thumb'];
		}
		$out[ $key ] = $label;
		if ( 'title' === $key ) {
			foreach ( $extra as $extra_key => $extra_label ) {
				if ( 'mt_thumb' !== $extra_key ) {
					$out[ $extra_key ] = $extra_label;
				}
			}
		}
	}

	return $out;
}

/**
 * Renders a custom column cell.
 *
 * @param string $column  Column key.
 * @param int    $post_id Post ID.
 * @return void
 */
function matech_core_render_column( $column, $post_id ) {
	switch ( $column ) {
		case 'mt_thumb':
			echo has_post_thumbnail( $post_id ) ? get_the_post_thumbnail( $post_id, array( 48, 48 ) ) : '—';
			break;
		case 'mt_client':
		case 'mt_location':
		case 'mt_industry':
		case 'mt_model':
			$value = (string) matech_core_meta( $post_id, substr( $column, 3 ) );
			echo '' !== $value ? esc_html( $value ) : '—';
			break;
		case 'mt_featured':
			echo '1' === matech_core_meta( $post_id, 'featured' ) ? '★' : '—';
			break;
		case 'mt_website':
			$url = (string) matech_core_meta( $post_id, 'website' );
			echo $url ? '<a href="' . esc_url( $url ) . '" target="_blank" rel="noopener noreferrer">' . esc_html( wp_parse_url( $url, PHP_URL_HOST ) ) . '</a>' : '—';
			break;
		case 'mt_brand':
			$partner = absint( matech_core_meta( $post_id, 'partner' ) );
			echo $partner ? esc_html( get_the_title( $partner ) ) : '—';
			break;
		case 'mt_stock':
			$stock = (string) matech_core_meta( $post_id, 'stock' );
			echo $stock ? esc_html( matech_core_stock_choices()[ $stock ] ?? '' ) : '—';
			break;
		case 'mt_datasheet':
			echo matech_core_meta( $post_id, 'datasheet' ) ? esc_html__( 'PDF', 'matech-core' ) : '—';
			break;
		case 'mt_status':
			$status = (string) matech_core_meta( $post_id, 'status' );
			$labels = matech_inquiry_statuses();
			printf( '<span class="matech-status matech-status--%1$s">%2$s</span>', esc_attr( $status ), esc_html( $labels[ $status ] ?? '—' ) );
			break;
		case 'mt_contact':
			$email = (string) matech_core_meta( $post_id, 'email' );
			printf(
				'%1$s<br><a href="mailto:%2$s">%3$s</a><br>%4$s',
				esc_html( (string) matech_core_meta( $post_id, 'company' ) ),
				esc_attr( $email ),
				esc_html( $email ),
				esc_html( (string) matech_core_meta( $post_id, 'phone' ) )
			);
			break;
		case 'mt_routed':
			echo esc_html( (string) matech_core_meta( $post_id, 'routed_to' ) );
			break;
	}
}

// Plain list here: matech_core_columns() translates labels, which must not
// run before `init` (the hooks only call it later, when screens render).
foreach ( array( 'mt_project', 'mt_partner', 'mt_product', 'mt_inquiry' ) as $matech_core_post_type ) {
	add_filter( "manage_{$matech_core_post_type}_posts_columns", 'matech_core_add_columns' );
	add_action( "manage_{$matech_core_post_type}_posts_custom_column", 'matech_core_render_column', 10, 2 );
}
unset( $matech_core_post_type );

// --- List filters ----------------------------------------------------------------

/**
 * Filter dropdowns: solution (products, projects), brand (products),
 * status (inquiries).
 *
 * @param string $post_type Current post type.
 * @return void
 */
function matech_core_list_filters( $post_type ) {
	// phpcs:disable WordPress.Security.NonceVerification.Recommended -- Read-only list filters.
	if ( in_array( $post_type, array( 'mt_product', 'mt_project' ), true ) ) {
		wp_dropdown_categories(
			array(
				'taxonomy'        => 'mt_solution',
				'name'            => 'mt_solution',
				'value_field'     => 'slug',
				'hierarchical'    => true,
				'show_option_all' => __( 'All solutions', 'matech-core' ),
				'hide_empty'      => false,
				'selected'        => isset( $_GET['mt_solution'] ) ? sanitize_title( wp_unslash( $_GET['mt_solution'] ) ) : '',
			)
		);
	}

	if ( 'mt_product' === $post_type ) {
		$selected = isset( $_GET['mt_brand'] ) ? absint( $_GET['mt_brand'] ) : 0;
		echo '<select name="mt_brand"><option value="">' . esc_html__( 'All brands', 'matech-core' ) . '</option>';
		foreach ( matech_core_partners() as $partner ) {
			printf( '<option value="%1$d" %2$s>%3$s</option>', (int) $partner['id'], selected( $selected, $partner['id'], false ), esc_html( $partner['name'] ) );
		}
		echo '</select>';
	}

	if ( 'mt_inquiry' === $post_type ) {
		$selected = isset( $_GET['mt_status'] ) ? sanitize_key( wp_unslash( $_GET['mt_status'] ) ) : '';
		echo '<select name="mt_status"><option value="">' . esc_html__( 'All statuses', 'matech-core' ) . '</option>';
		foreach ( matech_inquiry_statuses() as $key => $label ) {
			printf( '<option value="%1$s" %2$s>%3$s</option>', esc_attr( $key ), selected( $selected, $key, false ), esc_html( $label ) );
		}
		echo '</select>';
	}
	// phpcs:enable
}
add_action( 'restrict_manage_posts', 'matech_core_list_filters' );

/**
 * Applies the list filters to the admin query.
 *
 * @param WP_Query $query Query.
 * @return void
 */
function matech_core_apply_list_filters( $query ) {
	if ( ! is_admin() || ! $query->is_main_query() ) {
		return;
	}

	// phpcs:disable WordPress.Security.NonceVerification.Recommended -- Read-only list filters.
	$post_type = (string) $query->get( 'post_type' );

	if ( in_array( $post_type, array( 'mt_product', 'mt_project' ), true ) && ! empty( $_GET['mt_solution'] ) ) {
		$query->set(
			'tax_query',
			array(
				array(
					'taxonomy' => 'mt_solution',
					'field'    => 'slug',
					'terms'    => sanitize_title( wp_unslash( $_GET['mt_solution'] ) ),
				),
			)
		);
	}

	$meta = array();
	if ( 'mt_product' === $post_type && ! empty( $_GET['mt_brand'] ) ) {
		$meta[] = array(
			'key'   => MATECH_CORE_META . 'partner',
			'value' => (string) absint( $_GET['mt_brand'] ),
		);
	}
	if ( 'mt_inquiry' === $post_type && ! empty( $_GET['mt_status'] ) ) {
		$meta[] = array(
			'key'   => MATECH_CORE_META . 'status',
			'value' => sanitize_key( wp_unslash( $_GET['mt_status'] ) ),
		);
	}
	if ( $meta ) {
		$query->set( 'meta_query', $meta ); // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_meta_query -- Admin list filter.
	}
	// phpcs:enable
}
add_action( 'pre_get_posts', 'matech_core_apply_list_filters' );

// --- Inquiry inbox ---------------------------------------------------------------

/**
 * Inquiry edit screen: read-only details + status box; no editor.
 *
 * @return void
 */
function matech_core_inquiry_meta_boxes() {
	remove_meta_box( 'submitdiv', 'mt_inquiry', 'side' );
	remove_meta_box( 'slugdiv', 'mt_inquiry', 'normal' );
	add_meta_box( 'matech-inquiry-details', __( 'Inquiry details', 'matech-core' ), 'matech_core_render_inquiry', 'mt_inquiry', 'normal', 'high' );
	add_meta_box( 'matech-inquiry-status', __( 'Status', 'matech-core' ), 'matech_core_render_inquiry_status', 'mt_inquiry', 'side', 'high' );
}
add_action( 'add_meta_boxes_mt_inquiry', 'matech_core_inquiry_meta_boxes' );

/**
 * Renders the inquiry details (read-only).
 *
 * @param WP_Post $post Inquiry.
 * @return void
 */
function matech_core_render_inquiry( $post ) {
	$rows = array(
		__( 'Received', 'matech-core' )        => get_the_date( 'Y-m-d H:i', $post ),
		__( 'Inquiry type', 'matech-core' )    => (string) matech_core_meta( $post->ID, 'type' ),
		__( 'Name', 'matech-core' )            => (string) matech_core_meta( $post->ID, 'name' ),
		__( 'Company', 'matech-core' )         => (string) matech_core_meta( $post->ID, 'company' ),
		__( 'Email', 'matech-core' )           => (string) matech_core_meta( $post->ID, 'email' ),
		__( 'Phone', 'matech-core' )           => (string) matech_core_meta( $post->ID, 'phone' ),
		__( 'Routed to', 'matech-core' )       => (string) matech_core_meta( $post->ID, 'routed_to' ),
		__( 'Email delivered', 'matech-core' ) => '0' === matech_core_meta( $post->ID, 'email_sent' ) ? __( 'No — please follow up manually', 'matech-core' ) : __( 'Yes', 'matech-core' ),
	);

	$product = absint( matech_core_meta( $post->ID, 'product' ) );
	if ( $product ) {
		$rows[ __( 'Product', 'matech-core' ) ] = get_the_title( $product );
	}

	echo '<table class="widefat striped matech-inquiry-table"><tbody>';
	foreach ( $rows as $label => $value ) {
		printf( '<tr><th scope="row">%1$s</th><td>%2$s</td></tr>', esc_html( $label ), esc_html( '' !== $value ? $value : '—' ) );
	}
	printf(
		'<tr><th scope="row">%1$s</th><td>%2$s</td></tr>',
		esc_html__( 'Inquiry details', 'matech-core' ),
		wp_kses_post( wpautop( esc_html( (string) matech_core_meta( $post->ID, 'message' ) ) ) )
	);
	echo '</tbody></table>';

	$email = (string) matech_core_meta( $post->ID, 'email' );
	if ( is_email( $email ) ) {
		printf(
			'<p><a class="button button-primary" href="%1$s">%2$s</a></p>',
			esc_url( 'mailto:' . $email . '?subject=' . rawurlencode( 'Re: ' . get_the_title( $post ) ) ),
			esc_html__( 'Reply by email', 'matech-core' )
		);
	}
}

/**
 * Renders the status box with a save button.
 *
 * @param WP_Post $post Inquiry.
 * @return void
 */
function matech_core_render_inquiry_status( $post ) {
	$current = (string) matech_core_meta( $post->ID, 'status' );

	wp_nonce_field( 'matech_inquiry_status_' . $post->ID, 'matech_inquiry_status_nonce' );

	echo '<select name="matech_inquiry_status" class="widefat">';
	foreach ( matech_inquiry_statuses() as $key => $label ) {
		printf( '<option value="%1$s" %2$s>%3$s</option>', esc_attr( $key ), selected( $current, $key, false ), esc_html( $label ) );
	}
	echo '</select>';

	echo '<input type="hidden" name="post_status" value="publish" />';
	submit_button( __( 'Update status', 'matech-core' ), 'primary', 'save', false, array( 'style' => 'margin-top:12px' ) );

	if ( current_user_can( 'delete_post', $post->ID ) ) {
		printf( '<p><a class="submitdelete" href="%1$s">%2$s</a></p>', esc_url( get_delete_post_link( $post->ID, '', true ) ), esc_html__( 'Delete permanently', 'matech-core' ) );
	}
}

/**
 * Saves the inquiry status.
 *
 * @param int $post_id Inquiry ID.
 * @return void
 */
function matech_core_save_inquiry_status( $post_id ) {
	if (
		! isset( $_POST['matech_inquiry_status_nonce'], $_POST['matech_inquiry_status'] )
		|| ! wp_verify_nonce( sanitize_key( wp_unslash( $_POST['matech_inquiry_status_nonce'] ) ), 'matech_inquiry_status_' . $post_id )
		|| ! current_user_can( 'edit_post', $post_id )
	) {
		return;
	}

	$status = sanitize_key( wp_unslash( $_POST['matech_inquiry_status'] ) );

	if ( array_key_exists( $status, matech_inquiry_statuses() ) ) {
		update_post_meta( $post_id, MATECH_CORE_META . 'status', $status );
	}
}
add_action( 'save_post_mt_inquiry', 'matech_core_save_inquiry_status' );

/**
 * Inquiries: no "View" or quick-edit row actions.
 *
 * @param array<string, string> $actions Row actions.
 * @param WP_Post               $post    Post.
 * @return array<string, string>
 */
function matech_core_inquiry_row_actions( $actions, $post ) {
	if ( 'mt_inquiry' === $post->post_type ) {
		unset( $actions['view'], $actions['inline hide-if-no-js'] );
	}

	return $actions;
}
add_filter( 'post_row_actions', 'matech_core_inquiry_row_actions', 10, 2 );

/**
 * "New" inquiries count badge on the menu.
 *
 * @return void
 */
function matech_core_inquiry_menu_badge() {
	global $menu;

	$new = get_posts(
		array(
			'post_type'      => 'mt_inquiry',
			'post_status'    => 'publish',
			'posts_per_page' => 99,
			'fields'         => 'ids',
			'no_found_rows'  => true,
			'meta_key'       => MATECH_CORE_META . 'status', // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_meta_key -- Small set.
			'meta_value'     => 'new', // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_meta_value -- Small set.
		)
	);

	if ( ! $new || ! is_array( $menu ) ) {
		return;
	}

	foreach ( $menu as $index => $item ) {
		if ( isset( $item[2] ) && 'edit.php?post_type=mt_inquiry' === $item[2] ) {
			$menu[ $index ][0] .= sprintf( ' <span class="awaiting-mod"><span class="pending-count">%d</span></span>', count( $new ) ); // phpcs:ignore WordPress.WP.GlobalVariablesOverride.Prohibited -- Standard way to add a menu count badge.
		}
	}
}
add_action( 'admin_menu', 'matech_core_inquiry_menu_badge', 99 );

// --- CSV export --------------------------------------------------------------------

/**
 * "Export CSV" button above the inquiries list.
 *
 * @param string $which top | bottom.
 * @return void
 */
function matech_core_inquiry_export_button( $which ) {
	$screen = get_current_screen();

	if ( 'top' !== $which || ! $screen || 'mt_inquiry' !== $screen->post_type || ! current_user_can( 'edit_others_posts' ) ) {
		return;
	}

	printf(
		'<a class="button" href="%1$s">%2$s</a>',
		esc_url( wp_nonce_url( admin_url( 'admin-post.php?action=matech_inquiry_export' ), 'matech_inquiry_export' ) ),
		esc_html__( 'Export CSV', 'matech-core' )
	);
}
add_action( 'manage_posts_extra_tablenav', 'matech_core_inquiry_export_button' );

/**
 * Neutralizes values that spreadsheet apps would run as formulas.
 *
 * @param string $value Cell value.
 * @return string
 */
function matech_core_csv_safe( $value ) {
	return preg_match( '/^[=+\-@\t\r]/', (string) $value ) ? "'" . $value : (string) $value;
}

/**
 * Streams all inquiries as CSV.
 *
 * @return void
 */
function matech_core_inquiry_export() {
	if ( ! current_user_can( 'edit_others_posts' ) ) {
		wp_die( esc_html__( 'You are not allowed to export inquiries.', 'matech-core' ), 403 );
	}

	check_admin_referer( 'matech_inquiry_export' );

	$ids = get_posts(
		array(
			'post_type'      => 'mt_inquiry',
			'post_status'    => 'any',
			'posts_per_page' => 5000, // phpcs:ignore WordPress.WP.PostsPerPage.posts_per_page_posts_per_page -- One-off admin export.
			'fields'         => 'ids',
			'no_found_rows'  => true,
		)
	);

	nocache_headers();
	header( 'Content-Type: text/csv; charset=utf-8' );
	header( 'Content-Disposition: attachment; filename="matech-inquiries-' . gmdate( 'Y-m-d' ) . '.csv"' );

	$out  = fopen( 'php://output', 'w' ); // phpcs:ignore WordPress.WP.AlternativeFunctions.file_system_operations_fopen -- Streaming download.
	$keys = array( 'status', 'type', 'name', 'company', 'email', 'phone', 'message', 'routed_to' );

	// Explicit escape argument: RFC 4180 output, and no PHP 8.4 deprecation.
	fputcsv( $out, array_merge( array( 'id', 'date' ), $keys, array( 'product' ) ), ',', '"', '' );
	foreach ( $ids as $id ) {
		$row = array( $id, get_the_date( 'Y-m-d H:i', $id ) );
		foreach ( $keys as $key ) {
			$row[] = matech_core_csv_safe( (string) matech_core_meta( $id, $key ) );
		}
		$product = absint( matech_core_meta( $id, 'product' ) );
		$row[]   = $product ? matech_core_csv_safe( get_the_title( $product ) ) : '';
		fputcsv( $out, $row, ',', '"', '' );
	}
	fclose( $out ); // phpcs:ignore WordPress.WP.AlternativeFunctions.file_system_operations_fclose -- Streaming download.
	exit;
}
add_action( 'admin_post_matech_inquiry_export', 'matech_core_inquiry_export' );

/**
 * Warns administrators when the last inquiry notification email could not
 * be sent (typically: the server has no mail transport / SMTP set up).
 * Cleared automatically by the next successful notification.
 *
 * @return void
 */
function matech_core_mail_failed_notice() {
	$failed = get_option( 'matech_core_mail_failed' );
	$screen = get_current_screen();

	if ( ! is_array( $failed ) || ! $screen || ! current_user_can( 'edit_others_posts' ) ) {
		return;
	}

	if ( 'dashboard' !== $screen->id && 'mt_inquiry' !== $screen->post_type ) {
		return;
	}

	printf(
		'<div class="notice notice-error"><p><strong>%1$s</strong> %2$s</p>%3$s<p><a href="%4$s">%5$s</a></p></div>',
		esc_html__( 'Inquiry emails are not being delivered.', 'matech-core' ),
		esc_html(
			sprintf(
				/* translators: %s: date and time. */
				__( 'The last notification (%s) could not be sent. Inquiries are still saved under Inquiries — please configure email sending (SMTP) for this site and check them there.', 'matech-core' ),
				wp_date( get_option( 'date_format' ) . ' ' . get_option( 'time_format' ), (int) $failed['time'] )
			)
		),
		! empty( $failed['error'] ) ? '<p><code>' . esc_html( $failed['error'] ) . '</code></p>' : '',
		esc_url( admin_url( 'edit.php?post_type=mt_inquiry' ) ),
		esc_html__( 'View inquiries', 'matech-core' )
	);
}
add_action( 'admin_notices', 'matech_core_mail_failed_notice' );
