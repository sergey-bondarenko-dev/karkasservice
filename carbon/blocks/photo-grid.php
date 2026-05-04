<?php

use Carbon_Fields\Block;
use Carbon_Fields\Field;

/** @noinspection PhpPossiblePolymorphicInvocationInspection */
Block::make( 'photo-grid', 'Плитка фотографий' )
	->set_category( 'tb457' )
     ->add_fields( [
	     Field::make_separator( 'photo_grid_sep', 'Настройки плитки' ),

	     Field::make_text( 'title', 'Заголовок (опционально)' ),

	     Field::make_media_gallery( 'photos', 'Фотографии' ),

	     Field::make_select( 'layout', 'Режим отображения' )
	          ->set_options( [
		          'grid'    => 'Обычная сетка',
		          'masonry' => 'Masonry (разная высота)',
	          ] )
	          ->set_default_value( 'grid' ),

	     Field::make_checkbox( 'enable_lightbox', 'Включить Lightbox' ),

	     Field::make_checkbox( 'show_captions', 'Показывать подписи при наведении' ),
     ] )
     ->set_render_callback( function ( $fields ) {
	     $title           = $fields['title'] ?? '';
	     $photos          = $fields['photos'] ?? [];
	     $layout          = $fields['layout'] ?? 'grid';
	     $enable_lightbox = $fields['enable_lightbox'] ?? false;
	     $show_captions   = $fields['show_captions'] ?? false;

	     if ( empty( $photos ) ) {
		     return;
	     }

	     get_template_part( '/template-parts/photo-grid', null, [
		     'photos'          => $photos,
		     'layout'          => $layout,
		     'enable_lightbox' => $enable_lightbox,
		     'show_captions'   => $show_captions,
		     'title'           => $title,
	     ] );
     } );
