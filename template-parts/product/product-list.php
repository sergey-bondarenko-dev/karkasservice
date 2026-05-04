<?php

/**
 * @var WC_Product[] $products
 * @var string $class_names
 */

extract( $args );

$class_names ??= '';

?>

<ul class="<?php echo tb457_clsx( 'product-list', $class_names ); ?>">
	<?php foreach ( $products as $product_object ) : ?>

		<?php
		global $product, $post;

		$product = $product_object;
		$post    = get_post( $product->get_id() );
		setup_postdata( $post );
		?>

        <li class="product-list__item">
			<?php wc_get_template_part( 'content', 'product' ); ?>
        </li>

	<?php endforeach; ?>

	<?php wp_reset_postdata(); ?>
</ul>

