<?php
/**
 * The three forms: [shipshape_form type="project|referral|application"].
 * Posted to admin-post.php, checked, stored as a submission, mailed to the admin,
 * then sent back to the same page with a thank-you or with the error and what was typed.
 */

defined( 'ABSPATH' ) || exit;

/**
 * Field definitions per form. `options` makes a select; `rows` a textarea.
 */
function shipshape_form_fields( string $form ): array {
	$fields = [
		'project'     => [
			'name'     => [ 'label' => 'Your name', 'required' => true, 'autocomplete' => 'name' ],
			'email'    => [ 'label' => 'Email', 'type' => 'email', 'required' => true, 'autocomplete' => 'email' ],
			'company'  => [ 'label' => 'Company', 'autocomplete' => 'organization' ],
			'need'     => [ 'label' => 'What do you need built?', 'required' => true, 'options' => [ 'A new web app', 'A mobile app', 'An admin or internal tool', 'Help with an app we already have', 'Not sure yet' ] ],
			'budget'   => [ 'label' => 'Budget', 'options' => [ 'Under $5k', '$5k to $15k', '$15k to $40k', 'Over $40k', 'Not sure yet' ] ],
			'timeline' => [ 'label' => 'When do you need it?', 'options' => [ 'In the next month', 'In 1 to 3 months', 'In 3 to 6 months', 'No fixed date' ] ],
			'details'  => [ 'label' => 'Tell us about it', 'rows' => 6, 'required' => true, 'hint' => 'Who uses it, what it replaces, and anything already built.' ],
		],
		'referral'    => [
			'name'           => [ 'label' => 'Your name', 'required' => true, 'autocomplete' => 'name' ],
			'email'          => [ 'label' => 'Your email', 'type' => 'email', 'required' => true, 'autocomplete' => 'email' ],
			'work'           => [ 'label' => 'What you do', 'hint' => 'For example: freelance designer, or the agency you work at.' ],
			'client_name'    => [ 'label' => 'Who you\'re referring', 'required' => true ],
			'client_email'   => [ 'label' => 'Their email', 'type' => 'email', 'required' => true ],
			'client_company' => [ 'label' => 'Their company' ],
			'client_need'    => [ 'label' => 'What do they need?', 'rows' => 5, 'required' => true ],
			'consent'        => [ 'label' => 'They know I\'m passing on their details and are happy for Shipshape to get in touch.', 'type' => 'checkbox', 'required' => true ],
		],
		'application' => [
			'name'      => [ 'label' => 'Your name', 'required' => true, 'autocomplete' => 'name' ],
			'email'     => [ 'label' => 'Email', 'type' => 'email', 'required' => true, 'autocomplete' => 'email' ],
			'role'      => [ 'label' => 'Role', 'required' => true, 'options' => shipshape_role_options() ],
			'portfolio' => [ 'label' => 'Portfolio, GitHub or LinkedIn', 'type' => 'url', 'hint' => 'One link is plenty.' ],
			'cv'        => [ 'label' => 'CV', 'type' => 'file', 'required' => true, 'hint' => 'PDF or Word, up to 5 MB.' ],
			'note'      => [ 'label' => 'Anything you\'d like us to know', 'rows' => 5 ],
		],
	];
	return $fields[ $form ] ?? [];
}

function shipshape_role_options(): array {
	$titles   = array_map( 'get_the_title', shipshape_get_roles() );
	$titles[] = 'General application';
	return $titles;
}

const SHIPSHAPE_CV_TYPES = [
	'pdf'  => 'application/pdf',
	'doc'  => 'application/msword',
	'docx' => 'application/vnd.openxmlformats-officedocument.wordprocessingml.document',
];

