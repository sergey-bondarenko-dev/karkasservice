<?php

use Carbon_Fields\Field;

function tb457_crb_background_field( string $prefix = '' ): array {
	$type   = $prefix . 'background_type';
	$color  = $prefix . 'background_color';
	$image  = $prefix . 'background_image';
	$custom = $prefix . 'background_custom';

	return [
		Field::make_select( $type, 'Тип фона' )
		     ->set_options( [
			     'color'  => 'Цвет',
			     'image'  => 'Изображение',
			     'custom' => 'Произвольный CSS',
		     ] )
		     ->set_default_value( 'color' ),

		Field::make_color( $color, 'Цвет фона' )
		     ->set_palette( [ '#FFFFFF', '#000000', '#F1F1F1', '#EFEFEF' ] )
		     ->set_conditional_logic( [
			     [
				     'field'   => $type,
				     'value'   => 'color',
				     'compare' => '=',
			     ],
		     ] ),

		Field::make_image( $image, 'Изображение фона' )
		     ->set_value_type( 'url' )
		     ->set_conditional_logic( [
			     [
				     'field'   => $type,
				     'value'   => 'image',
				     'compare' => '=',
			     ],
		     ] ),

		Field::make_textarea( $custom, 'Произвольный CSS фона' )
		     ->set_help_text( 'Например: linear-gradient(45deg, red, blue)' )
		     ->set_rows( 3 )
		     ->set_conditional_logic( [
			     [
				     'field'   => $type,
				     'value'   => 'custom',
				     'compare' => '=',
			     ],
		     ] ),
	];
}

function tb457_crb_get_background( array $data, string $prefix = '' ): array {
	$type   = $data[ $prefix . 'background_type' ] ?? null;
	$color  = $data[ $prefix . 'background_color' ] ?? null;
	$image  = $data[ $prefix . 'background_image' ] ?? null;
	$custom = $data[ $prefix . 'background_custom' ] ?? null;

	if ( $type === 'color' && $color ) {
		return [
			'type'  => 'color',
			'value' => $color,
			'css'   => "background-color: $color;",
		];
	}

	if ( $type === 'image' && $image ) {
		return [
			'type'  => 'image',
			'value' => $image,
			'css'   => "background-image: url('$image');",
		];
	}

	if ( $type === 'custom' && trim( $custom ) ) {
		return [
			'type'  => 'custom',
			'value' => $custom,
			'css'   => "background: $custom;",
		];
	}

	return [
		'type'  => null,
		'value' => null,
		'css'   => '',
	];
}
