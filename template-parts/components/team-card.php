<?php
/**
 * Engineering & delivery team card: departments, project team size with a
 * proportional composition bar, and own equipment.
 * Data: Customize → MATECH Site Settings → Company facts.
 *
 * @package Matech
 *
 * @param array $args {
 *     @type bool $show_equipment Show the equipment list. Default true.
 * }
 */

defined( 'ABSPATH' ) || exit;

$opts        = wp_parse_args( $args, array( 'show_equipment' => true ) );
$team        = matech_get_team();
$total       = array_sum( wp_list_pluck( $team, 'value' ) );
$departments = matech_option_lines( 'company.departments' );
$equipment   = $opts['show_equipment'] ? matech_option_lines( 'company.equipment' ) : array();
?>
<div class="c-team-card" data-reveal>
	<div class="c-team-card__head">
		<span class="c-team-card__icon"><?php matech_icon( 'users' ); ?></span>
		<div>
			<p class="c-team-card__eyebrow"><?php esc_html_e( 'Engineering & delivery', 'matech' ); ?></p>
			<?php if ( $departments ) : ?>
				<p class="c-team-card__title">
					<?php
					/* translators: %s: comma-separated department names. */
					echo esc_html( sprintf( __( '%s and a dedicated Project Team', 'matech' ), implode( ', ', $departments ) ) );
					?>
				</p>
			<?php endif; ?>
		</div>
	</div>

	<?php if ( $total > 0 ) : ?>
		<div class="c-team-card__total">
			<span class="c-team-card__number" data-count-to="<?php echo esc_attr( (string) $total ); ?>"><?php echo esc_html( number_format_i18n( $total ) ); ?></span>
			<span class="c-team-card__unit"><?php esc_html_e( 'member project team', 'matech' ); ?></span>
		</div>

		<div class="c-team-bar" role="img" aria-label="<?php echo esc_attr( implode( ', ', array_map( static fn( $m ) => $m['value'] . ' ' . $m['label'], $team ) ) ); ?>">
			<?php foreach ( $team as $member ) : ?>
				<?php if ( $member['value'] > 0 ) : ?>
					<span class="c-team-bar__segment c-team-bar__segment--<?php echo esc_attr( $member['key'] ); ?>" style="flex-grow: <?php echo esc_attr( (string) $member['value'] ); ?>"></span>
				<?php endif; ?>
			<?php endforeach; ?>
		</div>

		<ul class="c-team-legend">
			<?php foreach ( $team as $member ) : ?>
				<li class="c-team-legend__item c-team-legend__item--<?php echo esc_attr( $member['key'] ); ?>">
					<strong><?php echo esc_html( number_format_i18n( $member['value'] ) ); ?></strong>
					<span><?php echo esc_html( $member['label'] ); ?></span>
				</li>
			<?php endforeach; ?>
		</ul>
	<?php endif; ?>

	<?php if ( $equipment ) : ?>
		<div class="c-team-card__equipment">
			<p class="c-team-card__eyebrow"><?php esc_html_e( 'Own equipment', 'matech' ); ?></p>
			<ul class="c-checklist">
				<?php foreach ( $equipment as $item ) : ?>
					<li><?php matech_icon( 'check-circle' ); ?><span><?php echo esc_html( $item ); ?></span></li>
				<?php endforeach; ?>
			</ul>
		</div>
	<?php endif; ?>
</div>
