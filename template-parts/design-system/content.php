<?php
/**
 * Living style guide body. Every component example is rendered by the
 * production template parts, so this page always reflects real output.
 *
 * Example copy is taken from the approved Sitemap Specification.
 *
 * @package Matech
 */

defined( 'ABSPATH' ) || exit;

$palette = array(
	__( 'Navy · primary', 'matech' )         => array(
		array( '950', '--mt-navy-950', '#060F24' ),
		array( '900', '--mt-navy-900', '#0A1A3A' ),
		array( '800 · Brand', '--mt-navy-800', '#0F2550' ),
		array( '700', '--mt-navy-700', '#163369' ),
		array( '600', '--mt-navy-600', '#1D4F91' ),
		array( '500', '--mt-navy-500', '#2B6CC4' ),
		array( '400', '--mt-navy-400', '#5B8FD6' ),
		array( '200', '--mt-navy-200', '#C9DAF2' ),
		array( '100', '--mt-navy-100', '#E6EEF9' ),
		array( '50', '--mt-navy-50', '#F4F7FC' ),
	),
	__( 'Gold · accent', 'matech' )          => array(
		array( '600', '--mt-gold-600', '#D4A900' ),
		array( '500 · Brand', '--mt-gold-500', '#F2C200' ),
		array( '400', '--mt-gold-400', '#FFD23D' ),
		array( '100', '--mt-gold-100', '#FFF6D1' ),
	),
	__( 'Neutral · text & lines', 'matech' ) => array(
		array( '900 · Text', '--mt-neutral-900', '#16202F' ),
		array( '700', '--mt-neutral-700', '#364253' ),
		array( '600 · Muted', '--mt-neutral-600', '#556172' ),
		array( '400', '--mt-neutral-400', '#8A94A6' ),
		array( '300', '--mt-neutral-300', '#C3CBD8' ),
		array( '200 · Border', '--mt-neutral-200', '#DCE3EC' ),
		array( '100', '--mt-neutral-100', '#EDF1F6' ),
		array( 'White', '--mt-white', '#FFFFFF' ),
	),
	__( 'Status', 'matech' )                 => array(
		array( 'Success', '--mt-success-600', '#157347' ),
		array( 'Warning', '--mt-warning-600', '#9A6200' ),
		array( 'Error', '--mt-error-600', '#B42318' ),
	),
);

$type_scale = array(
	array( 't-display', 'Display', '44 → 80px · 700 · -3.5%', __( 'Digital infrastructure', 'matech' ) ),
	array( 't-h1', 'H1', '36 → 60px · 700 · -2.2%', __( 'Structured Cabling & Fiber Optic Solutions', 'matech' ) ),
	array( 't-h2', 'H2', '30 → 46px · 700 · -2.2%', __( 'Turnkey system integration', 'matech' ) ),
	array( 't-h3', 'H3', '22 → 30px · 700 · -1%', __( 'Data Center Connectivity', 'matech' ) ),
	array( 't-h4', 'H4', '19 → 22px · 700', __( 'Racks & cabinets from 6U to 42U', 'matech' ) ),
	array( 't-lead', 'Lead', '18 → 21px · 400', __( 'Digital infrastructure products and technical support across Egypt and the region.', 'matech' ) ),
	array( 't-body', 'Body', '16px · 400 · 1.65', __( 'Turnkey installation, testing, and commissioning for mega and strategic projects.', 'matech' ) ),
	array( 't-small', 'Small', '14px · 400', __( 'In-house fusion splicing machines, OTDR testing equipment, and light testing equipment.', 'matech' ) ),
	array( 't-eyebrow', 'Eyebrow', '12px · 700 · +14% · caps', __( 'Solutions', 'matech' ) ),
);

$spacing = array(
	array( '2xs', '4' ),
	array( 'xs', '8' ),
	array( 'sm', '12' ),
	array( 'md', '16' ),
	array( 'lg', '24' ),
	array( 'xl', '32' ),
	array( '2xl', '48' ),
	array( '3xl', '64' ),
	array( '4xl', '96' ),
);

