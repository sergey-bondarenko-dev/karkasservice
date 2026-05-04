<?php

/**
 * @version 8.6.0
 */

get_header();

do_action( 'woocommerce_before_main_content' );
do_action( 'woocommerce_shop_loop_header' );

ob_start();
do_action( 'woocommerce_archive_description' );
$description = ob_get_clean();

$term = get_queried_object();
if ( $term instanceof WP_Term ) {
	$contacts = tb457_get_theme_contacts();
	$schema   = tb457_get_category_schema( $term, $contacts );
} else {
	$schema = tb457_get_shop_schema( tb457_get_theme_contacts() );
}

tb457_render_schema( $schema );

?>

    <div class="page__inner container">
        <div class="page__body">
            <div class="catalog">
                <div class="catalog__sidebar">
					<?php get_template_part( 'template-parts/catalog-menu' ); ?>
					<?php do_action( 'woocommerce_sidebar' ); ?>
                </div>
                <div class="catalog__body">
					<?php

					if ( woocommerce_product_loop() ) {
						?>

						<?php do_action( 'woocommerce_before_shop_loop' ); ?>

                        <div class="catalog__sort-wrapper">

                        </div>

						<?php

						woocommerce_product_loop_start();

						if ( wc_get_loop_prop( 'total' ) ) {
							while ( have_posts() ) {
								the_post();

								do_action( 'woocommerce_shop_loop' );

								wc_get_template_part( 'content', 'product' );
							}
						}

						woocommerce_product_loop_end();
						do_action( 'woocommerce_after_shop_loop' );
					} else {
						do_action( 'woocommerce_no_products_found' );
					}
					?>
                </div> <!-- .catalog__body -->
                <div class="catalog__loading">
                    <div class="spinner-border" role="status">
                        <span class="visually-hidden">Загрузка...</span>
                    </div>
                </div>
            </div> <!-- .catalog -->
        </div> <!-- .page__body -->
    </div> <!-- .page__inner -->

<?php

do_action( 'woocommerce_after_main_content' );
get_footer( 'shop' );


