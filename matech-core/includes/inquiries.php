<?php
/**
 * Request a Quote / inquiry system.
 *
 * Flow: POST → admin-post.php?action=matech_inquiry → verify → validate →
 * store (mt_inquiry) → notify team (Inside Sales or Presales) → auto-reply
 * to the customer → redirect back (Post/Redirect/Get).
 *
 * Protection: nonce, honeypot, signed minimum fill time, per-IP rate limit
 * (hashed IP, never stored), strict validation and length limits, header-
 * safe email. On a validation error the visitor's input is kept for 15
 * minutes in a transient referenced by a random token.
 *
 * Privacy: personal data exporter/eraser by email address; inquiries older
 * than the retention period are deleted daily.
 *
 * @package MatechCore
 */

defined( 'ABSPATH' ) || exit;

const MATECH_INQUIRY_ACTION   = 'matech_inquiry';
const MATECH_INQUIRY_MIN_SECS = 3;
const MATECH_INQUIRY_LIMIT    = 5; // Submissions per IP per hour.

/**
 * Inquiry statuses.
 *
 * @return array<string, string>
 */
function matech_inquiry_statuses() {
	return array(
		'new'       => __( 'New', 'matech-core' ),
		'contacted' => __( 'Contacted', 'matech-core' ),
		'closed'    => __( 'Closed', 'matech-core' ),
	);
}

/**
 * Solution selector: the 7 domains + Distribution + Turnkey Inquiry.
 *
 * @return array<string, string> Value => label.
 */
function matech_inquiry_options() {
	$options = array();
	$domains = matech_core_domains();

	if ( $domains ) {
		foreach ( $domains as $term ) {
			$options[ $term->slug ] = $term->name;
		}
	} else {
		foreach ( matech_core_seed_domains() as $slug => $domain ) {
			$options[ $slug ] = $domain['title'];
		}
	}

	$options['distribution'] = __( 'Distribution', 'matech-core' );
	$options['turnkey']      = __( 'Turnkey Inquiry', 'matech-core' );

	return $options;
}

/**
 * Maps a ?solution= value (domain slug or page slug) to an option key.
 *
 * @param string $value Raw value.
 * @return string Option key or ''.
 */
function matech_inquiry_option_from( $value ) {
	$value   = sanitize_title( (string) $value );
	$aliases = array(
		'system-integration' => 'turnkey',
		'products'           => 'distribution',
	);
	$value   = $aliases[ $value ] ?? $value;

	return array_key_exists( $value, matech_inquiry_options() ) ? $value : '';
}

/**
 * Recipient for an inquiry type: Turnkey → Presales, everything else →
 * Inside Sales.
 *
 * @param string $type Option key.
 * @return string Email address.
 */
function matech_inquiry_recipient( $type ) {
	$settings = matech_core_settings();
	$email    = sanitize_email( (string) ( 'turnkey' === $type ? $settings['presales_email'] : $settings['sales_email'] ) );

	return is_email( $email ) ? $email : (string) get_option( 'admin_email' );
}

/**
 * Signed timestamp for the minimum-fill-time check.
 *
 * @return string "time.signature".
 */
function matech_inquiry_timestamp() {
	$time = (string) time();

	return $time . '.' . wp_hash( 'matech_inquiry_ts|' . $time );
}

/**
 * Rate-limit key from the hashed client IP.
 *
 * @return string
 */
function matech_inquiry_ip_key() {
	$ip = isset( $_SERVER['REMOTE_ADDR'] ) ? sanitize_text_field( wp_unslash( $_SERVER['REMOTE_ADDR'] ) ) : 'unknown';

	return 'matech_inq_' . substr( wp_hash( $ip ), 0, 20 );
}

/**
 * Validated product referenced by the form (quote from a product page).
 *
 * @param mixed $value Raw product ID.
 * @return int Published product ID or 0.
 */