$icons = array( 'cable', 'fiber', 'link', 'server', 'network', 'shield', 'bolt', 'tools', 'users', 'box', 'layers', 'gauge', 'phone', 'mail', 'map-pin', 'globe', 'download', 'external', 'search', 'check', 'arrow-right', 'chevron-down' );
?>

<nav class="ds-toc l-container" aria-label="<?php esc_attr_e( 'Design system sections', 'matech' ); ?>">
	<ul class="l-cluster">
		<?php
		$toc = array(
			'ds-colour'     => __( 'Colour', 'matech' ),
			'ds-type'       => __( 'Typography', 'matech' ),
			'ds-layout'     => __( 'Spacing & layout', 'matech' ),
			'ds-buttons'    => __( 'Buttons', 'matech' ),
			'ds-headings'   => __( 'Section headings', 'matech' ),
			'ds-cards'      => __( 'Cards', 'matech' ),
			'ds-elements'   => __( 'Elements', 'matech' ),
			'ds-technology' => __( 'Technology visuals', 'matech' ),
		);
		foreach ( $toc as $anchor => $label ) :
			?>
			<li><a href="#<?php echo esc_attr( $anchor ); ?>"><?php echo esc_html( $label ); ?></a></li>
		<?php endforeach; ?>
	</ul>
</nav>

<?php /* ---------------------------------------------------------------- Colour */ ?>
<section id="ds-colour" class="l-section">
	<div class="l-container">
		<?php
		matech_component(
			'section-heading',
			array(
				'number'  => '01',
				'eyebrow' => __( 'Colour', 'matech' ),
				'title'   => __( 'Navy leads, <span class="t-highlight">gold signals</span>', 'matech' ),
				'intro'   => __( 'Navy carries the brand and all text. Gold is reserved for calls to action, signal lines and highlights — never for text on white.', 'matech' ),
			)
		);
		?>

		<div class="l-stack l-stack--xl">
			<?php foreach ( $palette as $group => $swatches ) : ?>
				<div>
					<h3 class="t-eyebrow"><?php echo esc_html( $group ); ?></h3>
					<ul class="ds-swatches">
						<?php foreach ( $swatches as $swatch ) : ?>
							<li class="ds-swatch">
								<span class="ds-swatch__chip" style="background: var(<?php echo esc_attr( $swatch[1] ); ?>)"></span>
								<strong><?php echo esc_html( $swatch[0] ); ?></strong>
								<code><?php echo esc_html( $swatch[1] ); ?></code>
								<span class="t-caption"><?php echo esc_html( $swatch[2] ); ?></span>
							</li>
						<?php endforeach; ?>
					</ul>
				</div>
			<?php endforeach; ?>
		</div>
	</div>
</section>

<?php /* ------------------------------------------------------------ Typography */ ?>
<section id="ds-type" class="l-section l-section--subtle">
	<div class="l-container">
		<?php
		matech_component(
			'section-heading',
			array(
				'number'  => '02',
				'eyebrow' => __( 'Typography', 'matech' ),
				'title'   => __( 'Inter, with optical sizing', 'matech' ),
				'intro'   => __( 'One variable typeface. Large sizes switch to Inter’s display cut automatically; headings use tighter tracking as they grow. Sizes are fluid between 360px and 1440px viewports.', 'matech' ),
			)
		);
		?>

		<div class="ds-type">
			<?php foreach ( $type_scale as $row ) : ?>
				<div class="ds-type__row">
					<div class="ds-type__meta">
						<strong><?php echo esc_html( $row[1] ); ?></strong>
						<code>.<?php echo esc_html( $row[0] ); ?></code>
						<span class="t-caption"><?php echo esc_html( $row[2] ); ?></span>
					</div>
					<p class="<?php echo esc_attr( $row[0] ); ?> ds-type__sample"><?php echo esc_html( $row[3] ); ?></p>
				</div>
			<?php endforeach; ?>
		</div>
	</div>
</section>

