<?php

$base = __DIR__ . '/components';
foreach ( glob( $base . '/*.php', GLOB_NOSORT ) as $file ) {
	require_once $file;
}