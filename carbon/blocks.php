<?php

add_filter( 'block_categories_all', function ( $categories ) {
	$categories = array_filter( $categories, fn( $cat ) => $cat['slug'] !== 'tb457' );

	array_unshift( $categories, [
		'slug'  => 'tb457',
		'title' => 'Блоки темы',
		'icon'  => null,
	] );

	return $categories;
}, 5 );

add_action( 'carbon_fields_register_fields', function () {
	$base = __DIR__ . '/blocks';
	foreach ( glob( $base . '/*.php', GLOB_NOSORT ) as $file ) {
		require_once $file;
	}
} );