<?php

/**
 * @var array{
 *     array{
 *         title: string,
 *         content: string
 *     }
 * } $tabs
 */

extract( $args );

if ( empty( $tabs ) ) {
	return;
}

$tabs_id         = uniqid( 'tb457-tabs-' );
$tabs_content_id = uniqid( 'tb457-tabs-content-' );

?>

<ul class="nav nav-tabs" id="<?php esc_attr_e( $tabs_id ); ?>" role="tablist">

	<?php foreach ( $tabs as $index => $tab ):
		$is_active = $index === 0;
		$tab_id = $tabs_id . '-tab-' . $index;
		$tab_pane_id = $tabs_content_id . '-tab-pane-' . $index;
		?>

        <li class="nav-item" role="presentation">
            <button class="nav-link <?php echo $is_active ? 'active' : ''; ?>"
                    id="<?php esc_attr_e( $tab_id ); ?>"
                    data-bs-toggle="tab"
                    data-bs-target="#<?php esc_attr_e( $tab_pane_id ); ?>"
                    type="button"
                    role="tab"
                    aria-controls="<?php esc_attr_e( $tab_pane_id ); ?>"
                    aria-selected="true">
				<?php esc_html_e( $tab['title'] ); ?>
            </button>
        </li>

	<?php endforeach; ?>

</ul>
<div class="tab-content" id="<?php esc_attr_e( $tabs_content_id ); ?>">

	<?php foreach ( $tabs as $index => $tab ):
		$is_active = $index === 0;
		$tab_id = $tabs_id . '-tab-' . $index;
		$tab_pane_id = $tabs_content_id . '-tab-pane-' . $index;
		?>

        <div class="tab-pane fade <?php echo $is_active ? 'show active' : ''; ?>"
             id="<?php esc_attr_e( $tab_pane_id ); ?>"
             role="tabpanel"
             aria-labelledby="<?php esc_attr_e( $tab_id ); ?>"
             tabindex="0">
			<?php echo wp_kses_post( $tab['content'] ); ?>
        </div>

	<?php endforeach; ?>

</div>