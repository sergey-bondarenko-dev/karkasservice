<?php

use Carbon_Fields\Block;
use Carbon_Fields\Field;

/** @noinspection PhpPossiblePolymorphicInvocationInspection */
Block::make( 'benefits', 'Преимущества' )
     ->add_fields( array(
	     Field::make_separator( 'benefits_title', 'Преимущества' ),
	     Field::make_text( 'title', 'Заголовок' )
	          ->set_help_text( 'Основной заголовок секции' ),

	     Field::make_text( 'subtitle', 'Подзаголовок' )
	          ->set_help_text( 'Будет отображаться над заголовком' ),

	     Field::make_textarea( 'description', 'Описание' )
	          ->set_help_text( 'Краткий текст под заголовком' ),

	     Field::make_text( 'button_text', 'Текст кнопки' )
	          ->set_help_text( 'Необязательно — если нужно добавить кнопку' ),

	     Field::make_text( 'button_url', 'Ссылка для кнопки' )
	          ->set_help_text( 'Оставьте пустым, если кнопка не нужна' )
	          ->set_conditional_logic( array(
		          array(
			          'field'   => 'button_text',
			          'value'   => '',
			          'compare' => '!=',
		          )
	          ) ),

	     Field::make_complex( 'benefits', 'Преимущества' )
	          ->set_layout( 'tabbed-vertical' )
	          ->add_fields( array(
		          Field::make_text( 'title', 'Название' )
		               ->set_help_text( 'Короткое название преимущества' ),

		          Field::make_textarea( 'description', 'Описание' )
		               ->set_help_text( 'Краткое пояснение к преимуществу' ),

		          Field::make_textarea( 'icon_svg', 'Иконка' )
		               ->set_help_text( 'SVG-иконка' ),
	          ) )
	          ->set_help_text( 'Добавьте одно или несколько преимуществ' ),
     ) )
     ->set_icon( 'star-filled' )
     ->set_category( 'tb457' )
     ->set_render_callback( function ( $fields ) {
	     $title_id    = 'benefitsTitle-' . uniqid();
	     $title       = $fields['title'];
	     $subtitle    = $fields['subtitle'];
	     $description = $fields['description'];
	     $button_text = $fields['button_text'];
	     $button_url  = $fields['button_url'];

	     $benefits = $fields['benefits'];
	     [ $benefits_1, $benefits_2 ] = array_chunk( $benefits, ceil( count( $benefits ) / 2 ) );

	     ?>

         <section class="section benefits" aria-labelledby="<?php echo $title_id; ?>">
             <div class="benefits__inner container">
                 <ul class="benefits__list">
				     <?php foreach ( $benefits_1 as $benefit ): ?>
                         <li class="benefits__item">
                             <div class="benefits__item-icon">
							     <?php echo $benefit['icon_svg']; ?>
                             </div>
                             <div class="benefits__item-text">
                                 <h3 class="benefits__item-title h4">
								     <?php echo esc_html( $benefit['title'] ); ?>
                                 </h3>
                                 <div class="benefits__item-description">
								     <?php echo esc_html( $benefit['description'] ); ?>
                                 </div>
                             </div>
                         </li>
				     <?php endforeach; ?>
                 </ul>
                 <div class="benefits__body">
                     <div class="benefits__subtitle">
					     <?php echo esc_html( $subtitle ); ?>
                     </div>
                     <h2 class="benefits__title" id="<?php echo $title_id ?>">
					     <?php echo esc_html( $title ); ?>
                     </h2>
                     <div class="benefits__description">
					     <?php echo esc_html( $description ); ?>
                     </div>
				     <?php if ( $button_text && $button_url ): ?>
                         <a href="<?php echo esc_url( $button_url ); ?>" class="benefits__link button button--lg">
						     <?php echo esc_html( $button_text ); ?>
                         </a>
				     <?php endif; ?>
                 </div>
                 <ul class="benefits__list benefits__list--right">
				     <?php foreach ( $benefits_2 as $benefit ): ?>
                         <li class="benefits__item">
                             <div class="benefits__item-icon">
							     <?php echo $benefit['icon_svg']; ?>
                             </div>
                             <div class="benefits__item-text">
                                 <h3 class="benefits__item-title h4">
								     <?php echo esc_html( $benefit['title'] ); ?>
                                 </h3>
                                 <div class="benefits__item-description">
								     <?php echo esc_html( $benefit['description'] ); ?>
                                 </div>
                             </div>
                         </li>
				     <?php endforeach; ?>
                 </ul>
             </div>
         </section>

	     <?php
     } );