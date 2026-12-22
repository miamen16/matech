<?php
/**
 * Block: Solution domains (matech/solutions) — live grid of the published
 * solution domain pages (matech_get_solution_domains()).
 *
 * @package Matech
 *
 * @param array $args { attributes, content, block }.
 */

defined( 'ABSPATH' ) || exit;

$attrs   = (array) ( $args['attributes'] ?? array() );
$domains = matech_get_solution_domains();
$limit   = absint( $attrs['limit'] ?? 0 );

if ( $limit ) {
	$domains = array_slice( $domains, 0, $limit );
}

if ( ! $domains ) {
	return;
}

$intro_label = trim( wp_strip_all_tags( (string) ( $attrs['introLabel'] ?? '' ) ) );
$intro_text  = trim( wp_strip_all_tags( (string) ( $attrs['introText'] ?? '' ) ) );
$intro_links = array_filter(
	(array) ( $attrs['introLinks'] ?? array() ),
	static fn( $intro_link ) => is_array( $intro_link ) && ! empty( $intro_link['label'] ) && ! empty( $intro_link['url'] )
);
$show_intro  = ! empty( $attrs['showIntro'] ) && ( $intro_label || $intro_text || $intro_links );
$link_label  = trim( (string) ( $attrs['cardLinkLabel'] ?? '' ) );
$layout      = $attrs['layout'] ?? 'cards';
$use_intro   = 'intro' === ( $attrs['textSource'] ?? 'summary' );
$text_of     = static fn( $item ) => $use_intro && ! empty( $item['intro'] ) ? $item['intro'] : $item['description'];
$anchor_attr = ! empty( $attrs['anchor'] ) ? ' id="' . esc_attr( sanitize_html_class( $attrs['anchor'] ) ) . '"' : '';

// Related-domain links: leave out the page being viewed.
if ( 'links' === $layout && ! empty( $attrs['excludeCurrent'] ) && function_exists( 'matech_core_current_page_id' ) ) {
	$current = matech_core_current_page_id();
	$domains = array_values( array_filter( $domains, static fn( $domain_item ) => (int) $domain_item['id'] !== $current ) );
}

if ( 'rows' === $layout ) :
	$quote_label = trim( (string) ( $attrs['quoteLinkLabel'] ?? '' ) );
	?>
	<ul class="c-domain-list"<?php echo $anchor_attr; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Escaped above. ?> data-reveal-group>
		<?php foreach ( $domains as $domain_item ) : ?>
			<li class="c-domain-row" data-reveal>
				<div class="c-domain-row__head">
					<span class="c-domain-row__icon"><?php matech_icon( $domain_item['icon'] ); ?></span>
					<span class="c-domain-row__number" aria-hidden="true"><?php echo esc_html( $domain_item['number'] ); ?></span>
				</div>
				<h3 class="c-domain-row__title"><a href="<?php echo esc_url( $domain_item['url'] ); ?>"><?php echo esc_html( $domain_item['title'] ); ?></a></h3>
				<?php if ( $text_of( $domain_item ) ) : ?>
					<p class="c-domain-row__text"><?php echo esc_html( $text_of( $domain_item ) ); ?></p>
				<?php endif; ?>
				<?php if ( $domain_item['components'] ) : ?>
					<ul class="c-chips c-chips--small" aria-label="<?php echo esc_attr( sprintf( /* translators: %s: domain name. */ __( '%s components', 'matech' ), $domain_item['title'] ) ); ?>">
						<?php foreach ( $domain_item['components'] as $part ) : ?>
							<li><?php echo esc_html( $part ); ?></li>
						<?php endforeach; ?>
					</ul>
				<?php endif; ?>
				<div class="c-domain-row__actions">
					<?php
					if ( $link_label ) {
						matech_component(
							'button',
							array(
								'label'   => $link_label,
								'url'     => $domain_item['url'],
								'variant' => 'link',
								'icon'    => 'arrow-right',
							)
						);
					}
					if ( $quote_label ) {
						matech_component(
							'button',
							array(
								'label'   => $quote_label,
								'url'     => matech_get_quote_url( $domain_item['slug'] ),
								'variant' => 'link',
							)
						);
					}
					?>
				</div>
			</li>
		<?php endforeach; ?>
	</ul>
	<?php
	return;
