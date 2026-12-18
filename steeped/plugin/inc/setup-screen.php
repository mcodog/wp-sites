<?php
/**
 * One-click setup for hosts without a command line: a notice in the admin
 * until the shop is built, and a button under Tools to build it.
 */

defined( 'ABSPATH' ) || exit;

add_action( 'admin_notices', function () {
	if ( get_option( 'steeped_setup_done' ) || ! current_user_can( 'manage_options' ) ) {
		return;
	}
	printf(
		'<div class="notice notice-info"><p><strong>Steeped Shop is installed.</strong> %s</p><p><a class="button button-primary" href="%s">%s</a></p></div>',
		esc_html__( 'Build the shop (store settings, shipping, the demo payment method, categories and products with their photos) in one step. WooCommerce must be active first.', 'steeped' ),
		esc_url( admin_url( 'tools.php?page=steeped-setup' ) ),
		esc_html__( 'Set up the Steeped shop', 'steeped' )
	);
} );

add_action( 'admin_menu', function () {
	add_management_page( 'Steeped setup', 'Steeped setup', 'manage_options', 'steeped-setup', function () {
		$done = get_option( 'steeped_setup_done' );
		echo '<div class="wrap"><h1>Steeped setup</h1>';
		if ( isset( $_GET['built'] ) ) {
			printf( '<div class="notice notice-success"><p>%s <a href="%s">%s</a></p></div>', esc_html__( 'Done. The shop is built.', 'steeped' ), esc_url( home_url( '/' ) ), esc_html__( 'View the shop', 'steeped' ) );
		}
		echo '<p>' . esc_html__( 'Sets up the store (US dollars, no taxes, $6 shipping that turns free from $50, and a demo payment method that takes no money), then creates three categories and nine products with their photos and brewing guides, builds the home page and activates the Steeped theme. Anything that already exists is left alone, so running it twice is safe.', 'steeped' ) . '</p>';
		if ( ! class_exists( 'WooCommerce' ) ) {
			printf(
				'<p><strong>%s</strong> <a href="%s">%s</a></p></div>',
				esc_html__( 'Install and activate WooCommerce first.', 'steeped' ),
				esc_url( admin_url( 'plugin-install.php?s=woocommerce&tab=search&type=term' ) ),
				esc_html__( 'Find WooCommerce', 'steeped' )
			);
			return;
		}
		if ( ! wp_get_theme( 'steeped' )->exists() ) {
			echo '<p><strong>' . esc_html__( 'Upload the Steeped theme first (Appearance → Themes → Add New → Upload Theme).', 'steeped' ) . '</strong></p>';
		}
		echo '<p>' . esc_html__( 'Uploading nine photos can take up to a minute on slower hosts. Wait for the page to finish.', 'steeped' ) . '</p>';
		echo '<form method="post" action="' . esc_url( admin_url( 'admin-post.php' ) ) . '">';
		echo '<input type="hidden" name="action" value="steeped_run_setup">';
		wp_nonce_field( 'steeped_run_setup' );
		submit_button( $done ? __( 'Run setup again', 'steeped' ) : __( 'Set up the Steeped shop', 'steeped' ), 'primary', 'submit', false );
		echo '</form></div>';
	} );
} );

add_action( 'admin_post_steeped_run_setup', function () {
	if ( ! current_user_can( 'manage_options' ) ) {
		wp_die( esc_html__( 'You need to be an administrator to run setup.', 'steeped' ), 403 );
	}
	check_admin_referer( 'steeped_run_setup' );
	if ( ! class_exists( 'WooCommerce' ) ) {
		wp_die( esc_html__( 'Install and activate WooCommerce, then run setup again.', 'steeped' ) );
	}

	if ( wp_get_theme( 'steeped' )->exists() && 'steeped' !== get_stylesheet() ) {
		switch_theme( 'steeped' );
	}
	if ( function_exists( 'set_time_limit' ) ) {
		@set_time_limit( 120 );
	}
	require_once __DIR__ . '/../setup.php';
	steeped_setup();

	wp_safe_redirect( admin_url( 'tools.php?page=steeped-setup&built=1' ) );
	exit;
} );
