<?php

class Bootstrap_5_WP_Nav_Menu_Walker extends Walker_Nav_Menu {

	// Открытие <ul> уровня
	public function start_lvl( &$output, $depth = 0, $args = null ): void {
		$indent  = str_repeat( "\t", $depth );
		$submenu = ( $depth > 0 ) ? ' dropdown-submenu' : '';

		$output .= "\n$indent<ul class=\"dropdown-menu$submenu\" aria-labelledby=\"navbarDropdown-" . $depth . "\">\n";
	}

	// Элемент меню
	public function start_el( &$output, $data_object, $depth = 0, $args = null, $current_object_id = 0 ): void {
		$indent = ( $depth ) ? str_repeat( "\t", $depth ) : '';

		$classes     = empty( $data_object->classes ) ? array() : (array) $data_object->classes;
		$is_active   = in_array( 'current-menu-item', $classes, true ) || in_array( 'current-menu-ancestor',
				$classes,
				true );
		$is_dropdown = in_array( 'menu-item-has-children', $classes, true );

		$li_classes = array( 'nav-item' );
		if ( $is_dropdown ) {
			$li_classes[] = 'dropdown';
		}
		if ( $is_active ) {
			$li_classes[] = 'active';
		}
		if ( $depth > 0 ) {
			$li_classes = array( 'dropdown-item-wrapper' );
			if ( $is_dropdown ) {
				$li_classes[] = 'dropdown-submenu';
			}
		}

		$li_class_attr = ' class="' . esc_attr( implode( ' ', $li_classes ) ) . '"';

		$output .= $indent . '<li' . $li_class_attr . '>';

		// Атрибуты ссылки
		$attrs           = array();
		$attrs['title']  = ! empty( $data_object->attr_title ) ? $data_object->attr_title : '';
		$attrs['target'] = ! empty( $data_object->target ) ? $data_object->target : '';
		$attrs['rel']    = ! empty( $data_object->xfn ) ? $data_object->xfn : '';
		$attrs['href']   = ! empty( $data_object->url ) ? $data_object->url : '';

		// Классы ссылки
		$link_classes = array();
		if ( $depth === 0 ) {
			$link_classes[] = 'nav-link';
		} else {
			$link_classes[] = 'dropdown-item';
		}

		if ( $is_active ) {
			$link_classes[] = 'active';
		}

		$attrs['class'] = implode( ' ', $link_classes );

		// Собираем атрибуты
		$attributes = '';
		foreach ( $attrs as $attr => $value ) {
			if ( ! empty( $value ) ) {
				$value      = ( 'href' === $attr ) ? esc_url( $value ) : esc_attr( $value );
				$attributes .= ' ' . $attr . '="' . $value . '"';
			}
		}

		/** @noinspection PhpUndefinedFieldInspection */
		$title = apply_filters( 'the_title', $data_object->title, $data_object->ID );

		$item_output = $args->before ?? '';
		$item_output .= '<a' . $attributes . '>';
		$item_output .= ( $args->link_before ?? '' ) . $title . ( $args->link_after ?? '' );
		$item_output .= '</a>';
		if ( $is_dropdown ) {
			$item_output .= '<button 
						        class="dropdown-toggle" 
						        data-bs-toggle="dropdown" 
						        aria-expanded="false"
						        aria-label="Открыть подменю">
						        <span class="dropdown-icon"></span>
						    </button>';
		}
		$item_output .= $args->after ?? '';


		$output .= apply_filters( 'walker_nav_menu_start_el', $item_output, $data_object, $depth, $args );
	}
}