add_shortcode( 'shipshape_form', function ( $atts ) {
	$form = sanitize_key( shortcode_atts( [ 'type' => 'project' ], $atts )['type'] );
	if ( ! shipshape_form_fields( $form ) ) {
		return '';
	}

	if ( sanitize_key( $_GET['sent'] ?? '' ) === $form ) {
		return shipshape_form_thanks( $form );
	}

	// Coming back from a failed send: show the problem and keep what they typed
	$old   = [];
	$error = '';
	if ( sanitize_key( $_GET['ss_form'] ?? '' ) === $form && ! empty( $_GET['ss_t'] ) ) {
		$saved = get_transient( 'ss_old_' . sanitize_key( $_GET['ss_t'] ) );
		if ( $saved ) {
			$old   = $saved['values'];
			$error = $saved['error'];
		}
	}

	$preselect = sanitize_text_field( wp_unslash( $_GET['role'] ?? '' ) );
	if ( 'application' === $form && $preselect && empty( $old['role'] ) ) {
		$old['role'] = $preselect;
	}

	ob_start();
	?>
	<form class="ss-form" id="form-<?php echo esc_attr( $form ); ?>" method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>"<?php echo 'application' === $form ? ' enctype="multipart/form-data"' : ''; ?>>
		<?php if ( $error ) : ?>
			<p class="ss-form__error" role="alert" tabindex="-1"><?php echo esc_html( $error ); ?></p>
		<?php endif; ?>
		<input type="hidden" name="action" value="shipshape_form">
		<input type="hidden" name="ss_form" value="<?php echo esc_attr( $form ); ?>">
		<?php wp_nonce_field( 'shipshape_form_' . $form, 'ss_nonce' ); ?>
		<div class="ss-form__trap" aria-hidden="true">
			<label>Leave this empty <input type="text" name="ss_website" tabindex="-1" autocomplete="off"></label>
		</div>
		<?php
		foreach ( shipshape_form_fields( $form ) as $key => $field ) {
			shipshape_render_field( $form, $key, $field, $old[ $key ] ?? '' );
		}
		?>
		<div class="ss-form__actions">
			<button type="submit" class="ss-button ss-button--solid"><?php echo esc_html( shipshape_form_cta( $form ) ); ?> <span class="ss-arrow" aria-hidden="true"></span></button>
			<p class="ss-form__note"><?php esc_html_e( 'We reply within two working days.', 'shipshape' ); ?></p>
		</div>
	</form>
	<?php
	return ob_get_clean();
} );

function shipshape_form_cta( string $form ): string {
	return [
		'project'     => __( 'Send project details', 'shipshape' ),
		'referral'    => __( 'Send referral', 'shipshape' ),
		'application' => __( 'Send application', 'shipshape' ),
	][ $form ];
}

function shipshape_render_field( string $form, string $key, array $field, $value ): void {
	$id       = "ss-{$form}-{$key}";
	$name     = "ss[{$key}]";
	$type     = $field['type'] ?? 'text';
	$required = ! empty( $field['required'] );
	$hint_id  = ! empty( $field['hint'] ) ? $id . '-hint' : '';
	$attrs    = ( $required ? ' required' : '' ) . ( $hint_id ? ' aria-describedby="' . esc_attr( $hint_id ) . '"' : '' );
	$label    = esc_html( $field['label'] ) . ( $required ? '' : ' <span class="ss-field__optional">optional</span>' );
	$wide     = ! empty( $field['rows'] ) || 'checkbox' === $type || 'file' === $type;

	echo '<div class="ss-field ss-field--' . esc_attr( $type ) . ( $wide ? ' ss-field--wide' : '' ) . '">';

	if ( 'checkbox' === $type ) {
		printf(
			'<label class="ss-check" for="%1$s"><input type="checkbox" id="%1$s" name="%2$s" value="1"%3$s%4$s><span>%5$s</span></label>',
			esc_attr( $id ), esc_attr( $name ), checked( (bool) $value, true, false ), $attrs, esc_html( $field['label'] )
		);
		echo '</div>';
		return;
	}

	printf( '<label for="%s">%s</label>', esc_attr( $id ), $label );

	if ( ! empty( $field['options'] ) ) {
		printf( '<select id="%s" name="%s"%s><option value="">%s</option>', esc_attr( $id ), esc_attr( $name ), $attrs, esc_html__( 'Choose one', 'shipshape' ) );
		foreach ( $field['options'] as $option ) {
			printf( '<option%s>%s</option>', selected( $value, $option, false ), esc_html( $option ) );
		}
		echo '</select>';
	} elseif ( ! empty( $field['rows'] ) ) {
		printf( '<textarea id="%s" name="%s" rows="%d"%s>%s</textarea>', esc_attr( $id ), esc_attr( $name ), (int) $field['rows'], $attrs, esc_textarea( $value ) );
	} elseif ( 'file' === $type ) {
		printf( '<input type="file" id="%s" name="ss_cv" accept=".pdf,.doc,.docx"%s>', esc_attr( $id ), $attrs );
	} else {
		printf(
			'<input type="%s" id="%s" name="%s" value="%s"%s%s>',
			esc_attr( $type ), esc_attr( $id ), esc_attr( $name ), esc_attr( $value ), $attrs,
			! empty( $field['autocomplete'] ) ? ' autocomplete="' . esc_attr( $field['autocomplete'] ) . '"' : ''
		);
	}

	if ( $hint_id ) {
		printf( '<p class="ss-field__hint" id="%s">%s</p>', esc_attr( $hint_id ), esc_html( $field['hint'] ) );
	}
	echo '</div>';
}

