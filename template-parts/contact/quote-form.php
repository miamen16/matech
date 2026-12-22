<?php
/**
 * Request a Quote / Inquiry form (Sitemap §06).
 *
 * Solution selector: the 7 domains + Distribution / Turnkey inquiry; it is
 * pre-selected from ?solution= (e.g. links from solution pages). Posts to
 * admin-post.php (inc/forms.php); works without JavaScript.
 *
 * @package Matech
 *
 * @param array $args {
 *     @type string $title Form title.
 *     @type string $intro Form introduction.
 * }
 */

defined( 'ABSPATH' ) || exit;

$form = wp_parse_args(
	$args,
	array(
		'title' => '',
		'intro' => '',
	)
);

// The handler lives in the matech-core plugin. Without it, show direct
// contact options instead of a form that cannot be processed.
if ( ! function_exists( 'matech_inquiry_options' ) ) {
	$phone = (string) matech_theme_option( 'contact.phone' );
	$email = (string) matech_theme_option( 'contact.email' );
	?>
	<div class="c-form-card" id="quote">
		<span id="inquiry" class="c-form-card__anchor"></span>
		<h2 class="c-form-card__title"><?php echo esc_html( $form['title'] ); ?></h2>
		<p class="c-form-card__intro"><?php esc_html_e( 'Please contact our Inside Sales and Presales teams directly by phone or email.', 'matech' ); ?></p>
		<div class="c-page-hero__actions">
			<?php
			matech_component(
				'button',
				array(
					'label'   => $phone,
					'url'     => matech_get_phone_href( $phone ),
					'variant' => 'accent',
					'icon'    => 'phone',
				)
			);
			matech_component(
				'button',
				array(
					'label'   => $email,
					'url'     => 'mailto:' . $email,
					'variant' => 'outline',
					'icon'    => 'mail',
				)
			);
			?>
		</div>
		<?php if ( current_user_can( 'activate_plugins' ) ) : ?>
			<p class="c-form__error"><?php esc_html_e( 'Administrators: activate the "MATECH Core" plugin to enable the quote form.', 'matech' ); ?></p>
		<?php endif; ?>
	</div>
	<?php
	return;
}

$state        = matech_inquiry_state();
$data         = $state['data'];
$field_errors = $state['errors'];
$options      = matech_inquiry_options();

$value = static function ( $key ) use ( $data ) {
	return isset( $data[ $key ] ) ? (string) $data[ $key ] : '';
};

$invalid = static function ( $key ) use ( $field_errors ) {
	return in_array( $key, $field_errors, true );
};

$messages = array(
	'name'     => __( 'Please enter your name.', 'matech' ),
	'company'  => __( 'Company name is too long.', 'matech' ),
	'email'    => __( 'Please enter a valid email address.', 'matech' ),
	'phone'    => __( 'Please enter a valid phone number.', 'matech' ),
	'solution' => __( 'Please choose what your inquiry is about.', 'matech' ),
	'message'  => __( 'Please describe your inquiry (at least 10 characters).', 'matech' ),
	'consent'  => __( 'Please confirm that we may contact you.', 'matech' ),
);

$status_messages = array(
	'sent'    => array( 'success', __( 'Thank you — your request has been sent. Our team will get back to you.', 'matech' ) ),
	'error'   => array( 'error', __( 'Please check the highlighted fields and send the form again.', 'matech' ) ),
	'expired' => array( 'error', __( 'For your security, the form timed out. Your details are kept below — please press “Send request” again.', 'matech' ) ),
	'failed'  => array( 'error', __( 'Sorry, your request could not be sent. Please try again, or contact us by phone or email.', 'matech' ) ),
	'blocked' => array( 'error', __( 'Too many requests were sent from your connection. Please try again later, or contact us by phone or email.', 'matech' ) ),
);

/**
 * Prints the error message for a field.
 *
 * @param string $key Field key.
 */
