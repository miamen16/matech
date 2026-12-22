<?php
/**
 * Numbered pagination for the main query or a custom WP_Query.
 *
 * @package Matech
 *
 * @param array $args {
 *     @type WP_Query|null $query   Custom query. Default: the main query.
 *     @type string        $param   Custom query-string parameter for the page
 *                                  number (e.g. "pg" on the product catalog).
 *     @type int           $current Current page when $param is used.
 * }
 */

defined( 'ABSPATH' ) || exit;

$query = ( isset( $args['query'] ) && $args['query'] instanceof WP_Query ) ? $args['query'] : $GLOBALS['wp_query'];
$param = isset( $args['param'] ) ? sanitize_key( $args['param'] ) : '';

if ( (int) $query->max_num_pages < 2 ) {
	return;
}

$paginate = array(
	'total'     => (int) $query->max_num_pages,
	'current'   => max( 1, (int) get_query_var( 'paged' ) ),
	'type'      => 'array',
	'mid_size'  => 1,
	'prev_text' => '<span class="screen-reader-text">' . esc_html__( 'Previous page', 'matech' ) . '</span>' . matech_get_icon( 'chevron-left' ),
	'next_text' => '<span class="screen-reader-text">' . esc_html__( 'Next page', 'matech' ) . '</span>' . matech_get_icon( 'chevron-right' ),
);

if ( $param ) {
	$paginate['base']    = esc_url_raw( add_query_arg( $param, '%#%' ) ) . '#catalog';
	$paginate['format']  = '';
	$paginate['current'] = max( 1, absint( $args['current'] ?? 1 ) );
}

$links = paginate_links( $paginate );

if ( empty( $links ) ) {
	return;
}

$allowed = array_merge(
	matech_icon_kses(),
	array(
		'a'    => array(
			'class'        => true,
			'href'         => true,
			'aria-current' => true,
		),
		'span' => array(
			'class'        => true,
			'aria-current' => true,
		),
	)
);
?>
<nav class="c-pagination" aria-label="<?php esc_attr_e( 'Pagination', 'matech' ); ?>">
	<ul class="c-pagination__list">
		<?php foreach ( $links as $page_link ) : ?>
			<li class="c-pagination__item"><?php echo wp_kses( $page_link, $allowed ); ?></li>
		<?php endforeach; ?>
	</ul>
</nav>
