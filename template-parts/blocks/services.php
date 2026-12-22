<?php
/**
 * Block: Services (matech/services) — the "Services" field of the System
 * Integration page, so the list is written once and shown everywhere.
 *
 * Styles: cards (numbered feature cards), tiles (navy tiles for dark
 * sections), checklist (titles only).
 *
 * @package Matech
 *
 * @param array $args { attributes, content, block }.
 */

defined( 'ABSPATH' ) || exit;

$attrs    = (array) ( $args['attributes'] ?? array() );
$services = matech_get_services();
$style    = $attrs['layout'] ?? 'cards';
$icons    = array( 'tools', 'check-circle', 'fiber', 'users' );

if ( ! $services ) {
	return;
}

if ( 'checklist' === $style ) : ?>
	<ul class="c-checklist">
		<?php foreach ( $services as $service ) : ?>
			<li><?php matech_icon( 'check-circle' ); ?><span><?php echo esc_html( $service['title'] ); ?></span></li>
		<?php endforeach; ?>
	</ul>
	<?php
	return;
endif;

if ( 'tiles' === $style ) :
	?>
	<ul class="c-service-grid" data-reveal-group>
		<?php foreach ( $services as $index => $service ) : ?>
			<li class="c-service" data-reveal>
				<span class="c-service__icon"><?php matech_icon( $icons[ $index % count( $icons ) ] ); ?></span>
				<h3 class="c-service__title"><?php echo esc_html( $service['title'] ); ?></h3>
				<?php if ( $service['text'] ) : ?>
					<p class="c-service__text"><?php echo esc_html( $service['text'] ); ?></p>
				<?php endif; ?>
			</li>
		<?php endforeach; ?>
	</ul>
	<?php
	return;
endif;

$columns = min( 4, max( 2, absint( $attrs['columns'] ?? 2 ) ) );
?>
<ul class="l-grid l-grid--<?php echo (int) $columns; ?> c-plain-list" data-reveal-group>
	<?php foreach ( $services as $index => $service ) : ?>
		<li data-reveal>
			<?php
			matech_component(
				'card',
				array(
					'title'   => $service['title'],
					'text'    => $service['text'],
					'icon'    => $icons[ $index % count( $icons ) ],
					'number'  => sprintf( '%02d', $index + 1 ),
					'variant' => 'feature',
				)
			);
			?>
		</li>
	<?php endforeach; ?>
</ul>
