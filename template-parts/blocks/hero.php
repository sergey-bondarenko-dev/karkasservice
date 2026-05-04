<?php

extract( $args );

/**
 * @var array $slides
 * @var array $slider_options
 * @var array $buttons
 */

?>

<section class="hero">
    <div class="hero__inner">
        <div class="hero__slider swiper"
             data-js-slider-options="<?php echo esc_attr( json_encode( $slider_options ) ); ?>">
            <div class="hero__slider-wrapper swiper-wrapper">
				<?php foreach ( $slides as $slide ):
					$title_block = sprintf( '<%s class="hero-slide__title h1">%s</%s>',
						$slide['title_tag'],
						wp_kses_post( $slide['title'] ),
						$slide['title_tag'] );
					?>
                    <div class="hero__slider-slide swiper-slide">
                        <div class="hero-slide container">
							<?php echo $title_block; ?>

							<?php if ( $slide['description'] ): ?>
                                <div class="hero-slide__description">
									<?php echo nl2br( $slide['description'] ); ?>
                                </div>
							<?php endif; ?>

							<?php if ( $slide['button_link'] ): ?>
                                <a href="<?php echo esc_url( $slide['button_link'] ); ?>"
                                   class="hero-slide__link button button--solid">
									<?php echo esc_html( $slide['button_text'] ); ?>
                                </a>
							<?php endif; ?>

                            <div class="hero-slide__bg">
                                <img src="<?php echo esc_url( $slide['background'] ); ?>" width="1905"
                                     height="435"
                                     alt="">
                            </div>
                        </div>
                    </div>
				<?php endforeach; ?>
            </div>
            <div class="hero__slider-pagination swiper-pagination"></div>

            <div class="hero__slider-prev-button swiper-button-prev">
                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor"
                     class="bi bi-arrow-left-circle-fill" viewBox="0 0 16 16">
                    <path d="M8 0a8 8 0 1 0 0 16A8 8 0 0 0 8 0m3.5 7.5a.5.5 0 0 1 0 1H5.707l2.147 2.146a.5.5 0 0 1-.708.708l-3-3a.5.5 0 0 1 0-.708l3-3a.5.5 0 1 1 .708.708L5.707 7.5z"/>
                </svg>
            </div>
            <div class="hero__slider-next-button swiper-button-next">
                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor"
                     class="bi bi-arrow-right-circle-fill" viewBox="0 0 16 16">
                    <path d="M8 0a8 8 0 1 1 0 16A8 8 0 0 1 8 0M4.5 7.5a.5.5 0 0 0 0 1h5.793l-2.147 2.146a.5.5 0 0 0 .708.708l3-3a.5.5 0 0 0 0-.708l-3-3a.5.5 0 1 0-.708.708L10.293 7.5z"/>
                </svg>
            </div>
        </div>
		<?php if ( ! empty( $buttons ) ): ?>
            <div class="hero__bottom-buttons">
				<?php foreach ( $buttons as $button ):
					$button_url = esc_url( $button['url'] );
					$button_icon = esc_url( $button['icon'] );
					$button_text = esc_html( $button['text'] );
					$button_background = esc_attr( $button['background'] );
					?>
                    <a href="<?php echo esc_url( $button['url'] ); ?>" class="button-price"
                       style="<?php echo $button_background ?>">
						<?php if ( $button_icon ): ?>
                            <img src="<?php echo $button_icon; ?>" alt="">
						<?php endif; ?>
						<?php echo $button_text; ?>
                    </a>
				<?php endforeach; ?>
            </div>
		<?php endif; ?>
    </div>
</section>