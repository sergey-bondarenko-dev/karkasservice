<?php

global $product;

$attributes = $product->get_attributes();
if ( empty( $attributes ) ) {
	return;
}

// Получаем все группы
$groups = get_terms( [
	'taxonomy'   => 'attribute_group',
	'hide_empty' => false,
] );


if ( empty( $groups ) || is_wp_error( $groups ) ) {
	return;
}

// Первая группа — дефолтная
$default_group = $groups[0];

// Собираем атрибуты по группам
$grouped = [];

foreach ( $attributes as $attribute ) {
	$taxonomy = $attribute->get_name();
	$attr_obj = wc_get_attribute( wc_attribute_taxonomy_id_by_name( $taxonomy ) );
	if ( ! $attr_obj ) {
		continue;
	}

	$attr_id  = $attr_obj->id;
	$group_id = (int) get_option( "attribute_group_$attr_id" ) ?: $default_group->term_id;
	$group    = get_term( $group_id, 'attribute_group' );

	if ( ! isset( $grouped[ $group_id ] ) ) {
		$grouped[ $group_id ] = [
			'term'       => $group,
			'attributes' => [],
		];
	}

	if ( $attribute->is_taxonomy() ) {
		$values = wc_get_product_terms( $product->get_id(), $taxonomy, [ 'fields' => 'names' ] );
	} else {
		$values = [ $attribute->get_options() ];
	}

	$grouped[ $group_id ]['attributes'][] = [
		'label' => wc_attribute_label( $taxonomy ),
		'value' => implode( ', ', $values ),
	];
}

if ( empty( $grouped ) ) {
	return;
}

$grouped = array_reverse( $grouped );

?>

<section class="product-attributes">
    <h2 class="product-attributes__title mb-0">Характеристики</h2>
    <div class="product-attributes__grid">
		<?php foreach ( $grouped as $group_data ) :
			$group = $group_data['term'];
			$image_id = carbon_get_term_meta( $group->term_id, 'image' );
			$image_url = $image_id ? wp_get_attachment_image_url( $image_id, 'full' ) : '';
			?>
            <div class="product-attributes__group">
                <div class="product-attributes__group-header">
					<?php if ( $image_url ) : ?>
                        <img class="product-attributes__icon" src="<?php echo esc_url( $image_url ); ?>" alt="">
					<?php endif; ?>
                    <h3 class="product-attributes__group-title h3 mb-0"><?php echo esc_html( $group->name ); ?></h3>
                </div>
                <table class="product-attributes__table">
					<?php foreach ( $group_data['attributes'] as $attr ) : ?>
                        <tr>
                            <td class="product-attributes__label"><?php echo esc_html( $attr['label'] ); ?></td>
                            <td class="product-attributes__value"><?php echo esc_html( $attr['value'] ); ?></td>
                        </tr>
					<?php endforeach; ?>
                </table>
            </div>
		<?php endforeach; ?>
    </div>
</section>
