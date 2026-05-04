<?php

/**
 * @version 8.6.0
 */

?>

<header class="page__header woocommerce-products-header">
    <div class="container">

		<?php woocommerce_breadcrumb(); ?>

		<?php

		if ( apply_filters( 'woocommerce_show_page_title', true ) ) :
			?>
            <h1 class="page__title woocommerce-products-header__title page-title"><?php woocommerce_page_title(); ?></h1>
		<?php endif; ?>

    </div>
</header>
