<?php
/**
 * Plugin Name: Shipshape Core
 * Description: Open roles, the three site forms (project inquiry, referral, application) and where their submissions land in the admin.
 * Version: 1.0.0
 * Requires at least: 6.5
 * Requires PHP: 8.1
 * Author: Mark Codog
 * Text Domain: shipshape
 */

defined( 'ABSPATH' ) || exit;

define( 'SHIPSHAPE_CORE_DIR', __DIR__ );

require_once __DIR__ . '/inc/roles.php';
require_once __DIR__ . '/inc/submissions.php';
require_once __DIR__ . '/inc/forms.php';
require_once __DIR__ . '/inc/setup-screen.php';
