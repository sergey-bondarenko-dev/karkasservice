<?php

use Carbon_Fields\Block;
use Carbon_Fields\Field;

/** @noinspection PhpPossiblePolymorphicInvocationInspection */
Block::make( 'hero', 'Hero-блок' )
     ->add_tab( 'Общие', array(
	     Field::make_separator( 'hero_slider_settings_sep', 'Hero-слайдер' ),

	     Field::make_checkbox( 'hero_autoplay', 'Автопрокрутка' )
	          ->set_help_text( 'Включить автоматическую смену слайдов' ),

	     Field::make_text( 'hero_autoplay_delay', 'Задержка автопрокрутки (сек)' )
	          ->set_default_value( '5' )
	          ->set_attribute( 'type', 'number' )
	          ->set_attribute( 'min', '1' )
	          ->set_conditional_logic( array(
		          array(
			          'field' => 'hero_autoplay',
			          'value' => true,
		          )
	          ) )
	          ->set_help_text( 'Интервал между сменой слайдов, если автопрокрутка включена' ),

	     Field::make_checkbox( 'hero_loop', 'Бесконечный слайдер' )
	          ->set_help_text( 'После последнего слайда возвращается к первому' ),
     ) )
     ->add_tab( 'Слайды', array(
	     Field::make_complex( 'hero_slider', 'Hero-слайдер' )
	          ->set_layout( 'tabbed-horizontal' )
	          ->add_fields( [
		          Field::make( 'text', 'title', 'Заголовок' ),
		          Field::make_select( 'title_tag', 'Уровень заголовка' )
		               ->set_options( [
			               'h1' => 'H1',
			               'h2' => 'H2',
			               'h3' => 'H3',
			               'h4' => 'H4',
			               'h5' => 'H5',
		               ] )
		               ->set_default_value( 'h2' ),
		          Field::make( 'textarea', 'description', 'Описание' ),
		          Field::make( 'text', 'button_text', 'Текст кнопки' ),
		          Field::make( 'text', 'button_link', 'Ссылка кнопки' ),
		          Field::make_image( 'background', 'Фоновое изображение' )
		               ->set_value_type( 'url' ),
		          Field::make_text( 'overlay_opacity', 'Затемнение фона (0–1)' )
		               ->set_default_value( '0.4' )
		               ->set_attribute( 'type', 'number' )
		               ->set_attribute( 'min', '0' )
		               ->set_attribute( 'max', '1' )
		               ->set_attribute( 'step', '0.05' )
		               ->set_help_text( 'Допустимо: 0 … 1, например 0.25, 0.7' ),
	          ] ),
     ) )
     ->add_tab( 'Дополнительно', array(
	     Field::make_complex( 'bottom_buttons', 'Кнопки снизу' )
	          ->set_layout( 'tabbed-horizontal' )
	          ->add_fields( array(
		          Field::make_text( 'text', 'Текст кнопки' ),
		          Field::make_image( 'icon', 'Иконка рядом с кнопкой' )
		               ->set_value_type( 'url' ),
		          ...tb457_crb_link_field(),
		          ...tb457_crb_background_field(),
	          ) )
	          ->set_max( 2 ),
     ) )
     ->set_category( 'tb457' )
     ->set_render_callback( function ( $fields ) {
	     $rawSlides = $fields['hero_slider'];
	     $slides    = [];

	     foreach ( $rawSlides as $data ) {
		     $slides[] = [
			     'title'           => trim( (string) ( $data['title'] ?? '' ) ),
			     'title_tag'       => $data['title_tag'] ?? 'h2',
			     'description'     => $data['description'] ?? null,
			     'button_text'     => $data['button_text'] ?? null,
			     'button_link'     => $data['button_link'] ?? null,
			     'background'      => $data['background'] ?? null,
			     'overlay_opacity' => max( 0, min( 1, (float) ( $data['overlay_opacity'] ?? 0.4 ) ) ),
		     ];
	     }

	     $data = [
		     'slides'  => $slides,
		     'options' => [
			     'autoplay'      => (bool) $fields['hero_autoplay'],
			     'autoplayDelay' => (int) $fields['hero_autoplay_delay'],
			     'loop'          => (bool) $fields['hero_loop'],
		     ],
	     ];

	     $slides         = $data['slides'];
	     $slider_options = array(
		     'loop' => $data['options']['loop'],
	     );

	     if ( $data['options']['autoplay'] ) {
		     $slider_options['autoplay'] = array(
			     'delay' => $data['options']['autoplayDelay'] * 1000,
		     );
	     }

	     $buttons = array();
	     foreach ( $fields['bottom_buttons'] as $button ) {
		     $button_icon = $button['icon'];
		     if ( is_numeric( $button_icon ) ) {
			     $button_icon = wp_get_attachment_image_src( $button_icon, 'full' )[0] ?? null;
		     }

		     $buttons[] = [
			     'url'        => tb457_crb_get_link_field( $button ),
			     'icon'       => $button_icon,
			     'text'       => $button['text'] ?? '',
			     'background' => tb457_crb_get_background( $button )['css'],
		     ];
	     }

	     get_template_part( 'template-parts/blocks/hero', null, array(
		     'slides'         => $slides,
		     'slider_options' => $slider_options,
		     'buttons'        => $buttons,
	     ) );
     } );