<?php /* ------------------------------------------------------- Spacing & layout */ ?>
<section id="ds-layout" class="l-section">
	<div class="l-container">
		<?php
		matech_component(
			'section-heading',
			array(
				'number'  => '03',
				'eyebrow' => __( 'Spacing & layout', 'matech' ),
				'title'   => __( 'A 4px rhythm, fluid sections', 'matech' ),
				'intro'   => __( 'Component spacing uses the 4px scale. Section padding and gutters are fluid, so layouts breathe on desktop and stay compact on phones.', 'matech' ),
			)
		);
		?>

		<div class="l-split l-split--start">
			<div>
				<h3 class="t-eyebrow"><?php esc_html_e( 'Spacing scale', 'matech' ); ?></h3>
				<ul class="ds-spacing">
					<?php foreach ( $spacing as $space ) : ?>
						<li>
							<code>--mt-space-<?php echo esc_html( $space[0] ); ?></code>
							<span class="ds-spacing__bar" style="width: var(--mt-space-<?php echo esc_attr( $space[0] ); ?>)"></span>
							<span class="t-caption"><?php echo esc_html( $space[1] ); ?>px</span>
						</li>
					<?php endforeach; ?>
				</ul>
			</div>

			<div class="l-stack l-stack--lg">
				<div>
					<h3 class="t-eyebrow"><?php esc_html_e( 'Containers', 'matech' ); ?></h3>
					<table class="ds-table">
						<tbody>
							<tr><td><code>.l-container--narrow</code></td><td>760px</td><td class="t-muted"><?php esc_html_e( 'Reading, forms', 'matech' ); ?></td></tr>
							<tr><td><code>.l-container</code></td><td>1240px</td><td class="t-muted"><?php esc_html_e( 'Default', 'matech' ); ?></td></tr>
							<tr><td><code>.l-container--wide</code></td><td>1440px</td><td class="t-muted"><?php esc_html_e( 'Feature sections', 'matech' ); ?></td></tr>
						</tbody>
					</table>
				</div>
				<div>
					<h3 class="t-eyebrow"><?php esc_html_e( 'Breakpoints (min-width)', 'matech' ); ?></h3>
					<table class="ds-table">
						<tbody>
							<tr><td><code>sm</code></td><td>640px</td><td class="t-muted"><?php esc_html_e( 'Large phones', 'matech' ); ?></td></tr>
							<tr><td><code>md</code></td><td>768px</td><td class="t-muted"><?php esc_html_e( 'Tablets', 'matech' ); ?></td></tr>
							<tr><td><code>lg</code></td><td>1024px</td><td class="t-muted"><?php esc_html_e( 'Desktop navigation', 'matech' ); ?></td></tr>
							<tr><td><code>xl</code></td><td>1280px</td><td class="t-muted"><?php esc_html_e( 'Desktops', 'matech' ); ?></td></tr>
							<tr><td><code>2xl</code></td><td>1536px</td><td class="t-muted"><?php esc_html_e( 'Large screens', 'matech' ); ?></td></tr>
						</tbody>
					</table>
				</div>
			</div>
		</div>

		<h3 class="t-eyebrow ds-gap"><?php esc_html_e( 'Radius & elevation', 'matech' ); ?></h3>
		<ul class="ds-elevation">
			<li style="border-radius: var(--mt-radius-sm); box-shadow: var(--mt-shadow-xs)"><code>radius-sm · shadow-xs</code></li>
			<li style="border-radius: var(--mt-radius); box-shadow: var(--mt-shadow-sm)"><code>radius · shadow-sm</code></li>
			<li style="border-radius: var(--mt-radius-lg); box-shadow: var(--mt-shadow)"><code>radius-lg · shadow</code></li>
			<li style="border-radius: var(--mt-radius-lg); box-shadow: var(--mt-shadow-lg)"><code>radius-lg · shadow-lg</code></li>
			<li style="border-radius: var(--mt-radius-xl); box-shadow: var(--mt-shadow-xl)"><code>radius-xl · shadow-xl</code></li>
		</ul>
	</div>
</section>

