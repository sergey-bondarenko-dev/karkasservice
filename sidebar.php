<?php
/**
 * Шаблон сайдбара (sidebar.php)
 * @package WordPress
 * @subpackage your-clean-template-3
 */

?>
<?php if ( is_active_sidebar( 'true_side' ) ) : ?>

    <div id="true-side" class="sidebar">

		<?php dynamic_sidebar( 'true_side' ); ?>

    </div>

<?php endif; ?>

<?php if ( is_active_sidebar( 'sidebar' ) ) { // если в сайдбаре есть что выводить ?>
    <aside id="secondary" class="widget-area">
		<?php dynamic_sidebar( 'sidebar' ); // выводим сайдбар, имя определено в functions.php ?>
    </aside>
<?php }