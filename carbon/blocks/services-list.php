<?php

use Carbon_Fields\Block;
use Carbon_Fields\Field;

/** @noinspection PhpPossiblePolymorphicInvocationInspection */
Block::make( 'services-list', 'Список услуг' )
	->set_category( 'tb457' )
     ->add_fields( [
	     Field::make_separator( 'service-list-title', 'Услуги' ),
	     Field::make_text( 'title', 'Заголовок' ),
     ] )
     ->set_render_callback( function ( $fields ) {
	     $title_id = 'servicesListTitle-' . uniqid();

	     $query = new WP_Query( [
		     'post_type'      => 'services',
		     'posts_per_page' => - 1,
	     ] );

	     tb457_list_render_callback( $query, $title_id, $fields, false );
     } );
