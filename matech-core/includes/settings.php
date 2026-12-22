<?php
/**
 * Settings page: Inquiries → Settings (Settings API).
 *
 * @package MatechCore
 */

defined( 'ABSPATH' ) || exit;

/**
 * Registers the setting and its fields.
 *
 * @return void
 */
function matech_core_register_settings() {
	register_setting(
		'matech_core',
		'matech_core_settings',
		array(
			'type'              => 'array',
			'sanitize_callback' => 'matech_core_sanitize_settings',
			'default'           => array(),
		)
	);

	add_settings_section( 'matech_core_inquiries', __( 'Inquiry routing & notifications', 'matech-core' ), '__return_false', 'matech-core-settings' );

	$fields = array(
		'sales_email'    => array( __( 'Inside Sales email', 'matech-core' ), 'email', __( 'Receives domain, product and Distribution inquiries.', 'matech-core' ) ),
		'presales_email' => array( __( 'Presales email', 'matech-core' ), 'email', __( 'Receives Turnkey inquiries.', 'matech-core' ) ),
		'autoreply'      => array( __( 'Customer confirmation', 'matech-core' ), 'checkbox', __( 'Send an automatic confirmation email to the customer.', 'matech-core' ) ),
		'retention_days' => array( __( 'Keep inquiries for (days)', 'matech-core' ), 'number', __( 'Older inquiries are deleted automatically. 0 keeps them forever.', 'matech-core' ) ),
		'consent'        => array( __( 'Consent checkbox text', 'matech-core' ), 'textarea', '' ),
	);

	foreach ( $fields as $key => $field ) {
		add_settings_field(
			'matech_core_' . $key,
			$field[0],
			'matech_core_render_setting',
			'matech-core-settings',
			'matech_core_inquiries',
			array(
				'key'       => $key,
				'type'      => $field[1],
				'help'      => $field[2],
				'label_for' => 'matech-core-' . $key,
			)
		);
	}
}
add_action( 'admin_init', 'matech_core_register_settings' );

/**
 * Sanitizes the settings array.
 *
 * @param mixed $input Raw input.
 * @return array<string, mixed>
 */
function matech_core_sanitize_settings( $input ) {
	$input    = is_array( $input ) ? $input : array();
	$sanitize = static function ( $email ) {
		$email = sanitize_email( (string) $email );
		return is_email( $email ) ? $email : '';
	};

	$clean = array(
		'sales_email'    => $sanitize( $input['sales_email'] ?? '' ),
		'presales_email' => $sanitize( $input['presales_email'] ?? '' ),
		'autoreply'      => empty( $input['autoreply'] ) ? 0 : 1,
		'retention_days' => max( 0, min( 3650, (int) ( $input['retention_days'] ?? 365 ) ) ),
		'consent'        => sanitize_textarea_field( (string) ( $input['consent'] ?? '' ) ),
	);

	foreach ( array( 'sales_email', 'presales_email' ) as $key ) {
		if ( '' === $clean[ $key ] ) {
			add_settings_error( 'matech_core_settings', $key, __( 'Please enter valid email addresses for Inside Sales and Presales.', 'matech-core' ) );
			$clean[ $key ] = matech_core_settings()[ $key ];
		}
	}

	return $clean;
}

/**
 * Renders a settings field.
 *
 * @param array $args Field args.
 * @return void
 */
function matech_core_render_setting( $args ) {
	$settings = matech_core_settings();
	$value    = $settings[ $args['key'] ];
	$id       = $args['label_for'];
	$name     = 'matech_core_settings[' . $args['key'] . ']';

	switch ( $args['type'] ) {
		case 'checkbox':
			printf( '<label><input type="checkbox" id="%1$s" name="%2$s" value="1" %3$s /> %4$s</label>', esc_attr( $id ), esc_attr( $name ), checked( 1, (int) $value, false ), esc_html( $args['help'] ) );
			return;
		case 'textarea':
			printf( '<textarea id="%1$s" name="%2$s" rows="3" class="large-text">%3$s</textarea>', esc_attr( $id ), esc_attr( $name ), esc_textarea( (string) $value ) );
			break;
		case 'number':
			printf( '<input type="number" min="0" max="3650" id="%1$s" name="%2$s" value="%3$d" class="small-text" />', esc_attr( $id ), esc_attr( $name ), (int) $value );
			break;
		default:
			printf( '<input type="email" id="%1$s" name="%2$s" value="%3$s" class="regular-text" />', esc_attr( $id ), esc_attr( $name ), esc_attr( (string) $value ) );
	}

	if ( $args['help'] ) {
		echo '<p class="description">' . esc_html( $args['help'] ) . '</p>';
	}
}

/**
 * "Inquiries → Settings" opens the Inquiries tab of MATECH Settings, where
 * these fields are rendered (site-settings.php).
 *
 * @return void
 */
function matech_core_settings_menu() {
	add_submenu_page(
		'edit.php?post_type=mt_inquiry',
		__( 'Inquiry settings', 'matech-core' ),
		__( 'Settings', 'matech-core' ),
		'manage_options',
		'admin.php?page=matech-settings&tab=inquiries'
	);
}
add_action( 'admin_menu', 'matech_core_settings_menu' );
