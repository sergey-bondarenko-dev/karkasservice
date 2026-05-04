<?php

use Carbon_Fields\Block;
use Carbon_Fields\Field;

/** @noinspection PhpPossiblePolymorphicInvocationInspection */
Block::make( 'section', 'Секция' )
     ->set_category( 'tb457' )
     ->add_fields( [
	     Field::make_separator( 'latest_posts_settings', 'Секция' ),
	     Field::make_text( 'title', 'Заголовок' )
	          ->set_help_text( 'Необязательно' ),
	     Field::make_text( 'section_id', 'ID секции' )
	          ->set_help_text( 'Должен быть уникальным для страницы. Необязательно' ),
     ] )
     ->set_inner_blocks()
     ->set_inner_blocks_position( 'below' )
     ->set_render_callback( function ( $fields, $attributes, $inner_blocks ) {
	     $title           = $fields['title'];
	     $section_id      = $fields['section_id'] ?: 'section-' . uniqid();
	     $title_id        = $title ? $section_id . '-title' : null;

	     get_template_part( 'template-parts/blocks/section', null, array(
		     'title'    => $title,
		     'block_id' => $section_id,
		     'title_id' => $title_id,
		     'content'  => $inner_blocks,
	     ) );
     } );
