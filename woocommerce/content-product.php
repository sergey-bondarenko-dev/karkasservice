<?php
/**
 * The template for displaying product content within loops
 *
 * @package WooCommerce\Templates
 * @version 9.4.0
 */

defined( 'ABSPATH' ) || exit;

global $product;

/** Compatibility check */
if ( ! is_a( $product, WC_Product::class ) || ! $product->is_visible() ) {
	return;
}

?>
<article <?php wc_product_class( 'product-card', $product ); ?>>

	<?php
	/**
	 * BEFORE IMAGE (sale flash etc)
	 * @hooked woocommerce_show_product_loop_sale_flash - 10
	 */
	do_action( 'woocommerce_before_shop_loop_item' );
	?>

    <a
            href="<?php echo esc_url( get_permalink( $product->get_id() ) ); ?>"
            class="product-card__image-link"
    >
		<?php
		/**
		 * PRODUCT IMAGE
		 * @hooked woocommerce_template_loop_product_thumbnail - 10
		 */
		do_action( 'woocommerce_before_shop_loop_item_title' );
		?>
    </a>

    <div class="product-card__body">

		<?php
		/**
		 * PRODUCT TITLE
		 * @hooked woocommerce_template_loop_product_title - 10
		 */
		do_action( 'woocommerce_shop_loop_item_title' );
		?>

        <div class="product-card__description">
			<?php the_excerpt(); ?>
        </div>

        <div class="product-card__price">
			<?php
			/**
			 * PRICE
			 * @hooked woocommerce_template_loop_price - 10
			 */
			do_action( 'woocommerce_after_shop_loop_item_title' );
			?>
        </div>

        <div class="product-card__actions">
            <a
                    href="<?php echo esc_url( get_permalink( $product->get_id() ) ); ?>"
                    class="btn btn-primary product-card__more"
            >
				<?php esc_html_e( 'Подробнее', 'karkasservice' ); ?>
            </a>
            <button class="btn btn-primary"
                    data-bs-toggle="modal"
                    data-bs-target="#orderModal"
                    data-product-name="<?php echo esc_attr( $product->get_name() ); ?>"
                    data-product-price="<?php echo esc_attr( $product->get_price_html() ); ?>"
                    data-product-image="<?php echo esc_url( get_the_post_thumbnail_url( $product->get_id(),
				        [ 300, 300 ] ) ) ?: wc_placeholder_img_src(); ?>"
                    data-product-link="<?php echo esc_url( get_permalink( $product->get_id() ) ); ?>">Заказать
            </button>

			<?php
			/**
			 * ADD TO CART BUTTON
			 * @hooked woocommerce_template_loop_add_to_cart - 10
			 */
			do_action( 'woocommerce_after_shop_loop_item' );
			?>
        </div>

    </div>

</article>
