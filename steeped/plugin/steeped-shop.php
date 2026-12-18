<?php
/**
 * Plugin Name: Steeped Shop
 * Description: The Steeped catalogue setup (run once by blueprint.json), the category circles on the home page, and the demo payment method's wording.
 * Version: 1.0.0
 * Requires at least: 6.5
 * Requires PHP: 8.1
 * Requires Plugins: woocommerce
 * Author: Mark Codog
 * Text Domain: steeped
 */

defined( 'ABSPATH' ) || exit;

require_once __DIR__ . '/inc/categories.php';
require_once __DIR__ . '/inc/demo-payment.php';
require_once __DIR__ . '/inc/shipping.php';
require_once __DIR__ . '/inc/setup-screen.php';
