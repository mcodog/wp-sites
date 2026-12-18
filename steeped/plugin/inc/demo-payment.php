<?php
/**
 * Steeped is a demo shop: checkout runs on WooCommerce's "Check payments" gateway,
 * renamed so nobody expects to be charged, and every order email says so.
 */

defined( 'ABSPATH' ) || exit;

const STEEPED_DEMO_NOTE = 'This is a demo shop. No payment is taken and nothing will be shipped.';

// Shown above the classic checkout form; the order confirmation already says it through the gateway's instructions
add_action( 'woocommerce_before_checkout_form', 'steeped_demo_notice' );
function steeped_demo_notice(): void {
	echo '<p class="st-demo-note">' . esc_html( STEEPED_DEMO_NOTE ) . '</p>';
}

// The block checkout has no PHP hook above the form, so the note rides on the gateway description too
add_filter( 'woocommerce_gateway_description', function ( $description, $id ) {
	return 'cheque' === $id ? STEEPED_DEMO_NOTE : $description;
}, 10, 2 );
