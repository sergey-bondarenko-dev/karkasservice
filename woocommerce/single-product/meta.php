<?php
/**
 * Single Product Meta
 *
 * This template can be overridden by copying it to yourtheme/woocommerce/single-product/meta.php.
 *
 * HOWEVER, on occasion WooCommerce will need to update template files and you
 * (the theme developer) will need to copy the new files to your theme to
 * maintain compatibility. We try to do this as little as possible, but it does
 * happen. When this occurs the version of the template file will be bumped and
 * the readme will list any important changes.
 *
 * @see         https://woo.com/document/template-structure/
 * @package     WooCommerce\Templates
 * @version     9.7.0
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

global $product;
?>

<div class="d-flex gap-2 flex-wrap">
    <button class="btn btn-primary"
            data-bs-toggle="modal"
            data-bs-target="#orderModal"
            data-product-name="<?php echo esc_attr( $product->get_name() ); ?>"
            data-product-price="<?php echo esc_attr( $product->get_price_html() ); ?>"
            data-product-image="<?php echo esc_url( get_the_post_thumbnail_url( $product->get_id(),
		        [ 300, 300 ] ) ) ?: wc_placeholder_img_src(); ?>"
            data-product-link="<?php echo esc_url( get_permalink( $product->get_id() ) ); ?>">Заказать
    </button>
    <a class="btn btn-primary" href="<?php echo get_permalink( wc_get_page_id( 'shop' ) ); ?>" rel="nofollow">Вернуться
        в каталог</a>
</div>


<div class="product_meta">

	<?php do_action( 'woocommerce_product_meta_start' ); ?>

	<?php if ( wc_product_sku_enabled() && ( $product->get_sku() || $product->is_type( 'variable' ) ) ) : ?>

        <span class="sku_wrapper"><?php esc_html_e( 'SKU:', 'woocommerce' ); ?> <span
                    class="sku"><?php echo ( $sku = $product->get_sku() ) ? $sku : esc_html__( 'N/A',
					'woocommerce' ); ?></span></span>

	<?php endif; ?>

	<?php echo wc_get_product_category_list( $product->get_id(),
		', ',
		'<span class="posted_in">' . _n( 'Category:',
			'Categories:',
			count( $product->get_category_ids() ),
			'woocommerce' ) . ' ',
		'</span>' ); ?>

	<?php echo wc_get_product_tag_list( $product->get_id(),
		', ',
		'<span class="tagged_as">' . _n( 'Tag:', 'Tags:', count( $product->get_tag_ids() ), 'woocommerce' ) . ' ',
		'</span>' ); ?>

	<?php do_action( 'woocommerce_product_meta_end' ); ?>

</div>
