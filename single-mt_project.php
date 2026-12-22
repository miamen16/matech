<?php
/**
 * Single project (matech-core): client, location, category, solutions,
 * description, gallery and related projects.
 *
 * @package Matech
 */

defined( 'ABSPATH' ) || exit;

get_header();

while ( have_posts() ) :
	the_post();

	$matech_project = matech_core_project_data( get_the_ID() );

	get_template_part(
		'template-parts/global/page-hero',
		null,
		array(
			'eyebrow'  => $matech_project['client'] ? $matech_project['client'] : __( 'Project', 'matech' ),
			'title'    => get_the_title(),
			'intro'    => $matech_project['text'],
			'image_id' => $matech_project['image_id'],
			'actions'  => array(
				array(
					'label'   => __( 'Discuss a similar project', 'matech' ),
					'url'     => matech_get_quote_url( 'turnkey' ),
					'variant' => 'accent',
					'icon'    => 'arrow-right',
				),
			),
		)
	);

	$matech_facts = array_filter(
		array(
			__( 'Client', 'matech' )    => $matech_project['client'],
			__( 'Location', 'matech' )  => $matech_project['location'],
			__( 'Category', 'matech' )  => implode( ', ', $matech_project['categories'] ),
			__( 'Solutions', 'matech' ) => implode( ', ', $matech_project['solutions'] ),
		)
	);
	?>

	<section class="l-section" aria-label="<?php esc_attr_e( 'Project details', 'matech' ); ?>">
		<div class="l-container c-product-layout">
			<div class="c-product-layout__main">
				<h2 class="t-h3"><?php esc_html_e( 'About the project', 'matech' ); ?></h2>
				<div class="c-entry-content c-entry-content--inline"><?php the_content(); ?></div>
			</div>

			<?php if ( $matech_facts ) : ?>
				<aside class="c-product-facts" aria-label="<?php esc_attr_e( 'Project summary', 'matech' ); ?>">
					<dl class="c-product-facts__list">
						<?php foreach ( $matech_facts as $matech_label => $matech_value ) : ?>
							<div>
								<dt><?php echo esc_html( $matech_label ); ?></dt>
								<dd><?php echo esc_html( $matech_value ); ?></dd>
							</div>
						<?php endforeach; ?>
					</dl>
				</aside>
			<?php endif; ?>
		</div>
	</section>

	<?php if ( $matech_project['gallery'] ) : ?>
		<section class="l-section l-section--subtle" aria-labelledby="gallery-title">
			<div class="l-container">
				<?php
				matech_component(
					'section-heading',
					array(
						'eyebrow' => __( 'Gallery', 'matech' ),
						'title'   => __( 'Project photos', 'matech' ),
						'id'      => 'gallery-title',
					)
				);
				?>
				<ul class="c-gallery">
					<?php foreach ( $matech_project['gallery'] as $matech_index => $matech_image ) : ?>
						<li>
							<a class="u-hover-zoom" href="<?php echo esc_url( (string) wp_get_attachment_image_url( $matech_image, 'large' ) ); ?>">
								<?php
								echo wp_get_attachment_image(
									$matech_image,
									'matech-card',
									false,
									array(
										/* translators: 1: project name, 2: photo number. */
										'alt'     => matech_image_alt( $matech_image, sprintf( __( '%1$s — photo %2$d', 'matech' ), $matech_project['title'], $matech_index + 1 ) ),
										'loading' => 'lazy',
										'sizes'   => '(min-width: 1024px) 400px, 50vw',
									)
								);
								?>
							</a>
						</li>
					<?php endforeach; ?>
				</ul>
			</div>
		</section>
	<?php endif; ?>

	<?php
	$matech_related = matech_get_projects( get_the_ID() );
	if ( $matech_related ) :
		?>
		<section class="l-section" aria-labelledby="related-projects-title">
			<div class="l-container">
				<?php
				matech_component(
					'section-heading',
					array(
						'eyebrow'      => __( 'More projects', 'matech' ),
						'title'        => __( 'Related projects', 'matech' ),
						'id'           => 'related-projects-title',
						'action_label' => __( 'All projects', 'matech' ),
						'action_url'   => home_url( '/projects/' ),
					)
				);
				?>
				<ul class="l-grid l-grid--3 c-plain-list">
					<?php foreach ( array_slice( $matech_related, 0, 3 ) as $matech_item ) : ?>
						<li>
							<?php
							matech_component(
								'card',
								array(
									'title'     => $matech_item['title'],
									'url'       => $matech_item['url'],
									'text'      => $matech_item['text'],
									'image_id'  => $matech_item['image_id'],
									'icon'      => $matech_item['image_id'] ? '' : 'tools',
									'meta'      => $matech_item['client'],
									'cta_label' => __( 'View project', 'matech' ),
								)
							);
							?>
						</li>
					<?php endforeach; ?>
				</ul>
			</div>
		</section>
	<?php endif; ?>

	<?php
	get_template_part( 'template-parts/global/cta-quote', null, array( 'solution' => 'turnkey' ) );
endwhile;

get_footer();
