<?php

/**
 * @version 9.8.0
 */

if ( ! function_exists( 'wc_get_gallery_image_html' ) ) {
	return;
}

global $product;

if ( ! $product instanceof WC_Product ) {
	return '';
}

$attachment_ids = $product->get_gallery_image_ids();
$main_image_id  = $product->get_image_id();

if ( $main_image_id && ! in_array( $main_image_id, $attachment_ids, true ) ) {
	array_unshift( $attachment_ids, $main_image_id );
}

$placeholder_url = wc_placeholder_img_src();

?>

<div class="product-thumbs swiper swiper-no-init mt-2" id="productThumbs">

    <div class="product-thumbs__wrapper swiper-wrapper">
		<?php if ( ! empty( $attachment_ids ) ) : ?>
			<?php foreach ( $attachment_ids as $key => $attachment_id ): ?>
                <div class="product-thumbs__slide swiper-slide">
					<?php echo wp_get_attachment_image( $attachment_id,
						'woocommerce_thumbnail',
						false,
						[ 'class' => 'img-fluid' ] ); ?>
                </div>
			<?php endforeach; ?>
		<?php else : ?>
            <div class="swiper-slide">
                <img src="<?php echo esc_url( $placeholder_url ); ?>"
                     alt="<?php esc_attr_e( 'Нет изображения', 'woocommerce' ); ?>" class="img-fluid"/>
            </div>
		<?php endif; ?>
    </div>
</div>
