<?php

use Carbon_Fields\Field;

function tb457_crb_link_field( string $prefix = '' ): array {
	$all_types = get_post_types( [
		'public' => true,
	] );

	$link_type = $prefix . 'link_type';
	$link_post = $prefix . 'link_post';
	$link_url  = $prefix . 'link_url';

	return array(
		Field::make_select( $link_type, 'Тип ссылки' )
		     ->set_options( [
			     'post' => 'Ссылка на запись',
			     'url'  => 'Произвольный URL',
		     ] )
		     ->set_default_value( 'post' ),

		Field::make_association( $link_post, 'Выбор записи' )
		     ->set_types( [
			     [
				     'type'      => 'post',
				     'post_type' => $all_types,
			     ],
		     ] )
		     ->set_conditional_logic( [
			     [
				     'field'   => $link_type,
				     'value'   => 'post',
				     'compare' => '=',
			     ],
		     ] ),

		Field::make_text( $link_url, 'Внешняя ссылка' )
		     ->set_attribute( 'placeholder', 'https://example.com' )
		     ->set_attribute( 'type', 'url' )
		     ->set_conditional_logic( [
			     [
				     'field'   => $link_type,
				     'value'   => 'url',
				     'compare' => '=',
			     ],
		     ] ),
	);
}

function tb457_crb_get_link_field( array $data, string $prefix = '' ): ?string {
	$link_type = $data[ $prefix . 'link_type' ] ?? null;
	$link_post = $data[ $prefix . 'link_post' ][0]['id'] ?? null;
	$link_url  = $data[ $prefix . 'link_url' ] ?? null;

	if ( empty( $link_type ) ) {
		return null;
	}

	if ( $link_type === 'post' && ! empty( $link_post ) ) {
		return get_permalink( $link_post );
	}

	if ( $link_type === 'url' && ! empty( $link_url ) ) {
		$url = trim( $link_url );

		if ( str_starts_with( $url, '/' ) ) {
			return home_url( $url );
		}

		if ( ! preg_match( '~^https?://~i', $url ) ) {
			return 'https://' . ltrim( $url, '/' );
		}

		return esc_url( $url );
	}

	return null;
}