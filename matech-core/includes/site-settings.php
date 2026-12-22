<?php
/**
 * MATECH Settings: one dashboard page for all site-wide content.
 *
 * Company details, logos, contact information, social profiles, header and
 * footer texts, the global quote call-to-action and the inquiry form
 * settings. The theme reads these through matech_option() (helpers.php).
 *
 * Values live in the option "matech_site_settings" (keyed by setting path,
 * e.g. "contact.phone"). The header logo is WordPress's own "custom_logo"
 * so it stays in sync with Appearance → Customize → Site Identity.
 *
 * On first load the current values are migrated from the theme's
 * Customizer settings; after that the Customizer no longer shows the
 * migrated fields (see matech_core_site_customizer_fields()).
 *
 * @package MatechCore
 */

defined( 'ABSPATH' ) || exit;

/**
 * Option name.
 */
const MATECH_SITE_OPTION = 'matech_site_settings';

/**
 * Admin page slug.
 */
const MATECH_SITE_PAGE = 'matech-settings';

/**
 * Tabs and their fields: path => [ label, type, help ].
 * Types: text, textarea, email, url, checkbox, image, page.
 *
 * @return array<string, array{title: string, fields: array<string, array{0: string, 1: string, 2?: string}>}>
 */
function matech_core_site_fields() {
	$tabs = array(
		'general' => array(
			'title'  => __( 'Company', 'matech-core' ),
			'fields' => array(
				'company.name'      => array( __( 'Company name', 'matech-core' ), 'text', __( 'Legal name, used in the footer and in Google\'s company information.', 'matech-core' ) ),
				'company.tagline'   => array( __( 'Tagline', 'matech-core' ), 'text', __( 'Short positioning line, shown in the header top bar and the homepage title.', 'matech-core' ) ),
				'company.intro'     => array( __( 'Company introduction', 'matech-core' ), 'textarea', __( 'Two or three sentences. Shown in the footer and used as the default search-engine description.', 'matech-core' ) ),
				'company.founded'   => array( __( 'Year founded', 'matech-core' ), 'text' ),
				'brand.logo'        => array( __( 'Logo', 'matech-core' ), 'image', __( 'Header logo (PNG or SVG converted to PNG, transparent background). If empty, the MATECH text wordmark is shown.', 'matech-core' ) ),
				'footer.logo_light' => array( __( 'Light logo (footer)', 'matech-core' ), 'image', __( 'White or light version for the navy footer. If empty, the text wordmark is shown.', 'matech-core' ) ),
			),
		),
		'contact' => array(
			'title'  => __( 'Contact', 'matech-core' ),
			'fields' => array(
				'contact.phone'         => array( __( 'Phone', 'matech-core' ), 'text', __( 'Shown in the header, footer, Contact page and call-to-action buttons.', 'matech-core' ) ),
				'contact.email'         => array( __( 'Public email', 'matech-core' ), 'email', __( 'Shown on the website. Inquiry notification addresses are set in the Inquiries tab.', 'matech-core' ) ),
				'contact.address'       => array( __( 'Full address', 'matech-core' ), 'textarea', __( 'Contact page and search-engine company information.', 'matech-core' ) ),
				'contact.address_short' => array( __( 'Short address', 'matech-core' ), 'text', __( 'Header top bar and footer, e.g. "Nasr City, Cairo, Egypt".', 'matech-core' ) ),
				'contact.map_url'       => array( __( 'Map / directions link', 'matech-core' ), 'url', __( 'Google Maps link for "Get directions".', 'matech-core' ) ),
			),
		),
		'company' => array(
			'title'  => __( 'Team & clients', 'matech-core' ),
			'fields' => array(
				'company.team_engineers'   => array( __( 'Project team — engineers', 'matech-core' ), 'number' ),
				'company.team_supervisors' => array( __( 'Project team — supervisors', 'matech-core' ), 'number' ),
				'company.team_technicians' => array( __( 'Project team — technicians', 'matech-core' ), 'number', __( 'The three numbers make the team total on the team card (homepage, About, System Integration).', 'matech-core' ) ),
				'company.departments'      => array( __( 'Departments', 'matech-core' ), 'textarea', __( 'One per line. Shown on the team card and as chips in the Departments block.', 'matech-core' ) ),
				'company.equipment'        => array( __( 'Own equipment', 'matech-core' ), 'textarea', __( 'One per line. Shown on the team card and in the Equipment block.', 'matech-core' ) ),
				'company.website'          => array( __( 'Website (as displayed)', 'matech-core' ), 'text', __( 'Shown in the contact details, e.g. www.matechmea.com.', 'matech-core' ) ),
				'clients.government'       => array( __( 'Government & institutional clients', 'matech-core' ), 'textarea', __( 'One client per line. A note in brackets at the end is shown under the name, e.g. "Ministry of Health (12 hospitals)".', 'matech-core' ) ),
				'clients.highlight'        => array( __( 'Government highlight', 'matech-core' ), 'text', __( 'Short line shown with the government clients on the homepage.', 'matech-core' ) ),
				'clients.enterprise'       => array( __( 'Enterprise clients', 'matech-core' ), 'textarea', __( 'One client per line.', 'matech-core' ) ),
			),
		),
		'social'  => array(
			'title'  => __( 'Social media', 'matech-core' ),
			'fields' => array(
				'social.linkedin'  => array( 'LinkedIn', 'url' ),
				'social.facebook'  => array( 'Facebook', 'url' ),
				'social.instagram' => array( 'Instagram', 'url' ),
				'social.x'         => array( 'X (Twitter)', 'url' ),
				'social.youtube'   => array( 'YouTube', 'url' ),
				'social.whatsapp'  => array( 'WhatsApp', 'url', __( 'Use a wa.me link, e.g. https://wa.me/201020111267. Profiles left empty are not shown.', 'matech-core' ) ),
			),
		),
		'layout'  => array(
			'title'  => __( 'Header, footer & quote', 'matech-core' ),
			'fields' => array(
				'header.topbar'        => array( __( 'Show the top contact bar (desktop)', 'matech-core' ), 'checkbox' ),
				'quote.page'           => array( __( 'Quote form page', 'matech-core' ), 'page', __( 'The page holding the Request a Quote form. All "Request a Quote" buttons link here.', 'matech-core' ) ),
				'cta.button'           => array( __( 'Quote button label', 'matech-core' ), 'text', __( 'Header button and default call-to-action button.', 'matech-core' ) ),
				'cta.eyebrow'          => array( __( 'Call-to-action eyebrow', 'matech-core' ), 'text', __( 'Small label above the call-to-action title, e.g. "Sales & Presales".', 'matech-core' ) ),
				'cta.title'            => array( __( 'Call-to-action title', 'matech-core' ), 'text', __( 'The quote band shown above the footer, and the default text of the Call to action block.', 'matech-core' ) ),
				'cta.text'             => array( __( 'Call-to-action text', 'matech-core' ), 'textarea' ),
				'footer.vendors'       => array( __( 'Show the Vendors column in the footer', 'matech-core' ), 'checkbox', __( 'Lists the published vendors (Vendors menu), linking to their websites.', 'matech-core' ) ),
				'footer.vendors_title' => array( __( 'Vendors column title', 'matech-core' ), 'text' ),
				'footer.copyright'     => array( __( 'Copyright text', 'matech-core' ), 'inline_html', __( '{year} is replaced with the current year. Links are allowed, e.g. <a href="https://example.com" target="_blank" rel="noopener">Name</a>.', 'matech-core' ) ),
			),
		),
	);

	/**
	 * Filters the MATECH Settings tabs and fields.
	 *
	 * @param array $tabs Tabs keyed by slug.
	 */
	return (array) apply_filters( 'matech_core_site_fields', $tabs );
}

