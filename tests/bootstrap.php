<?php
declare(strict_types=1);

if ( ! defined( 'ABSPATH' ) ) {
	define( 'ABSPATH', __DIR__ . '/../' );
}

if ( ! function_exists( 'get_option' ) ) {
	function get_option( string $key, $default = false ) {
		return $default;
	}
}
if ( ! function_exists( 'sanitize_title' ) ) {
	function sanitize_title( string $title ): string {
		return strtolower( trim( preg_replace( '/[^a-zA-Z0-9_-]+/', '-', $title ) ?? '', '-' ) );
	}
}
if ( ! function_exists( 'wp_get_attachment_url' ) ) {
	function wp_get_attachment_url( int $id ): string {
		return 'https://example.org/wp-content/uploads/doc-' . $id . '.pdf';
	}
}

require_once __DIR__ . '/../includes/helpers.php';
require_once __DIR__ . '/../includes/class-wk-pntpc-post-types.php';
require_once __DIR__ . '/../includes/class-wk-pntpc-public-renderer.php';
