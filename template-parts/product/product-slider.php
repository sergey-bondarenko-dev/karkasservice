<?php
/**
 * Шаблон слайдера товаров.
 *
 * @var array $products
 * @var string $card_template
 * @var string $slider_id
 * @var array $slider_options
 *
 */

extract( $args );

$slider_id = $slider_id ?? uniqid( 'product-slider-' );

$normalized_products = array();
if ( ! empty( $products ) ) {
	foreach ( $products as $product_object ) {
		if ( is_numeric( $product_object ) ) {
			$product_object = wc_get_product( $product_object );
		}

		if ( $product_object instanceof WC_Product ) {
			$normalized_products[] = $product_object;
		}
	}
}

if ( empty( $normalized_products ) ) {
	return;
}

if ( empty( $slider_options ) ) {
	$slider_options = array(
		'slidesPerView' => 1,
		'spaceBetween'  => 16,
		'loop'          => false,
	);
}
?>
<div class="product-slider" data-slider-id="<?php echo esc_attr( $slider_id ); ?>">
    <div
            class="product-slider__inner swiper js-product-slider"
            data-js-slider-options="<?php echo esc_attr( wp_json_encode( $slider_options ) ); ?>"
    >
        <div class="swiper-wrapper">
			<?php foreach ( $normalized_products as $product_object ):
				global $product, $post;

				$product = $product_object;
				$post    = get_post( $product->get_id() );
				setup_postdata( $post );
				?>

                <div class="swiper-slide product-slider__slide">
					<?php wc_get_template_part( 'content', 'product' ); ?>
                </div>
			<?php endforeach; ?>
        </div>

        <!-- Навигация и пагинация, если захочешь использовать -->
        <div class="product-slider__pagination js-product-slider-pagination"></div>
        <button type="button" class="product-slider__prev swiper-button-prev js-product-slider-prev"
                aria-label="Предыдущий">
            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor"
                 class="bi bi-arrow-left-circle-fill" viewBox="0 0 16 16">
                <path d="M8 0a8 8 0 1 0 0 16A8 8 0 0 0 8 0m3.5 7.5a.5.5 0 0 1 0 1H5.707l2.147 2.146a.5.5 0 0 1-.708.708l-3-3a.5.5 0 0 1 0-.708l3-3a.5.5 0 1 1 .708.708L5.707 7.5z"/>
            </svg>
        </button>
        <button type="button" class="product-slider__next swiper-button-next js-product-slider-next"
                aria-label="Следующий">
            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor"
                 class="bi bi-arrow-right-circle-fill" viewBox="0 0 16 16">
                <path d="M8 0a8 8 0 1 1 0 16A8 8 0 0 1 8 0M4.5 7.5a.5.5 0 0 0 0 1h5.793l-2.147 2.146a.5.5 0 0 0 .708.708l3-3a.5.5 0 0 0 0-.708l-3-3a.5.5 0 1 0-.708.708L10.293 7.5z"/>
            </svg>
        </button>
    </div>
</div>