endif;

if ( 'links' === $layout ) :
	if ( ! $domains ) {
		return;
	}
	?>
	<ul class="c-related-grid"<?php echo $anchor_attr; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Escaped above. ?> data-reveal-group>
		<?php foreach ( $domains as $domain_item ) : ?>
			<li data-reveal>
				<a class="c-related-link" href="<?php echo esc_url( $domain_item['url'] ); ?>">
					<span class="c-related-link__icon"><?php matech_icon( $domain_item['icon'] ); ?></span>
					<span class="c-related-link__text">
						<span class="c-related-link__title"><?php echo esc_html( $domain_item['title'] ); ?></span>
						<span class="c-related-link__meta">
							<?php
							/* translators: %d: number of components. */
							echo esc_html( sprintf( _n( '%d component', '%d components', count( $domain_item['components'] ), 'matech' ), count( $domain_item['components'] ) ) );
							?>
						</span>
					</span>
					<?php matech_icon( 'arrow-right', '', 'c-related-link__arrow' ); ?>
				</a>
			</li>
		<?php endforeach; ?>
	</ul>
	<?php
	return;
endif;

if ( 'categories' === $layout ) :
	?>
	<ul class="l-grid l-grid--4 c-plain-list"<?php echo $anchor_attr; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Escaped above. ?> data-reveal-group>
		<?php foreach ( $domains as $domain_item ) : ?>
			<li data-reveal>
				<?php
				matech_component(
					'card',
					array(
						'title'     => $domain_item['title'],
						'url'       => $domain_item['url'],
						'icon'      => $domain_item['icon'],
						'number'    => $domain_item['number'],
						'variant'   => 'feature',
						/* translators: %d: number of components. */
						'text'      => sprintf( _n( '%d component category', '%d component categories', count( $domain_item['components'] ), 'matech' ), count( $domain_item['components'] ) ),
						'cta_label' => $link_label,
					)
				);
				?>
			</li>
		<?php endforeach; ?>
	</ul>
	<?php
	return;
endif;
?>
<ul class="c-solutions-grid<?php echo $show_intro ? '' : ' c-solutions-grid--no-intro'; ?>"<?php echo $anchor_attr; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Escaped above. ?> data-reveal-group>
	<?php if ( $show_intro ) : ?>
		<li class="c-solutions-grid__intro" data-reveal>
			<div class="c-solutions-intro is-dark u-bg-glow">
				<span class="c-solutions-intro__number"><?php echo esc_html( number_format_i18n( count( matech_get_solution_domains() ) ) ); ?></span>
				<?php if ( $intro_label ) : ?>
					<p class="c-solutions-intro__label"><?php echo esc_html( $intro_label ); ?></p>
				<?php endif; ?>
				<?php if ( $intro_text ) : ?>
					<p class="c-solutions-intro__text"><?php echo esc_html( $intro_text ); ?></p>
				<?php endif; ?>
				<?php
				foreach ( $intro_links as $intro_link ) {
					matech_component(
						'button',
						array(
							'label'   => (string) $intro_link['label'],
							'url'     => (string) $intro_link['url'],
							'variant' => 'link',
							'icon'    => 'arrow-right',
						)
					);
				}
				?>
			</div>
		</li>
	<?php endif; ?>

	<?php foreach ( $domains as $solution ) : ?>
		<li data-reveal>
			<?php
			matech_component(
				'card',
				array(
					'title'     => $solution['title'],
					'url'       => $solution['url'],
					'text'      => $text_of( $solution ),
					'icon'      => $solution['icon'],
					'number'    => $solution['number'],
					'variant'   => 'feature',
					'cta_label' => $link_label,
				)
			);
			?>
		</li>
	<?php endforeach; ?>
</ul>
