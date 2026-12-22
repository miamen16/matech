<?php
/**
 * Block: Contact & quote form (matech/contact) — the Request a Quote form
 * next to the contact details from MATECH Settings.
 *
 * @package Matech
 *
 * @param array $args { attributes, content, block }.
 */

defined( 'ABSPATH' ) || exit;

$attrs = (array) ( $args['attributes'] ?? array() );

matech_enqueue_entry_script( 'matech-contact', 'contact' );
?>
<section class="l-section c-contact-section"<?php echo ! empty( $attrs['anchor'] ) ? ' id="' . esc_attr( sanitize_html_class( $attrs['anchor'] ) ) . '"' : ''; ?>>
	<div class="l-container c-contact-layout">
		<?php
		get_template_part(
			'template-parts/contact/quote-form',
			null,
			array(
				'title' => wp_strip_all_tags( (string) ( $attrs['formTitle'] ?? '' ) ),
				'intro' => wp_strip_all_tags( (string) ( $attrs['formIntro'] ?? '' ) ),
			)
		);
		get_template_part( 'template-parts/contact/details', null, array( 'title' => wp_strip_all_tags( (string) ( $attrs['detailsTitle'] ?? '' ) ) ) );
		?>
	</div>
</section>
