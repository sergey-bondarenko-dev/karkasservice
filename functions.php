<?php

require __DIR__ . '/vendor/autoload.php';
require __DIR__ . '/inc/theme-helpers.php';
require __DIR__ . '/inc/theme-setup.php';
require __DIR__ . '/inc/theme-assets.php';
require __DIR__ . '/inc/woocommerce.php';
require __DIR__ . '/inc/schema.php';

require __DIR__ . '/carbon/theme-options.php';
require __DIR__ . '/carbon/blocks.php';
require __DIR__ . '/carbon/components.php';

require __DIR__ . '/inc/navigation.php';


if ( ! function_exists( 'clean_pagination' ) ) {
	function clean_pagination(): void {
		global $wp_query;
		$big   = 999999999;
		$links = paginate_links( array(
			'base'               => str_replace( $big, '%#%', esc_url( get_pagenum_link( $big ) ) ),
			'format'             => '?paged=%#%',
			'current'            => max( 1, get_query_var( 'paged' ) ),
			'type'               => 'array',
			'prev_text'          => 'Назад',
			'next_text'          => 'Вперед',
			'total'              => $wp_query->max_num_pages,
			'show_all'           => false,
			'end_size'           => 15,
			'mid_size'           => 15,
			'add_args'           => false,
			'add_fragment'       => '',
			'before_page_number' => '',
			'after_page_number'  => ''
		) );
		if ( is_array( $links ) ) {
			echo '<ul class="pagination">';
			foreach ( $links as $link ) {
				if ( strpos( $link, 'current' ) !== false ) {
					echo "<li class='active'>$link</li>";
				} else {
					echo "<li>$link</li>";
				}
			}
			echo '</ul>';
		}
	}
}

if ( ! function_exists( 'content_class_by_sidebar' ) ) {
	function content_class_by_sidebar() {
		if ( is_active_sidebar( 'sidebar' ) ) {
			echo 'col-sm-9';
		} else {
			echo 'col-sm-12';
		}
	}
}

add_filter( 'gettext', 'translate_text' );
add_filter( 'ngettext', 'translate_text' );

function translate_text( $translated ) {
	return str_ireplace( 'Related Products', 'Похожие проекты', $translated );
}

function my_gwolle_gb_button( $button ): string {
	return '
		<div id="gwolle_gb_write_button">
			<input type="button" value="Оставить отзыв" />
		</div>';
}

add_filter( 'gwolle_gb_button', 'my_gwolle_gb_button' );

function custom_theme_properties_customizer( $wp_customize ) {
	$wp_customize->add_section( 'custom_theme_properties_section', array(
		'title'    => __( 'Наши преимущества', 'your-theme-textdomain' ),
		'priority' => 30,
	) );

	$wp_customize->add_setting( 'custom_theme_properties', array(
		'default'   => '',
		'transport' => 'refresh',
	) );

	$wp_customize->add_control( 'custom_theme_properties', array(
		'label'    => __( 'Введите список преимуществ', 'your-theme-textdomain' ),
		'section'  => 'custom_theme_properties_section',
		'settings' => 'custom_theme_properties',
		'type'     => 'textarea',
	) );
}

add_action( 'customize_register', 'custom_theme_properties_customizer' );

add_action( 'init', function () {
	register_post_type( 'site_pattern', [
		'labels'        => [
			'name'          => 'Паттерны',
			'singular_name' => 'Паттерн',
			'add_new'       => 'Добавить паттерн',
			'add_new_item'  => 'Новый паттерн',
			'edit_item'     => 'Редактировать паттерн',
			'menu_name'     => 'Паттерны',
		],
		'public'        => false,
		'show_ui'       => true,
		'show_in_rest'  => true,
		'supports'      => [ 'title', 'editor', 'revisions' ],
		'menu_position' => 20,
		'menu_icon'     => 'dashicons-layout',
	] );
} );

