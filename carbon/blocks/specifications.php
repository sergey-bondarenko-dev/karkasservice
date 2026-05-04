<?php

use Carbon_Fields\Block;
use Carbon_Fields\Field;

/** @noinspection PhpPossiblePolymorphicInvocationInspection */
Block::make( 'specifications_block', 'Характеристики' )
     ->set_category( 'tb457' )
     ->add_fields( [
	     Field::make_separator( 'specifications_sep', 'Характеристики' ),
	     Field::make_text( 'spec_title', 'Заголовок блока' )
	          ->set_default_value( 'Характеристики' ),
	     Field::make_complex( 'spec_items', 'Список характеристик' )
	          ->set_layout( 'tabbed-vertical' )
	          ->add_fields( [
		          Field::make_text( 'item_label', 'Название' ),
		          Field::make_text( 'item_value', 'Значение' ),
	          ] ),
     ] )
     ->set_render_callback( function ( $fields ) {
	     if ( empty( $fields['spec_items'] ) ) {
		     return;
	     }
	     ?>
         <section class="specifications section container">
		     <?php if ( ! empty( $fields['spec_title'] ) ) : ?>
                 <h2 class="specifications__title"><?= esc_html( $fields['spec_title'] ); ?></h2>
		     <?php endif; ?>

             <table class="specifications__table">
                 <tbody>
			     <?php foreach ( $fields['spec_items'] as $row ) : ?>
                     <tr class="specifications__row">
                         <td class="specifications__label"><?= esc_html( $row['item_label'] ); ?></td>
                         <td class="specifications__value"><?= esc_html( $row['item_value'] ); ?></td>
                     </tr>
			     <?php endforeach; ?>
                 </tbody>
             </table>
         </section>
	     <?php
     } );
