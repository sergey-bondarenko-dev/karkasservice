<?php

use Carbon_Fields\Carbon_Fields;

add_action( 'after_setup_theme', function () {
	add_theme_support( 'title-tag' );
	add_theme_support( 'custom-logo' );

	register_nav_menus( array(
		'top'    => 'Верхнее',
		'bottom' => 'Внизу'
	) );

	add_theme_support( 'post-thumbnails' );

	set_post_thumbnail_size( 250, 150 );
	add_image_size( 'big-thumb', 400, 400, true );

	add_theme_support( 'woocommerce' );

	Carbon_Fields::boot();
} );

add_action( 'widgets_init', function () {
	register_sidebar( array(
		'name'          => 'Сайдбар',
		'id'            => "sidebar",
		'description'   => 'Обычная колонка в сайдбаре',
		'before_widget' => '<div id="%1$s" class="widget %2$s">',
		'after_widget'  => "</div>\n",
		'before_title'  => '<span class="widget-title">',
		'after_title'   => "</span>\n",
	) );

	register_sidebar(
		array(
			'id'            => 'true_side',
			'name'          => 'Боковая колонка для контента',
			'description'   => 'Перетащите сюда виджеты, чтобы добавить их в сайдбар.',
			'before_widget' => '<div id="%1$s" class="side widget %2$s">',
			'after_widget'  => '</div>',
			'before_title'  => '<h3 class="widget-title">',
			'after_title'   => '</h3>'
		)
	);
} );

function speed_stop_loading_wp_embed() {
	if ( ! is_admin() ) {
		wp_deregister_script( 'wp-embed' );
	}
}

add_action( 'init', 'speed_stop_loading_wp_embed' );

add_filter( 'wpcf7_autop_or_not', '__return_false' );