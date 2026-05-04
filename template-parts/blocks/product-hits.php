<?php

/**
 * @var string $title
 * @var WC_Product[] $products
 */

extract( $args );

$title_id = uniqid( 'product_hits' );

add_action( 'woocommerce_before_shop_loop_item_title', 'tb457_render_sale_hit_badge', 5 );

?>
    <section class="section" aria-labelledby="<?php echo esc_attr( $title_id ); ?>">
        <div class="section-header">
            <svg width="165" height="10" viewBox="0 0 200 10" xmlns="http://www.w3.org/2000/svg">
                <polygon points="0,5 200,1 200,9" fill="currentColor"/>
            </svg>
            <h2 class="section-title container" id="<?php esc_attr_e( $title_id ); ?>);">
				<?php echo esc_html( $title ); ?>
            </h2>
            <svg width="165" height="10" viewBox="0 0 200 10" xmlns="http://www.w3.org/2000/svg">
                <polygon points="0,1 0,9 200,5" fill="#333333"/>
            </svg>
        </div>
        <div class="section-body container">
            <div class="product-hits">
				<?php get_template_part( 'template-parts/product/product-list', null, array(
					'products'    => $products,
					'class_names' => 'columns-3',
				) ); ?>
            </div>
            <a href="<?php echo get_permalink( wc_get_page_id( 'shop' ) ); ?>"
               class="btn btn-primary align-self-center">
                Смотреть все проекты
            </a>
        </div>
    </section>

<?php

remove_action( 'woocommerce_before_shop_loop_item_title', 'tb457_render_sale_hit_badge', 5 );