<?php
/**
 * Block: Card (matech/card).
 *
 * The card grid's style decides the markup:
 * - capability: glass panel on navy (icon, number, title, text, checklist,
 *   optional range bar, link).
 * - sector:     icon tile (icon, title, text).
 * - others:     the theme's card component.
 *
 * @package Matech
 *
 * @param array $args { attributes, content, block }.
 */

defined( 'ABSPATH' ) || exit;

$attrs       = (array) ( $args['attributes'] ?? array() );
$context     = isset( $args['block'] ) && $args['block'] instanceof WP_Block ? (array) $args['block']->context : array();
$block_title = trim( wp_strip_all_tags( (string) ( $attrs['title'] ?? '' ) ) );
$variant     = (string) ( $context['matech/cardVariant'] ?? 'default' );
$heading_tag = 'h' . min( 4, max( 2, (int) ( $context['matech/cardHeading'] ?? 3 ) ) );
$icon        = sanitize_key( (string) ( $attrs['icon'] ?? '' ) );
$text        = trim( wp_strip_all_tags( (string) ( $attrs['text'] ?? '' ) ) );
$url         = trim( (string) ( $attrs['url'] ?? '' ) );
$link_label  = trim( (string) ( $attrs['linkLabel'] ?? '' ) );

if ( '' === $block_title ) {
	return;
}

if ( 'capability' === $variant ) :
	$points      = matech_split_lines( (string) ( $attrs['points'] ?? '' ) );
	$range_start = trim( (string) ( $attrs['rangeStart'] ?? '' ) );
	$range_end   = trim( (string) ( $attrs['rangeEnd'] ?? '' ) );
	?>
	<article class="c-capability" data-reveal>
		<div class="c-capability__head">
			<?php if ( $icon ) : ?>
				<span class="c-capability__icon"><?php matech_icon( $icon ); ?></span>
			<?php endif; ?>
			<span class="c-capability__number" aria-hidden="true"></span>
		</div>

		<<?php echo tag_escape( $heading_tag ); ?> class="c-capability__title"><?php echo esc_html( $block_title ); ?></<?php echo tag_escape( $heading_tag ); ?>>

		<?php if ( $text ) : ?>
			<p class="c-capability__text"><?php echo esc_html( $text ); ?></p>
		<?php endif; ?>

		<?php if ( $points ) : ?>
			<ul class="c-checklist c-checklist--inverse">
				<?php foreach ( $points as $point ) : ?>
					<li><?php matech_icon( 'check-circle' ); ?><span><?php echo esc_html( $point ); ?></span></li>
				<?php endforeach; ?>
			</ul>
		<?php endif; ?>

		<?php if ( $range_start && $range_end ) : ?>
			<div class="c-rack-range" role="img" aria-label="<?php echo esc_attr( sprintf( /* translators: 1: range start, 2: range end. */ __( 'From %1$s to %2$s', 'matech' ), $range_start, $range_end ) ); ?>">
				<span class="c-rack-range__end"><?php echo esc_html( $range_start ); ?></span>
				<span class="c-rack-range__track" aria-hidden="true"></span>
				<span class="c-rack-range__end"><?php echo esc_html( $range_end ); ?></span>
			</div>
		<?php endif; ?>

		<?php if ( $url && $link_label ) : ?>
			<div class="c-capability__action">
				<?php
				matech_component(
					'button',
					array(
						'label'   => $link_label,
						'url'     => $url,
						'variant' => 'link',
						'icon'    => 'arrow-right',
					)
				);
				?>
			</div>
		<?php endif; ?>
	</article>
	<?php
	return;
endif;

if ( 'pillar' === $variant || 'pillar-dark' === $variant ) :
	$points = matech_split_lines( (string) ( $attrs['points'] ?? '' ) );
	$rows   = 'rows' === ( $attrs['pointsStyle'] ?? 'checklist' );
	?>
	<article class="c-pillar<?php echo 'pillar-dark' === $variant ? ' c-pillar--dark' : ''; ?>" data-reveal>
		<div class="c-pillar__head">
			<?php if ( $icon ) : ?>
				<span class="c-pillar__icon"><?php matech_icon( $icon ); ?></span>
			<?php endif; ?>
			<<?php echo tag_escape( $heading_tag ); ?> class="c-pillar__title"><?php echo esc_html( $block_title ); ?></<?php echo tag_escape( $heading_tag ); ?>>
		</div>
		<?php if ( $text ) : ?>
			<p><?php echo esc_html( $text ); ?></p>
		<?php endif; ?>
		<?php if ( $points && $rows ) : ?>
			<dl class="c-pillar__rows">
				<?php foreach ( $points as $point ) : ?>
					<?php $pair = array_map( 'trim', explode( ':', $point, 2 ) ); ?>
					<div class="c-pillar__row">
						<dt><?php echo esc_html( $pair[0] ); ?></dt>
						<dd><?php echo esc_html( $pair[1] ?? '' ); ?></dd>
					</div>
				<?php endforeach; ?>
			</dl>
		<?php elseif ( $points ) : ?>
			<ul class="c-checklist">
				<?php foreach ( $points as $point ) : ?>
					<li><?php matech_icon( 'check-circle' ); ?><span><?php echo esc_html( $point ); ?></span></li>
				<?php endforeach; ?>
			</ul>
		<?php endif; ?>
		<?php if ( $url && $link_label ) : ?>
			<div class="c-pillar__action">
				<?php
				matech_component(
					'button',
					array(
						'label'   => $link_label,
						'url'     => $url,
						'variant' => 'link',
						'icon'    => 'arrow-right',
					)
				);
				?>
			</div>
		<?php endif; ?>
	</article>
	<?php
	return;
