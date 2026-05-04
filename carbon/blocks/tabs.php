<?php

use Carbon_Fields\Block;
use Carbon_Fields\Container\Block_Container;
use Carbon_Fields\Field;

/** @var Block_Container $block */
$block = Block::make( 'tb-457-tabs', 'Табы' );

$block
	->set_category( 'tb457' )
	->add_fields( array(
		Field::make_separator( 'tabs_sep', 'Табы' ),
		Field::make_complex( 'tabs', 'Табы' )
		     ->add_fields( array(
			     Field::make_text( 'tab_title', 'Текст вкладки' ),
			     Field::make_rich_text( 'tab_content', 'Контент вкладки' )
		     ) )
		     ->set_layout( 'tabbed-horizontal' ),
	) )
	->set_render_callback( function ( $fields ) {
		$crb_tabs = $fields['tabs'];
		$tabs     = array();

		foreach ( $crb_tabs as $tab ) {
			$tabs[] = array(
				'title'   => $tab['tab_title'],
				'content' => $tab['tab_content'],
			);
		}

		get_template_part( 'template-parts/blocks/tabs', null, array( 'tabs' => $tabs ) );
	} );