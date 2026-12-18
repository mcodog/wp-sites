<?php
/**
 * Shipshape theme: assets and pattern category. Layout and tokens live in theme.json,
 * page structure in templates/ and patterns/.
 */

defined( 'ABSPATH' ) || exit;

add_action( 'wp_enqueue_scripts', function () {
	$ver = wp_get_theme()->get( 'Version' );
	wp_enqueue_style( 'shipshape', get_theme_file_uri( 'assets/css/site.css' ), [], $ver );
	wp_enqueue_script( 'shipshape', get_theme_file_uri( 'assets/js/site.js' ), [], $ver, [ 'strategy' => 'defer', 'in_footer' => true ] );
} );

// The editor gets the same stylesheet so patterns look right while editing
add_action( 'after_setup_theme', function () {
	add_editor_style( 'assets/css/site.css' );
} );

add_action( 'init', function () {
	register_block_pattern_category( 'shipshape', [ 'label' => __( 'Shipshape', 'shipshape' ) ] );
} );

// Body class per path, so the figure on each page starts on its own shape
add_filter( 'body_class', function ( $classes ) {
	if ( is_page( [ 'services' ] ) ) {
		$classes[] = 'path-hire';
	} elseif ( is_page( [ 'referrals' ] ) ) {
		$classes[] = 'path-refer';
	} elseif ( is_page( [ 'careers' ] ) || is_singular( 'ss_role' ) ) {
		$classes[] = 'path-join';
	}
	return $classes;
} );
