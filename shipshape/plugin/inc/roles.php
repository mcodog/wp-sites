<?php
/**
 * Open roles: their own content type so the team can post and close jobs
 * without touching the Careers page.
 */

defined( 'ABSPATH' ) || exit;

add_action( 'init', function () {
	register_post_type( 'ss_role', [
		'labels'       => [
			'name'          => __( 'Open roles', 'shipshape' ),
			'singular_name' => __( 'Role', 'shipshape' ),
			'add_new_item'  => __( 'Add role', 'shipshape' ),
			'edit_item'     => __( 'Edit role', 'shipshape' ),
			'all_items'     => __( 'All roles', 'shipshape' ),
		],
		'public'       => true,
		'has_archive'  => false,
		'show_in_rest' => true,
		'menu_icon'    => 'dashicons-groups',
		'rewrite'      => [ 'slug' => 'careers/roles', 'with_front' => false ],
		'supports'     => [ 'title', 'editor', 'excerpt', 'custom-fields', 'page-attributes' ],
	] );

	foreach ( [ 'ss_location', 'ss_type', 'ss_team' ] as $key ) {
		register_post_meta( 'ss_role', $key, [
			'type'              => 'string',
			'single'            => true,
			'show_in_rest'      => true,
			'sanitize_callback' => 'sanitize_text_field',
			'auth_callback'     => fn() => current_user_can( 'edit_posts' ),
		] );
	}
} );

/** Roles ordered by menu order, then newest. */
function shipshape_get_roles(): array {
	return get_posts( [
		'post_type'      => 'ss_role',
		'post_status'    => 'publish',
		'posts_per_page' => 20,
		'orderby'        => [ 'menu_order' => 'ASC', 'date' => 'DESC' ],
	] );
}

/** [shipshape_roles]: the open-roles list on the Careers page. */
add_shortcode( 'shipshape_roles', function () {
	$roles = shipshape_get_roles();
	if ( ! $roles ) {
		return '<p class="ss-empty">' . esc_html__( 'No open roles right now. You can still send us an application below and we\'ll keep it on file.', 'shipshape' ) . '</p>';
	}

	$out = '<ol class="ss-roles" role="list">';
	foreach ( $roles as $role ) {
		$meta = array_filter( [
			get_post_meta( $role->ID, 'ss_team', true ),
			get_post_meta( $role->ID, 'ss_type', true ),
			get_post_meta( $role->ID, 'ss_location', true ),
		] );
		$out .= sprintf(
			'<li class="ss-roles__item"><a class="ss-roles__link" href="%1$s"><span class="ss-roles__title">%2$s</span><span class="ss-roles__meta">%3$s</span><span class="ss-roles__go" aria-hidden="true"></span></a></li>',
			esc_url( get_permalink( $role ) ),
			esc_html( get_the_title( $role ) ),
			esc_html( implode( ' / ', $meta ) )
		);
	}
	return $out . '</ol>';
} );

/** [shipshape_apply_link]: the apply button on a single role, with the role preselected. */
add_shortcode( 'shipshape_apply_link', function () {
	$id = get_the_ID();
	if ( ! $id || 'ss_role' !== get_post_type( $id ) ) {
		return '';
	}
	$url = add_query_arg( 'role', rawurlencode( get_the_title( $id ) ), home_url( '/careers/' ) ) . '#form-application';
	return sprintf(
		'<p class="ss-apply"><a class="ss-button ss-button--solid" href="%s">%s <span class="ss-arrow" aria-hidden="true"></span></a></p>',
		esc_url( $url ),
		esc_html__( 'Apply for this role', 'shipshape' )
	);
} );

/** [shipshape_role_meta]: team, type and location on a single role. */
add_shortcode( 'shipshape_role_meta', function () {
	$id = get_the_ID();
	if ( ! $id || 'ss_role' !== get_post_type( $id ) ) {
		return '';
	}
	$rows = [
		__( 'Team', 'shipshape' )     => get_post_meta( $id, 'ss_team', true ),
		__( 'Type', 'shipshape' )     => get_post_meta( $id, 'ss_type', true ),
		__( 'Location', 'shipshape' ) => get_post_meta( $id, 'ss_location', true ),
	];
	$out = '<dl class="ss-spec">';
	foreach ( array_filter( $rows ) as $label => $value ) {
		$out .= '<div><dt>' . esc_html( $label ) . '</dt><dd>' . esc_html( $value ) . '</dd></div>';
	}
	return $out . '</dl>';
} );
