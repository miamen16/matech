<?php
/**
 * Card component.
 *
 * The whole card is clickable through a stretched link on the title,
 * which keeps a single, meaningful link for screen readers.
 *
 * @package Matech
 *
 * @param array $args {
 *     @type string   $title       Card title. Required.
 *     @type string   $url         Link target. Optional.
 *     @type string   $text        Short description (plain text).
 *     @type string   $variant     default | elevated | feature | dark. Default default.
 *     @type int      $image_id    Attachment ID (shown above the body).
 *     @type string   $image_size  Image size. Default matech-card.
 *     @type string   $icon        Icon id shown in a tile (feature cards).
 *     @type string   $number      Index label, e.g. "01".
 *     @type string   $meta        Eyebrow above the title (e.g. brand).
 *     @type string[] $tags        Short labels rendered as badges.
 *     @type string   $cta_label   Visible call-to-action text (e.g. "Explore").
 *     @type string   $heading_tag h2 | h3 | h4. Default h3.
 *     @type string   $class       Extra CSS classes.
 * }
 */

defined( 'ABSPATH' ) || exit;

$card = wp_parse_args(
	$args,
	array(
		'title'       => '',
		'url'         => '',
		'text'        => '',
		'variant'     => 'default',
		'image_id'    => 0,
		'image_size'  => 'matech-card',
		'icon'        => '',
		'number'      => '',
		'meta'        => '',
		'tags'        => array(),
		'cta_label'   => '',
		'heading_tag' => 'h3',
		'class'       => '',
	)
);

if ( '' === (string) $card['title'] ) {
	return;
}

$heading_tag = in_array( $card['heading_tag'], array( 'h2', 'h3', 'h4' ), true ) ? $card['heading_tag'] : 'h3';
$variant     = in_array( $card['variant'], array( 'default', 'elevated', 'feature', 'dark' ), true ) ? $card['variant'] : 'default';
$image_id    = absint( $card['image_id'] );
$tags        = array_filter( array_map( 'strval', (array) $card['tags'] ) );

$classes = array( 'c-card', 'c-card--' . $variant );
if ( $card['url'] ) {
	$classes[] = 'c-card--link';
}
if ( $card['class'] ) {
	$classes[] = $card['class'];
}
?>
<article class="<?php echo esc_attr( implode( ' ', $classes ) ); ?>">
	<?php if ( $image_id ) : ?>
		<div class="c-card__media">
			<?php
			echo wp_get_attachment_image(
				$image_id,
				$card['image_size'],
				false,
				array(
					'class'   => 'c-card__image',
					'loading' => 'lazy', // Cards sit below the page hero.
					'sizes'   => '(min-width: 1024px) 400px, (min-width: 640px) 50vw, 100vw',
				)
			);
			?>
		</div>
	<?php endif; ?>

	<div class="c-card__body">
		<?php if ( $card['icon'] || $card['number'] ) : ?>
			<div class="c-card__top">
				<?php if ( $card['icon'] ) : ?>
					<span class="c-card__icon"><?php matech_icon( $card['icon'] ); ?></span>
				<?php endif; ?>
				<?php if ( $card['number'] ) : ?>
					<span class="c-card__number" aria-hidden="true"><?php echo esc_html( $card['number'] ); ?></span>
				<?php endif; ?>
			</div>
		<?php endif; ?>

		<?php if ( $card['meta'] ) : ?>
			<p class="c-card__meta"><?php echo esc_html( $card['meta'] ); ?></p>
		<?php endif; ?>

		<<?php echo tag_escape( $heading_tag ); ?> class="c-card__title">
			<?php if ( $card['url'] ) : ?>
				<a class="c-card__link" href="<?php echo esc_url( $card['url'] ); ?>"><?php echo esc_html( wp_strip_all_tags( $card['title'] ) ); ?></a>
			<?php else : ?>
				<?php echo esc_html( wp_strip_all_tags( $card['title'] ) ); ?>
			<?php endif; ?>
		</<?php echo tag_escape( $heading_tag ); ?>>

		<?php if ( $card['text'] ) : ?>
			<p class="c-card__text"><?php echo esc_html( wp_strip_all_tags( $card['text'] ) ); ?></p>
		<?php endif; ?>

		<?php if ( $tags ) : ?>
			<ul class="c-card__tags">
				<?php foreach ( $tags as $card_tag ) : ?>
					<li><?php matech_component( 'badge', array( 'label' => $card_tag ) ); ?></li>
				<?php endforeach; ?>
			</ul>
		<?php endif; ?>

		<?php if ( $card['url'] ) : ?>
			<span class="c-card__cta" aria-hidden="true">
				<?php
				echo esc_html( $card['cta_label'] ? $card['cta_label'] : __( 'Learn more', 'matech' ) );
				matech_icon( 'arrow-right' );
				?>
			</span>
		<?php endif; ?>
	</div>
</article>
