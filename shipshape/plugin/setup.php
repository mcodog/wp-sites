<?php
/**
 * One-time site setup, run by blueprint.json: pages built from the theme's
 * patterns, sample open roles, the front page and pretty permalinks.
 * Safe to run twice; it skips anything that already exists.
 */

defined( 'ABSPATH' ) || exit;

function shipshape_setup(): void {
	update_option( 'blogname', 'Shipshape' );
	update_option( 'blogdescription', 'Web and mobile apps, built right and kept running.' );
	update_option( 'permalink_structure', '/%postname%/' );

	$pages = [
		'home'      => [ 'Home', [ 'hero', 'paths', 'services', 'process', 'work', 'closer' ] ],
		'services'  => [ 'Hire us', [ 'hire-intro', 'services', 'process', 'hire-form' ] ],
		'work'      => [ 'Work', [ 'work-intro', 'work', 'closer' ] ],
		'referrals' => [ 'Refer a client', [ 'refer-intro', 'refer-steps', 'refer-form' ] ],
		'careers'   => [ 'Careers', [ 'careers-intro', 'careers-roles', 'careers-steps', 'careers-form' ] ],
	];

	$ids = [];
	foreach ( $pages as $slug => [ $title, $patterns ] ) {
		$existing = get_page_by_path( $slug );
		if ( $existing ) {
			$ids[ $slug ] = $existing->ID;
			continue;
		}
		$content = implode( "\n\n", array_map(
			fn( $p ) => '<!-- wp:pattern {"slug":"shipshape/' . $p . '"} /-->',
			$patterns
		) );
		$ids[ $slug ] = wp_insert_post( [
			'post_type'    => 'page',
			'post_status'  => 'publish',
			'post_title'   => $title,
			'post_name'    => $slug,
			'post_content' => $content,
			'meta_input'   => [ '_wp_page_template' => 'page-wide' ],
		] );
	}

	update_option( 'show_on_front', 'page' );
	update_option( 'page_on_front', $ids['home'] );

	foreach ( shipshape_sample_roles() as $i => $role ) {
		if ( get_page_by_path( sanitize_title( $role['title'] ), OBJECT, 'ss_role' ) ) {
			continue;
		}
		wp_insert_post( [
			'post_type'    => 'ss_role',
			'post_status'  => 'publish',
			'post_title'   => $role['title'],
			'post_excerpt' => $role['excerpt'],
			'post_content' => $role['content'],
			'menu_order'   => $i,
			'meta_input'   => [
				'ss_team'     => $role['team'],
				'ss_type'     => $role['type'],
				'ss_location' => $role['location'],
			],
		] );
	}

	// Drop the starter content WordPress ships with
	wp_delete_post( 1, true );
	wp_delete_post( 2, true );

	flush_rewrite_rules();
	update_option( 'shipshape_setup_done', time() );
}

function shipshape_sample_roles(): array {
	$section = fn( $h, $items ) => '<!-- wp:heading -->' . "\n" . '<h2 class="wp-block-heading">' . $h . '</h2>' . "\n" . '<!-- /wp:heading -->' . "\n\n"
		. '<!-- wp:list -->' . "\n" . '<ul class="wp-block-list">' . implode( '', array_map( fn( $i ) => "<!-- wp:list-item -->\n<li>{$i}</li>\n<!-- /wp:list-item -->", $items ) ) . '</ul>' . "\n" . '<!-- /wp:list -->';
	$para = fn( $t ) => "<!-- wp:paragraph -->\n<p>{$t}</p>\n<!-- /wp:paragraph -->";

	return [
		[
			'title'    => 'Full-stack developer (React and Node)',
			'team'     => 'Product builds',
			'type'     => 'Full time',
			'location' => 'Remote, Americas time zones',
			'excerpt'  => 'Build client web apps end to end, from the first database table to the deploy.',
			'content'  => implode( "\n\n", [
				$para( 'You\'ll own features end to end on two or three client projects at a time: the data model, the API, the screens and the deploy. Every project ships to a staging link weekly, so your work is in front of a real client every Friday.' ),
				$section( 'What you\'ll do', [ 'Build React front ends and Node or Express APIs on Postgres', 'Write the tests that let us ship every week without fear', 'Talk to clients directly in a weekly demo', 'Review code and get reviewed, kindly and in writing' ] ),
				$section( 'You\'ll do well here if', [ 'You\'ve shipped at least two production apps you can talk us through', 'You can explain a technical trade-off to someone who isn\'t technical', 'You like finishing things' ] ),
			] ),
		],
		[
			'title'    => 'WordPress developer',
			'team'     => 'Sites and content',
			'type'     => 'Full time',
			'location' => 'Remote, worldwide',
			'excerpt'  => 'Custom block themes and plugins for clients who need to edit their own sites.',
			'content'  => implode( "\n\n", [
				$para( 'Many of our clients run their marketing site on WordPress and their product somewhere else. You\'ll build the WordPress side: block themes, custom blocks and the plugins that connect it to the rest.' ),
				$section( 'What you\'ll do', [ 'Build block themes with theme.json, patterns and templates', 'Write plugins for forms, custom content and integrations', 'Hand over sites clients can edit without breaking', 'Keep sites fast, accessible and up to date' ] ),
				$section( 'You\'ll do well here if', [ 'You\'ve built for the block editor, not only page builders', 'You write PHP you\'d be happy for someone else to maintain', 'You care how the editor feels, not just the front end' ] ),
			] ),
		],
		[
			'title'    => 'Product designer',
			'team'     => 'Design',
			'type'     => 'Contract, 6 months',
			'location' => 'Remote, US Eastern hours',
			'excerpt'  => 'Turn a client\'s rough idea into screens our developers can build the same week.',
			'content'  => implode( "\n\n", [
				$para( 'You\'ll sit at the start of every project, turning a client\'s rough idea into flows and screens, then stay close while it\'s built so what ships matches what was designed.' ),
				$section( 'What you\'ll do', [ 'Run the first workshop with each new client', 'Design flows and screens in Figma, mobile and web', 'Build and maintain each client\'s small design system', 'Check builds against designs before they ship' ] ),
				$section( 'You\'ll do well here if', [ 'Your portfolio shows the problem, not only the final screens', 'You\'re comfortable designing admin tools as well as marketing pages', 'You can say no to a feature and explain why' ] ),
			] ),
		],
	];
}
