<?php
/**
 * Шаблон табов категорий товаров.
 *
 * @var string $section_title
 * @var WP_Term[] $categories
 * @var string $products_per_page
 * @var string $orderby
 * @var string $order
 */

extract( $args );

if ( empty( $categories ) ) {
	return;
}

$block_id = uniqid( 'product-category-tabs-' );

$allowed_orderby = array( 'date', 'title', 'price', 'popularity', 'rating', 'rand' );
if ( ! in_array( $orderby, $allowed_orderby, true ) ) {
	$orderby = 'date';
}

$order = ( 'ASC' === strtoupper( $order ) ) ? 'ASC' : 'DESC';

?>
<section class="product-category-tabs section" id="<?php echo esc_attr( $block_id ); ?>">
	<?php if ( ! empty( $section_title ) ) : ?>
        <header class="product-category-tabs__header section-header">
            <svg width="165" height="10" viewBox="0 0 200 10" xmlns="http://www.w3.org/2000/svg">
                <polygon points="0,5 200,1 200,9" fill="currentColor"/>
            </svg>
            <h2 class="product-category-tabs__title section-title container">
				<?php echo esc_html( $section_title ); ?>
            </h2>
            <svg width="165" height="10" viewBox="0 0 200 10" xmlns="http://www.w3.org/2000/svg">
                <polygon points="0,1 0,9 200,5" fill="#333333"/>
            </svg>

        </header>
	<?php endif; ?>

    <div class="section-body container gap-0">
        <ul class="product-category-tabs__nav nav nav-tabs" role="tablist">
			<?php foreach ( $categories as $index => $term ) : ?>
				<?php
				$is_active = ( 0 === $index );
				$tab_id    = $block_id . '-tab-' . $term->term_id;
				$panel_id  = $block_id . '-pane-' . $term->term_id;
				?>
                <li class="product-category-tabs__nav-item nav-item" role="presentation">
                    <button
                            class="product-category-tabs__nav-link nav-link<?php echo $is_active ? ' active' : ''; ?>"
                            id="<?php echo esc_attr( $tab_id ); ?>"
                            data-bs-toggle="tab"
                            data-bs-target="#<?php echo esc_attr( $panel_id ); ?>"
                            type="button"
                            role="tab"
                            aria-controls="<?php echo esc_attr( $panel_id ); ?>"
                            aria-selected="<?php echo $is_active ? 'true' : 'false'; ?>"
                    >
						<?php echo esc_html( $term->name ); ?>
                    </button>
                </li>
			<?php endforeach; ?>
        </ul>

        <div class="product-category-tabs__content tab-content">
			<?php foreach ( $categories as $index => $term ) : ?>
				<?php
				$is_active = ( 0 === $index );
				$panel_id  = $block_id . '-pane-' . $term->term_id;

				$args_products = array(
					'status'    => 'publish',
					'limit'     => $products_per_page,
					'orderby'   => $orderby,
					'order'     => $order,
					'return'    => 'objects',
					'tax_query' => array(
						array(
							'taxonomy' => 'product_cat',
							'field'    => 'term_id',
							'terms'    => array( $term->term_id ),
						),
					),
				);

				$products = wc_get_products( $args_products );

				$slider_options = array(
					'slidesPerView' => 4,
					'spaceBetween'  => 16,
					'breakpoints'   => array(
						'0'   => array(
							'slidesPerView' => 1,
						),
						'480' => array(
							'slidesPerView' => 2,
						),
						'768' => array(
							'slidesPerView' => 3,
						),
						'992' => array(
							'slidesPerView' => 4,
						)
					)
				);
				?>
                <div
                        class="product-category-tabs__pane tab-pane fade<?php echo $is_active ? ' show active' : ''; ?>"
                        id="<?php echo esc_attr( $panel_id ); ?>"
                        role="tabpanel"
                        aria-labelledby="<?php echo esc_attr( $block_id . '-tab-' . $term->term_id ); ?>"
                >
					<?php
					if ( ! empty( $products ) ) {
						get_template_part(
							'template-parts/product/product-slider',
							null,
							array(
								'products'       => $products,
								'card_template'  => 'template-parts/product/product-card-tab',
								'slider_options' => $slider_options,
								'slider_id'      => $panel_id . '-slider',
							)
						);
					} else {
						?>
                        <div class="product-category-tabs__empty">
							<?php esc_html_e( 'В этой категории пока нет товаров.', 'karkasservice' ); ?>
                        </div>
						<?php
					}
					?>
                </div>
			<?php endforeach; ?>
        </div>
    </div>
</section>
