<?php

/**
 * @var string $title
 * @var string $content
 */

extract( $args );

$block_id ??= uniqid( 'section-' );
$title_id ??= uniqid( 'section-title-' );

?>

<section class="product-category-tabs section" id="<?php esc_attr_e( $block_id ); ?>"
         aria-labelledby="<?php esc_attr_e( $title_id ); ?>">
	<?php if ( ! empty( $title ) ) : ?>
        <header class="product-category-tabs__header section-header">
            <svg width="165" height="10" viewBox="0 0 200 10" xmlns="http://www.w3.org/2000/svg">
                <polygon points="0,5 200,1 200,9" fill="currentColor"/>
            </svg>
            <h2 class="product-category-tabs__title section-title container" id="<?php esc_attr_e( $title_id ); ?>">
				<?php esc_html_e( $title ); ?>
            </h2>
            <svg width="165" height="10" viewBox="0 0 200 10" xmlns="http://www.w3.org/2000/svg">
                <polygon points="0,1 0,9 200,5" fill="#333333"/>
            </svg>
        </header>
	<?php endif; ?>

    <div class="section-body container">
		<?php echo $content; ?>
    </div>
</section>
