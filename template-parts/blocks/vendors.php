<?php
/**
 * Block: Vendors (matech/vendors) — live from the Vendors menu, as cards
 * (logo, industry, name, description, website) or as a logo wall. Vendors
 * without a logo yet show their initials (cards) or name (logo wall).
 *
 * @package Matech
 *
 * @param array $args { attributes, content, block }.
 */

defined( 'ABSPATH' ) || exit;

$attrs   = (array) ( $args['attributes'] ?? array() );
$vendors = matech_get_vendors();
$limit   = absint( $attrs['limit'] ?? 0 );

if ( $limit ) {
	$vendors = array_slice( $vendors, 0, $limit );
}

if ( ! $vendors ) {
	return;
}

$layout    = 'logos' === ( $attrs['layout'] ?? 'cards' ) ? 'logos' : 'cards';
$show_text = ! isset( $attrs['showText'] ) || $attrs['showText'];
?>
<ul class="c-vendor-grid c-vendor-grid--<?php echo esc_attr( $layout ); ?>" data-reveal-group>
	<?php foreach ( $vendors as $vendor ) : ?>
		<?php
		$has_logo = $vendor['logo_id'] && wp_attachment_is_image( $vendor['logo_id'] );
		$host     = $vendor['website'] ? (string) wp_parse_url( $vendor['website'], PHP_URL_HOST ) : '';
		?>
		<li id="<?php echo esc_attr( 'vendor-' . $vendor['slug'] ); ?>" class="c-vendor" data-reveal>
			<div class="c-vendor__logo">
				<?php if ( $has_logo ) : ?>
					<?php
					echo wp_get_attachment_image(
						$vendor['logo_id'],
						'matech-logo',
						false,
						array(
							'class'   => 'c-vendor__image',
							'alt'     => $vendor['logo_alt'],
							'loading' => 'lazy',
						)
					);
					?>
				<?php elseif ( 'logos' === $layout ) : ?>
					<span class="c-vendor__wordmark"><?php echo esc_html( $vendor['name'] ); ?></span>
				<?php else : ?>
					<?php
					$words    = preg_split( '/[\s\-]+/', html_entity_decode( $vendor['name'], ENT_QUOTES, 'UTF-8' ) );
					$monogram = count( $words ) > 1
						? implode( '', array_map( static fn( $word ) => mb_substr( $word, 0, 1 ), array_slice( $words, 0, 2 ) ) )
						: mb_substr( $words[0], 0, 3 );
					?>
					<span class="c-vendor__monogram" aria-hidden="true"><?php echo esc_html( mb_strtoupper( $monogram ) ); ?></span>
				<?php endif; ?>
			</div>
			<?php if ( 'cards' === $layout ) : ?>
				<div class="c-vendor__body">
					<?php if ( $vendor['industry'] ) : ?>
						<p class="c-vendor__industry"><?php echo esc_html( $vendor['industry'] ); ?></p>
					<?php endif; ?>
					<h3 class="c-vendor__name"><?php echo esc_html( $vendor['name'] ); ?></h3>
					<?php if ( $show_text && $vendor['description'] ) : ?>
						<p class="c-vendor__text"><?php echo esc_html( $vendor['description'] ); ?></p>
					<?php endif; ?>
					<?php if ( $host ) : ?>
						<a class="c-vendor__website" href="<?php echo esc_url( $vendor['website'] ); ?>" target="_blank" rel="noopener noreferrer">
							<?php echo esc_html( $host ); ?>
							<?php matech_icon( 'external' ); ?>
							<span class="screen-reader-text"><?php esc_html_e( '(opens in a new tab)', 'matech' ); ?></span>
						</a>
					<?php endif; ?>
				</div>
			<?php elseif ( $has_logo ) : ?>
				<span class="screen-reader-text"><?php echo esc_html( $vendor['name'] ); ?></span>
			<?php endif; ?>
		</li>
	<?php endforeach; ?>
</ul>