<?php /* --------------------------------------------------------------- Buttons */ ?>
<section id="ds-buttons" class="l-section l-section--subtle">
	<div class="l-container">
		<?php
		matech_component(
			'section-heading',
			array(
				'number'  => '04',
				'eyebrow' => __( 'Buttons', 'matech' ),
				'title'   => __( 'One gold action per view', 'matech' ),
				'intro'   => __( 'Gold is the conversion action (Request a Quote). Navy carries primary actions; outline and link handle everything secondary.', 'matech' ),
			)
		);
		?>

		<div class="l-stack l-stack--lg">
			<div class="l-cluster">
				<?php
				matech_component(
					'button',
					array(
						'label'   => __( 'Request a Quote', 'matech' ),
						'url'     => '#',
						'variant' => 'accent',
						'icon'    => 'arrow-right',
					)
				);
				matech_component(
					'button',
					array(
						'label'   => __( 'Explore solutions', 'matech' ),
						'url'     => '#',
						'variant' => 'primary',
					)
				);
				matech_component(
					'button',
					array(
						'label'   => __( 'View stock', 'matech' ),
						'url'     => '#',
						'variant' => 'secondary',
					)
				);
				matech_component(
					'button',
					array(
						'label'         => __( 'Download datasheet', 'matech' ),
						'url'           => '#',
						'variant'       => 'outline',
						'icon'          => 'download',
						'icon_position' => 'start',
					)
				);
				matech_component(
					'button',
					array(
						'label'   => __( 'Learn more', 'matech' ),
						'url'     => '#',
						'variant' => 'link',
						'icon'    => 'arrow-right',
					)
				);
				?>
			</div>
			<div class="l-cluster">
				<?php
				matech_component(
					'button',
					array(
						'label'   => __( 'Small', 'matech' ),
						'url'     => '#',
						'variant' => 'primary',
						'size'    => 'small',
					)
				);
				matech_component(
					'button',
					array(
						'label'   => __( 'Medium', 'matech' ),
						'url'     => '#',
						'variant' => 'primary',
					)
				);
				matech_component(
					'button',
					array(
						'label'   => __( 'Large', 'matech' ),
						'url'     => '#',
						'variant' => 'primary',
						'size'    => 'large',
					)
				);
				matech_component(
					'button',
					array(
						'label'     => __( 'Search', 'matech' ),
						'variant'   => 'outline',
						'icon'      => 'search',
						'icon_only' => true,
					)
				);
				matech_component(
					'button',
					array(
						'label'   => __( 'Sending', 'matech' ),
						'variant' => 'primary',
						'class'   => 'is-loading',
					)
				);
				matech_component(
					'button',
					array(
						'label'      => __( 'Disabled', 'matech' ),
						'variant'    => 'primary',
						'attributes' => array( 'disabled' => true ),
					)
				);
				?>
			</div>
			<div class="ds-dark-panel is-dark u-bg-glow">
				<div class="l-cluster">
					<?php
					matech_component(
						'button',
						array(
							'label'   => __( 'Request a Quote', 'matech' ),
							'url'     => '#',
							'variant' => 'accent',
							'icon'    => 'arrow-right',
						)
					);
					matech_component(
						'button',
						array(
							'label'   => __( 'Our projects', 'matech' ),
							'url'     => '#',
							'variant' => 'light',
						)
					);
					matech_component(
						'button',
						array(
							'label'         => __( 'Call sales', 'matech' ),
							'url'           => '#',
							'variant'       => 'outline',
							'icon'          => 'phone',
							'icon_position' => 'start',
						)
					);
					matech_component(
						'button',
						array(
							'label'   => __( 'Learn more', 'matech' ),
							'url'     => '#',
							'variant' => 'link',
							'icon'    => 'arrow-right',
						)
					);
					?>
				</div>
			</div>
			<div class="l-cluster">
				<?php
				matech_component(
					'badge',
					array(
						'label'   => __( 'In stock', 'matech' ),
						'variant' => 'success',
					)
				);
				matech_component(
					'badge',
					array(
						'label'   => __( 'Fiber Optics', 'matech' ),
						'variant' => 'info',
					)
				);
				matech_component(
					'badge',
					array(
						'label'   => __( 'Featured', 'matech' ),
						'variant' => 'accent',
					)
				);
				matech_component( 'badge', array( 'label' => __( 'Government', 'matech' ) ) );
				matech_component(
					'badge',
					array(
						'label'   => __( 'UAE', 'matech' ),
						'variant' => 'outline',
						'icon'    => 'globe',
					)
				);
				?>
			</div>
		</div>
	</div>
