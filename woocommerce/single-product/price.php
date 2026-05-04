<?php

/**
 * @version 3.0.0
 */

global $product;

?>
<div class="<?php echo esc_attr( apply_filters( 'woocommerce_product_price_class',
	'product-page__price price' ) ); ?>">
	<?php echo $product->get_price_html(); ?>
</div>