/**
 * Flat list of fields: path => [ label, type, help, tab ].
 *
 * @return array<string, array>
 */
function matech_core_site_field_list() {
	$list = array();

	foreach ( matech_core_site_fields() as $tab => $group ) {
		foreach ( $group['fields'] as $key => $field ) {
			$list[ $key ] = array_merge( array_pad( $field, 3, '' ), array( $tab ) );
		}
	}

	return $list;
}

/**
 * Stored settings (only what has been saved or migrated).
 *
 * @return array<string, mixed>
 */
function matech_core_site_settings() {
	return (array) get_option( MATECH_SITE_OPTION, array() );
}

/**
 * Value of a site setting for the theme, or null when the plugin does not
 * own the key or it was never saved (the theme then uses its fallback).
 *
 * @param string $key Setting path.
 * @return mixed|null
 */
function matech_core_site_value( $key ) {
	if ( 'quote.path' === $key ) {
		$page = (int) ( matech_core_site_settings()['quote.page'] ?? 0 );
		if ( $page && 'publish' === get_post_status( $page ) ) {
			$path = wp_make_link_relative( (string) get_permalink( $page ) );
			$home = wp_make_link_relative( home_url( '/' ) );

			// Path relative to the site root, as home_url() expects it.
			return '/' . ltrim( (string) substr( $path, strlen( rtrim( $home, '/' ) ) ), '/' );
		}
		return null;
	}

	if ( 'brand.logo' === $key ) {
		return (int) get_theme_mod( 'custom_logo' );
	}

	$settings = matech_core_site_settings();

	if ( ! isset( matech_core_site_field_list()[ $key ] ) || ! array_key_exists( $key, $settings ) ) {
		return null;
	}

	return $settings[ $key ];
}

