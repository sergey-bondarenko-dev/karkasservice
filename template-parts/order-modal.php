<div class="modal fade" id="orderModal" tabindex="-1" aria-labelledby="orderModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">

            <div class="modal-header border-0">
                <h5 class="modal-title" id="orderModalLabel">Заказ</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Закрыть"></button>
            </div>

            <div class="modal-body">
                <div class="mb-3 d-flex gap-3">
                    <img src="" alt="" class="product-image img-fluid mb-2" style="max-height:120px;">
                    <div>
                        <div class="product-name fw-semibold mb-1 h4"></div>
                        <div class="product-price fs-5">

                        </div>
                    </div>
                </div>

                <div class="rental-form-wrapper">
					<?php echo do_shortcode( '[contact-form-7 id="86452c8" title="Форма заказа"]' ); ?>
                </div>
            </div>

        </div>
    </div>
</div>
