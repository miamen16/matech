<?php
/**
 * Breadcrumb trail builder.
 *
 * The matech-core plugin will provide a richer trail (taxonomy hierarchies, custom
 * post types). This fallback covers core content types so the theme is
 * complete on its own. Output is rendered by
 * template-parts/global/breadcrumbs.php.
 *
 * @package Matech
 */

defined( 'ABSPATH' ) || exit;

/**
 * Returns the breadcrumb trail for the current request.
 *
 * @return array<int, array{label: string, url: string}> Last item is the current page (url empty).
 */
function matech_get_breadcrumbs() {
	if ( function_exists( 'matech_core_breadcrumbs' ) ) {
		return (array) matech_core_breadcrumbs();
	}

	$trail = array(
		array(
			'label' => __( 'Home', 'matech' ),
			'url'   => home_url( '/' ),
		),
	);

	if ( is_front_page() ) {
		return array();
	}

	if ( is_singular() ) {
		$post = get_queried_object();

		if ( is_page() ) {
			foreach ( array_reverse( get_post_ancestors( $post ) ) as $ancestor_id ) {
				$trail[] = array(
					'label' => get_the_title( $ancestor_id ),
					'url'   => get_permalink( $ancestor_id ),
				);
			}
		} elseif ( 'post' !== $post->post_type ) {
			// Catalog items sit under their index page (a regular WordPress page).
			$parent_pages = array(
				'mt_product' => 'products',
				'mt_project' => 'projects',
			);
			$parent_page  = isset( $parent_pages[ $post->post_type ] ) ? get_page_by_path( $parent_pages[ $post->post_type ] ) : null;
			$archive      = get_post_type_archive_link( $post->post_type );
			$object       = get_post_type_object( $post->post_type );

			if ( $parent_page instanceof WP_Post ) {
				$trail[] = array(
					'label' => get_the_title( $parent_page ),
					'url'   => get_permalink( $parent_page ),
				);
			} elseif ( $archive && $object ) {
				$trail[] = array(
					'label' => $object->labels->name,
					'url'   => $archive,
				);
			}
		}

		$trail[] = array(
			'label' => get_the_title( $post ),
			'url'   => '',
		);
	} elseif ( is_tax() || is_category() || is_tag() ) {
		$term = get_queried_object();

		foreach ( array_reverse( get_ancestors( $term->term_id, $term->taxonomy, 'taxonomy' ) ) as $ancestor_id ) {
			$ancestor = get_term( $ancestor_id, $term->taxonomy );

			$link = $ancestor instanceof WP_Term ? get_term_link( $ancestor ) : '';

			if ( $link && ! is_wp_error( $link ) ) {
				$trail[] = array(
					'label' => $ancestor->name,
					'url'   => $link,
				);
			}
		}

		$trail[] = array(
			'label' => $term->name,
			'url'   => '',
		);
	} elseif ( is_search() ) {
		$trail[] = array(
			/* translators: %s: search query. */
			'label' => sprintf( __( 'Search results for "%s"', 'matech' ), get_search_query( false ) ),
			'url'   => '',
		);
	} elseif ( is_404() ) {
		$trail[] = array(
			'label' => __( 'Page not found', 'matech' ),
			'url'   => '',
		);
	} elseif ( is_home() ) {
		$posts_page = (int) get_option( 'page_for_posts' );
		$trail[]    = array(
			'label' => $posts_page ? get_the_title( $posts_page ) : __( 'Latest updates', 'matech' ),
			'url'   => '',
		);
	} elseif ( is_archive() ) {
		$trail[] = array(
			'label' => wp_strip_all_tags( get_the_archive_title() ),
			'url'   => '',
		);
	}

	/**
	 * Filters the breadcrumb trail.
	 *
	 * @param array<int, array{label: string, url: string}> $trail Trail items.
	 */
	return (array) apply_filters( 'matech_breadcrumbs', $trail );
}