function matech_inquiry_product_from( $value ) {
	$id = absint( $value );

	return $id && 'mt_product' === get_post_type( $id ) && 'publish' === get_post_status( $id ) ? $id : 0;
}

/**
 * Redirects back to the form with a status (and optional state token).
 *
 * @param string $status 'sent' | 'error' | 'expired' | 'failed' | 'blocked'.
 * @param string $token  Optional state token.
 * @return void
 */
function matech_inquiry_redirect( $status, $token = '' ) {
	$base = wp_get_referer();
	$base = $base ? remove_query_arg( array( 'inquiry', 'inquiry_token' ), $base ) : home_url( '/contact-us/' );
	$base = strtok( $base, '#' );

	$args = array( 'inquiry' => $status );
	if ( $token ) {
		$args['inquiry_token'] = $token;
	}

	wp_safe_redirect( add_query_arg( $args, $base ) . '#quote' );
	exit;
}

/**
 * Sanitized form values from the current POST request.
 *
 * Callers verify the nonce first, or (stale form) only use the values to
 * refill the form for the same visitor.
 *
 * @return array<string, mixed>
 */
function matech_inquiry_collect() {
	// phpcs:disable WordPress.Security.NonceVerification.Missing -- See function description.
	return array(
		'name'     => isset( $_POST['inquiry_name'] ) ? sanitize_text_field( wp_unslash( $_POST['inquiry_name'] ) ) : '',
		'company'  => isset( $_POST['inquiry_company'] ) ? sanitize_text_field( wp_unslash( $_POST['inquiry_company'] ) ) : '',
		'email'    => isset( $_POST['inquiry_email'] ) ? sanitize_email( wp_unslash( $_POST['inquiry_email'] ) ) : '',
		'phone'    => isset( $_POST['inquiry_phone'] ) ? sanitize_text_field( wp_unslash( $_POST['inquiry_phone'] ) ) : '',
		'solution' => isset( $_POST['inquiry_solution'] ) ? matech_inquiry_option_from( sanitize_text_field( wp_unslash( $_POST['inquiry_solution'] ) ) ) : '',
		'message'  => isset( $_POST['inquiry_message'] ) ? sanitize_textarea_field( wp_unslash( $_POST['inquiry_message'] ) ) : '',
		'product'  => isset( $_POST['inquiry_product'] ) ? matech_inquiry_product_from( sanitize_text_field( wp_unslash( $_POST['inquiry_product'] ) ) ) : 0,
		'consent'  => ! empty( $_POST['inquiry_consent'] ),
	);
	// phpcs:enable
}

/**
 * Fresh nonce + timestamp for a form served from a page cache.
 * GET admin-ajax.php?action=matech_inquiry_token (never cached).
 *
 * @return void
 */
function matech_inquiry_token() {
	nocache_headers();
	wp_send_json_success(
		array(
			'nonce' => wp_create_nonce( MATECH_INQUIRY_ACTION ),
			'ts'    => matech_inquiry_timestamp(),
		)
	);
}
add_action( 'wp_ajax_matech_inquiry_token', 'matech_inquiry_token' );
add_action( 'wp_ajax_nopriv_matech_inquiry_token', 'matech_inquiry_token' );

/**
 * Handles a submission.
 *
 * @return void
 */
