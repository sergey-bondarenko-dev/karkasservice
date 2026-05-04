<?php

use Carbon_Fields\Block;
use Carbon_Fields\Container\Block_Container;
use Carbon_Fields\Field;

/** @var Block_Container $block */
$block = Block::make( 'tb-457-faq', 'FAQ — Вопросы и ответы' );

$block
	->set_category( 'tb457' )
	->add_fields( [
		Field::make_text( 'title', 'Заголовок' ),
		Field::make_complex( 'faq_items', 'Вопросы и ответы' )
		     ->set_layout( 'tabbed-horizontal' )
		     ->add_fields( [
			     Field::make_textarea( 'faq_question', 'Вопрос' ),
			     Field::make_rich_text( 'faq_answer', 'Ответ' ),
		     ] )
		     ->set_help_text( 'Добавьте список вопросов и ответов для блока FAQ.' ),
	] )
	->set_render_callback( function ( $fields ) {
		$items = [];

		if ( ! empty( $fields['faq_items'] ) ) {
			foreach ( $fields['faq_items'] as $item ) {
				$uid = uniqid( 'faqItem_' );

				$items[] = [
					'id' => $uid,
					'question' => $item['faq_question'] ?? '',
					'answer' => $item['faq_answer'] ?? '',
				];
			}
		}

		get_template_part(
			'template-parts/blocks/faq',
			null,
			[
				'title' => $fields['title'],
				'items' => $items,
			]
		);
	} );
