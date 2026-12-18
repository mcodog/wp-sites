<?php
/**
 * One-time shop setup, run by blueprint.json after WooCommerce is active:
 * store settings, shipping, the demo payment method, categories, products
 * with their photos, and the home page. Safe to run twice.
 */

defined( 'ABSPATH' ) || exit;

function steeped_setup(): void {
	update_option( 'blogname', 'Steeped' );
	update_option( 'blogdescription', 'Matcha and Japanese green tea, made slowly.' );
	update_option( 'permalink_structure', '/%postname%/' );

	// Store basics: open to visitors, USD, no taxes, no onboarding wizard
	update_option( 'woocommerce_coming_soon', 'no' );
	update_option( 'woocommerce_store_pages_only', 'no' );
	update_option( 'woocommerce_onboarding_profile', [ 'skipped' => true ] );
	update_option( 'woocommerce_task_list_hidden', 'yes' );
	update_option( 'woocommerce_show_marketplace_suggestions', 'no' );
	update_option( 'woocommerce_allow_tracking', 'no' );
	update_option( 'woocommerce_currency', 'USD' );
	update_option( 'woocommerce_default_country', 'US:NY' );
	update_option( 'woocommerce_store_address', '12 Mercer Street' );
	update_option( 'woocommerce_store_city', 'New York' );
	update_option( 'woocommerce_store_postcode', '10013' );
	update_option( 'woocommerce_calc_taxes', 'no' );
	update_option( 'woocommerce_enable_reviews', 'no' );
	update_option( 'woocommerce_enable_coupons', 'no' );
	update_option( 'woocommerce_cart_redirect_after_add', 'no' );
	update_option( 'woocommerce_enable_ajax_add_to_cart', 'yes' );
	update_option( 'woocommerce_weight_unit', 'g' );

	if ( class_exists( 'WC_Install' ) ) {
		WC_Install::create_pages();
	}

	// The demo payment method: WooCommerce's check gateway, renamed
	update_option( 'woocommerce_cheque_settings', [
		'enabled'      => 'yes',
		'title'        => 'Demo order (no payment taken)',
		'description'  => 'This is a demo shop. No payment is taken and nothing will be shipped.',
		'instructions' => 'This was a demo order: no payment was taken and nothing will be shipped.',
	] );

	steeped_setup_shipping();
	$cats = steeped_setup_categories();
	steeped_setup_products( $cats );
	steeped_setup_home();

	wp_delete_post( 1, true );
	wp_delete_post( 2, true );
	flush_rewrite_rules();
	update_option( 'steeped_setup_done', time() );
}

/** One zone for everywhere: $6 flat, free over $50. */
function steeped_setup_shipping(): void {
	if ( ! class_exists( 'WC_Shipping_Zone' ) ) {
		return;
	}
	$zone = new WC_Shipping_Zone( 0 ); // "Locations not covered by your other zones"
	if ( $zone->get_shipping_methods() ) {
		return;
	}
	$flat = $zone->add_shipping_method( 'flat_rate' );
	update_option( "woocommerce_flat_rate_{$flat}_settings", [ 'title' => 'Standard shipping', 'tax_status' => 'none', 'cost' => '6' ] );
	$free = $zone->add_shipping_method( 'free_shipping' );
	update_option( "woocommerce_free_shipping_{$free}_settings", [ 'title' => 'Free shipping', 'requires' => 'min_amount', 'min_amount' => '50', 'ignore_discounts' => 'no' ] );
}

function steeped_setup_categories(): array {
	$cats = [
		'matcha'   => [ 'Matcha', 'Stone-ground green tea, whisked into water or milk.', 'ceremonial-matcha' ],
		'leaf-tea' => [ 'Leaf tea', 'Japanese green tea, steeped from the whole leaf.', 'sencha' ],
		'teaware'  => [ 'Teaware', 'The bowl, the whisk and the scoop.', 'matcha-bowl' ],
	];
	$ids   = [];
	$order = 0;
	foreach ( $cats as $slug => [ $name, $desc, $image ] ) {
		$term = get_term_by( 'slug', $slug, 'product_cat' );
		$id   = $term ? $term->term_id : wp_insert_term( $name, 'product_cat', [ 'slug' => $slug, 'description' => $desc ] )['term_id'];
		update_term_meta( $id, 'order', $order++ );
		$ids[ $slug ] = [ 'id' => $id, 'image' => $image ];
	}
	return $ids;
}

/** Upload one of the bundled photos into the media library, once. */
function steeped_setup_image( string $name, string $title ): int {
	$existing = get_posts( [ 'post_type' => 'attachment', 'meta_key' => '_steeped_source', 'meta_value' => $name, 'fields' => 'ids', 'numberposts' => 1 ] );
	if ( $existing ) {
		return (int) $existing[0];
	}
	require_once ABSPATH . 'wp-admin/includes/file.php';
	require_once ABSPATH . 'wp-admin/includes/media.php';
	require_once ABSPATH . 'wp-admin/includes/image.php';

	$tmp = wp_tempnam( $name . '.jpg' );
	copy( __DIR__ . '/images/' . $name . '.jpg', $tmp );
	$id = media_handle_sideload( [ 'name' => $name . '.jpg', 'tmp_name' => $tmp ], 0, $title );
	if ( is_wp_error( $id ) ) {
		return 0;
	}
	update_post_meta( $id, '_steeped_source', $name );
	update_post_meta( $id, '_wp_attachment_image_alt', $title );
	return (int) $id;
}