</section>

<?php /* ------------------------------------------------------ Section headings */ ?>
<section id="ds-headings" class="l-section">
	<div class="l-container l-stack l-stack--xl">
		<?php
		matech_component(
			'section-heading',
			array(
				'number'       => '05',
				'eyebrow'      => __( 'Section headings', 'matech' ),
				'title'        => __( 'Numbered, with an action', 'matech' ),
				'intro'        => __( 'The “01” index echoes the numbered sections of the company profile.', 'matech' ),
				'action_label' => __( 'View all solutions', 'matech' ),
				'action_url'   => '#',
			)
		);

		matech_component(
			'section-heading',
			array(
				'eyebrow' => __( 'Who we serve', 'matech' ),
				'title'   => __( 'Centred, for statements', 'matech' ),
				'intro'   => __( 'Retail market; small and medium projects; contractors and EPCs; enterprise market.', 'matech' ),
				'align'   => 'center',
			)
		);
		?>
	</div>
</section>

<section class="l-section l-section--dark u-bg-grid">
	<div class="l-container">
		<?php
		matech_component(
			'section-heading',
			array(
				'eyebrow' => __( 'System integration', 'matech' ),
				'title'   => __( 'Large heading on a <span class="t-highlight">dark section</span>', 'matech' ),
				'intro'   => __( 'Turnkey installation, testing, and commissioning for mega and strategic projects.', 'matech' ),
				'size'    => 'large',
			)
		);
		?>
		<div class="l-grid l-grid--4">
			<?php
			matech_component(
				'stat',
				array(
					'value' => 35,
					'label' => __( 'Project team members', 'matech' ),
				)
			);
			matech_component(
				'stat',
				array(
					'value' => 6,
					'label' => __( 'Engineers', 'matech' ),
				)
			);
			matech_component(
				'stat',
				array(
					'value' => 6,
					'label' => __( 'Supervisors', 'matech' ),
				)
			);
			matech_component(
				'stat',
				array(
					'value' => 23,
					'label' => __( 'Technicians', 'matech' ),
				)
			);
			?>
		</div>
	</div>
</section>

<?php /* ----------------------------------------------------------------- Cards */ ?>
<section id="ds-cards" class="l-section l-section--subtle">
	<div class="l-container">
		<?php
		matech_component(
			'section-heading',
			array(
				'number'  => '06',
				'eyebrow' => __( 'Cards', 'matech' ),
				'title'   => __( 'Lift, signal line, arrow', 'matech' ),
				'intro'   => __( 'Hover or focus a card: it lifts, the gold signal line draws across the top and the icon tile inverts.', 'matech' ),
			)
		);
		?>

		<div class="l-grid l-grid--3" data-reveal-group>
			<?php
			$examples = array(
				array( 'Structured Cabling', 'cable', '01', 'Copper cabling for voice, data, and video across offices, campuses, and facilities.' ),
				array( 'Fiber Optics', 'fiber', '02', 'High-speed optical fiber for campus and backbone networks with low-loss splicing.' ),
				array( 'Data Center Connectivity', 'link', '03', 'DC Link: factory-assembled, pre-tested plug-and-play copper and fiber cabling.' ),
			);
			foreach ( $examples as $example ) {
				echo '<div data-reveal>';
				matech_component(
					'card',
					array(
						'title'     => $example[0],
						'icon'      => $example[1],
						'number'    => $example[2],
						'text'      => $example[3],
						'url'       => '#',
						'variant'   => 'feature',
						'cta_label' => __( 'Explore', 'matech' ),
					)
				);
				echo '</div>';
			}
			?>
		</div>

		<div class="l-grid l-grid--3 ds-gap">
			<?php
			matech_component(
				'card',
				array(
					'variant' => 'elevated',
					'meta'    => __( 'Distribution', 'matech' ),
					'title'   => __( 'Real stock on the ground', 'matech' ),
					'text'    => __( 'Datacom cables, fiber, racks and cabinets from 6U to 42U.', 'matech' ),
					'tags'    => array( __( 'Datacom cables', 'matech' ), __( 'Fiber', 'matech' ), __( '6U–42U racks', 'matech' ) ),
					'url'     => '#',
				)
			);
			matech_component(
				'card',
				array(
					'variant' => 'dark',
					'icon'    => 'tools',
					'title'   => __( 'In-house testing & splicing', 'matech' ),
					'text'    => __( 'Fiber fusion splicing, OTDR testing, and light testing equipment.', 'matech' ),
					'url'     => '#',
				)
			);
			matech_component(
				'card',
				array(
					'meta'  => __( 'Static card', 'matech' ),
					'title' => __( 'Presales & technical support', 'matech' ),
					'text'  => __( 'System design, BOQ support, and technical consultation.', 'matech' ),
				)
			);
			?>
		</div>
	</div>
