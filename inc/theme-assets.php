<?php

function tb457_asset( string $path ): string {
	$path      = trim( $path, '/' );
	$real_path = get_template_directory() . '/' . $path;

	return get_template_directory_uri() . '/' . $path . '?v=' . filemtime( $real_path );
}

add_action( 'wp_enqueue_scripts', 'clean_theme_add_assets' );
add_action( 'enqueue_block_editor_assets', 'clean_theme_add_assets' );

function clean_theme_add_assets(): void {
	wp_enqueue_style( 'main', tb457_asset( '/build/main.css' ) );
	wp_enqueue_script( 'main', tb457_asset( '/build/main.js' ), array(), null, true );
}

define( 'NO_IMAGE_URL', tb457_asset( '/assets/images/no-image.jpg' ) );