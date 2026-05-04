<?php

use Carbon_Fields\Block;
use Carbon_Fields\Container\Block_Container;
use Carbon_Fields\Field;

/** @var Block_Container $block */
$block = Block::make( 'product-bestsellers', 'Хиты продаж' );

$block
	->set_icon( 'star-filled' )
	->set_category( 'tb457' )
	->add_fields( array(
		// Заголовок секции
		Field::make_text( 'section_title', 'Заголовок секции' )
		     ->set_help_text( 'Опционально. Можно оставить пустым.' ),

		// Выбор товаров
		Field::make_association( 'products', 'Товары' )
		     ->set_help_text( 'Выберите конкретные товары, которые попадут в блок.' )
		     ->set_types( array(
			     array(
				     'type'      => 'post',
				     'post_type' => 'product',
			     ),
		     ) ),
	) )
	->set_render_callback( function ( array $fields ) {
		$section_title = $fields['section_title'] ?? '';
		$products_raw  = $fields['products'] ?? array();

		$products = array();

		if ( ! empty( $products_raw ) && is_array( $products_raw ) ) {
			foreach ( $products_raw as $item ) {
				if ( ( $item['type'] ?? '' ) === 'post' && ( $item['subtype'] ?? '' ) === 'product' ) {
					$post = get_post( (int) $item['id'] );
					if ( $post && ! is_wp_error( $post ) ) {
						$products[] = wc_get_product( $post->ID );
					}
				}
			}
		}

		// Рендер шаблона
		get_template_part(
			'template-parts/blocks/product-hits',
			null,
			array(
				'title'    => $section_title,
				'products' => $products,
			)
		);
	} );