/**
 * Sanitizes one value by field type.
 *
 * @param mixed  $value Raw value.
 * @param string $type  Field type.
 * @return mixed
 */
function matech_core_site_sanitize_value( $value, $type ) {
	switch ( $type ) {
		case 'checkbox':
			return ! empty( $value );
		case 'number':
			return absint( $value );
		case 'email':
			return sanitize_email( (string) $value );
		case 'url':
			return esc_url_raw( (string) $value, array( 'http', 'https' ) );
		case 'image':
			$id = absint( $value );
			return $id && wp_attachment_is_image( $id ) ? $id : 0;
		case 'page':
			$id = absint( $value );
			return $id && 'page' === get_post_type( $id ) ? $id : 0;
		case 'textarea':
			return sanitize_textarea_field( (string) $value );
		case 'inline_html':
			// One line of text that may contain links (e.g. the footer credit).
			return trim( wp_kses( str_replace( array( "\r", "\n" ), ' ', (string) $value ), matech_core_inline_html_tags() ) );
		default:
			return sanitize_text_field( (string) $value );
	}
}

/**
 * Tags allowed in one-line HTML settings: links and simple emphasis.
 *
 * @return array
 */
function matech_core_inline_html_tags() {
	return array(
		'a'      => array(
			'href'   => true,
			'rel'    => true,
			'target' => true,
			'title'  => true,
		),
		'strong' => array(),
		'em'     => array(),
	);
}

/**
 * Sanitizes a save from one tab, keeping the other tabs' values.
 *
 * @param mixed $input Posted values.
 * @return array<string, mixed>
 */
function matech_core_site_sanitize( $input ) {
	$input  = is_array( $input ) ? $input : array();
	$stored = matech_core_site_settings();
	$tab    = isset( $input['_tab'] ) ? sanitize_key( $input['_tab'] ) : '';
	$tabs   = matech_core_site_fields();

	if ( ! isset( $tabs[ $tab ] ) ) {
		// Not a form save (e.g. migration or programmatic update): keep as is.
		unset( $input['_tab'] );
		return array_merge( $stored, $input );
	}

	foreach ( $tabs[ $tab ]['fields'] as $key => $field ) {
		$type  = $field[1];
		$value = matech_core_site_sanitize_value( $input[ $key ] ?? '', $type );

		if ( 'email' === $type && '' !== (string) ( $input[ $key ] ?? '' ) && ! is_email( $value ) ) {
			add_settings_error( MATECH_SITE_OPTION, $key, __( 'Please enter a valid email address.', 'matech-core' ) );
			continue; // Keep the previous value.
		}

		if ( 'brand.logo' === $key ) {
			// The header logo is WordPress's own setting (Site Identity).
			set_theme_mod( 'custom_logo', $value );
			continue;
		}

		$stored[ $key ] = $value;
	}

	return $stored;
}

/**
 * Registers the option (Settings API).
 *
 * @return void
 */
function matech_core_site_register() {
	register_setting(
		'matech_site',
		MATECH_SITE_OPTION,
		array(
			'type'              => 'array',
			'sanitize_callback' => 'matech_core_site_sanitize',
			'default'           => array(),
			'show_in_rest'      => false,
		)
	);
}
add_action( 'admin_init', 'matech_core_site_register' );

