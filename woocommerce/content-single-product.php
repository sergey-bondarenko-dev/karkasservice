<?php


/**
 * @version 3.6.0
 */

global $product;

do_action( 'woocommerce_before_single_product' );

if ( post_password_required() ) {
	echo get_the_password_form(); // WPCS: XSS ok.

	return;
}
?>

<div id="product-<?php the_ID(); ?>" <?php wc_product_class( 'product-page', $product ); ?>>
    <div class="product-page__body">
        <div class="product-page__right">
			<?php do_action( 'woocommerce_before_single_product_summary' ); ?>
        </div>

        <div class="product-page__summary summary entry-summary">
			<?php do_action( 'woocommerce_single_product_summary' ); ?>
            <div class="features">
                <div class="features__item h4">Наши преимущества</div>
                <div class="features__body">
					<?php echo wp_kses_post( get_theme_mod( 'custom_theme_properties' ) ); ?>
                </div>
            </div>
        </div>

		<?php do_action( 'woocommerce_after_single_product_summary' ); ?>
    </div>
	<?php if ( $description = $product->get_description() ): ?>
        <div class="product-page__description">
            <h2>Описание проекта</h2>
			<?php echo do_blocks( $description ); ?>
            <h2>Комплектация</h2>
			<?php echo do_blocks( "<!-- wp:carbon-fields/pattern {\"data\":{\"pattern\":[{\"id\":2920,\"type\":\"post\",\"subtype\":\"site_pattern\"}]}} /-->" ); ?>
        </div>
	<?php endif; ?>
    <div class="product-page__related">
		<?php

		$args = array(
			'posts_per_page' => 4,
			'columns'        => 4,
			'orderby'        => 'rand',
		);

		woocommerce_related_products( apply_filters( 'woocommerce_output_related_products_args', $args ) );

		?>
    </div>
</div>

<?php do_action( 'woocommerce_after_single_product' ); ?>
