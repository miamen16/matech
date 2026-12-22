<?php
/**
 * Block: Client portfolio (matech/clients) — clients from the Clients menu
 * (one group), as a list of names with notes, a directory grouped by
 * sub-group, or a logo wall. Clients
 * without a logo yet show their name in the logo wall.
 *
 * @package Matech
 *
 * @param array $args { attributes, content, block }.
 */

defined( 'ABSPATH' ) || exit;

$attrs   = $args['attributes'] ?? array();
$group   = sanitize_key( $attrs['group'] ?? 'government' );
$group   = '' !== $group ? $group : 'government';
$clients = matech_get_client_items( $group );
$icon    = 'government' === $group ? 'landmark' : 'building';

if ( ! $clients ) {
	return;
}

if ( 'directory' === ( $attrs['layout'] ?? 'list' ) ) :
	// Sub-groups (child categories in Clients → Groups) in the order of their
	// first client; clients without a sub-group come last.
	$sections = array();
	foreach ( $clients as $client ) {
		$sections[ $client['subgroup'] ?? '' ][] = $client;
	}
	if ( isset( $sections[''] ) ) {
		$ungrouped = $sections[''];
		unset( $sections[''] );
		$sections[''] = $ungrouped;
	}
	?>
	<div class="c-client-directory">
		<?php foreach ( $sections as $subgroup => $members ) : ?>
			<div class="c-client-directory__group">
				<?php if ( '' !== $subgroup ) : ?>
					<h3 class="c-client-directory__title"><?php echo esc_html( $subgroup ); ?> <span class="c-client-directory__count"><?php echo esc_html( number_format_i18n( count( $members ) ) ); ?></span></h3>
				<?php endif; ?>
				<ul class="c-client-cards" data-reveal-group>
					<?php foreach ( $members as $client ) : ?>
						<li class="c-client-card" data-reveal>
							<div class="c-client-card__head">
								<span class="c-client-card__icon"><?php matech_icon( $icon ); ?></span>
								<?php if ( '' !== $client['sector'] ) : ?>
									<p class="c-client-card__sector"><?php echo esc_html( $client['sector'] ); ?></p>
								<?php endif; ?>
							</div>
							<h4 class="c-client-card__name"><?php echo esc_html( $client['name'] ); ?></h4>
							<?php if ( '' !== $client['note'] && $client['note'] !== $client['country'] ) : ?>
								<p class="c-client-card__note"><?php echo esc_html( $client['note'] ); ?></p>
							<?php endif; ?>
							<?php if ( '' !== $client['description'] ) : ?>
								<p class="c-client-card__text"><?php echo esc_html( $client['description'] ); ?></p>
							<?php endif; ?>
							<?php if ( '' !== $client['country'] ) : ?>
								<p class="c-client-card__country">
									<?php matech_icon( 'globe' ); ?>
									<span class="screen-reader-text"><?php esc_html_e( 'Country:', 'matech' ); ?> </span><?php echo esc_html( $client['country'] ); ?>
								</p>
							<?php endif; ?>
						</li>
					<?php endforeach; ?>
				</ul>
			</div>
		<?php endforeach; ?>
	</div>
	<?php
	return;
endif;

if ( 'logos' === ( $attrs['layout'] ?? 'list' ) ) :
	$show_names = ! isset( $attrs['showNames'] ) || $attrs['showNames'];
	?>
	<ul class="c-client-logos" data-reveal-group>
		<?php foreach ( $clients as $client ) : ?>
			<?php
			$has_logo = ! empty( $client['logo_id'] ) && wp_attachment_is_image( $client['logo_id'] );
			$item_tag = '' !== ( $client['website'] ?? '' ) ? 'a' : 'div';
			?>
			<li class="c-client-logos__item<?php echo $has_logo ? '' : ' c-client-logos__item--text'; ?>" data-reveal>
				<<?php echo esc_html( $item_tag ); ?> class="c-client-logos__inner"<?php echo 'a' === $item_tag ? ' href="' . esc_url( $client['website'] ) . '" target="_blank" rel="noopener"' : ''; ?>>
					<?php if ( $has_logo ) : ?>
						<span class="c-client-logos__media">
							<?php
							echo wp_get_attachment_image(
								$client['logo_id'],
								'medium',
								false,
								array(
									'class'   => 'c-client-logos__logo',
									'alt'     => $client['logo_alt'],
									'loading' => 'lazy',
									'sizes'   => '(min-width: 64em) 12rem, (min-width: 40em) 30vw, 45vw',
								)
							);
							?>
						</span>
					<?php endif; ?>
					<?php if ( $show_names || ! $has_logo ) : ?>
						<span class="c-client-logos__name"><?php echo esc_html( $client['name'] ); ?></span>
						<?php if ( ! $has_logo && '' !== $client['note'] ) : ?>
							<span class="c-client-logos__note"><?php echo esc_html( $client['note'] ); ?></span>
						<?php endif; ?>
					<?php endif; ?>
					<?php if ( 'a' === $item_tag ) : ?>
						<span class="screen-reader-text"><?php esc_html_e( '(opens in a new tab)', 'matech' ); ?></span>
					<?php endif; ?>
				</<?php echo esc_html( $item_tag ); ?>>
			</li>
		<?php endforeach; ?>
	</ul>
	<?php
	return;
endif;
?>
<ul class="c-client-grid" data-reveal-group>
	<?php foreach ( $clients as $client ) : ?>
		<li class="c-client" data-reveal>
			<span class="c-client__icon"><?php matech_icon( $icon ); ?></span>
			<span class="c-client__text">
				<span class="c-client__name"><?php echo esc_html( $client['name'] ); ?></span>
				<?php if ( '' !== $client['note'] ) : ?>
					<span class="c-client__note"><?php echo esc_html( $client['note'] ); ?></span>
				<?php endif; ?>
			</span>
		</li>
	<?php endforeach; ?>
</ul>