function matech_handle_inquiry() {
	// phpcs:disable WordPress.Security.NonceVerification.Missing -- The nonce is verified below; these reads decide how to report a failed check.
	$honeypot = isset( $_POST['company_website'] ) ? sanitize_text_field( wp_unslash( $_POST['company_website'] ) ) : '';
	$stamp    = isset( $_POST['form_ts'] ) ? sanitize_text_field( wp_unslash( $_POST['form_ts'] ) ) : '';
	// phpcs:enable
	$parts    = explode( '.', $stamp, 2 );
	$valid_ts = 2 === count( $parts ) && hash_equals( wp_hash( 'matech_inquiry_ts|' . $parts[0] ), $parts[1] );
	$elapsed  = $valid_ts ? time() - (int) $parts[0] : 0;
	$nonce_ok = isset( $_POST['matech_inquiry_nonce'] ) && wp_verify_nonce( sanitize_key( wp_unslash( $_POST['matech_inquiry_nonce'] ) ), MATECH_INQUIRY_ACTION );

	// 1. Bots: honeypot filled, or submitted faster than a human can.
	if ( '' !== $honeypot || ( $valid_ts && $elapsed < MATECH_INQUIRY_MIN_SECS ) ) {
		matech_inquiry_redirect( 'sent' ); // Pretend success so bots learn nothing.
	}

	// 2. A genuine form that has gone stale (a page served from a full-page
	// cache, or a tab left open for days): keep what the visitor typed and
	// ask them to send again with the fresh token on the reloaded page.
	if ( $valid_ts && ( ! $nonce_ok || $elapsed > 2 * DAY_IN_SECONDS ) ) {
		$token = wp_generate_password( 20, false );
		set_transient(
			'matech_inq_state_' . $token,
			array(
				'data'   => matech_inquiry_collect(),
				'errors' => array(),
			),
			15 * MINUTE_IN_SECONDS
		);
		matech_inquiry_redirect( 'expired', $token );
	}

	// 3. Request authenticity.
	if ( ! $nonce_ok ) {
		matech_inquiry_redirect( 'failed' );
	}
	if ( ! $valid_ts ) {
		matech_inquiry_redirect( 'sent' ); // Valid nonce but forged timestamp: a script.
	}

	// 3. Rate limit per (hashed) IP.
	$ip_key = matech_inquiry_ip_key();
	$count  = (int) get_transient( $ip_key );
	if ( $count >= MATECH_INQUIRY_LIMIT ) {
		matech_inquiry_redirect( 'blocked' );
	}

	// 4. Sanitize.
	$data = matech_inquiry_collect();

	// 5. Validate.
	$errors = array();
	if ( '' === $data['name'] || mb_strlen( $data['name'] ) > 100 ) {
		$errors[] = 'name';
	}
	if ( mb_strlen( $data['company'] ) > 150 ) {
		$errors[] = 'company';
	}
	if ( ! is_email( $data['email'] ) ) {
		$errors[] = 'email';
	}
	if ( ! preg_match( '/^[0-9+()\s.\-]{6,25}$/', $data['phone'] ) ) {
		$errors[] = 'phone';
	}
	if ( '' === $data['solution'] ) {
		$errors[] = 'solution';
	}
	if ( mb_strlen( $data['message'] ) < 10 || mb_strlen( $data['message'] ) > 5000 ) {
		$errors[] = 'message';
	}
	if ( ! $data['consent'] ) {
		$errors[] = 'consent';
	}

	if ( $errors ) {
		$token = wp_generate_password( 20, false );
		set_transient(
			'matech_inq_state_' . $token,
			array(
				'data'   => $data,
				'errors' => $errors,
			),
			15 * MINUTE_IN_SECONDS
		);
		matech_inquiry_redirect( 'error', $token );
	}

	set_transient( $ip_key, $count + 1, HOUR_IN_SECONDS );

	// 6. Store, then notify.
	$options             = matech_inquiry_options();
	$data['type_label']  = $options[ $data['solution'] ];
	$data['routed_to']   = matech_inquiry_recipient( $data['solution'] );
	$data['team']        = 'turnkey' === $data['solution'] ? __( 'Presales', 'matech-core' ) : __( 'Inside Sales', 'matech-core' );
	$data['product_ref'] = $data['product'] ? get_the_title( $data['product'] ) : '';
	$data['inquiry_id']  = matech_inquiry_store( $data );

	$sent = matech_inquiry_notify_team( $data );

	if ( $sent && matech_core_settings()['autoreply'] ) {
		matech_inquiry_autoreply( $data );
	}

	if ( $data['inquiry_id'] ) {
		update_post_meta( $data['inquiry_id'], MATECH_CORE_META . 'email_sent', $sent ? '1' : '0' );
	}

	/**
	 * Fires after an inquiry was processed (e.g. to send it to a CRM).
	 *
	 * @param array $data Sanitized submission (+ inquiry_id, routed_to).
	 * @param bool  $sent Whether the team email was accepted for delivery.
	 */
	do_action( 'matech_inquiry_submitted', $data, $sent );

	// A stored inquiry is not lost even if email delivery failed: the team
	// sees it under Inquiries. Only report failure when neither worked.
	matech_inquiry_redirect( $sent || $data['inquiry_id'] ? 'sent' : 'failed' );
}
add_action( 'admin_post_nopriv_' . MATECH_INQUIRY_ACTION, 'matech_handle_inquiry' );
add_action( 'admin_post_' . MATECH_INQUIRY_ACTION, 'matech_handle_inquiry' );

