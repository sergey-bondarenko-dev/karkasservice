<?php

function tb457_get_theme_contacts(): array {
	$phones    = carbon_get_theme_option( 'phones' ) ?: [];
	$phoneList = array_values( array_filter( array_column( $phones, 'phone' ) ) );
	$phoneMain = $phoneList[0] ?? '+375293842436';

	return [
		'address'   => carbon_get_theme_option( 'address' ),
		'email'     => carbon_get_theme_option( 'org_email' ) ?: "info@karkasservice.by",
		'phones'    => $phoneList,
		'phoneMain' => $phoneMain,
	];
}

function tb457_get_publisher_schema( array $contacts ): array {
	$logo_id  = carbon_get_theme_option( 'logo' );
	$logo_url = $logo_id ? wp_get_attachment_image_url( $logo_id, 'full' ) : '';

	return [
		'@type'     => 'Organization',
		'name'      => carbon_get_theme_option( 'org_name' ),
		'url'       => home_url(),
		'logo'      => [
			'@type'  => 'ImageObject',
			'url'    => $logo_url,
			'width'  => 100,
			'height' => 100,
		],
		'telephone' => $contacts['phoneMain'],
		'email'     => $contacts['email'],
		'address'   => [
			'@type'           => 'PostalAddress',
			'streetAddress'   => $contacts['address'],
			'addressLocality' => carbon_get_theme_option( 'org_city' ) ?: 'Минск',
			'addressCountry'  => carbon_get_theme_option( 'org_country' ) ?: 'BY',
		],
	];
}

function tb457_render_schema( array $schema ): void {
	if ( ! empty( $schema ) ) {
		echo '<script type="application/ld+json">' .
		     wp_json_encode( $schema, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_PRETTY_PRINT ) .
		     '</script>';
	}
}

function tb457_get_product_schema( WC_Product $product, array $contacts ): array {
	$post_id   = $product->get_id();
	$permalink = get_permalink( $post_id );

	$schema = [
		'@context'         => 'https://schema.org',
		'@type'            => 'Product',
		'name'             => get_the_title( $post_id ),
		'description'      => wp_strip_all_tags( $product->get_short_description() ?: get_the_excerpt( $post_id ) ),
		'sku'              => $product->get_sku() ?: 'karkasservice-' . $post_id,
		'brand'            => [ '@type' => 'Brand', 'name' => carbon_get_theme_option( 'brand_name' ), ],
		'mainEntityOfPage' => [
			'@type' => 'WebPage',
			'@id'   => $permalink,
		],
		'offers'           => [
			'@type'           => 'Offer',
			'url'             => $permalink,
			'priceCurrency'   => get_woocommerce_currency(),
			'price'           => (string) floatval( $product->get_price() ),
			'availability'    => $product->is_in_stock()
				? 'https://schema.org/InStock'
				: 'https://schema.org/OutOfStock',
			'priceValidUntil' => date( 'Y-m-d', strtotime( '+1 year' ) ),
			'seller'          => tb457_get_publisher_schema( $contacts ),
		],
	];

	$images = array_filter( array_merge(
		[ wp_get_attachment_image_url( $product->get_image_id(), 'full' ) ],
		array_map( fn( $id ) => wp_get_attachment_image_url( $id, 'full' ), $product->get_gallery_image_ids() )
	) );
	if ( $images ) {
		$schema['image'] = $images;
	}

	$terms = wp_get_post_terms( $post_id, 'product_cat', [ 'fields' => 'names' ] );
	if ( $terms ) {
		$schema['category'] = $terms;
	}

	$attributes = [];
	foreach ( $product->get_attributes() as $attribute ) {
		$label  = wc_attribute_label( $attribute->get_name() );
		$values = implode( ', ', wc_get_product_terms( $post_id, $attribute->get_name(), [ 'fields' => 'names' ] ) );
		if ( $values ) {
			$attributes[] = [
				'@type' => 'PropertyValue',
				'name'  => $label,
				'value' => $values,
			];
		}
	}
	if ( $attributes ) {
		$schema['additionalProperty'] = $attributes;
	}

	return $schema;
}

function tb457_get_category_schema( WP_Term $term, array $contacts ): array {
	$term_link = get_term_link( $term );

	$products = wc_get_products( [
		'status'   => 'publish',
		'limit'    => 12,
		'category' => [ $term->slug ],
	] );

	$item_list = array_map( function ( WC_Product $p ) {
		return [
			'@type' => 'Product',
			'name'  => $p->get_name(),
			'url'   => get_permalink( $p->get_id() ),
		];
	}, $products );

	return [
		'@context'    => 'https://schema.org',
		'@type'       => 'CollectionPage',
		'name'        => $term->name,
		'description' => wp_strip_all_tags( term_description( $term->term_id ) ),
		'url'         => $term_link,
		'mainEntity'  => [
			'@type'           => 'ItemList',
			'itemListElement' => $item_list,
		],
		'publisher'   => tb457_get_publisher_schema( $contacts ),
	];
}

function tb457_get_home_schema( array $contacts ): array {
	return [
		'@context'    => 'https://schema.org',
		'@type'       => 'WebSite',
		'name'        => get_bloginfo( 'name' ),
		'url'         => home_url( '/' ),
		'publisher'   => tb457_get_publisher_schema( $contacts ),
		'description' => get_bloginfo( 'description' ) ?: '',
	];
}

function tb457_get_shop_schema( array $contacts ): array {
	$shop_id  = wc_get_page_id( 'shop' );
	$shop_url = get_permalink( $shop_id );

	$name = get_the_title( $shop_id ) ?: 'Каталог товаров';

	$description = wp_strip_all_tags( get_post_field( 'post_content', $shop_id ) ) ?: '';

	$products = wc_get_products( [
		'status'  => 'publish',
		'limit'   => 12,
		'orderby' => 'date',
		'order'   => 'DESC',
	] );

	$item_list = array_map( function ( WC_Product $p ) {
		return [
			'@type' => 'Product',
			'name'  => $p->get_name(),
			'url'   => get_permalink( $p->get_id() ),
		];
	}, $products );

	return [
		'@context'    => 'https://schema.org',
		'@type'       => 'CollectionPage',
		'name'        => $name,
		'description' => $description,
		'url'         => $shop_url,

		'mainEntity' => [
			'@type'           => 'ItemList',
			'itemListElement' => $item_list,
		],

		'publisher' => tb457_get_publisher_schema( $contacts ),
	];
}

function tb457_get_contacts_page_schema( array $contacts ): array {
	return [
		'@context' => 'https://schema.org',
		'@type'    => 'ContactPage',
		'name'     => 'Контакты',
		'url'      => home_url( '/contacts/' ),
		'about'    => tb457_get_publisher_schema( $contacts ),
	];
}
