<?php
/**
 * Block: Partner logos (matech/partners) — live from the Partners menu.
 *
 * @package Matech
 *
 * @param array $args { attributes, content, block }.
 */

defined( 'ABSPATH' ) || exit;

$attrs    = (array) ( $args['attributes'] ?? array() );
$partners = matech_get_partners();
$include  = array_filter( array_map( 'absint', (array) ( $attrs['include'] ?? array() ) ) );

if ( $include ) {
	// Hand-picked partners, in the order they were picked.
	$by_id    = array_column( $partners, null, 'id' );
	$partners = array_values( array_filter( array_map( static fn( $id ) => $by_id[ $id ] ?? null, $include ) ) );
}

$limit = absint( $attrs['limit'] ?? 0 );
if ( $limit ) {
	$partners = array_slice( $partners, 0, $limit );
}

if ( ! $partners ) {
	return;
}

if ( 'directory' === ( $attrs['layout'] ?? 'logos' ) ) :
	?>
	<ul class="c-partner-grid" data-reveal-group>
		<?php foreach ( $partners as $partner ) : ?>
			<li id="<?php echo esc_attr( $partner['slug'] ); ?>" class="c-partner" data-reveal>
				<div class="c-partner__logo">
					<?php if ( $partner['logo_id'] ) : ?>
						<?php
						echo wp_get_attachment_image(
							$partner['logo_id'],
							'matech-logo',
							false,
							array(
								'class'   => 'c-partner__image',
								'alt'     => $partner['name'],
								'loading' => 'lazy',
							)
						);
						?>
					<?php else : ?>
						<?php
						// Initials monogram until a logo is uploaded.
						$words    = preg_split( '/[\s\-]+/', $partner['name'] );
						$monogram = count( $words ) > 1
							? implode( '', array_map( static fn( $word ) => mb_substr( $word, 0, 1 ), array_slice( $words, 0, 2 ) ) )
							: mb_substr( $partner['name'], 0, 3 );
						?>
						<span class="c-partner__monogram" aria-hidden="true"><?php echo esc_html( mb_strtoupper( $monogram ) ); ?></span>
					<?php endif; ?>
				</div>
				<div class="c-partner__body">
					<?php if ( ! empty( $attrs['showIndustry'] ) && $partner['industry'] ) : ?>
						<p class="c-partner__industry"><?php echo esc_html( $partner['industry'] ); ?></p>
					<?php endif; ?>
					<h3 class="c-partner__name"><?php echo esc_html( $partner['name'] ); ?></h3>
					<?php if ( $partner['description'] ) : ?>
						<p class="c-partner__text"><?php echo esc_html( $partner['description'] ); ?></p>
					<?php endif; ?>
					<?php if ( ! empty( $partner['solutions'] ) ) : ?>
						<ul class="c-chips c-chips--small" aria-label="<?php esc_attr_e( 'Related solutions', 'matech' ); ?>">
							<?php foreach ( $partner['solutions'] as $solution_name ) : ?>
								<li><?php echo esc_html( $solution_name ); ?></li>
							<?php endforeach; ?>
						</ul>
					<?php endif; ?>
					<?php if ( ! empty( $partner['country'] ) ) : ?>
						<p class="c-partner__country">
							<?php matech_icon( 'globe' ); ?>
							<span class="screen-reader-text"><?php esc_html_e( 'Country:', 'matech' ); ?> </span><?php echo esc_html( $partner['country'] ); ?>
						</p>
					<?php endif; ?>
					<?php if ( ! empty( $partner['website'] ) ) : ?>
						<a class="c-partner__website" href="<?php echo esc_url( $partner['website'] ); ?>" target="_blank" rel="noopener noreferrer">
							<?php echo esc_html( (string) wp_parse_url( $partner['website'], PHP_URL_HOST ) ); ?>
							<?php matech_icon( 'external' ); ?>
							<span class="screen-reader-text"><?php esc_html_e( '(opens in a new tab)', 'matech' ); ?></span>
						</a>
					<?php endif; ?>
				</div>
			</li>
		<?php endforeach; ?>
	</ul>
	<?php
	return;
endif;

$show_note = ! empty( $attrs['showIndustry'] );
$items     = array_map(
	static fn( $partner ) => array(
		'name'    => $partner['name'],
		'logo_id' => $partner['logo_id'],
		'url'     => $partner['url'],
		'note'    => $show_note ? $partner['industry'] : '',
	),
	$partners
);
?>
<div class="c-block-partners"<?php echo ! empty( $attrs['anchor'] ) ? ' id="' . esc_attr( sanitize_html_class( $attrs['anchor'] ) ) . '"' : ''; ?> data-reveal>
	<?php matech_component( 'logo-grid', array( 'items' => $items ) ); ?>
</div>
