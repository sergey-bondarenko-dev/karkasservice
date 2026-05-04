<?php

use Carbon_Fields\Block;
use Carbon_Fields\Field;

/** @noinspection PhpPossiblePolymorphicInvocationInspection */
Block::make( 'gallery-slider', 'Фотогалерея-слайдер' )
	->set_category( 'tb457' )
     ->add_fields( array(
	     Field::make_separator( 'gallery-slide-sep', 'Фотогалерея-слайдер' ),
	     Field::make_text( 'title', 'Заголовок галереи' ),
	     Field::make_text( 'slides_per_view', 'Сколько слайдов отображать' )
	          ->set_default_value( '-1' )
	          ->set_help_text( 'Укажите число (например, 3) или -1 для автоматического режима' )
	          ->set_attribute( 'type', 'number' ),
	     Field::make_checkbox( 'loop', 'Бесконечный слайдер?' ),
	     Field::make_checkbox( 'pagination', 'Включить пагинацию?' ),
	     Field::make_select( 'image_fit', 'Режим отображения изображений' )
	          ->add_options( [
		          'default' => 'Обычный (по размеру изображения)',
		          'cover'   => 'Заполнить блок (cover)',
		          'contain' => 'Вписать в блок (contain)',
	          ] )
	          ->set_default_value( 'default' ),

	     Field::make_checkbox( 'lightbox', 'Включить просмотр в Lightbox?' ),
	     Field::make_complex( 'slider_breakpoints', 'Настройки под устройства' )
	          ->set_layout( 'tabbed-horizontal' )
	          ->add_fields( [
		          Field::make_text( 'min_width', 'Минимальная ширина (px)' )
		               ->set_attribute( 'type', 'number' )
		               ->set_help_text( 'Например: 768' ),

		          Field::make_text( 'slides_per_view', 'Количество слайдов' )
		               ->set_attribute( 'type', 'number' )
		               ->set_help_text( 'Например: 3. Укажите -1 для автоматического режима.' ),

		          Field::make_text( 'space_between', 'Расстояние между слайдами (px)' )
		               ->set_attribute( 'type', 'number' )
		               ->set_help_text( 'Например: 16' ),
	          ] )
	          ->set_help_text( 'Добавьте разные настройки для разных разрешений экрана' ),
	     Field::make_media_gallery( 'photos', 'Фотографии' ),
     ) )
     ->set_icon( 'images-alt2' )
     ->set_render_callback( function ( $fields ) {
	     $title_id = 'gallerySliderTitle' . uniqid();

	     $slidesPerView = intval( $fields['slides_per_view'] );
	     $slidesPerView = $slidesPerView <= 0 ? 'auto' : $slidesPerView;

	     $use_lightbox = $fields['lightbox'] ?? false;
	     $image_fit    = $fields['image_fit'] ?? 'default';

	     $breakpoints = [];

	     if ( ! empty( $fields['slider_breakpoints'] ) ) {
		     foreach ( $fields['slider_breakpoints'] as $bp ) {
			     $min = intval( $bp['min_width'] );
			     if ( $min > 0 ) {
				     $breakpoints[ $min ] = [
					     'slidesPerView' => intval( $bp['slides_per_view'] ) ?: 1,
					     'spaceBetween'  => intval( $bp['space_between'] ) ?: 16,
				     ];
			     }
		     }
	     }

	     $sliderOptions = array(
		     'loop'          => ! empty( $fields['loop'] ),
		     'slidesPerView' => $slidesPerView,
		     'spaceBetween'  => 16,
		     'pagination'    => ! empty( $fields['pagination'] ) ? array(
			     'el'        => '.swiper-pagination',
			     'clickable' => true,
		     ) : false,
		     'breakpoints'   => $breakpoints,
	     );

	     ?>
         <script>
             window.fslightbox = true;
         </script>
         <section class="gallery-slider" aria-labelledby="<?php echo $title_id ?>">
             <div class="gallery-slider__inner container">
                 <h2 class="gallery-slider__title" id="<?php echo $title_id ?>">
				     <?= esc_html( $fields['title'] ); ?>
                 </h2>

                 <div class="swiper gallery-slider__swiper"
                      data-js-slider-options="<?php echo esc_attr( json_encode( $sliderOptions ) ); ?>">
                     <div class="swiper-wrapper">
					     <?php foreach ( $fields['photos'] as $photo ): ?>
                             <div class="swiper-slide gallery-slider__slide gallery-slider__slide--<?php echo $image_fit; ?>">
							     <?php if ( $use_lightbox ): ?>
                                     <a href="<?= wp_get_attachment_image_url( $photo, 'full' ); ?>"
                                        data-fslightbox="gallery">
									     <?= wp_get_attachment_image( $photo, 'medium-large' ); ?>
                                     </a>
							     <?php else: ?>
								     <?= wp_get_attachment_image( $photo, 'medium-large' ); ?>
							     <?php endif; ?>
                             </div>
					     <?php endforeach; ?>
                     </div>
                     <div class="gallery-slider__nav">
                         <div class="gallery-slider__prev swiper-button-prev">
                             <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor"
                                  class="bi bi-arrow-left-circle-fill" viewBox="0 0 16 16">
                                 <path d="M8 0a8 8 0 1 0 0 16A8 8 0 0 0 8 0m3.5 7.5a.5.5 0 0 1 0 1H5.707l2.147 2.146a.5.5 0 0 1-.708.708l-3-3a.5.5 0 0 1 0-.708l3-3a.5.5 0 1 1 .708.708L5.707 7.5z"/>
                             </svg>
                         </div>
                         <div class="gallery-slider__next swiper-button-next">
                             <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor"
                                  class="bi bi-arrow-right-circle-fill" viewBox="0 0 16 16">
                                 <path d="M8 0a8 8 0 1 1 0 16A8 8 0 0 1 8 0M4.5 7.5a.5.5 0 0 0 0 1h5.793l-2.147 2.146a.5.5 0 0 0 .708.708l3-3a.5.5 0 0 0 0-.708l-3-3a.5.5 0 1 0-.708.708L10.293 7.5z"/>
                             </svg>
                         </div>
                     </div>
                     <div class="swiper-pagination"></div>
                 </div>
             </div>
         </section>
	     <?php
     } );
