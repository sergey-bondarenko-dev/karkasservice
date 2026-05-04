<?php


function tb457_clsx( ...$args ): string {
	$classes = [];

	foreach ( $args as $arg ) {
		if ( ! $arg ) {
			continue;
		}

		// строка или число
		if ( is_string( $arg ) || is_numeric( $arg ) ) {
			$trimmed = trim( (string) $arg );
			if ( $trimmed !== '' ) {
				$classes[] = $trimmed;
			}
			continue;
		}

		// массивы
		if ( is_array( $arg ) ) {
			foreach ( $arg as $key => $value ) {
				// Ассоциативный массив: ['foo' => true]
				if ( is_string( $key ) ) {
					if ( $value ) {
						$classes[] = $key;
					}
				} // Обычный массив: ['foo', 'bar']
				else {
					$nested = tb457_clsx( $value );
					if ( $nested !== '' ) {
						$classes[] = $nested;
					}
				}
			}
			continue;
		}

		// Объекты, приводимые к строке
		if ( is_object( $arg ) && method_exists( $arg, '__toString' ) ) {
			$classes[] = trim( (string) $arg );
		}
	}

	return implode( ' ', $classes );
}