/**
 * Stores an inquiry.
 *
 * @param array $data Sanitized submission.
 * @return int Inquiry ID (0 on failure).
 */
function matech_inquiry_store( $data ) {
	$id = wp_insert_post(
		array(
			'post_type'   => 'mt_inquiry',
			'post_status' => 'publish',
			/* translators: 1: inquiry type, 2: person name. */
			'post_title'  => sprintf( __( '%1$s — %2$s', 'matech-core' ), $data['type_label'], $data['name'] ),
		),
		true
	);

	if ( is_wp_error( $id ) ) {
		return 0;
	}

	$meta = array(
		'name'      => $data['name'],
		'company'   => $data['company'],
		'email'     => $data['email'],
		'phone'     => $data['phone'],
		'solution'  => $data['solution'],
		'type'      => $data['type_label'],
		'message'   => $data['message'],
		'product'   => $data['product'] ? (string) $data['product'] : '',
		'routed_to' => $data['routed_to'],
		'status'    => 'new',
		'consent'   => gmdate( 'c' ),
	);

	foreach ( $meta as $key => $value ) {
		if ( '' !== $value ) {
			update_post_meta( $id, MATECH_CORE_META . $key, $value );
		}
	}

	return (int) $id;
}

/**
 * Strips characters that could break an email header.
 *
 * @param string $value Value.
 * @return string
 */
function matech_inquiry_header_safe( $value ) {
	return trim( preg_replace( '/[\r\n"<>]+/', ' ', (string) $value ) );
}

/**
 * Emails the inquiry to Inside Sales or Presales.
 *
 * @param array $data Submission (+ inquiry_id, routed_to, team, type_label).
 * @return bool Whether the email was accepted for delivery.
 */
function matech_inquiry_notify_team( $data ) {
	$name  = matech_inquiry_header_safe( $data['name'] );
	$lines = array(
		/* translators: %s: team name. */
		sprintf( __( 'New website inquiry (routed to %s)', 'matech-core' ), $data['team'] ),
		'',
		__( 'Inquiry type:', 'matech-core' ) . ' ' . $data['type_label'],
	);

	if ( $data['product_ref'] ) {
		$lines[] = __( 'Product:', 'matech-core' ) . ' ' . $data['product_ref'];
	}

	$lines = array_merge(
		$lines,
		array(
			__( 'Name:', 'matech-core' ) . ' ' . $data['name'],
			__( 'Company:', 'matech-core' ) . ' ' . ( '' !== $data['company'] ? $data['company'] : '—' ),
			__( 'Email:', 'matech-core' ) . ' ' . $data['email'],
			__( 'Phone:', 'matech-core' ) . ' ' . $data['phone'],
			'',
			__( 'Inquiry details:', 'matech-core' ),
			$data['message'],
			'',
			'—',
		)
	);

	if ( $data['inquiry_id'] ) {
		$lines[] = __( 'View in WordPress:', 'matech-core' ) . ' ' . admin_url( 'post.php?post=' . $data['inquiry_id'] . '&action=edit' );
	}

	// Remember why delivery failed so the admin warning can say so.
	$error   = '';
	$capture = static function ( $wp_error ) use ( &$error ) {
		$error = $wp_error instanceof WP_Error ? $wp_error->get_error_message() : '';
	};
	add_action( 'wp_mail_failed', $capture );

	$sent = (bool) wp_mail(
		$data['routed_to'],
		sprintf( '[MATECH] %1$s — %2$s', $data['type_label'], $name ),
		implode( "\n", $lines ),
		array(
			'Content-Type: text/plain; charset=UTF-8',
			sprintf( 'Reply-To: %1$s <%2$s>', $name, $data['email'] ),
		)
	);

	remove_action( 'wp_mail_failed', $capture );

	if ( $sent ) {
		delete_option( 'matech_core_mail_failed' );
	} else {
		update_option(
			'matech_core_mail_failed',
			array(
				'time'  => time(),
				'error' => sanitize_text_field( $error ),
			),
			false
		);
	}

	return $sent;
}

