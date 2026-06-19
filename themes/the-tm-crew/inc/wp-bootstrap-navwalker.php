<?php
/**
 * WP Bootstrap Navwalker (Bootstrap 5 Version - Hover Dropdown)
 */

if ( ! class_exists( 'WP_Bootstrap_Navwalker' ) ) {

	class WP_Bootstrap_Navwalker extends Walker_Nav_Menu {

		/**
		 * Holds the current submenu id so start_lvl() can print it.
		 * @var string
		 */
		private $current_submenu_id = '';

		/**
		 * Start Level
		 */
		public function start_lvl( &$output, $depth = 0, $args = null ) {
			$indent = str_repeat( "\t", $depth );

			$id_attr = '';
			if ( 0 === (int) $depth && ! empty( $this->current_submenu_id ) ) {
				$id_attr = ' id="' . esc_attr( $this->current_submenu_id ) . '"';
			}

			$output .= "\n$indent<ul class=\"dropdown-menu\"$id_attr>\n";
		}

		/**
		 * Start Element
		 */
		public function start_el( &$output, $item, $depth = 0, $args = null, $id = 0 ) {

			$indent  = ( $depth ) ? str_repeat( "\t", $depth ) : '';
			$classes = empty( $item->classes ) ? array() : (array) $item->classes;

			// Base classes
			if ( 0 === (int) $depth ) {
				$classes[] = 'nav-item';
			}

			// Check for children
			$has_children = in_array( 'menu-item-has-children', $classes, true );

			// Top-level dropdown classes
			if ( 0 === (int) $depth && $has_children ) {
				$classes[] = 'dropdown';
				$classes[] = 'dropdown-hover'; // hover hook class
			}

			if ( in_array( 'current-menu-item', $classes, true ) ) {
				$classes[] = 'active';
			}

			$class_names = implode( ' ', array_map( 'esc_attr', array_filter( $classes ) ) );
			$class_names = $class_names ? ' class="' . $class_names . '"' : '';

			$output .= $indent . '<li' . $class_names . '>';

			// Link attributes
			$atts         = array();
			$atts['href'] = ! empty( $item->url ) ? $item->url : '';

			if ( 0 === (int) $depth ) {
				$atts['class'] = 'nav-link';

				if ( $has_children ) {

					// Build a stable submenu id and expose it to start_lvl()
					$this->current_submenu_id = 'submenu-' . (int) $item->ID;

           //         $atts['class'] .= ' dropdown-toggle';

					$atts['aria-haspopup'] = 'true';
					$atts['aria-expanded'] = 'false';
					$atts['aria-controls'] = $this->current_submenu_id;
				} else {
					// No children = clear submenu id so start_lvl doesn't accidentally reuse it
					$this->current_submenu_id = '';
				}
			} else {
				$atts['class'] = 'dropdown-item';
			}

			$attributes = '';
			foreach ( $atts as $attr => $value ) {
				if ( '' !== $value && null !== $value ) {
					$value       = ( 'href' === $attr ) ? esc_url( $value ) : esc_attr( $value );
					$attributes .= ' ' . $attr . '="' . $value . '"';
				}
			}

			$item_output  = '<a' . $attributes . '>';
			$item_output .= apply_filters( 'the_title', $item->title, $item->ID );
			$item_output .= '</a>';

			$output .= $item_output;
		}

		/**
		 * Display Element
		 */
		public function display_element( $element, &$children_elements, $max_depth, $depth, $args, &$output ) {

			if ( ! $element ) {
				return;
			}

			$id_field = $this->db_fields['id'];

			if ( is_object( $args[0] ) ) {
				$args[0]->has_children = ! empty( $children_elements[ $element->$id_field ] );
			}

			parent::display_element( $element, $children_elements, $max_depth, $depth, $args, $output );
		}

		/**
		 * Fallback
		 */
		public static function fallback( $args ) {

			if ( current_user_can( 'edit_theme_options' ) ) {

				echo '<ul class="navbar-nav">';
				echo '<li class="nav-item">';
				echo '<a class="nav-link" href="' . esc_url( admin_url( 'nav-menus.php' ) ) . '">';
				echo esc_html__( 'Add a menu', 'the-tm-crew' );
				echo '</a>';
				echo '</li>';
				echo '</ul>';
			}
		}
	}
}