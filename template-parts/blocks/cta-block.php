<?php

/**
 * @var string $text
 * @var int $image_id
 * @var int|string $form_id
 */

extract( $args );

$image_url = wp_get_attachment_image_url( $image_id, 'large' );

$form_id ??= null;

?>

<div class="cta-block">
    <div class="cta-block__inner container">
        <div class="cta-block__body" style="background-image: url(<?php echo $image_url ?>)">
			<?php echo wp_kses_post( $text ); ?>
        </div>
        <div class="cta-block__form">
            <div class="cta-block__form-title h3">Форма заказа</div>
			<?php if ( $form_id ) :
				echo do_shortcode( '[contact-form-7 id="' . intval( $form_id ) . '"]' );
			endif; ?>
        </div>
    </div>
</div>