/**
 * Confirmation email to the customer.
 *
 * @param array $data Submission.
 * @return bool
 */
function matech_inquiry_autoreply( $data ) {
	$name  = matech_inquiry_header_safe( $data['name'] );
	$reply = matech_inquiry_recipient( $data['solution'] );
	$body  = implode(
		"\n",
		array(
			/* translators: %s: customer name. */
			sprintf( __( 'Dear %s,', 'matech-core' ), $name ),
			'',
			/* translators: %s: team name. */
			sprintf( __( 'Thank you for contacting MATECH Communication. Your request has been forwarded to our %s team, who will get back to you.', 'matech-core' ), $data['team'] ),
			'',
			__( 'Your request:', 'matech-core' ),
			__( 'Inquiry type:', 'matech-core' ) . ' ' . $data['type_label'],
			$data['product_ref'] ? __( 'Product:', 'matech-core' ) . ' ' . $data['product_ref'] : '',
			$data['message'],
			'',
			'MATECH Communication LLC',
			home_url( '/' ),
		)
	);

	return (bool) wp_mail(
		$data['email'],
		__( 'We received your request — MATECH Communication', 'matech-core' ),
		$body,
		array(
			'Content-Type: text/plain; charset=UTF-8',
			sprintf( 'Reply-To: MATECH Communication <%s>', $reply ),
		)
	);
}

/**
 * State for re-displaying the form after a redirect (theme API).
 *
 * @return array{status: string, data: array, errors: string[]}
 */
function matech_inquiry_state() {
	// phpcs:disable WordPress.Security.NonceVerification.Recommended -- Read-only display state after redirect.
	$status  = isset( $_GET['inquiry'] ) ? sanitize_key( wp_unslash( $_GET['inquiry'] ) ) : '';
	$token   = isset( $_GET['inquiry_token'] ) ? preg_replace( '/[^A-Za-z0-9]/', '', sanitize_text_field( wp_unslash( $_GET['inquiry_token'] ) ) ) : '';
	$pre     = isset( $_GET['solution'] ) ? matech_inquiry_option_from( sanitize_text_field( wp_unslash( $_GET['solution'] ) ) ) : '';
	$product = isset( $_GET['product'] ) ? matech_inquiry_product_from( sanitize_text_field( wp_unslash( $_GET['product'] ) ) ) : 0;
	// phpcs:enable

	$state = array(
		'status' => in_array( $status, array( 'sent', 'error', 'expired', 'failed', 'blocked' ), true ) ? $status : '',
		'data'   => array(
			'solution' => $pre,
			'product'  => $product,
		),
		'errors' => array(),
	);

	if ( in_array( $state['status'], array( 'error', 'expired' ), true ) && $token ) {
		$saved = get_transient( 'matech_inq_state_' . $token );
		if ( is_array( $saved ) ) {
			$state['data']   = (array) $saved['data'];
			$state['errors'] = (array) $saved['errors'];
		}
	}

	return $state;
}

/**
 * Deletes inquiries older than the retention period (daily cron).
 *
 * @return int Number deleted.
 */
