<?php
/**
 * Block: Projects (matech/projects) — live from the Projects menu.
 *
 * Layouts:
 * - featured: the featured project card + the client portfolio
 *   (client lists: MATECH Site Settings → Projects & clients).
 * - grid: cards of the most recent projects (optionally one category).
 *
 * @package Matech
 *
 * @param array $args { attributes, content, block }.
 */

defined( 'ABSPATH' ) || exit;

$attrs    = (array) ( $args['attributes'] ?? array() );
$category = sanitize_title( (string) ( $attrs['category'] ?? '' ) );
$anchor   = ! empty( $attrs['anchor'] ) ? ' id="' . esc_attr( sanitize_html_class( $attrs['anchor'] ) ) . '"' : '';

if ( 'grid' === ( $attrs['layout'] ?? 'featured' ) ) {
	$projects = function_exists( 'matech_core_projects' )
		? matech_core_projects(
			array(
				'category' => $category,
				'limit'    => min( 12, max( 1, absint( $attrs['limit'] ?? 3 ) ) ),
			)
		)
		: array();

	if ( ! $projects ) {
		return;
	}
	?>
	<ul class="l-grid l-grid--3 c-plain-list c-block-projects"<?php echo $anchor; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Escaped above. ?> data-reveal-group>
		<?php foreach ( $projects as $project ) : ?>
			<li data-reveal>
				<?php
				matech_component(
					'card',
					array(
						'title'     => $project['title'],
						'url'       => $project['url'],
						'text'      => $project['text'],
						'meta'      => $project['client'],
						'image_id'  => $project['image_id'],
						'icon'      => $project['image_id'] ? '' : 'tools',
						'tags'      => array_slice( $project['solutions'], 0, 2 ),
						'cta_label' => __( 'View project', 'matech' ),
					)
				);
				?>
			</li>
		<?php endforeach; ?>
	</ul>
	<?php
	return;
}

$project = matech_get_featured_project( $category );
$label   = trim( (string) ( $attrs['featuredLabel'] ?? '' ) );
if ( '' !== $label ) {
	$project['label'] = $label;
}
$card_args = array(
	'project' => $project,
	'link'    => ! empty( $attrs['linkFeatured'] ),
);

if ( 'turnkey' === ( $attrs['layout'] ?? 'featured' ) ) :
	$turnkey = matech_get_turnkey_projects();
	$points  = matech_split_lines( (string) ( $attrs['turnkeyPoints'] ?? '' ) );
	?>
	<div class="c-home-projects__grid"<?php echo $anchor; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Escaped above. ?>>
		<?php
		if ( '' !== $project['title'] ) {
			get_template_part( 'template-parts/projects/featured', null, $card_args );
		}
		?>
		<div class="c-turnkey" data-reveal>
			<span class="c-turnkey__icon"><?php matech_icon( 'tools' ); ?></span>
			<?php if ( ! empty( $attrs['turnkeyTitle'] ) ) : ?>
				<h3 class="c-turnkey__title"><?php echo esc_html( wp_strip_all_tags( (string) $attrs['turnkeyTitle'] ) ); ?></h3>
			<?php endif; ?>
			<?php if ( ! empty( $attrs['turnkeyIntro'] ) ) : ?>
				<p class="c-turnkey__intro"><?php echo esc_html( wp_strip_all_tags( (string) $attrs['turnkeyIntro'] ) ); ?></p>
			<?php endif; ?>
			<?php if ( $turnkey ) : ?>
				<?php
				matech_component(
					'accordion',
					array(
						'items' => $turnkey,
						'name'  => 'turnkey-projects',
					)
				);
				?>
			<?php else : ?>
				<?php if ( $points ) : ?>
					<ul class="c-checklist">
						<?php foreach ( $points as $point ) : ?>
							<li><?php matech_icon( 'check-circle' ); ?><span><?php echo esc_html( $point ); ?></span></li>
						<?php endforeach; ?>
					</ul>
				<?php endif; ?>
				<?php
				if ( ! empty( $attrs['turnkeyLinkLabel'] ) && ! empty( $attrs['turnkeyLinkUrl'] ) ) {
					matech_component(
						'button',
						array(
							'label'   => (string) $attrs['turnkeyLinkLabel'],
							'url'     => (string) $attrs['turnkeyLinkUrl'],
							'variant' => 'link',
							'icon'    => 'arrow-right',
						)
					);
				}
				?>
			<?php endif; ?>
		</div>
	</div>
	<?php
	return;
endif;

$groups = array();

if ( ! empty( $attrs['showClients'] ) ) {
	$groups = array_filter(
		array(
			array(
				'title'   => trim( (string) ( $attrs['governmentTitle'] ?? '' ) ),
				'icon'    => 'landmark',
				'clients' => matech_get_clients( 'government' ),
				'note'    => (string) matech_theme_option( 'clients.highlight' ),
			),
			array(
				'title'   => trim( (string) ( $attrs['enterpriseTitle'] ?? '' ) ),
				'icon'    => 'building',
				'clients' => matech_get_clients( 'enterprise' ),
				'note'    => '',
			),
		),
		static fn( $group ) => '' !== $group['title'] && $group['clients']
	);
}

if ( '' === $project['title'] && ! $groups ) {
	return;
}

$show_count = 6;
?>
<div class="c-home-projects__grid<?php echo $groups ? '' : ' c-home-projects__grid--single'; ?>"<?php echo $anchor; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Escaped above. ?> data-reveal-group>
	<?php
	if ( '' !== $project['title'] ) {
		get_template_part( 'template-parts/projects/featured', null, $card_args );
	}
	?>

	<?php if ( $groups ) : ?>
		<div class="c-portfolio" data-reveal>
			<?php foreach ( $groups as $group ) : ?>
				<?php
				$count      = count( $group['clients'] );
				$more_count = $count - $show_count;
				?>
				<div class="c-portfolio__group">
					<div class="c-portfolio__head">
						<span class="c-portfolio__icon"><?php matech_icon( $group['icon'] ); ?></span>
						<p class="c-portfolio__count">
							<strong data-count-to="<?php echo esc_attr( (string) $count ); ?>"><?php echo esc_html( number_format_i18n( $count ) ); ?></strong>
							<span><?php echo esc_html( $group['title'] ); ?></span>
						</p>
					</div>

					<?php if ( $group['note'] ) : ?>
						<p class="c-portfolio__note"><?php matech_icon( 'check-circle' ); ?><?php echo esc_html( $group['note'] ); ?></p>
					<?php endif; ?>

					<ul class="c-portfolio__clients">
						<?php foreach ( array_slice( $group['clients'], 0, $show_count ) as $client_name ) : ?>
							<li><?php echo esc_html( $client_name ); ?></li>
						<?php endforeach; ?>
						<?php if ( $more_count > 0 ) : ?>
							<li class="c-portfolio__more">
								<?php
								/* translators: %s: number of additional clients. */
								echo esc_html( sprintf( __( '+%s more', 'matech' ), number_format_i18n( $more_count ) ) );
								?>
							</li>
						<?php endif; ?>
					</ul>
				</div>
			<?php endforeach; ?>
		</div>
	<?php endif; ?>
</div>
