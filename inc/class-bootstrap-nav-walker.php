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
		 * Whether the top-level branch currently being rendered is a mega menu.
		 *
		 * @var bool
		 */
		protected $mega = false;

		/**
		 * Start the sub-menu (dropdown) wrapper.
		 *
		 * @param string   $output Passed by reference.
		 * @param int      $depth  Depth of menu item.
		 * @param stdClass $args   wp_nav_menu arguments.
		 */
		public function start_lvl( &$output, $depth = 0, $args = null ) {
			$indent = str_repeat( "\t", $depth );
			if ( $this->mega && 0 === $depth ) {
				// Mega panel: a grid of icon + title + description links.
				$output .= "\n{$indent}<ul class=\"dropdown-menu mega-menu border-0\">\n{$indent}\t<li class=\"mega-grid\">\n";
			} else {
				$output .= "\n{$indent}<ul class=\"dropdown-menu sub-menu border-0\">\n";
			}
		}

		/**
		 * End the sub-menu wrapper.
		 *
		 * @param string   $output Passed by reference.
		 * @param int      $depth  Depth.
		 * @param stdClass $args   Args.
		 */
		public function end_lvl( &$output, $depth = 0, $args = null ) {
			$indent = str_repeat( "\t", $depth );
			if ( $this->mega && 0 === $depth ) {
				$output .= "{$indent}\t</li>\n{$indent}</ul>\n";
			} else {
				$output .= "{$indent}</ul>\n";
			}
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

			// Set the mega flag for this top-level branch (read by its children).
			if ( 0 === $depth ) {
				$this->mega = ( $has_child && ! empty( $item->yg_mega ) );
			}

			// Mega child: render an icon + title + description link, no <li>.
			if ( 1 === $depth && $this->mega ) {
				$this->mega_link_el( $output, $item, $depth, $args );
				return;
			}

			$li_classes = array( 'nav-item' );
			if ( $has_child && 0 === $depth ) {
				$li_classes[] = 'dropdown';
				if ( $this->mega ) {
					$li_classes[] = 'mega';
				}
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
			// Mega child links are bare anchors with no closing <li>.
			if ( 1 === $depth && $this->mega ) {
				return;
			}
			$output .= "</li>\n";
		}

		/**
		 * Render a single mega-menu child as an icon + title + description link.
		 *
		 * @param string   $output Passed by reference.
		 * @param WP_Post  $item   Menu item.
		 * @param int      $depth  Depth.
		 * @param stdClass $args   Args.
		 */
		protected function mega_link_el( &$output, $item, $depth, $args ) {
			$url   = ! empty( $item->url ) ? $item->url : '#';
			$title = apply_filters( 'the_title', $item->title, $item->ID );
			$desc  = isset( $item->description ) ? trim( $item->description ) : '';
			$icon  = ! empty( $item->yg_icon ) ? $item->yg_icon : 'brand';

			$link  = '<a class="mega-link" href="' . esc_url( $url ) . '">';
			$link .= '<span class="mega-ico" aria-hidden="true">' . youngglobes_get_icon( $icon, 20 ) . '</span>';
			$link .= '<span class="mega-tx"><span class="mega-t">' . esc_html( $title ) . '</span>';
			if ( '' !== $desc ) {
				$link .= '<span class="mega-d">' . esc_html( $desc ) . '</span>';
			}
			$link .= '</span></a>';

			$output .= apply_filters( 'walker_nav_menu_start_el', $link, $item, $depth, $args );
		}
	}
}

/**
 * Fallback used when no primary menu is assigned. Mirrors the source site's IA
 * and ships a ready-made Services mega menu so the feature is visible the moment
 * the theme is activated. Replace it any time by building a Primary menu and
 * ticking "Display children as a mega menu" on the parent item.
 *
 * @param array $args wp_nav_menu args.
 */
function youngglobes_primary_menu_fallback( $args ) {
	$resources_url = get_post_type_archive_link( 'resource' ) ? get_post_type_archive_link( 'resource' ) : '#resources';

	// Services mega panel — title, blurb and icon per column.
	$services = array(
		array( 'AI Agents & Automation', __( 'Chatbots, copilots & workflow automation', 'youngglobes' ), 'ai', '#services' ),
		array( 'Software Development', __( 'Custom platforms & internal tools', 'youngglobes' ), 'cloud', '#services' ),
		array( 'Web & CMS Development', __( 'Sites on WordPress, Drupal & headless', 'youngglobes' ), 'web', '#services' ),
		array( 'Mobile App Development', __( 'iOS, Android & cross-platform', 'youngglobes' ), 'mobile', '#services' ),
		array( 'E-commerce', __( 'Shopify, WooCommerce & custom stores', 'youngglobes' ), 'cart', '#services' ),
		array( 'Digital Marketing', __( 'SEO, paid, social & email', 'youngglobes' ), 'target', '#services' ),
		array( 'Analytics & CRO', __( 'GA4, dashboards & experimentation', 'youngglobes' ), 'chart', '#services' ),
	);

	echo '<ul id="primary-menu" class="navbar-nav align-items-lg-center">';

	// Services (mega).
	echo '<li class="nav-item dropdown mega menu-item-has-children">';
	echo '<a class="nav-link dropdown-toggle" href="#services" data-bs-toggle="dropdown" role="button" aria-expanded="false">' . esc_html__( 'Services', 'youngglobes' ) . '</a>';
	echo '<ul class="dropdown-menu mega-menu border-0"><li class="mega-grid">';
	foreach ( $services as $svc ) {
		list( $title, $blurb, $icon, $url ) = $svc;
		echo '<a class="mega-link" href="' . esc_url( $url ) . '">';
		echo '<span class="mega-ico" aria-hidden="true">' . youngglobes_get_icon( $icon, 20 ) . '</span>'; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- trusted SVG.
		echo '<span class="mega-tx"><span class="mega-t">' . esc_html( $title ) . '</span><span class="mega-d">' . esc_html( $blurb ) . '</span></span>';
		echo '</a>';
	}
	echo '</li></ul></li>';

	// Works.
	echo '<li class="nav-item"><a class="nav-link" href="#works">' . esc_html__( 'Works', 'youngglobes' ) . '</a></li>';

	// Company (regular dropdown).
	echo '<li class="nav-item dropdown menu-item-has-children">';
	echo '<a class="nav-link dropdown-toggle" href="#company" data-bs-toggle="dropdown" role="button" aria-expanded="false">' . esc_html__( 'Company', 'youngglobes' ) . '</a>';
	echo '<ul class="dropdown-menu sub-menu border-0">';
	echo '<li class="nav-item"><a class="dropdown-item" href="#about">' . esc_html__( 'About Us', 'youngglobes' ) . '</a></li>';
	echo '<li class="nav-item"><a class="dropdown-item" href="#process">' . esc_html__( 'Our Process', 'youngglobes' ) . '</a></li>';
	echo '<li class="nav-item"><a class="dropdown-item" href="' . esc_url( $resources_url ) . '">' . esc_html__( 'Resources', 'youngglobes' ) . '</a></li>';
	echo '</ul></li>';

	// Careers.
	echo '<li class="nav-item"><a class="nav-link" href="#careers">' . esc_html__( 'Careers', 'youngglobes' ) . '</a></li>';

	echo '</ul>';
}
