<?php
/**
 * Bootstrap 5 navigation walker.
 *
 * Renders a wp_nav_menu as Bootstrap 5 navbar markup, supporting one level of
 * dropdowns. Used for the primary menu in the site header.
 *
 * @package YoungGlobes
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

if ( ! class_exists( 'Youngglobes_Bootstrap_Nav_Walker' ) ) {

	/**
	 * Class Youngglobes_Bootstrap_Nav_Walker.
	 */
	class Youngglobes_Bootstrap_Nav_Walker extends Walker_Nav_Menu {

		/**
		 * Start the sub-menu (dropdown) wrapper.
		 *
		 * @param string   $output Passed by reference.
		 * @param int      $depth  Depth of menu item.
		 * @param stdClass $args   wp_nav_menu arguments.
		 */
		public function start_lvl( &$output, $depth = 0, $args = null ) {
			$indent  = str_repeat( "\t", $depth );
			$output .= "\n{$indent}<ul class=\"dropdown-menu sub-menu border-0\">\n";
		}

		/**
		 * End the sub-menu wrapper.
		 *
		 * @param string   $output Passed by reference.
		 * @param int      $depth  Depth.
		 * @param stdClass $args   Args.
		 */
		public function end_lvl( &$output, $depth = 0, $args = null ) {
			$indent  = str_repeat( "\t", $depth );
			$output .= "{$indent}</ul>\n";
		}

		/**
		 * Start a menu item.
		 *
		 * @param string   $output Passed by reference.
		 * @param WP_Post  $item   Menu item.
		 * @param int      $depth  Depth.
		 * @param stdClass $args   Args.
		 * @param int      $id     Current item ID.
		 */
		public function start_el( &$output, $item, $depth = 0, $args = null, $id = 0 ) {
			$classes   = empty( $item->classes ) ? array() : (array) $item->classes;
			$has_child = in_array( 'menu-item-has-children', $classes, true );

			$li_classes = array( 'nav-item' );
			if ( $has_child && 0 === $depth ) {
				$li_classes[] = 'dropdown';
			}
			if ( in_array( 'current-menu-item', $classes, true ) || in_array( 'current_page_item', $classes, true ) ) {
				$li_classes[] = 'active';
			}

			$output .= '<li class="' . esc_attr( implode( ' ', $li_classes ) ) . '">';

			// Link attributes.
			$atts          = array();
			$atts['href']  = ! empty( $item->url ) ? $item->url : '#';
			$atts['title'] = ! empty( $item->attr_title ) ? $item->attr_title : '';

			if ( 0 === $depth ) {
				$atts['class'] = 'nav-link';
				if ( $has_child ) {
					$atts['class']        .= ' dropdown-toggle';
					$atts['data-bs-toggle'] = 'dropdown';
					$atts['role']           = 'button';
					$atts['aria-expanded']  = 'false';
				}
			} else {
				$atts['class'] = 'dropdown-item';
			}

			$attributes = '';
			foreach ( $atts as $attr => $value ) {
				if ( '' === $value ) {
					continue;
				}
				$value       = ( 'href' === $attr ) ? esc_url( $value ) : esc_attr( $value );
				$attributes .= ' ' . $attr . '="' . $value . '"';
			}

			$title = apply_filters( 'the_title', $item->title, $item->ID );

			$item_output  = isset( $args->before ) ? $args->before : '';
			$item_output .= '<a' . $attributes . '>';
			$item_output .= ( isset( $args->link_before ) ? $args->link_before : '' ) . $title . ( isset( $args->link_after ) ? $args->link_after : '' );
			$item_output .= '</a>';
			$item_output .= isset( $args->after ) ? $args->after : '';

			$output .= apply_filters( 'walker_nav_menu_start_el', $item_output, $item, $depth, $args );
		}

		/**
		 * End a menu item.
		 *
		 * @param string   $output Passed by reference.
		 * @param WP_Post  $item   Menu item.
		 * @param int      $depth  Depth.
		 * @param stdClass $args   Args.
		 */
		public function end_el( &$output, $item, $depth = 0, $args = null ) {
			$output .= "</li>\n";
		}
	}
}

/**
 * Simple fallback used when no primary menu is assigned — mirrors the source
 * site's information architecture so the header is never empty.
 *
 * @param array $args wp_nav_menu args.
 */
function youngglobes_primary_menu_fallback( $args ) {
	$links = array(
		array(
			'label' => __( 'Services', 'youngglobes' ),
			'url'   => '#services',
		),
		array(
			'label' => __( 'Work', 'youngglobes' ),
			'url'   => '#works',
		),
		array(
			'label' => __( 'About', 'youngglobes' ),
			'url'   => '#about',
		),
		array(
			'label' => __( 'Blog', 'youngglobes' ),
			'url'   => esc_url( home_url( '/blog/' ) ),
		),
		array(
			'label' => __( 'Resources', 'youngglobes' ),
			'url'   => get_post_type_archive_link( 'resource' ) ? get_post_type_archive_link( 'resource' ) : '#',
		),
	);

	echo '<ul id="primary-menu" class="navbar-nav align-items-lg-center">';
	foreach ( $links as $link ) {
		echo '<li class="nav-item"><a class="nav-link" href="' . esc_url( $link['url'] ) . '">' . esc_html( $link['label'] ) . '</a></li>';
	}
	echo '</ul>';
}
