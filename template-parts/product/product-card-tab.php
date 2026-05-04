<?php

/**
 * Шаблон карточки товара для табов.
 *
 * @var WC_Product|int $product
 */

extract( $args );

if ( empty( $product ) ) {
	return;
}

if ( is_numeric( $product ) ) {
	$product = wc_get_product( $product );
}

if ( ! $product ) {
	return;
}

/** @var WC_Product $product */
$product_id = $product->get_id();

?>
<article class="product-card product-card--tab">
    <a href="<?php echo esc_url( get_permalink( $product_id ) ); ?>" class="product-card__image-link">
		<?php echo $product->get_image( 'woocommerce_thumbnail', array( 'class' => 'product-card__image' ) ); ?>
    </a>

    <div class="product-card__body">
        <h3 class="product-card__title">
            <a href="<?php echo esc_url( get_permalink( $product_id ) ); ?>">
				<?php echo esc_html( $product->get_name() ); ?>
            </a>
        </h3>

		<?php if ( $price_html = $product->get_price_html() ) : ?>
            <div class="product-card__price">
				<?php echo wp_kses_post( $price_html ); ?>
            </div>
		<?php endif; ?>

        <div class="product-card__actions">
            <a href="<?php echo esc_url( get_permalink( $product_id ) ); ?>" class="btn btn-primary product-card__more">
				<?php esc_html_e( 'Подробнее', 'karkasservice' ); ?>
            </a>
            <button class="btn btn-primary">Заказать</button>
        </div>
    </div>
</article>