/**
 * One-time migration from the theme's Customizer settings.
 *
 * Copies the value the website currently shows for each field (Customizer
 * value, else the theme's fallback) so nothing changes for visitors.
 * Runs once; the option then exists and is the single source.
 *
 * @return bool Whether a migration ran.
 */
function matech_core_site_migrate() {
	if ( false !== get_option( MATECH_SITE_OPTION, false ) || ! function_exists( 'matech_theme_mod_name' ) ) {
		return false;
	}

	$defaults = function_exists( 'matech_theme_defaults' ) ? matech_theme_defaults() : array();
	$values   = array();

	foreach ( matech_core_site_field_list() as $key => $field ) {
		if ( in_array( $key, array( 'brand.logo', 'quote.page' ), true ) ) {
			continue;
		}

		$mod = get_theme_mod( matech_theme_mod_name( $key ), null );

		if ( null !== $mod && '' !== $mod ) {
			$value = $mod;
		} elseif ( array_key_exists( $key, $defaults ) ) {
			$value = $defaults[ $key ];
		} else {
			// The active theme does not know this setting (e.g. the plugin was
			// updated before the theme): leave it unset so the theme's own
			// value is used, instead of saving an empty one.
			continue;
		}

		$values[ $key ] = matech_core_site_sanitize_value( $value, $field[1] );
	}

	// "Quote page path" becomes a page selector.
	$path = get_theme_mod( matech_theme_mod_name( 'quote.path' ), null );
	$path = ( null !== $path && '' !== $path ) ? $path : ( $defaults['quote.path'] ?? '/contact-us/' );
	$page = get_page_by_path( trim( (string) $path, '/' ) );

	$values['quote.page'] = $page instanceof WP_Post ? (int) $page->ID : 0;

	add_option( MATECH_SITE_OPTION, $values, '', true );

	return true;
}
add_action( 'init', 'matech_core_site_migrate', 30 );

/**
 * Settings added in a later version: copies their current value from the
 * theme (Customizer value, else the theme's fallback) the first time they
 * are missing. Values already saved — even empty ones — are never touched.
 *
 * @return string[] Keys that were filled.
 */
function matech_core_site_fill_missing() {
	$stored = get_option( MATECH_SITE_OPTION, false );

	if ( ! is_array( $stored ) || ! function_exists( 'matech_theme_mod_name' ) ) {
		return array();
	}

	$missing = array_diff( array_keys( matech_core_site_field_list() ), array_keys( $stored ), array( 'brand.logo', 'quote.page' ) );

	if ( ! $missing ) {
		return array();
	}

	$defaults = function_exists( 'matech_theme_defaults' ) ? matech_theme_defaults() : array();
	$fields   = matech_core_site_field_list();
	$filled   = array();

	foreach ( $missing as $key ) {
		$mod = get_theme_mod( matech_theme_mod_name( $key ), null );

		if ( null !== $mod && '' !== $mod ) {
			$value = $mod;
		} elseif ( array_key_exists( $key, $defaults ) ) {
			$value = $defaults[ $key ];
		} else {
			continue;
		}

		$stored[ $key ] = matech_core_site_sanitize_value( $value, $fields[ $key ][1] );
		$filled[]       = $key;
	}

	if ( $filled ) {
		update_option( MATECH_SITE_OPTION, $stored );
	}

	return $filled;
}
add_action( 'init', 'matech_core_site_fill_missing', 31 );

/**
 * After migration, the Customizer no longer shows the fields that moved to
 * MATECH Settings (one place to edit each value).
 *
 * @param array $fields Theme Customizer fields.
 * @return array
 */
function matech_core_site_customizer_fields( $fields ) {
	if ( false === get_option( MATECH_SITE_OPTION, false ) ) {
		return $fields;
	}

	foreach ( array_keys( matech_core_site_field_list() ) as $key ) {
		unset( $fields[ $key ] );
	}
	unset( $fields['quote.path'] );

	// Fallback lists for sites without this plugin: with it, partners and
	// projects are managed in their own menus.
	foreach ( array_keys( $fields ) as $key ) {
		if ( 'partners.list' === $key || 0 === strpos( $key, 'partner.' ) || 0 === strpos( $key, 'projects.' ) ) {
			unset( $fields[ $key ] );
		}
	}

	return $fields;
}
add_filter( 'matech_customizer_fields', 'matech_core_site_customizer_fields', 20 );