function shipshape_form_thanks( string $form ): string {
	$copy = [
		'project'     => [ 'Got it. Your project is with us.', 'One of us reads every inquiry. Within two working days you\'ll get a reply with a few questions, or a time for a 30-minute call.' ],
		'referral'    => [ 'Thanks for the referral.', 'We\'ll reach out to them within two working days and copy you in, so nobody gets a cold email out of nowhere. If it turns into a project, we\'ll be in touch about your reward.' ],
		'application' => [ 'Application received.', 'A developer on the team, not a recruiter, reads every application. You\'ll hear back within a week either way.' ],
	][ $form ];

	return sprintf(
		'<div class="ss-form ss-form--sent" id="form-%s" role="status" tabindex="-1"><p class="ss-form__sent-title">%s</p><p>%s</p></div>',
		esc_attr( $form ), esc_html( $copy[0] ), esc_html( $copy[1] )
	);
}

// Handling the post, for visitors and logged-in users alike
add_action( 'admin_post_nopriv_shipshape_form', 'shipshape_handle_form' );
add_action( 'admin_post_shipshape_form', 'shipshape_handle_form' );

function shipshape_handle_form(): void {
	$form    = sanitize_key( $_POST['ss_form'] ?? '' );
	$fields  = shipshape_form_fields( $form );
	$back    = remove_query_arg( [ 'sent', 'ss_form', 'ss_t' ], wp_get_referer() ?: home_url( '/' ) );
	$anchor  = '#form-' . $form;

	if ( ! $fields || ! wp_verify_nonce( $_POST['ss_nonce'] ?? '', 'shipshape_form_' . $form ) ) {
		wp_die( esc_html__( 'This form has expired. Go back, refresh the page and send it again.', 'shipshape' ), 400 );
	}

	// Bots fill the hidden field; they get a quiet thank-you and nothing is stored
	if ( ! empty( $_POST['ss_website'] ) ) {
		wp_safe_redirect( add_query_arg( 'sent', $form, $back ) . $anchor );
		exit;
	}

	$raw    = (array) wp_unslash( $_POST['ss'] ?? [] );
	$values = [];
	$error  = '';

	foreach ( $fields as $key => $field ) {
		if ( 'file' === ( $field['type'] ?? '' ) ) {
			continue;
		}
		$type  = $field['type'] ?? 'text';
		$value = $raw[ $key ] ?? '';
		$value = match ( true ) {
			'email' === $type        => sanitize_email( $value ),
			'url' === $type          => esc_url_raw( $value ),
			'checkbox' === $type     => $value ? '1' : '',
			! empty( $field['rows'] ) => sanitize_textarea_field( $value ),
			default                  => sanitize_text_field( $value ),
		};
		if ( ! empty( $field['options'] ) && $value && ! in_array( $value, $field['options'], true ) ) {
			$value = '';
		}
		$values[ $key ] = $value;

		if ( ! $error && ! empty( $field['required'] ) && '' === $value ) {
			$error = 'checkbox' === $type
				? __( 'Please confirm they\'re happy to be contacted, then send again.', 'shipshape' )
				: sprintf( __( '"%s" is empty. Fill it in and send again.', 'shipshape' ), $field['label'] );
		}
		if ( ! $error && 'email' === $type && $value && ! is_email( $value ) ) {
			$error = sprintf( __( '"%s" doesn\'t look like an email address. Check it and send again.', 'shipshape' ), $field['label'] );
		}
	}

	$attachment_id = 0;
	if ( ! $error && 'application' === $form ) {
		$attachment_id = shipshape_store_cv( $error );
	}

	if ( $error ) {
		$token = wp_generate_password( 12, false );
		set_transient( 'ss_old_' . strtolower( $token ), [ 'values' => $values, 'error' => $error ], 10 * MINUTE_IN_SECONDS );
		wp_safe_redirect( add_query_arg( [ 'ss_form' => $form, 'ss_t' => strtolower( $token ) ], $back ) . $anchor );
		exit;
	}

	// Stored with readable labels, so the admin screen and the email read as sent
	$labelled = [ 'Email' => $values['email'] ];
	foreach ( $values as $key => $value ) {
		if ( 'email' === $key || '' === $value ) {
			continue;
		}
		$labelled[ 'consent' === $key ? 'Client agreed to contact' : $fields[ $key ]['label'] ] = 'consent' === $key ? 'Yes' : $value;
	}

	$title = 'referral' === $form
		? sprintf( '%s, referring %s', $values['name'], $values['client_name'] )
		: $values['name'];

	$id = shipshape_store_submission( $form, $title, $labelled, $attachment_id );

	$lines = [];
	foreach ( $labelled as $label => $value ) {
		$lines[] = "{$label}: {$value}";
	}
	if ( $id ) {
		$lines[] = '';
		$lines[] = 'Open in the admin: ' . admin_url( 'post.php?post=' . $id . '&action=edit' );
	}
	wp_mail(
		get_option( 'admin_email' ),
		sprintf( '[Shipshape] %s from %s', SHIPSHAPE_FORM_LABELS[ $form ], $values['name'] ),
		implode( "\n", $lines ),
		[ 'Reply-To: ' . $values['email'] ]
	);

	wp_safe_redirect( add_query_arg( 'sent', $form, $back ) . $anchor );
	exit;
}