</section>

<?php /* -------------------------------------------------------------- Elements */ ?>
<section id="ds-elements" class="l-section">
	<div class="l-container">
		<?php
		matech_component(
			'section-heading',
			array(
				'number'  => '07',
				'eyebrow' => __( 'Elements', 'matech' ),
				'title'   => __( 'Logos, accordion, icons', 'matech' ),
			)
		);
		?>

		<h3 class="t-eyebrow"><?php esc_html_e( 'Logo grid (name fallback until logos are uploaded)', 'matech' ); ?></h3>
		<?php
		matech_component(
			'logo-grid',
			array(
				'items' => array(
					array( 'name' => 'Kerpen Datacom' ),
					array( 'name' => 'HARTING' ),
					array( 'name' => 'Huawei' ),
					array( 'name' => 'Corning' ),
					array( 'name' => 'Belden' ),
					array( 'name' => 'HCS' ),
				),
			)
		);
		?>

		<div class="l-split l-split--start ds-gap">
			<div>
				<h3 class="t-eyebrow"><?php esc_html_e( 'Accordion', 'matech' ); ?></h3>
				<?php
				matech_component(
					'accordion',
					array(
						'open_first' => true,
						'name'       => 'ds-accordion',
						'items'      => array(
							array(
								'title'   => __( 'Turnkey Project Delivery', 'matech' ),
								'content' => __( 'Dedicated to mega and strategic projects.', 'matech' ),
							),
							array(
								'title'   => __( 'Installation, Testing & Commissioning', 'matech' ),
								'content' => __( 'End-to-end execution by MATECH’s 35-member project team.', 'matech' ),
							),
							array(
								'title'   => __( 'Presales & Technical Support', 'matech' ),
								'content' => __( 'System design, BOQ support, and technical consultation.', 'matech' ),
							),
						),
					)
				);
				?>
			</div>
			<div>
				<h3 class="t-eyebrow"><?php esc_html_e( 'Icons (24px grid, line style)', 'matech' ); ?></h3>
				<ul class="ds-icons">
					<?php foreach ( $icons as $icon_name ) : ?>
						<li>
							<?php matech_icon( $icon_name ); ?>
							<span class="t-caption"><?php echo esc_html( $icon_name ); ?></span>
						</li>
					<?php endforeach; ?>
				</ul>
			</div>
		</div>
	</div>
</section>

<?php /* ---------------------------------------------------- Technology visuals */ ?>
<section id="ds-technology" class="l-section l-section--deep u-bg-glow">
	<?php get_template_part( 'template-parts/components/tech-pattern' ); ?>
	<div class="l-container ds-relative">
		<?php
		matech_component(
			'section-heading',
			array(
				'number'  => '08',
				'eyebrow' => __( 'Technology visuals', 'matech' ),
				'title'   => __( 'Fiber light, blueprint grid, glow', 'matech' ),
				'intro'   => __( 'Decorative layers sit behind content and never carry meaning. Light pulses stop for visitors who prefer reduced motion.', 'matech' ),
			)
		);
		?>
		<div class="l-grid l-grid--3">
			<div class="ds-bg-sample u-bg-grid"><code>.u-bg-grid</code></div>
			<div class="ds-bg-sample u-bg-dots"><code>.u-bg-dots</code></div>
			<div class="ds-bg-sample u-bg-glow"><code>.u-bg-glow</code></div>
		</div>
	</div>
</section>

<?php
get_template_part( 'template-parts/global/cta-quote' );