/**
 * Adds "MATECH Settings" to the admin menu (below Dashboard).
 *
 * @return void
 */
function matech_core_site_menu() {
	add_menu_page(
		__( 'MATECH Settings', 'matech-core' ),
		__( 'MATECH Settings', 'matech-core' ),
		'manage_options',
		MATECH_SITE_PAGE,
		'matech_core_site_render_page',
		'dashicons-building',
		3
	);
}
add_action( 'admin_menu', 'matech_core_site_menu' );

/**
 * Current tab.
 *
 * @return string
 */
function matech_core_site_current_tab() {
	// phpcs:ignore WordPress.Security.NonceVerification.Recommended -- Tab navigation only.
	$tab = isset( $_GET['tab'] ) ? sanitize_key( wp_unslash( $_GET['tab'] ) ) : 'general';

	return ( isset( matech_core_site_fields()[ $tab ] ) || 'inquiries' === $tab ) ? $tab : 'general';
}

/**
 * Admin assets for the settings page (media picker).
 *
 * @param string $hook Admin page hook.
 * @return void
 */
function matech_core_site_assets( $hook ) {
	if ( 'toplevel_page_' . MATECH_SITE_PAGE !== $hook ) {
		return;
	}

	wp_enqueue_media();
	wp_enqueue_style( 'matech-core-admin', MATECH_CORE_URL . 'assets/admin/admin.css', array(), MATECH_CORE_VERSION );
	wp_enqueue_script( 'matech-core-media', MATECH_CORE_URL . 'assets/admin/media-fields.js', array( 'jquery' ), MATECH_CORE_VERSION, true );
	wp_localize_script(
		'matech-core-media',
		'matechCoreMedia',
		array(
			'chooseImage'  => __( 'Choose image', 'matech-core' ),
			'chooseImages' => __( 'Choose images', 'matech-core' ),
			'choosePdf'    => __( 'Choose file', 'matech-core' ),
			'useSelection' => __( 'Use selection', 'matech-core' ),
		)
	);
}
add_action( 'admin_enqueue_scripts', 'matech_core_site_assets' );

/**
 * Renders one field.
 *
 * @param string $key   Setting path.
 * @param array  $field [ label, type, help ].
 * @param mixed  $value Current value.
 * @return void
 */
function matech_core_site_render_field( $key, $field, $value ) {
	$id   = 'matech-site-' . str_replace( '.', '-', $key );
	$name = MATECH_SITE_OPTION . '[' . $key . ']';
	$type = $field[1];

	switch ( $type ) {
		case 'checkbox':
			printf(
				'<label for="%1$s"><input type="checkbox" id="%1$s" name="%2$s" value="1" %3$s /> %4$s</label>',
				esc_attr( $id ),
				esc_attr( $name ),
				checked( ! empty( $value ), true, false ),
				esc_html( $field[0] )
			);
			break;
		case 'textarea':
			printf( '<textarea id="%1$s" name="%2$s" rows="4" class="large-text">%3$s</textarea>', esc_attr( $id ), esc_attr( $name ), esc_textarea( (string) $value ) );
			break;
		case 'image':
			matech_core_render_media_field( $id, $name, (string) absint( $value ), 'image' );
			break;
		case 'page':
			wp_dropdown_pages(
				array(
					'name'              => esc_attr( $name ),
					'id'                => esc_attr( $id ),
					'selected'          => absint( $value ),
					'show_option_none'  => esc_html__( '— Select a page —', 'matech-core' ),
					'option_none_value' => '0',
				)
			);
			break;
		case 'number':
			printf( '<input type="number" min="0" id="%1$s" name="%2$s" value="%3$d" class="small-text" />', esc_attr( $id ), esc_attr( $name ), absint( $value ) );
			break;
		default:
			printf(
				'<input type="%1$s" id="%2$s" name="%3$s" value="%4$s" class="regular-text" />',
				esc_attr( in_array( $type, array( 'email', 'url' ), true ) ? $type : 'text' ),
				esc_attr( $id ),
				esc_attr( $name ),
				esc_attr( (string) $value )
			);
	}

	if ( ! empty( $field[2] ) ) {
		echo '<p class="description">' . esc_html( $field[2] ) . '</p>';
	}
}

