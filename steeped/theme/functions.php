<?php
/**
 * Steeped theme: assets, WooCommerce support and the pattern category.
 * Tokens live in theme.json; page structure in templates/ and patterns/.
 */

defined( 'ABSPATH' ) || exit;

add_action( 'after_setup_theme', function () {
	add_theme_support( 'woocommerce', [
		'thumbnail_image_width' => 720,
		'single_image_width'    => 1200,
	] );
	add_theme_support( 'wc-product-gallery-zoom' );
	add_theme_support( 'wc-product-gallery-lightbox' );
	add_editor_style( 'assets/css/site.css' );
} );

add_action( 'wp_enqueue_scripts', function () {
	$ver = wp_get_theme()->get( 'Version' );
	wp_enqueue_style( 'steeped', get_theme_file_uri( 'assets/css/site.css' ), [], $ver );
}, 20 );

add_action( 'init', function () {
	register_block_pattern_category( 'steeped', [ 'label' => __( 'Steeped', 'steeped' ) ] );
} );

/** The one ornament: a tea sprig in line art, reused on the hero, ritual band and footer. */
function steeped_leaf_svg( string $class = '' ): string {
	return '<svg class="st-leaf ' . esc_attr( $class ) . '" viewBox="0 0 240 320" aria-hidden="true" focusable="false" fill="none" stroke="currentColor" stroke-width="1.1" stroke-linecap="round" stroke-linejoin="round">'
		. '<path d="M120 318C118 260 116 200 122 140C128 92 140 52 160 12"/>'
		. '<path d="M121 250C96 236 70 236 46 252C70 266 98 266 121 250Z"/><path d="M121 250C100 248 74 250 46 252"/>'
		. '<path d="M119 196C144 176 172 172 200 182C178 204 148 210 119 196Z"/><path d="M119 196C146 190 172 186 200 182"/>'
		. '<path d="M122 142C98 120 72 112 44 118C62 144 92 154 122 142Z"/><path d="M122 142C96 132 70 124 44 118"/>'
		. '<path d="M134 92C154 70 178 62 204 64C190 90 164 102 134 92Z"/><path d="M134 92C156 82 180 72 204 64"/>'
		. '<path d="M150 44C142 30 144 16 156 4C166 18 162 34 150 44Z"/>'
		. '</svg>';
}

// A shortcode so patterns and templates can place the sprig without inline SVG blocks
add_shortcode( 'steeped_leaf', fn( $atts ) => steeped_leaf_svg( shortcode_atts( [ 'class' => '' ], $atts )['class'] ) );

// Woo's default "Sale!" flash and star ratings stay out of this shop
add_filter( 'woocommerce_sale_flash', '__return_empty_string' );

// Product photos keep the sizes WooCommerce gives them; "auto" sizes make lazy images
// pick a new file whenever the window resizes, which flashes them blank
add_filter( 'wp_img_tag_add_auto_sizes', '__return_false' );

// Logged in or not, the header account link is the same olive line icon, never the grey avatar
add_filter( 'render_block_woocommerce/customer-account', function ( $html ) {
	$icon = '<svg class="st-account-icon" viewBox="0 0 24 24" width="22" height="22" aria-hidden="true" focusable="false" fill="none" stroke="currentColor" stroke-width="1.3"><circle cx="12" cy="8.5" r="3.75"/><path d="M4.75 19.5c1.2-3.3 4-5 7.25-5s6.05 1.7 7.25 5"/></svg>';
	return preg_replace( '/<img[^>]*class="[^"]*avatar[^"]*"[^>]*>/', $icon, $html );
} );
