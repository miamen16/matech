<?php
/**
 * Block: Departments (matech/departments) — departments from MATECH
 * Settings as chips, plus extra chips typed in the block.
 *
 * @package Matech
 *
 * @param array $args { attributes, content, block }.
 */

defined( 'ABSPATH' ) || exit;

$chips = array_merge(
	matech_option_lines( 'company.departments' ),
	matech_split_lines( (string) ( $args['attributes']['extra'] ?? '' ) )
);

if ( ! $chips ) {
	return;
}
?>
<ul class="c-chips">
	<?php foreach ( $chips as $chip ) : ?>
		<li><?php echo esc_html( $chip ); ?></li>
	<?php endforeach; ?>
</ul>
