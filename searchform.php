<?php
/**
 * Accessible search form (used by get_search_form()).
 *
 * @package Matech
 */

defined( 'ABSPATH' ) || exit;

$field_id = wp_unique_id( 'search-field-' );
?>
<form role="search" method="get" class="c-search-form" action="<?php echo esc_url( home_url( '/' ) ); ?>">
	<label class="screen-reader-text" for="<?php echo esc_attr( $field_id ); ?>"><?php esc_html_e( 'Search for:', 'matech' ); ?></label>
	<input
		type="search"
		id="<?php echo esc_attr( $field_id ); ?>"
		class="c-search-form__field"
		name="s"
		value="<?php echo esc_attr( get_search_query() ); ?>"
		placeholder="<?php esc_attr_e( 'Search…', 'matech' ); ?>"
	/>
	<button type="submit" class="c-button c-button--primary c-search-form__submit">
		<?php matech_icon( 'search' ); ?>
		<span><?php esc_html_e( 'Search', 'matech' ); ?></span>
	</button>
</form>
