<?php
/**
 * Accessible navigation walker with mega-menu support.
 *
 * Disclosure navigation pattern: every parent item keeps its real link
 * and gets a separate toggle button controlling its submenu
 * (aria-expanded + aria-controls).
 *
 * Top-level items flagged "mega" render a full-width panel:
 *
 *   <div class="c-nav__submenu c-nav__submenu--mega c-mega" id="submenu-ID">
 *     <div class="c-mega__inner">
 *       <ul class="c-mega__list">   …regular children (icon, title, description)
 *       <div class="c-mega__aside"> …parent title + description, highlighted
 *                                     children, "View all" link
 *
 * Highlighted children are buffered while walking and printed in the
 * aside, so editors control them with a checkbox instead of menu order.
 *
 * @package Matech
 */

defined( 'ABSPATH' ) || exit;

/**
 * Primary navigation walker.
 */
class Matech_Nav_Walker extends Walker_Nav_Menu {

	/**
	 * ID of the parent item whose submenu is being opened.
	 *
	 * @var int
	 */
	private $parent_id = 0;

	/**
	 * Top-level item that owns the open mega panel, if any.
	 *
	 * @var WP_Post|object|null
	 */
	private $mega_parent = null;

	/**
	 * Whether output currently goes to the highlighted-items buffer.
	 *
	 * @var bool
	 */
	private $in_featured = false;

	/**
	 * Markup of highlighted mega-menu children.
	 *
	 * @var string
	 */
	private $featured_html = '';

	/**
	 * Whether the item being rendered at the given depth is a mega-panel child.
	 *
	 * @param int $depth Item depth.
	 * @return bool
	 */
	public function is_mega_child( $depth ) {
		return null !== $this->mega_parent && 1 === (int) $depth;
	}

	/**
	 * Appends markup to the output or, inside a highlighted item, the buffer.
	 *
	 * @param string $output Main output, passed by reference.
	 * @param string $html   Markup to add.
	 * @return void
	 */
	private function emit( &$output, $html ) {
		if ( $this->in_featured ) {
			$this->featured_html .= $html;
		} else {
			$output .= $html;
		}
	}

	/**
	 * Starts a submenu.
	 *
	 * @param string        $output Markup, passed by reference.
	 * @param int           $depth  Depth of the submenu.
	 * @param stdClass|null $args   wp_nav_menu() arguments.
	 * @return void
	 */
	public function start_lvl( &$output, $depth = 0, $args = null ) {
		$id = 'submenu-' . $this->parent_id;

		if ( 0 === $depth && null !== $this->mega_parent ) {
			$output .= sprintf(
				'<div id="%s" class="c-nav__submenu c-nav__submenu--mega c-mega"><div class="c-mega__inner"><ul class="c-mega__list">',
				esc_attr( $id )
			);
			return;
		}

		$this->emit(
			$output,
			sprintf(
				'<ul id="%1$s" class="%2$s">',
				esc_attr( $id ),
				esc_attr( 'c-nav__submenu c-nav__submenu--depth-' . ( $depth + 1 ) )
			)
		);
	}

	/**
	 * Ends a submenu. For a mega panel, prints the aside.
	 *
	 * @param string        $output Markup, passed by reference.
	 * @param int           $depth  Depth of the submenu.
	 * @param stdClass|null $args   wp_nav_menu() arguments.
	 * @return void
	 */
	public function end_lvl( &$output, $depth = 0, $args = null ) {
		if ( 0 !== $depth || null === $this->mega_parent ) {
			$this->emit( $output, '</ul>' );
			return;
		}

		$parent  = $this->mega_parent;
		$output .= '</ul><div class="c-mega__aside">';
		$output .= '<p class="c-mega__eyebrow">' . esc_html( wp_strip_all_tags( $parent->title ) ) . '</p>';

		if ( ! empty( $parent->description ) ) {
			$output .= '<p class="c-mega__intro">' . esc_html( $parent->description ) . '</p>';
		}

		if ( '' !== $this->featured_html ) {
			$output .= '<ul class="c-mega__featured">' . $this->featured_html . '</ul>';
		}

		$output .= sprintf(
			'<a class="c-mega__all" href="%1$s"><span>%2$s</span>%3$s</a>',
			esc_url( $parent->url ),
			esc_html(
				sprintf(
					/* translators: %s: menu item title, e.g. "Solutions". */
					__( 'View all %s', 'matech' ),
					strtolower( wp_strip_all_tags( $parent->title ) )
				)
			),
			matech_get_icon( 'arrow-right' )
		);
		$output .= '</div></div></div>';

		$this->mega_parent   = null;
		$this->featured_html = '';
	}

	/**
	 * Starts a menu item: <li>, link and (for parents) the toggle button.
	 *
	 * @param string        $output            Markup, passed by reference.
	 * @param WP_Post       $data_object       Menu item.
	 * @param int           $depth             Item depth.
	 * @param stdClass|null $args              wp_nav_menu() arguments.
	 * @param int           $current_object_id Current object ID.
	 * @return void
	 */
	public function start_el( &$output, $data_object, $depth = 0, $args = null, $current_object_id = 0 ) {
		$item         = $data_object;
		$classes      = empty( $item->classes ) ? array() : (array) $item->classes;
		$has_children = in_array( 'menu-item-has-children', $classes, true );
		$is_mega      = 0 === $depth && $has_children && matech_menu_item_is_mega( (int) $item->ID );

		$classes[] = 0 === $depth ? 'c-nav__item' : 'c-nav__subitem';
		if ( $has_children ) {
			$classes[] = 'c-nav__item--has-children';
		}
		if ( $is_mega ) {
			$classes[]         = 'c-nav__item--mega';
			$this->mega_parent = $item;
		}

		if ( $this->is_mega_child( $depth ) ) {
			$classes[] = 'c-mega__item';
			if ( matech_menu_item_is_featured( (int) $item->ID ) ) {
				$classes[]         = 'c-mega__item--featured';
				$this->in_featured = true;
			}
		}

		$item->classes = $classes;

		if ( $has_children ) {
			$this->parent_id = (int) $item->ID;
		}

		$item_output = '';
		parent::start_el( $item_output, $item, $depth, $args, $current_object_id );

		if ( $has_children ) {
			$item_output .= sprintf(
				'<button type="button" class="c-nav__toggle" aria-expanded="false" aria-controls="%1$s"><span class="screen-reader-text">%2$s</span>%3$s</button>',
				esc_attr( 'submenu-' . $item->ID ),
				esc_html(
					sprintf(
						/* translators: %s: menu item title. */
						__( 'Show submenu for %s', 'matech' ),
						wp_strip_all_tags( $item->title )
					)
				),
				matech_get_icon( 'chevron-down' )
			);
		}

		$this->emit( $output, $item_output );
	}

	/**
	 * Ends a menu item.
	 *
	 * @param string        $output      Markup, passed by reference.
	 * @param WP_Post       $data_object Menu item.
	 * @param int           $depth       Item depth.
	 * @param stdClass|null $args        wp_nav_menu() arguments.
	 * @return void
	 */
	public function end_el( &$output, $data_object, $depth = 0, $args = null ) {
		$this->emit( $output, '</li>' );

		if ( 1 === (int) $depth ) {
			$this->in_featured = false;
		}
	}
}
