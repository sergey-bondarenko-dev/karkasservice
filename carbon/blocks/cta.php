<?php

use Carbon_Fields\Block;
use Carbon_Fields\Container\Block_Container;
use Carbon_Fields\Field;

/**
 * @var Block_Container $block
 */
$block = Block::make( 'cta', 'Блок-призыв с формой' );

$block
	->set_category( 'tb457' )
	->add_fields( [
		Field::make_rich_text( 'cta_text', 'Текст' ),
		Field::make_image( 'cta_image_id', 'Изображение' ),
		Field::make_association( 'cta_form', 'Форма CF7' )
		     ->set_types( [
			     [
				     'type'      => 'post',
				     'post_type' => 'wpcf7_contact_form',
			     ],
		     ] )
		     ->set_max( 1 )
		     ->set_help_text( 'Выберите форму из Contact Form 7' ),
	] )
	->set_render_callback( function ( $fields ) {
		$form_id = $fields['cta_form'][0]['id'] ?? null;

		get_template_part( 'template-parts/blocks/cta-block', null, [
			'text'         => $fields['cta_text'],
			'image_id' => $fields['cta_image_id'],
			'form_id'      => $form_id,
		] );
	} );
