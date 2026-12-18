<?php
/**
 * When an order qualifies for free shipping, it's the only option shown:
 * nobody should have to notice and pick it over the $6 flat rate.
 */

defined( 'ABSPATH' ) || exit;

add_filter( 'woocommerce_package_rates', function ( $rates ) {
	$free = array_filter( $rates, fn( $rate ) => 'free_shipping' === $rate->get_method_id() );
	return $free ?: $rates;
}, 100 );
