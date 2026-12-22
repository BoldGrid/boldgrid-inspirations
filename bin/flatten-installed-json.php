<?php
/**
 * Rewrite vendor/composer/installed.json in the flat, Composer 1 format.
 *
 * The bundled BoldGrid Library reads that file at runtime to find its own version, and expects a plain
 * list of packages. Composer 2 nests the list under a "packages" key, so the library is never loaded and
 * the plugin fails on activation. Composer 2 can read either format.
 *
 * Run by Composer after each autoload dump.
 *
 * @package Boldgrid_Inspirations
 */

if ( 'cli' !== PHP_SAPI ) {
	exit( 1 );
}

$file = dirname( __DIR__ ) . '/vendor/composer/installed.json';
$data = is_readable( $file ) ? json_decode( file_get_contents( $file ), true ) : null;

if ( ! is_array( $data ) ) {
	fwrite( STDERR, "Unable to read $file\n" );
	exit( 1 );
}

if ( isset( $data['packages'] ) ) {
	$json = json_encode( $data['packages'], JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE );

	if ( false === $json || false === file_put_contents( $file, $json . "\n" ) ) {
		fwrite( STDERR, "Unable to write $file\n" );
		exit( 1 );
	}
}
