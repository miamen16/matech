<?php
/**
 * Extra fields on menu items (Appearance → Menus):
 *
 * - Mega menu   (top-level items with children, e.g. Solutions)
 * - Icon        (shown on mega-menu items)
 * - Highlight   (mega-menu child shown in the panel's side column,
 *                e.g. System Integration, Products & Stock)
 *
 * The item "Description" (core field, enable it in Screen Options) is
 * shown under mega-menu items and as the panel intro on the parent.
 *
 * @package Matech
 */

defined( 'ABSPATH' ) || exit;

const MATECH_MEGA_META_KEY     = '_matech_mega_menu';
const MATECH_FEATURED_META_KEY = '_matech_menu_featured';
const MATECH_ICON_META_KEY     = '_matech_menu_icon';

/**
 * Icons selectable for menu items (ids in assets/icons/sprite.svg).
 *
 * @return array<string, string> Icon id => label.
 */
function matech_menu_icon_choices() {
	return array(
		''        => __( '— None —', 'matech' ),
		'cable'   => __( 'Copper cable', 'matech' ),
		'fiber'   => __( 'Fiber', 'matech' ),
		'link'    => __( 'Connectivity', 'matech' ),
		'server'  => __( 'Server / rack', 'matech' ),
		'network' => __( 'Network', 'matech' ),
		'shield'  => __( 'Security', 'matech' ),
		'bolt'    => __( 'Power', 'matech' ),
		'tools'   => __( 'Tools / services', 'matech' ),
		'box'     => __( 'Products / stock', 'matech' ),
		'layers'  => __( 'Layers', 'matech' ),
		'users'   => __( 'Team', 'matech' ),
		'gauge'   => __( 'Monitoring', 'matech' ),
	);
}

/**
 * Whether a menu item is flagged as a mega menu.
 *
 * @param int $item_id Menu item post ID.
 * @return bool
 */
function matech_menu_item_is_mega( $item_id ) {
	return '1' === get_post_meta( $item_id, MATECH_MEGA_META_KEY, true );
}

/**
 * Whether a mega-menu child is highlighted (side column).
 *
 * @param int $item_id Menu item post ID.
 * @return bool
 */
function matech_menu_item_is_featured( $item_id ) {
	return '1' === get_post_meta( $item_id, MATECH_FEATURED_META_KEY, true );
}

/**
 * Icon id of a menu item, validated against the allowed list.
 *
 * @param int $item_id Menu item post ID.
 * @return string Empty when none.
 */
function matech_menu_item_icon( $item_id ) {
	$icon = (string) get_post_meta( $item_id, MATECH_ICON_META_KEY, true );

	return array_key_exists( $icon, matech_menu_icon_choices() ) ? $icon : '';
}

/**
 * Renders the fields inside each menu item's settings panel.
 *
 * @param int $item_id Menu item ID.
 * @return void
 */
function matech_menu_item_fields( $item_id ) {
	$id = (string) $item_id;
	wp_nonce_field( 'matech_menu_item_' . $id, 'matech_menu_item_nonce_' . $id );
	?>
	<p class="field-matech-mega description description-wide">
		<label for="matech-mega-<?php echo esc_attr( $id ); ?>">
			<input type="checkbox" id="matech-mega-<?php echo esc_attr( $id ); ?>" name="matech_mega_menu[<?php echo esc_attr( $id ); ?>]" value="1" <?php checked( matech_menu_item_is_mega( $item_id ) ); ?> />
			<?php esc_html_e( 'Mega menu: show the submenu as a full-width panel (top-level items only)', 'matech' ); ?>
		</label>
	</p>
	<p class="field-matech-featured description description-wide">
		<label for="matech-featured-<?php echo esc_attr( $id ); ?>">
			<input type="checkbox" id="matech-featured-<?php echo esc_attr( $id ); ?>" name="matech_menu_featured[<?php echo esc_attr( $id ); ?>]" value="1" <?php checked( matech_menu_item_is_featured( $item_id ) ); ?> />
			<?php esc_html_e( 'Highlight: show in the mega panel’s side column (mega-menu children only)', 'matech' ); ?>
		</label>
	</p>
	<p class="field-matech-icon description description-wide">
		<label for="matech-icon-<?php echo esc_attr( $id ); ?>">
			<?php esc_html_e( 'Icon (mega-menu items)', 'matech' ); ?><br />
			<select id="matech-icon-<?php echo esc_attr( $id ); ?>" name="matech_menu_icon[<?php echo esc_attr( $id ); ?>]" class="widefat">
				<?php foreach ( matech_menu_icon_choices() as $value => $label ) : ?>
					<option value="<?php echo esc_attr( $value ); ?>" <?php selected( matech_menu_item_icon( $item_id ), $value ); ?>><?php echo esc_html( $label ); ?></option>
				<?php endforeach; ?>
			</select>
		</label>
	</p>
	<?php
}
add_action( 'wp_nav_menu_item_custom_fields', 'matech_menu_item_fields' );

/**
 * Saves the fields.
 *
 * @param int $menu_id         Menu ID.
 * @param int $menu_item_db_id Menu item ID.
 * @return void
 */
function matech_save_menu_item_fields( $menu_id, $menu_item_db_id ) {
	$id        = (string) $menu_item_db_id;
	$nonce_key = 'matech_menu_item_nonce_' . $id;

	if (
		! isset( $_POST[ $nonce_key ] )
		|| ! wp_verify_nonce( sanitize_key( wp_unslash( $_POST[ $nonce_key ] ) ), 'matech_menu_item_' . $id )
		|| ! current_user_can( 'edit_theme_options' )
	) {
		return;
	}

	$flags = array(
		MATECH_MEGA_META_KEY     => isset( $_POST['matech_mega_menu'][ $id ] ),
		MATECH_FEATURED_META_KEY => isset( $_POST['matech_menu_featured'][ $id ] ),
	);

	foreach ( $flags as $meta_key => $enabled ) {
		if ( $enabled ) {
			update_post_meta( $menu_item_db_id, $meta_key, '1' );
		} else {
			delete_post_meta( $menu_item_db_id, $meta_key );
		}
	}

	$icon = isset( $_POST['matech_menu_icon'][ $id ] ) ? sanitize_key( wp_unslash( $_POST['matech_menu_icon'][ $id ] ) ) : '';

	if ( '' !== $icon && array_key_exists( $icon, matech_menu_icon_choices() ) ) {
		update_post_meta( $menu_item_db_id, MATECH_ICON_META_KEY, $icon );
	} else {
		delete_post_meta( $menu_item_db_id, MATECH_ICON_META_KEY );
	}
}
add_action( 'wp_update_nav_menu_item', 'matech_save_menu_item_fields', 10, 2 );
