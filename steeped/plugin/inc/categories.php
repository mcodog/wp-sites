<?php
/**
 * [steeped_categories]: the round category thumbnails on the home page,
 * drawn from each product category's own image and count.
 */

defined( 'ABSPATH' ) || exit;

add_shortcode( 'steeped_categories', function () {
	$terms = get_terms( [
		'taxonomy'   => 'product_cat',
		'hide_empty' => true,
		'exclude'    => [ (int) get_option( 'default_product_cat' ) ],
		'meta_key'   => 'order',
		'orderby'    => 'meta_value_num',
	] );
	if ( is_wp_error( $terms ) || ! $terms ) {
		return '';
	}

	$out = '<ul class="st-cats" role="list">';
	foreach ( $terms as $term ) {
		$thumb = (int) get_term_meta( $term->term_id, 'thumbnail_id', true );
		$img   = $thumb ? wp_get_attachment_image( $thumb, 'woocommerce_thumbnail', false, [ 'class' => 'st-cats__img', 'alt' => '', 'loading' => 'lazy' ] ) : '';
		$out  .= sprintf(
			'<li><a class="st-cats__link" href="%1$s"><span class="st-cats__disc">%2$s</span><span class="st-cats__name">%3$s</span><span class="st-cats__count">%4$s</span></a></li>',
			esc_url( get_term_link( $term ) ),
			$img,
			esc_html( $term->name ),
			esc_html( sprintf( _n( '%d item', '%d items', $term->count, 'steeped' ), $term->count ) )
		);
	}
	return $out . '</ul>';
} );
