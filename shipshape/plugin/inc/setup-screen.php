<?php
/**
 * One-click setup for hosts without a command line: a notice in the admin
 * until the demo content is built, and a button under Tools to build it.
 */

defined( 'ABSPATH' ) || exit;

add_action( 'admin_notices', function () {
	if ( get_option( 'shipshape_setup_done' ) || ! current_user_can( 'manage_options' ) ) {
		return;
	}
	printf(
		'<div class="notice notice-info"><p><strong>Shipshape is installed.</strong> %s</p><p><a class="button button-primary" href="%s">%s</a></p></div>',
		esc_html__( 'Build the pages, sample roles and front page in one step. This also switches to the Shipshape theme and deletes the default "Hello world" post and sample page.', 'shipshape' ),
		esc_url( admin_url( 'tools.php?page=shipshape-setup' ) ),
		esc_html__( 'Set up the Shipshape site', 'shipshape' )
	);
} );

add_action( 'admin_menu', function () {
	add_management_page( 'Shipshape setup', 'Shipshape setup', 'manage_options', 'shipshape-setup', function () {
		$done = get_option( 'shipshape_setup_done' );
		echo '<div class="wrap"><h1>Shipshape setup</h1>';
		if ( isset( $_GET['built'] ) ) {
			printf( '<div class="notice notice-success"><p>%s <a href="%s">%s</a></p></div>', esc_html__( 'Done. The site is built.', 'shipshape' ), esc_url( home_url( '/' ) ), esc_html__( 'View the site', 'shipshape' ) );
		}
		echo '<p>' . esc_html__( 'Creates the Home, Hire us, Work, Refer a client and Careers pages from the theme\'s patterns, adds three sample open roles, sets the front page and pretty permalinks, and activates the Shipshape theme. Pages and roles that already exist are left alone, so running it twice is safe.', 'shipshape' ) . '</p>';
		if ( ! wp_get_theme( 'shipshape' )->exists() ) {
			echo '<p><strong>' . esc_html__( 'Upload the Shipshape theme first (Appearance → Themes → Add New → Upload Theme).', 'shipshape' ) . '</strong></p>';
		}
		echo '<form method="post" action="' . esc_url( admin_url( 'admin-post.php' ) ) . '">';
		echo '<input type="hidden" name="action" value="shipshape_run_setup">';
		wp_nonce_field( 'shipshape_run_setup' );
		submit_button( $done ? __( 'Run setup again', 'shipshape' ) : __( 'Set up the Shipshape site', 'shipshape' ), 'primary', 'submit', false );
		echo '</form></div>';
	} );
} );

add_action( 'admin_post_shipshape_run_setup', function () {
	if ( ! current_user_can( 'manage_options' ) ) {
		wp_die( esc_html__( 'You need to be an administrator to run setup.', 'shipshape' ), 403 );
	}
	check_admin_referer( 'shipshape_run_setup' );

	if ( wp_get_theme( 'shipshape' )->exists() && 'shipshape' !== get_stylesheet() ) {
		switch_theme( 'shipshape' );
	}
	require_once SHIPSHAPE_CORE_DIR . '/setup.php';
	shipshape_setup();

	wp_safe_redirect( admin_url( 'tools.php?page=shipshape-setup&built=1' ) );
	exit;
} );
