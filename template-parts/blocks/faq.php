<?php

extract( $args );

$title_id     = uniqid( 'accordionTitle-' );
$accordion_id = uniqid( 'faqAccordion-' );

?>

<section class="section" aria-labelledby="<?php echo $title_id ?>">
    <div class="section__inner ">
        <div class="section-header">
            <svg width="165" height="10" viewBox="0 0 200 10" xmlns="http://www.w3.org/2000/svg">
                <polygon points="0,5 200,1 200,9" fill="currentColor"/>
            </svg>
            <h2 class="section-title container" id="<?php echo $title_id ?>"><?php echo $title; ?></h2>
            <svg width="165" height="10" viewBox="0 0 200 10" xmlns="http://www.w3.org/2000/svg">
                <polygon points="0,1 0,9 200,5" fill="#333333"/>
            </svg>
        </div>
        <div class="section-body">
            <div class="faq-accordion accordion accordion-flush container" id="<?php echo $accordion_id; ?>">
				<?php foreach ( $items as $item ): ?>
					<?php $id = esc_attr( $item['id'] ); ?>
                    <div class="accordion-item">
                        <h2 class="accordion-header">
                            <button class="accordion-button collapsed"
                                    type="button"
                                    data-bs-toggle="collapse"
                                    data-bs-target="#<?= $id ?>"
                                    aria-expanded="false"
                                    aria-controls="<?= $id ?>">
								<?= esc_html( $item['question'] ); ?>
                            </button>
                        </h2>
                        <div id="<?= $id ?>" class="accordion-collapse collapse"
                             data-bs-parent="#faqAccordion">
                            <div class="accordion-body">
								<?= wp_kses_post( $item['answer'] ); ?>
                            </div>
                        </div>
                    </div>
				<?php endforeach; ?>
            </div>
        </div>
    </div>
</section>
