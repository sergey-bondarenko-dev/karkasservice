<?php

use Carbon_Fields\Block;
use Carbon_Fields\Container\Block_Container;
use Carbon_Fields\Field;

/** @var Block_Container $block */
$block = Block::make( 'pattern', 'Паттерн' );

$block
	->set_category( 'tb457' )
	->set_icon( 'layout' )
	->add_fields( [
		Field::make_association( 'pattern', 'Паттерн' )
		     ->set_types( [
			     [
				     'type'      => 'post',
				     'post_type' => 'site_pattern',
			     ]
		     ] )
		     ->set_max( 1 )
		     ->set_help_text( 'Выберите паттерн' )
	] )
	->set_render_callback( function ( $fields ) {
		$pattern = $fields['pattern'][0] ?? null;

		if ( ! $pattern || empty( $pattern['id'] ) ) {
			echo '<p style="color: red;">Паттерн не выбран</p>';

			return;
		}

		$post_id = intval( $pattern['id'] );
		$post    = get_post( $post_id );

		if ( ! $post ) {
			echo '<p style="color: red;">Паттерн не найден</p>';

			return;
		}

		echo apply_filters( 'the_content', $post->post_content );
	} );