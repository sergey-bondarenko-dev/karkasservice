<?php

use Carbon_Fields\Block;
use Carbon_Fields\Container\Block_Container;
use Carbon_Fields\Field;

/** @var Block_Container $block */
$block = Block::make( 'product-category-tabs', 'Табы категорий товаров' );

$block
	->set_icon( 'cart' )
	->set_category( 'tb457' )
	->add_fields( array(
		Field::make_text( 'section_title', 'Заголовок секции' )
		     ->set_help_text( 'Опционально. Можно оставить пустым.' ),

		Field::make_association( 'categories', 'Категории товаров' )
		     ->set_help_text( 'Выберите категории WooCommerce, которые будут вкладками.' )
		     ->set_types( array(
			     array(
				     'type'     => 'term',
				     'taxonomy' => 'product_cat',
			     ),
		     ) ),

		Field::make_text( 'products_per_page', 'Количество товаров в слайдере' )
		     ->set_attribute( 'type', 'number' )
		     ->set_default_value( 8 )
		     ->set_help_text( 'Укажите количество товаров в каждом слайдере. -1 — вывести все товары категории.' ),

		Field::make_select( 'orderby', 'Сортировать товары по' )
		     ->set_options( array(
			     'date'       => 'Дате публикации',
			     'title'      => 'Названию',
			     'price'      => 'Цене',
			     'popularity' => 'Популярности',
			     'rating'     => 'Рейтингу',
			     'rand'       => 'Случайно',
		     ) )
		     ->set_default_value( 'date' ),

		Field::make_select( 'order', 'Направление сортировки' )
		     ->set_options( array(
			     'DESC' => 'По убыванию',
			     'ASC'  => 'По возрастанию',
		     ) )
		     ->set_default_value( 'DESC' ),
	) )
	->set_render_callback( function ( array $fields ) {
		$section_title     = $fields['section_title'] ?? '';
		$categories_raw    = $fields['categories'] ?? array();
		$products_per_page = isset( $fields['products_per_page'] ) ? (int) $fields['products_per_page'] : 8;
		$orderby           = $fields['orderby'] ?? 'date';
		$order             = $fields['order'] ?? 'DESC';



		$categories = array();
		if ( ! empty( $categories_raw ) && is_array( $categories_raw ) ) {
			foreach ( $categories_raw as $item ) {
				$type    = $item['type'] ?? '';
				$subtype = $item['subtype'] ?? '';
				$term_id = $item['id'] ?? 0;

				if ( 'term' === $type && 'product_cat' === $subtype && $term_id ) {
					$term = get_term( (int) $term_id, 'product_cat' );

					if ( $term && ! is_wp_error( $term ) ) {
						$categories[] = $term;
					}
				}
			}
		}

		get_template_part(
			'template-parts/blocks/product-category-tabs',
			null,
			array(
				'section_title'     => $section_title,
				'categories'        => $categories,
				'products_per_page' => $products_per_page,
				'orderby'           => $orderby,
				'order'             => $order,
			)
		);
	} );