function steeped_setup_products( array $cats ): void {
	foreach ( $cats as $cat ) {
		$thumb = steeped_setup_image( $cat['image'], '' );
		update_term_meta( $cat['id'], 'thumbnail_id', $thumb );
	}

	$order = 0;
	foreach ( steeped_catalogue() as $p ) {
		if ( get_page_by_path( $p['slug'], OBJECT, 'product' ) ) {
			continue;
		}
		$product = new WC_Product_Simple();
		$product->set_name( $p['name'] );
		$product->set_slug( $p['slug'] );
		$product->set_status( 'publish' );
		$product->set_regular_price( $p['price'] );
		$product->set_short_description( $p['short'] );
		$product->set_description( $p['long'] );
		$product->set_category_ids( [ $cats[ $p['cat'] ]['id'] ] );
		$product->set_featured( ! empty( $p['featured'] ) );
		$product->set_menu_order( $order++ );
		$product->set_weight( $p['weight'] ?? '' );
		$product->set_manage_stock( false );
		$product->set_stock_status( 'instock' );
		$product->set_reviews_allowed( false );
		$product->set_image_id( steeped_setup_image( $p['slug'], $p['alt'] ) );
		$product->save();
	}
}

/** Short description = how it tastes. Long description = how to make it, then the details. */
function steeped_catalogue(): array {
	$make = function ( array $steps, array $details ) {
		$html  = "<!-- wp:heading {\"level\":3} -->\n<h3 class=\"wp-block-heading\">How to make it</h3>\n<!-- /wp:heading -->\n\n";
		$html .= "<!-- wp:list {\"ordered\":true} -->\n<ol class=\"wp-block-list\">";
		foreach ( $steps as $s ) {
			$html .= "<!-- wp:list-item -->\n<li>{$s}</li>\n<!-- /wp:list-item -->";
		}
		$html .= "</ol>\n<!-- /wp:list -->\n\n<!-- wp:heading {\"level\":3} -->\n<h3 class=\"wp-block-heading\">Details</h3>\n<!-- /wp:heading -->\n\n<!-- wp:list -->\n<ul class=\"wp-block-list\">";
		foreach ( $details as $d ) {
			$html .= "<!-- wp:list-item -->\n<li>{$d}</li>\n<!-- /wp:list-item -->";
		}
		return $html . "</ul>\n<!-- /wp:list -->";
	};

	$matcha_steps = [ 'Sift one scoop (about 2 g) into a bowl.', 'Pour in 70 ml of water at 80°C, just off the boil.', 'Whisk quickly in an M shape for 15 seconds, until a fine foam forms.', 'Drink it straight away.' ];

	return [
		[
			'slug' => 'ceremonial-matcha', 'name' => 'Ceremonial Matcha', 'cat' => 'matcha', 'price' => '32', 'featured' => true, 'weight' => '30',
			'alt'   => 'Olive Steeped tin of ceremonial matcha on a stone plinth',
			'short' => 'Bright, sweet and grassy, with no bitterness. First-harvest leaf from Uji, stone-ground. For drinking straight, whisked with water.',
			'long'  => $make( $matcha_steps, [ '30 g tin, about 15 bowls', 'First harvest, shade-grown for three weeks', 'Store it in the fridge once opened, and use it within two months' ] ),
		],
		[
			'slug' => 'daily-matcha', 'name' => 'Daily Matcha', 'cat' => 'matcha', 'price' => '28', 'featured' => true, 'weight' => '100',
			'alt'   => 'Oat paper pouch of daily matcha with green powder beside it',
			'short' => 'Rounder and a little more robust. Made for lattes, smoothies and baking, and fine whisked straight on a weekday.',
			'long'  => $make( [ 'Sift one heaped scoop (about 3 g) into a mug.', 'Whisk with 30 ml of hot water into a smooth paste.', 'Top up with 200 ml of warm, frothed milk.' ], [ '100 g resealable pouch, about 33 lattes', 'Second harvest', 'Keep it sealed, cool and dark' ] ),
		],
		[
			'slug' => 'hojicha', 'name' => 'Hojicha Powder', 'cat' => 'matcha', 'price' => '18', 'featured' => true, 'weight' => '50',
			'alt'   => 'Umber Steeped tin of hojicha with roasted tea stems',
			'short' => 'Roasted green tea, ground fine. Toasty and caramel-sweet, low in caffeine, good after dinner.',
			'long'  => $make( [ 'Sift two scoops (about 4 g) into a mug.', 'Whisk with 50 ml of hot water.', 'Top up with warm milk, or more hot water for a lighter cup.' ], [ '50 g tin, about 12 cups', 'Roasted over charcoal', 'Low caffeine' ] ),
		],
		[
			'slug' => 'sencha', 'name' => 'Sencha', 'cat' => 'leaf-tea', 'price' => '16', 'weight' => '80',
			'alt'   => 'Oat Steeped tin of sencha with loose needle-shaped leaves',
			'short' => 'The everyday green tea of Japan. Fresh, savoury and a little brisk. Steeps three times.',
			'long'  => $make( [ 'Put 4 g of leaves (two teaspoons) in a pot.', 'Add 200 ml of water at 70°C.', 'Pour after one minute. Steep the same leaves twice more, a little hotter each time.' ], [ '80 g tin, about 20 pots', 'Spring harvest from Shizuoka', 'Steamed for 30 seconds' ] ),
		],
		[
			'slug' => 'genmaicha', 'name' => 'Genmaicha', 'cat' => 'leaf-tea', 'price' => '12', 'weight' => '80',
			'alt'   => 'Cream paper pouch of genmaicha with toasted rice grains',
			'short' => 'Green tea with toasted brown rice. Nutty, comforting and forgiving: hard to make badly.',
			'long'  => $make( [ 'Put 5 g (a tablespoon) in a pot.', 'Add 250 ml of water at 85°C.', 'Pour after two minutes.' ], [ '80 g pouch, about 16 pots', 'Bancha leaf with roasted rice', 'Fine with hotter water than most green teas' ] ),
		],
		[
			'slug' => 'gyokuro', 'name' => 'Gyokuro', 'cat' => 'leaf-tea', 'price' => '34', 'weight' => '50',
			'alt'   => 'Charcoal Steeped tin of gyokuro with a tea-leaf sprig',
			'short' => 'Shade-grown and deeply savoury, almost brothy. Made in small cups with cool water, and worth the care.',
			'long'  => $make( [ 'Put 5 g of leaves in a small pot.', 'Add 60 ml of water cooled to 55°C.', 'Pour after two minutes into small cups. The second steep is often the best.' ], [ '50 g tin, about 10 sessions', 'Shaded for 20 days before harvest', 'From Yame, Fukuoka' ] ),
		],
		[
			'slug' => 'bamboo-whisk', 'name' => 'Bamboo Whisk', 'cat' => 'teaware', 'price' => '24',
			'alt'   => 'Bamboo matcha whisk on a white ceramic holder with a bamboo scoop',
			'short' => 'A 100-prong chasen carved from one piece of bamboo, with a ceramic holder to keep its shape and a scoop.',
			'long'  => $make( [ 'Soak the tines in warm water for a minute before whisking.', 'Rinse in clean water after use. No soap.', 'Dry it on the holder, tines down.' ], [ 'Whisk, holder and scoop', 'Hand-carved white bamboo', 'Lasts about a year of daily use' ] ),
		],
		[
			'slug' => 'matcha-bowl', 'name' => 'Matcha Bowl', 'cat' => 'teaware', 'price' => '48',
			'alt'   => 'Sage-glazed stoneware matcha bowl on a stone plinth',
			'short' => 'A wide stoneware chawan with a sage glaze, thrown by hand. Room enough to whisk properly. Each one is a little different.',
			'long'  => $make( [ 'Warm the bowl with hot water first, then pour it away.', 'Whisk your matcha in it.', 'Hand wash only.' ], [ '12 cm across, holds 350 ml', 'Stoneware, food-safe glaze', 'Made in small batches; the glaze varies' ] ),
		],
		[
			'slug' => 'starter-set', 'name' => 'Matcha Starter Set', 'cat' => 'teaware', 'price' => '96', 'featured' => true,
			'alt'   => 'Matcha starter set: olive tin, sage bowl, bamboo whisk and scoop',
			'short' => 'Everything for your first bowl: Ceremonial Matcha, the sage bowl, the bamboo whisk with its holder, and a scoop.',
			'long'  => $make( $matcha_steps, [ 'Ceremonial Matcha, 30 g', 'Matcha Bowl', 'Bamboo Whisk, holder and scoop', 'Saves $8 on buying them separately' ] ),
		],
	];
}

function steeped_setup_home(): void {
	$home = get_page_by_path( 'home' );
	if ( ! $home ) {
		$patterns = [ 'hero', 'categories', 'bestsellers', 'ritual', 'promises' ];
		$home     = get_post( wp_insert_post( [
			'post_type'    => 'page',
			'post_status'  => 'publish',
			'post_title'   => 'Home',
			'post_name'    => 'home',
			'post_content' => implode( "\n\n", array_map( fn( $p ) => '<!-- wp:pattern {"slug":"steeped/' . $p . '"} /-->', $patterns ) ),
		] ) );
	}
	update_option( 'show_on_front', 'page' );
	update_option( 'page_on_front', $home->ID );
}