endif;

if ( 'service' === $variant ) :
	?>
	<div class="c-service" data-reveal>
		<?php if ( $icon ) : ?>
			<span class="c-service__icon"><?php matech_icon( $icon ); ?></span>
		<?php endif; ?>
		<<?php echo tag_escape( $heading_tag ); ?> class="c-service__title"><?php echo esc_html( $block_title ); ?></<?php echo tag_escape( $heading_tag ); ?>>
		<?php if ( $text ) : ?>
			<p class="c-service__text"><?php echo esc_html( $text ); ?></p>
		<?php endif; ?>
	</div>
	<?php
	return;
endif;

if ( 'related' === $variant ) :
	if ( ! $url ) {
		return;
	}
	?>
	<li data-reveal>
		<a class="c-related-link" href="<?php echo esc_url( $url ); ?>">
			<?php if ( $icon ) : ?>
				<span class="c-related-link__icon"><?php matech_icon( $icon ); ?></span>
			<?php endif; ?>
			<span class="c-related-link__text">
				<span class="c-related-link__title"><?php echo esc_html( $block_title ); ?></span>
				<?php if ( $text ) : ?>
					<span class="c-related-link__meta"><?php echo esc_html( $text ); ?></span>
				<?php endif; ?>
			</span>
			<?php matech_icon( 'arrow-right', '', 'c-related-link__arrow' ); ?>
		</a>
	</li>
	<?php
	return;
endif;

if ( 'info' === $variant ) :
	$range_start = trim( (string) ( $attrs['rangeStart'] ?? '' ) );
	$range_end   = trim( (string) ( $attrs['rangeEnd'] ?? '' ) );
	$meta        = trim( (string) ( $attrs['meta'] ?? '' ) );
	?>
	<div class="c-info-card" data-reveal>
		<?php if ( $icon ) : ?>
			<span class="c-info-card__icon"><?php matech_icon( $icon ); ?></span>
		<?php endif; ?>
		<?php if ( $meta ) : ?>
			<p class="c-info-card__eyebrow"><?php echo esc_html( $meta ); ?></p>
		<?php endif; ?>
		<p class="c-info-card__title"><?php echo esc_html( $block_title ); ?></p>
		<?php if ( $text ) : ?>
			<p class="c-info-card__text"><?php echo esc_html( $text ); ?></p>
		<?php endif; ?>
		<?php if ( $range_start && $range_end ) : ?>
			<div class="c-rack-range" role="img" aria-label="<?php echo esc_attr( sprintf( /* translators: 1: range start, 2: range end. */ __( 'From %1$s to %2$s', 'matech' ), $range_start, $range_end ) ); ?>">
				<span class="c-rack-range__end"><?php echo esc_html( $range_start ); ?></span>
				<span class="c-rack-range__track" aria-hidden="true"></span>
				<span class="c-rack-range__end"><?php echo esc_html( $range_end ); ?></span>
			</div>
		<?php endif; ?>
		<?php
		if ( $url && $link_label ) {
			matech_component(
				'button',
				array(
					'label'   => $link_label,
					'url'     => $url,
					'variant' => 'primary',
					'icon'    => 'arrow-right',
					'block'   => true,
				)
			);
		}
		?>
	</div>
	<?php
	return;
endif;

if ( 'sector' === $variant ) :
	?>
	<div class="c-sector" data-reveal>
		<?php if ( $icon ) : ?>
			<span class="c-sector__icon"><?php matech_icon( $icon ); ?></span>
		<?php endif; ?>
		<<?php echo tag_escape( $heading_tag ); ?> class="c-sector__title">
			<?php if ( $url ) : ?>
				<a href="<?php echo esc_url( $url ); ?>"><?php echo esc_html( $block_title ); ?></a>
			<?php else : ?>
				<?php echo esc_html( $block_title ); ?>
			<?php endif; ?>
		</<?php echo tag_escape( $heading_tag ); ?>>
		<?php if ( $text ) : ?>
			<p class="c-sector__text"><?php echo esc_html( $text ); ?></p>
		<?php endif; ?>
	</div>
	<?php
	return;
endif;

matech_component(
	'card',
	array(
		'title'       => $block_title,
		'text'        => $text,
		'url'         => $url,
		'cta_label'   => $link_label,
		'icon'        => absint( $attrs['imageId'] ?? 0 ) ? '' : $icon,
		'image_id'    => absint( $attrs['imageId'] ?? 0 ),
		'meta'        => (string) ( $attrs['meta'] ?? '' ),
		'variant'     => $variant,
		'heading_tag' => $heading_tag,
	)
);
