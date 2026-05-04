<?php

remove_action( 'woocommerce_after_shop_loop_item', 'woocommerce_template_loop_add_to_cart' );
remove_action( 'woocommerce_single_product_summary', 'woocommerce_template_single_add_to_cart', 30 );

add_filter( 'woocommerce_product_tabs', 'sb_woo_remove_reviews_tab', 98 );
function sb_woo_remove_reviews_tab( $tabs ) {
	unset( $tabs['reviews'] );
	unset( $tabs['additional_information'] );

	return $tabs;
}

remove_action( 'woocommerce_after_shop_loop_item_title', 'woocommerce_template_loop_rating', 5 );

remove_action( 'woocommerce_after_shop_loop_item', 'woocommerce_template_loop_add_to_cart' );
remove_action( 'woocommerce_single_product_summary', 'woocommerce_template_single_excerpt', 20 );

add_filter( 'loop_shop_per_page', function () {
	return 20;
}, 20 );

add_filter( 'woocommerce_get_price_html', 'bbloomer_price_prefix_suffix', 100, 2 );

function bbloomer_price_prefix_suffix( $price, $product ) {
	$price = 'Цена от:  ' . $price;

	return apply_filters( 'woocommerce_get_price', $price );
}

remove_action(
	'woocommerce_after_shop_loop_item',
	'woocommerce_template_loop_add_to_cart',
);

remove_action( 'woocommerce_shop_loop_item_title', 'woocommerce_template_loop_product_title' );
add_action( 'woocommerce_shop_loop_item_title', function () {
	$classes = esc_attr( apply_filters( 'woocommerce_product_loop_title_classes',
		'product-card__title h3' ) );
	$title   = get_the_title();
	$link    = get_permalink();

	echo "<h2 class='$classes'><a href='$link'>$title</a></h2> ";
} );

remove_action( 'woocommerce_before_shop_loop_item_title', 'woocommerce_show_product_loop_sale_flash' );
remove_action( 'woocommerce_before_shop_loop_item', 'woocommerce_template_loop_product_link_open' );

if ( ! function_exists( 'tb457_render_sale_hit_badge' ) ) {
	function tb457_render_sale_hit_badge(): void {
		echo '<div class="product-card__hit"><span class="visually-hidden">Хит продаж</span></div>';
	}
}

remove_action( 'woocommerce_before_main_content', 'woocommerce_breadcrumb', 20 );
remove_action( 'woocommerce_before_shop_loop', 'woocommerce_catalog_ordering', 30 );

add_filter( 'woocommerce_enqueue_styles', '__return_empty_array' );

add_action( 'woocommerce_single_product_summary', function () {
	global $product;
	wc_display_product_attributes( $product );
}, 7 );

remove_action( 'woocommerce_after_single_product_summary', 'woocommerce_output_product_data_tabs' );
remove_action( 'woocommerce_after_single_product_summary', 'woocommerce_upsell_display', 15 );
remove_action( 'woocommerce_after_single_product_summary', 'woocommerce_output_related_products', 20 );

add_filter( 'woocommerce_output_related_products_args', function ( $args ) {
	$args['posts_per_page'] = 4;

	return $args;
} );

add_filter( 'wpseo_json_ld_output', function ( $data ) {
	if ( is_product() || is_product_category() || is_shop() || is_front_page() ) {
		return [];
	}

	return $data;
} );

function tb457_price_with_byn( string $html_price, WC_Product $product ): string {
	$settings = tb457_get_byn_settings();

	if ( ! $settings['enabled'] || $settings['rate'] <= 0 ) {
		return $html_price;
	}

	$price = floatval( $product->get_price() );

	if ( $price <= 0 ) {
		return $html_price;
	}

	$byn = $price * $settings['rate'];

	$formatted = number_format( $byn, 2, ',', ' ' );

	$formatted = preg_replace( '/,00$/', '', $formatted );

	$formatted = preg_replace( '/,(\d)0$/', ',$1', $formatted );

	return $html_price . ' <span class="price-byn">(≈ ' . $formatted . ' BYN)</span>';
}

add_filter( 'woocommerce_get_price_html', function ( $html, $product ) {
	return tb457_price_with_byn( $html, $product );
}, 20, 2 );

add_filter( 'use_block_editor_for_post_type', function ( $use_block_editor, $post_type ) {
	if ( $post_type === 'product' ) {
		return true;
	}

	return $use_block_editor;
}, 10, 2 );

remove_action( 'woocommerce_before_single_product_summary', 'woocommerce_show_product_sale_flash' );