<?php

use Carbon_Fields\Block;
use Carbon_Fields\Field;

/** @noinspection PhpPossiblePolymorphicInvocationInspection */
Block::make( 'map-block', 'Карта' )
	->set_category( 'tb457' )
     ->add_fields( [
	     Field::make_separator( 'map_sep_title', 'Карта' ),
	     Field::make_text( 'title', 'Заголовок' ),
	     Field::make_textarea( 'iframe_code', 'Код iframe' )
	          ->set_help_text( 'Вставьте HTML-код карты (например, Яндекс.Карта, Google Maps)' ),
     ] )
     ->set_render_callback( function ( $fields ) {
	     $title  = $fields['title'] ?? '';
	     $iframe = $fields['iframe_code'] ?? '';

	     ?>

         <section class="map-block section">
             <div class="map-block__inner">
			     <?php if ( $title ) : ?>
                     <h2 class="section__title container"><?= esc_html( $title ); ?></h2>
			     <?php endif; ?>

                 <div class="map-block__iframe">
				     <?= $iframe; ?>
                 </div>
             </div>
         </section>

	     <?php
     } );