/**
 * Renders the settings page.
 *
 * @return void
 */
function matech_core_site_render_page() {
	if ( ! current_user_can( 'manage_options' ) ) {
		return;
	}

	$tabs    = matech_core_site_fields();
	$current = matech_core_site_current_tab();
	$base    = admin_url( 'admin.php?page=' . MATECH_SITE_PAGE );
	?>
	<div class="wrap matech-settings">
		<h1><?php esc_html_e( 'MATECH Settings', 'matech-core' ); ?></h1>
		<p class="description">
			<?php
			printf(
				/* translators: 1: Menus screen link, 2: Pages screen link. */
				wp_kses( __( 'Site-wide details used in the header, footer and blocks. Navigation is managed in <a href="%1$s">Appearance → Menus</a>; page content in <a href="%2$s">Pages</a>.', 'matech-core' ), array( 'a' => array( 'href' => true ) ) ),
				esc_url( admin_url( 'nav-menus.php' ) ),
				esc_url( admin_url( 'edit.php?post_type=page' ) )
			);
			?>
		</p>

		<?php settings_errors(); ?>

		<nav class="nav-tab-wrapper" aria-label="<?php esc_attr_e( 'Settings sections', 'matech-core' ); ?>">
			<?php foreach ( $tabs as $slug => $tab ) : ?>
				<a href="<?php echo esc_url( add_query_arg( 'tab', $slug, $base ) ); ?>" class="nav-tab<?php echo $slug === $current ? ' nav-tab-active' : ''; ?>"<?php echo $slug === $current ? ' aria-current="page"' : ''; ?>><?php echo esc_html( $tab['title'] ); ?></a>
			<?php endforeach; ?>
			<a href="<?php echo esc_url( add_query_arg( 'tab', 'inquiries', $base ) ); ?>" class="nav-tab<?php echo 'inquiries' === $current ? ' nav-tab-active' : ''; ?>"<?php echo 'inquiries' === $current ? ' aria-current="page"' : ''; ?>><?php esc_html_e( 'Inquiries', 'matech-core' ); ?></a>
		</nav>

		<form action="options.php" method="post">
			<?php if ( 'inquiries' === $current ) : ?>
				<?php
				settings_fields( 'matech_core' );
				do_settings_sections( 'matech-core-settings' );
				?>
			<?php else : ?>
				<?php settings_fields( 'matech_site' ); ?>
				<input type="hidden" name="<?php echo esc_attr( MATECH_SITE_OPTION ); ?>[_tab]" value="<?php echo esc_attr( $current ); ?>" />
				<table class="form-table" role="presentation">
					<?php foreach ( $tabs[ $current ]['fields'] as $key => $field ) : ?>
						<tr>
							<th scope="row">
								<?php if ( 'checkbox' !== $field[1] && 'image' !== $field[1] ) : ?>
									<label for="<?php echo esc_attr( 'matech-site-' . str_replace( '.', '-', $key ) ); ?>"><?php echo esc_html( $field[0] ); ?></label>
								<?php else : ?>
									<?php echo esc_html( 'checkbox' === $field[1] ? '' : $field[0] ); ?>
								<?php endif; ?>
							</th>
							<td><?php matech_core_site_render_field( $key, $field, 'brand.logo' === $key ? matech_core_site_value( $key ) : ( matech_core_site_settings()[ $key ] ?? '' ) ); ?></td>
						</tr>
					<?php endforeach; ?>
				</table>
			<?php endif; ?>
			<?php submit_button(); ?>
		</form>
	</div>
	<?php
}

/**
 * The former Inquiries → Settings screen now lives in the Inquiries tab.
 *
 * @return void
 */
function matech_core_site_redirect_old_page() {
	global $pagenow;

	// phpcs:ignore WordPress.Security.NonceVerification.Recommended -- Read-only redirect.
	if ( 'edit.php' === $pagenow && isset( $_GET['page'] ) && 'matech-core-settings' === $_GET['page'] ) {
		wp_safe_redirect( admin_url( 'admin.php?page=' . MATECH_SITE_PAGE . '&tab=inquiries' ) );
		exit;
	}
}
// Fires when WordPress is about to refuse the old (no longer registered) page.
add_action( 'admin_page_access_denied', 'matech_core_site_redirect_old_page' );