function matech_inquiry_retention() {
	$days = absint( matech_core_settings()['retention_days'] );

	if ( ! $days ) {
		return 0;
	}

	$old = get_posts(
		array(
			'post_type'      => 'mt_inquiry',
			'post_status'    => 'any',
			'posts_per_page' => 200, // phpcs:ignore WordPress.WP.PostsPerPage.posts_per_page_posts_per_page -- Bounded admin list / cron batch.
			'fields'         => 'ids',
			'no_found_rows'  => true,
			'date_query'     => array(
				array(
					'before' => gmdate( 'Y-m-d H:i:s', time() - $days * DAY_IN_SECONDS ),
					'column' => 'post_date_gmt',
				),
			),
		)
	);

	foreach ( $old as $id ) {
		wp_delete_post( $id, true );
	}

	return count( $old );
}
add_action( 'matech_core_inquiry_retention', 'matech_inquiry_retention' );

/**
 * Inquiries submitted with an email address (privacy tools).
 *
 * @param string $email Email address.
 * @param int    $page  Page (1-based).
 * @return int[] Inquiry IDs.
 */
function matech_inquiry_ids_for_email( $email, $page = 1 ) {
	return get_posts(
		array(
			'post_type'      => 'mt_inquiry',
			'post_status'    => 'any',
			'posts_per_page' => 50,
			'paged'          => max( 1, (int) $page ),
			'fields'         => 'ids',
			'meta_key'       => MATECH_CORE_META . 'email', // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_meta_key -- Privacy request, rare.
			'meta_value'     => sanitize_email( $email ), // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_meta_value -- Privacy request, rare.
		)
	);
}

/**
 * Registers the personal data exporter and eraser.
 *
 * @param array $tools Registered exporters or erasers.
 * @return array
 */
function matech_inquiry_register_privacy( $tools ) {
	$is_eraser = 'wp_privacy_personal_data_erasers' === current_filter();

	$tools['matech-inquiries'] = array(
		$is_eraser ? 'eraser_friendly_name' : 'exporter_friendly_name' => __( 'MATECH inquiries', 'matech-core' ),
		'callback' => $is_eraser ? 'matech_inquiry_privacy_erase' : 'matech_inquiry_privacy_export',
	);

	return $tools;
}
add_filter( 'wp_privacy_personal_data_exporters', 'matech_inquiry_register_privacy' );
add_filter( 'wp_privacy_personal_data_erasers', 'matech_inquiry_register_privacy' );

/**
 * Personal data exporter.
 *
 * @param string $email Email address.
 * @param int    $page  Page.
 * @return array
 */
function matech_inquiry_privacy_export( $email, $page = 1 ) {
	$items = array();
	$ids   = matech_inquiry_ids_for_email( $email, $page );

	foreach ( $ids as $id ) {
		$data = array();
		foreach ( array( 'name', 'company', 'email', 'phone', 'type', 'message' ) as $key ) {
			$data[] = array(
				'name'  => ucfirst( $key ),
				'value' => (string) matech_core_meta( $id, $key ),
			);
		}
		$items[] = array(
			'group_id'    => 'matech-inquiries',
			'group_label' => __( 'MATECH inquiries', 'matech-core' ),
			'item_id'     => 'inquiry-' . $id,
			'data'        => $data,
		);
	}

	return array(
		'data' => $items,
		'done' => count( $ids ) < 50,
	);
}

/**
 * Personal data eraser (deletes the inquiries of that address).
 *
 * @param string $email Email address.
 * @return array
 */
function matech_inquiry_privacy_erase( $email ) {
	$ids = matech_inquiry_ids_for_email( $email );

	foreach ( $ids as $id ) {
		wp_delete_post( $id, true );
	}

	return array(
		'items_removed'  => count( $ids ) > 0,
		'items_retained' => false,
		'messages'       => array(),
		'done'           => count( $ids ) < 50,
	);
}
