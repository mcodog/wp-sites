<?php
/**
 * Where form submissions land: a private content type with one admin list,
 * filterable by form, so inquiries, referrals and applications sit in one place.
 */

defined( 'ABSPATH' ) || exit;

const SHIPSHAPE_FORM_LABELS = [
	'project'     => 'Project inquiry',
	'referral'    => 'Referral',
	'application' => 'Application',
];

add_action( 'init', function () {
	register_post_type( 'ss_submission', [
		'labels'          => [
			'name'          => __( 'Submissions', 'shipshape' ),
			'singular_name' => __( 'Submission', 'shipshape' ),
			'all_items'     => __( 'All submissions', 'shipshape' ),
			'edit_item'     => __( 'Submission', 'shipshape' ),
		],
		'public'          => false,
		'show_ui'         => true,
		'show_in_menu'    => true,
		'menu_icon'       => 'dashicons-email-alt',
		'menu_position'   => 25,
		'supports'        => [ 'title' ],
		'capability_type' => 'post',
		'capabilities'    => [ 'create_posts' => 'do_not_allow' ],
		'map_meta_cap'    => true,
	] );
} );

/** Save one submission; `$fields` is label => value, already sanitized. */
function shipshape_store_submission( string $form, string $title, array $fields, int $attachment_id = 0 ): int {
	$id = wp_insert_post( [
		'post_type'   => 'ss_submission',
		'post_status' => 'private',
		'post_title'  => $title,
	] );
	if ( is_wp_error( $id ) || ! $id ) {
		return 0;
	}
	update_post_meta( $id, 'ss_form', $form );
	update_post_meta( $id, 'ss_fields', $fields );
	if ( $attachment_id ) {
		update_post_meta( $id, 'ss_attachment', $attachment_id );
		wp_update_post( [ 'ID' => $attachment_id, 'post_parent' => $id ] );
	}
	return $id;
}

// Admin list: which form, who, and when
add_filter( 'manage_ss_submission_posts_columns', function ( $cols ) {
	return [
		'cb'       => $cols['cb'],
		'title'    => __( 'From', 'shipshape' ),
		'ss_form'  => __( 'Form', 'shipshape' ),
		'ss_email' => __( 'Email', 'shipshape' ),
		'date'     => $cols['date'],
	];
} );

add_action( 'manage_ss_submission_posts_custom_column', function ( $col, $id ) {
	$fields = (array) get_post_meta( $id, 'ss_fields', true );
	if ( 'ss_form' === $col ) {
		echo esc_html( SHIPSHAPE_FORM_LABELS[ get_post_meta( $id, 'ss_form', true ) ] ?? '' );
	}
	if ( 'ss_email' === $col && ! empty( $fields['Email'] ) ) {
		printf( '<a href="mailto:%1$s">%1$s</a>', esc_attr( $fields['Email'] ) );
	}
}, 10, 2 );

// Filter the list by form
add_action( 'restrict_manage_posts', function ( $post_type ) {
	if ( 'ss_submission' !== $post_type ) {
		return;
	}
	$current = sanitize_key( $_GET['ss_form'] ?? '' );
	echo '<select name="ss_form"><option value="">' . esc_html__( 'All forms', 'shipshape' ) . '</option>';
	foreach ( SHIPSHAPE_FORM_LABELS as $key => $label ) {
		printf( '<option value="%s"%s>%s</option>', esc_attr( $key ), selected( $current, $key, false ), esc_html( $label ) );
	}
	echo '</select>';
} );

add_action( 'pre_get_posts', function ( WP_Query $q ) {
	if ( ! is_admin() || ! $q->is_main_query() || 'ss_submission' !== $q->get( 'post_type' ) ) {
		return;
	}
	$form = sanitize_key( $_GET['ss_form'] ?? '' );
	if ( isset( SHIPSHAPE_FORM_LABELS[ $form ] ) ) {
		$q->set( 'meta_key', 'ss_form' );
		$q->set( 'meta_value', $form );
	}
} );

// The submission screen: a read-only table of what was sent, plus the CV
add_action( 'add_meta_boxes_ss_submission', function () {
	remove_meta_box( 'submitdiv', 'ss_submission', 'side' );
	add_meta_box( 'ss_details', __( 'What they sent', 'shipshape' ), function ( WP_Post $post ) {
		$fields = (array) get_post_meta( $post->ID, 'ss_fields', true );
		$form   = get_post_meta( $post->ID, 'ss_form', true );
		echo '<p><strong>' . esc_html( SHIPSHAPE_FORM_LABELS[ $form ] ?? '' ) . '</strong> &middot; ' . esc_html( get_the_date( 'j M Y, g:i a', $post ) ) . '</p>';
		echo '<table class="widefat striped"><tbody>';
		foreach ( $fields as $label => $value ) {
			printf( '<tr><th style="width:30%%">%s</th><td>%s</td></tr>', esc_html( $label ), nl2br( esc_html( $value ) ) );
		}
		$cv = (int) get_post_meta( $post->ID, 'ss_attachment', true );
		if ( $cv ) {
			printf( '<tr><th>CV</th><td><a href="%s">%s</a></td></tr>', esc_url( wp_get_attachment_url( $cv ) ), esc_html( basename( get_attached_file( $cv ) ) ) );
		}
		echo '</tbody></table>';
	}, 'ss_submission', 'normal', 'high' );
} );

// Submissions are read, not edited: no "Private" tag, no Quick Edit
add_filter( 'display_post_states', function ( $states, $post ) {
	return 'ss_submission' === $post->post_type ? [] : $states;
}, 10, 2 );

add_filter( 'post_row_actions', function ( $actions, $post ) {
	if ( 'ss_submission' !== $post->post_type ) {
		return $actions;
	}
	unset( $actions['inline hide-if-no-js'] );
	if ( isset( $actions['edit'] ) ) {
		$actions['edit'] = str_replace( '>Edit<', '>Open<', $actions['edit'] );
	}
	return $actions;
}, 10, 2 );