/**
 * CVs go into a private uploads folder the web server won't serve; admins
 * download them through shipshape_cv below. Sets `$error` on failure.
 */
function shipshape_store_cv( string &$error ): int {
	$file = $_FILES['ss_cv'] ?? null;
	if ( ! $file || UPLOAD_ERR_NO_FILE === $file['error'] ) {
		$error = __( 'Attach your CV (PDF or Word) and send again.', 'shipshape' );
		return 0;
	}
	if ( UPLOAD_ERR_OK !== $file['error'] || $file['size'] > 5 * MB_IN_BYTES ) {
		$error = __( 'That CV is over 5 MB or didn\'t upload. Try a smaller PDF.', 'shipshape' );
		return 0;
	}

	require_once ABSPATH . 'wp-admin/includes/file.php';

	// A random prefix keeps the stored name unguessable on hosts that ignore .htaccess
	$file['name'] = strtolower( wp_generate_password( 16, false ) ) . '-' . sanitize_file_name( $file['name'] );

	$private_dir = function ( $dirs ) {
		$dirs['subdir'] = '/shipshape-private';
		$dirs['path']   = $dirs['basedir'] . $dirs['subdir'];
		$dirs['url']    = $dirs['baseurl'] . $dirs['subdir'];
		return $dirs;
	};
	add_filter( 'upload_dir', $private_dir );
	shipshape_protect_private_dir( wp_upload_dir()['path'] );
	$upload = wp_handle_upload( $file, [ 'test_form' => false, 'mimes' => SHIPSHAPE_CV_TYPES ] );
	remove_filter( 'upload_dir', $private_dir );

	if ( isset( $upload['error'] ) ) {
		$error = __( 'Your CV needs to be a PDF or Word file. Attach one of those and send again.', 'shipshape' );
		return 0;
	}

	$id = wp_insert_attachment( [
		'post_mime_type' => $upload['type'],
		'post_title'     => sanitize_file_name( $file['name'] ),
		'post_status'    => 'private',
	], $upload['file'] );

	return is_wp_error( $id ) ? 0 : (int) $id;
}

function shipshape_protect_private_dir( string $dir ): void {
	if ( ! wp_mkdir_p( $dir ) ) {
		return;
	}
	if ( ! file_exists( "$dir/.htaccess" ) ) {
		file_put_contents( "$dir/.htaccess", "Require all denied\nDeny from all\n" );
	}
	if ( ! file_exists( "$dir/index.php" ) ) {
		file_put_contents( "$dir/index.php", "<?php // Silence.\n" );
	}
}

// CV links in the admin go through here, never straight to the file
add_filter( 'wp_get_attachment_url', function ( $url, $id ) {
	if ( str_contains( (string) get_attached_file( $id ), '/shipshape-private/' ) ) {
		return wp_nonce_url( admin_url( 'admin-post.php?action=shipshape_cv&id=' . $id ), 'shipshape_cv_' . $id );
	}
	return $url;
}, 10, 2 );

add_action( 'admin_post_shipshape_cv', function () {
	$id = absint( $_GET['id'] ?? 0 );
	check_admin_referer( 'shipshape_cv_' . $id );
	if ( ! current_user_can( 'edit_others_posts' ) ) {
		wp_die( esc_html__( 'You can\'t open CVs.', 'shipshape' ), 403 );
	}
	$path = get_attached_file( $id );
	if ( ! $path || ! str_contains( $path, '/shipshape-private/' ) || ! is_readable( $path ) ) {
		wp_die( esc_html__( 'That file is gone.', 'shipshape' ), 404 );
	}
	nocache_headers();
	header( 'Content-Type: ' . get_post_mime_type( $id ) );
	header( 'Content-Disposition: attachment; filename="' . basename( $path ) . '"' );
	header( 'Content-Length: ' . filesize( $path ) );
	readfile( $path );
	exit;
} );
