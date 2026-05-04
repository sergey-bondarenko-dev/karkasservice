<?php

use Carbon_Fields\Block;
use Carbon_Fields\Field;

/** @noinspection PhpPossiblePolymorphicInvocationInspection */
Block::make( 'latest-posts', 'Последние статьи' )
	->set_category( 'tb457' )
     ->add_fields( [
	     Field::make_separator( 'latest_posts_settings', 'Последние статьи' ),
	     Field::make_text( 'title', 'Заголовок' ),
	     Field::make_text( 'count', 'Количество статей' )
	          ->set_attribute( 'type', 'number' )
	          ->set_default_value( 3 )
	          ->set_help_text( 'Сколько записей выводить (по умолчанию 3)' ),
     ] )
     ->set_render_callback( function ( $fields ) {
	     $title_id = 'latestPostsTitle-' . uniqid();

	     $query = new WP_Query( [
		     'post_type'      => 'post',
		     'posts_per_page' => intval( $fields['count'] ?? 3 ),
		     'post_status'    => 'publish',
	     ] );

//	     tb457_list_render_callback( $query, $title_id, $fields, false );
     } );
