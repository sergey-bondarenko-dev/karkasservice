<?php

/**
 * @version 1.6.4
 */

get_header();

global $product;

$contacts = tb457_get_theme_contacts();
$schema   = tb457_get_product_schema( $product, $contacts );
tb457_render_schema( $schema );

?>

    <script>
        window.fslightbox = true;
    </script>

<?php do_action( 'woocommerce_before_main_content' ); ?>

    <div class="page__inner ">
        <div class="page__header">
            <div class="container">
				<?php woocommerce_breadcrumb(); ?>
            </div>
        </div>
        <div class="page__body container">
			<?php while ( have_posts() ) : ?>
				<?php the_post(); ?>

				<?php wc_get_template_part( 'content', 'single-product' ); ?>

			<?php endwhile; // end of the loop. ?>

			<?php do_action( 'woocommerce_after_main_content' ); ?>
			<?php do_action( 'woocommerce_sidebar' ); ?>
        </div>
    </div>

<?php get_footer();
