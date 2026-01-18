<?php
/**
 * Custom Walker for Footer Navigation Menu
 * Displays parent items as headings and child items as links
 *
 * @package Estatein
 * @since 1.0.0
 */

// Prevent direct access
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Custom Walker for Footer Navigation
 */
class Estatein_Walker_Footer_Nav extends Walker_Nav_Menu {

	/**
	 * Start the list before the elements are added.
	 *
	 * @param string $output Used to append additional content (passed by reference).
	 * @param int    $depth  Depth of menu item. Used for padding.
	 * @param array  $args   An array of arguments.
	 */
	public function start_lvl( &$output, $depth = 0, $args = null ) {
		if ( isset( $args->item_spacing ) && 'discard' === $args->item_spacing ) {
			$t = '';
			$n = '';
		} else {
			$t = "\t";
			$n = "\n";
		}
		$indent = str_repeat( $t, $depth );

		// Child items are wrapped in a ul
		$output .= "{$n}{$indent}<ul class=\"footer__nav-list\">{$n}";
	}

	/**
	 * End the list of after the elements are added.
	 *
	 * @param string $output Used to append additional content (passed by reference).
	 * @param int    $depth  Depth of menu item. Used for padding.
	 * @param array  $args   An array of arguments.
	 */
	public function end_lvl( &$output, $depth = 0, $args = null ) {
		if ( isset( $args->item_spacing ) && 'discard' === $args->item_spacing ) {
			$t = '';
			$n = '';
		} else {
			$t = "\t";
			$n = "\n";
		}
		$indent  = str_repeat( $t, $depth );
		$output .= "{$indent}</ul>{$n}";
	}

	/**
	 * Starts the element output.
	 *
	 * @param string   $output Used to append additional content (passed by reference).
	 * @param WP_Post  $item   Menu item data object.
	 * @param int      $depth  Depth of menu item. Used for padding.
	 * @param stdClass $args   An object of wp_nav_menu() arguments.
	 * @param int      $id     Current item ID.
	 */
	public function start_el( &$output, $item, $depth = 0, $args = null, $id = 0 ) {
		if ( isset( $args->item_spacing ) && 'discard' === $args->item_spacing ) {
			$t = '';
			$n = '';
		} else {
			$t = "\t";
			$n = "\n";
		}
		$indent = ( $depth ) ? str_repeat( $t, $depth ) : '';

		$classes   = empty( $item->classes ) ? array() : (array) $item->classes;
		$classes[] = 'menu-item-' . $item->ID;

		$args = apply_filters( 'nav_menu_item_args', $args, $item, $depth );

		// Top-level items (parents) are displayed as columns with headings
		if ( 0 === $depth ) {
			$has_children = in_array( 'menu-item-has-children', $classes, true );
			
			$output .= $indent . '<div class="footer__nav-column">';
			
			// Parent item as heading
			if ( $has_children ) {
				// Parent with children - show as heading with link if URL is provided
				$heading = apply_filters( 'the_title', $item->title, $item->ID );
				$heading_link = ! empty( $item->url ) && '#' !== $item->url ? $item->url : '';
				
				if ( $heading_link ) {
					$output .= '<h3 class="footer__nav-heading"><a href="' . esc_url( $heading_link ) . '">' . esc_html( $heading ) . '</a></h3>';
				} else {
					$output .= '<h3 class="footer__nav-heading">' . esc_html( $heading ) . '</h3>';
				}
			} else {
				// Top-level item without children - still show as heading
				$heading = apply_filters( 'the_title', $item->title, $item->ID );
				$heading_link = ! empty( $item->url ) && '#' !== $item->url ? $item->url : '';
				
				if ( $heading_link ) {
					$output .= '<h3 class="footer__nav-heading"><a href="' . esc_url( $heading_link ) . '">' . esc_html( $heading ) . '</a></h3>';
				} else {
					$output .= '<h3 class="footer__nav-heading">' . esc_html( $heading ) . '</h3>';
				}
			}
		} else {
			// Child items (depth 1) are displayed as links
			$atts           = array();
			$atts['title']  = ! empty( $item->attr_title ) ? $item->attr_title : '';
			$atts['target'] = ! empty( $item->target ) ? $item->target : '';
			if ( '_blank' === $item->target && empty( $item->xfn ) ) {
				$atts['rel'] = 'noopener';
			} else {
				$atts['rel'] = $item->xfn;
			}
			// Child items should always be clickable - use '#' as fallback if URL is empty
			$atts['href']         = ! empty( $item->url ) ? $item->url : '#';
			$atts['aria-current'] = $item->current ? 'page' : '';

			$atts = apply_filters( 'nav_menu_link_attributes', $atts, $item, $args, $depth );

			$attributes = '';
			foreach ( $atts as $attr => $value ) {
				if ( ! empty( $value ) || 'href' === $attr ) {
					$value       = ( 'href' === $attr ) ? esc_url( $value ) : esc_attr( $value );
					$attributes .= ' ' . $attr . '="' . $value . '"';
				}
			}

			$title = apply_filters( 'the_title', $item->title, $item->ID );
			$title = apply_filters( 'nav_menu_item_title', $title, $item, $args, $depth );

			$item_output = $args->before;
			
			// Child items are always clickable links
			$item_output .= '<a' . $attributes . '>';
			$item_output .= $args->link_before . $title . $args->link_after;
			$item_output .= '</a>';
			
			$item_output .= $args->after;

			$output .= $indent . '<li class="' . esc_attr( implode( ' ', $classes ) ) . '">';
			$output .= apply_filters( 'walker_nav_menu_start_el', $item_output, $item, $depth, $args );
		}
	}

	/**
	 * Ends the element output.
	 *
	 * @param string   $output Used to append additional content (passed by reference).
	 * @param WP_Post  $item   Page data object. Not used.
	 * @param int      $depth  Depth of page. Not Used.
	 * @param stdClass $args   An object of wp_nav_menu() arguments.
	 */
	public function end_el( &$output, $item, $depth = 0, $args = null ) {
		if ( isset( $args->item_spacing ) && 'discard' === $args->item_spacing ) {
			$t = '';
			$n = '';
		} else {
			$t = "\t";
			$n = "\n";
		}
		$indent = str_repeat( $t, $depth );

		if ( 0 === $depth ) {
			// Close the footer nav column div
			$output .= '</div>' . $n;
		} else {
			// Close the list item for child items
			$output .= "</li>{$n}";
		}
	}
}