$field_error = static function ( $key ) use ( $invalid, $messages ) {
	if ( $invalid( $key ) ) {
		printf( '<p class="c-form__error" id="inquiry-%1$s-error">%2$s</p>', esc_attr( $key ), esc_html( $messages[ $key ] ) );
	}
};

$aria = static function ( $key ) use ( $invalid ) {
	return $invalid( $key ) ? sprintf( ' aria-invalid="true" aria-describedby="inquiry-%s-error"', esc_attr( $key ) ) : '';
};
?>
<div class="c-form-card" id="quote">
	<span id="inquiry" class="c-form-card__anchor"></span>

	<?php if ( $form['title'] ) : ?>
		<h2 class="c-form-card__title"><?php echo esc_html( $form['title'] ); ?></h2>
	<?php endif; ?>
	<?php if ( $form['intro'] ) : ?>
		<p class="c-form-card__intro"><?php echo esc_html( $form['intro'] ); ?></p>
	<?php endif; ?>

	<?php if ( $state['status'] ) : ?>
		<div class="c-alert c-alert--<?php echo esc_attr( $status_messages[ $state['status'] ][0] ); ?>" role="<?php echo 'sent' === $state['status'] ? 'status' : 'alert'; ?>" tabindex="-1" data-form-status>
			<?php matech_icon( 'sent' === $state['status'] ? 'check-circle' : 'shield' ); ?>
			<p><?php echo esc_html( $status_messages[ $state['status'] ][1] ); ?></p>
		</div>
	<?php endif; ?>

	<form class="c-form" method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>" novalidate data-inquiry-form data-token-url="<?php echo esc_url( admin_url( 'admin-ajax.php?action=matech_inquiry_token' ) ); ?>">
		<input type="hidden" name="action" value="<?php echo esc_attr( MATECH_INQUIRY_ACTION ); ?>" />
		<?php wp_nonce_field( MATECH_INQUIRY_ACTION, 'matech_inquiry_nonce' ); ?>
		<input type="hidden" name="form_ts" value="<?php echo esc_attr( matech_inquiry_timestamp() ); ?>" />

		<?php
		$product_id = absint( $data['product'] ?? 0 );
		if ( $product_id ) :
			?>
			<input type="hidden" name="inquiry_product" value="<?php echo esc_attr( (string) $product_id ); ?>" />
			<p class="c-form__product">
				<?php matech_icon( 'box' ); ?>
				<span>
					<?php
					/* translators: %s: product name. */
					echo esc_html( sprintf( __( 'Quote request for: %s', 'matech' ), get_the_title( $product_id ) ) );
					?>
				</span>
			</p>
		<?php endif; ?>

		<div class="c-form__hp" aria-hidden="true">
			<label for="inquiry-website"><?php esc_html_e( 'Leave this field empty', 'matech' ); ?></label>
			<input type="text" id="inquiry-website" name="company_website" tabindex="-1" autocomplete="off" />
		</div>

		<div class="c-form__grid">
			<div class="c-form__field">
				<label for="inquiry-name"><?php esc_html_e( 'Full name', 'matech' ); ?> <span class="c-form__req" aria-hidden="true">*</span></label>
				<input type="text" id="inquiry-name" name="inquiry_name" required maxlength="100" autocomplete="name" value="<?php echo esc_attr( $value( 'name' ) ); ?>"<?php echo $aria( 'name' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Escaped in closure. ?> />
				<?php $field_error( 'name' ); ?>
			</div>

			<div class="c-form__field">
				<label for="inquiry-company"><?php esc_html_e( 'Company', 'matech' ); ?></label>
				<input type="text" id="inquiry-company" name="inquiry_company" maxlength="150" autocomplete="organization" value="<?php echo esc_attr( $value( 'company' ) ); ?>"<?php echo $aria( 'company' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Escaped in closure. ?> />
				<?php $field_error( 'company' ); ?>
			</div>

			<div class="c-form__field">
				<label for="inquiry-email"><?php esc_html_e( 'Email', 'matech' ); ?> <span class="c-form__req" aria-hidden="true">*</span></label>
				<input type="email" id="inquiry-email" name="inquiry_email" required maxlength="190" autocomplete="email" value="<?php echo esc_attr( $value( 'email' ) ); ?>"<?php echo $aria( 'email' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Escaped in closure. ?> />
				<?php $field_error( 'email' ); ?>
			</div>

			<div class="c-form__field">
				<label for="inquiry-phone"><?php esc_html_e( 'Phone', 'matech' ); ?> <span class="c-form__req" aria-hidden="true">*</span></label>
				<input type="tel" id="inquiry-phone" name="inquiry_phone" required maxlength="25" autocomplete="tel" value="<?php echo esc_attr( $value( 'phone' ) ); ?>"<?php echo $aria( 'phone' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Escaped in closure. ?> />
				<?php $field_error( 'phone' ); ?>
			</div>

			<div class="c-form__field c-form__field--full">
				<label for="inquiry-solution"><?php esc_html_e( 'Your inquiry is about', 'matech' ); ?> <span class="c-form__req" aria-hidden="true">*</span></label>
				<select id="inquiry-solution" name="inquiry_solution" required<?php echo $aria( 'solution' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Escaped in closure. ?>>
					<option value=""><?php esc_html_e( 'Choose a solution or inquiry type', 'matech' ); ?></option>
					<optgroup label="<?php esc_attr_e( 'Solution domains', 'matech' ); ?>">
						<?php foreach ( $options as $key => $label ) : ?>
							<?php if ( in_array( $key, array( 'distribution', 'turnkey' ), true ) ) : ?>
								<?php continue; ?>
							<?php endif; ?>
							<option value="<?php echo esc_attr( $key ); ?>" <?php selected( $value( 'solution' ), $key ); ?>><?php echo esc_html( $label ); ?></option>
						<?php endforeach; ?>
					</optgroup>
					<optgroup label="<?php esc_attr_e( 'Other inquiries', 'matech' ); ?>">
						<option value="distribution" <?php selected( $value( 'solution' ), 'distribution' ); ?>><?php echo esc_html( $options['distribution'] ); ?></option>
						<option value="turnkey" <?php selected( $value( 'solution' ), 'turnkey' ); ?>><?php echo esc_html( $options['turnkey'] ); ?></option>
					</optgroup>
				</select>
				<?php $field_error( 'solution' ); ?>
			</div>

			<div class="c-form__field c-form__field--full">
				<label for="inquiry-message"><?php esc_html_e( 'Inquiry details', 'matech' ); ?> <span class="c-form__req" aria-hidden="true">*</span></label>
				<textarea id="inquiry-message" name="inquiry_message" required minlength="10" maxlength="5000" rows="6" placeholder="<?php esc_attr_e( 'Quantities, components, site location, timeline…', 'matech' ); ?>"<?php echo $aria( 'message' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Escaped in closure. ?>><?php echo esc_textarea( $value( 'message' ) ); ?></textarea>
				<?php $field_error( 'message' ); ?>
			</div>

			<div class="c-form__field c-form__field--full">
				<label class="c-form__check" for="inquiry-consent">
					<input type="checkbox" id="inquiry-consent" name="inquiry_consent" value="1" required <?php checked( ! empty( $data['consent'] ) ); ?><?php echo $aria( 'consent' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Escaped in closure. ?> />
					<span><?php echo esc_html( matech_theme_option( 'forms.consent' ) ); ?></span>
				</label>
				<?php $field_error( 'consent' ); ?>
			</div>
		</div>

		<div class="c-form__footer">
			<?php
			matech_component(
				'button',
				array(
					'label'      => __( 'Send request', 'matech' ),
					'type'       => 'submit',
					'variant'    => 'accent',
					'size'       => 'large',
					'icon'       => 'arrow-right',
					'attributes' => array( 'data-submit' => true ),
				)
			);
			?>
			<p class="c-form__note"><?php esc_html_e( 'Routed to our Inside Sales and Presales teams. Fields marked * are required.', 'matech' ); ?></p>
		</div>
	</form>
</div>
