<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

function vits_setup() {
	add_theme_support( 'title-tag' );
	add_theme_support( 'html5', array( 'search-form', 'gallery', 'caption', 'style', 'script' ) );
}
add_action( 'after_setup_theme', 'vits_setup' );

function vits_about_template() {
	$path = trim( (string) parse_url( $_SERVER['REQUEST_URI'] ?? '', PHP_URL_PATH ), '/' );
	$pages = array(
		'about-us' => 'about-page.php',
		'contact'  => 'contact-page.php',
		'services' => 'services-page.php',
	);
	if ( ! isset( $pages[ $path ] ) ) {
		return;
	}
	status_header( 200 );
	include get_stylesheet_directory() . '/' . $pages[ $path ];
	exit;
}
add_action( 'template_redirect', 'vits_about_template' );

function vits_register_enquiries() {
	register_post_type(
		'vits_enquiry',
		array(
			'labels'       => array(
				'name'          => 'Enquiries',
				'singular_name' => 'Enquiry',
			),
			'public'       => false,
			'show_ui'      => true,
			'show_in_menu' => true,
			'menu_icon'    => 'dashicons-email',
			'supports'     => array( 'title', 'editor' ),
		)
	);
}
add_action( 'init', 'vits_register_enquiries' );

// Per-enquiry mail log, kept inside WordPress so it can be read under Enquiries > open an enquiry > "Email log".
function vits_enquiry_log( $post_id, $line ) {
	$line = gmdate( 'Y-m-d H:i:s' ) . ' UTC  ' . $line;
	if ( $post_id ) {
		add_post_meta( $post_id, 'mail_log', $line );
	}
	error_log( 'VITS enquiry ' . $post_id . ': ' . $line );
}

function vits_enquiry_columns( $cols ) {
	$cols['mail_status'] = 'Email status';
	return $cols;
}
add_filter( 'manage_vits_enquiry_posts_columns', 'vits_enquiry_columns' );

function vits_enquiry_column_value( $col, $post_id ) {
	if ( 'mail_status' !== $col ) {
		return;
	}
	$log = get_post_meta( $post_id, 'mail_log' );
	if ( ! $log ) {
		echo 'No log (sent before logging was added)';
		return;
	}
	$text = implode( ' ', $log );
	echo esc_html( false !== strpos( $text, 'FAILED' ) ? 'Problem - open to see log' : ( false !== strpos( $text, 'ACCEPTED' ) ? 'Accepted for sending' : 'Waiting' ) );
}
add_action( 'manage_vits_enquiry_posts_custom_column', 'vits_enquiry_column_value', 10, 2 );

function vits_enquiry_metabox() {
	add_meta_box(
		'vits_mail_log',
		'Email log',
		function ( $post ) {
			$log = get_post_meta( $post->ID, 'mail_log' );
			echo '<p>"Accepted" means the server took the email for sending. Only the inbox shows whether it arrived.</p>';
			echo '<pre style="white-space:pre-wrap">' . esc_html( $log ? implode( "\n", $log ) : 'No log for this enquiry.' ) . '</pre>';
		},
		'vits_enquiry',
		'normal'
	);
}
add_action( 'add_meta_boxes', 'vits_enquiry_metabox' );

// SMTP login lives in wp-config.php on the server, never in this repository.
function vits_smtp( $mailer ) {
	if ( ! defined( 'VITS_SMTP_HOST' ) || ! defined( 'VITS_SMTP_USER' ) || ! defined( 'VITS_SMTP_PASS' ) ) {
		return;
	}
	$port = defined( 'VITS_SMTP_PORT' ) ? (int) VITS_SMTP_PORT : 587;

	$mailer->isSMTP();
	$mailer->Host       = VITS_SMTP_HOST;
	$mailer->Port       = $port;
	$mailer->SMTPSecure = 465 === $port ? 'ssl' : 'tls';
	$mailer->SMTPAuth   = true;
	$mailer->Username   = VITS_SMTP_USER;
	$mailer->Password   = VITS_SMTP_PASS;
	$mailer->setFrom( VITS_SMTP_USER, 'Venkatesh IT Solutions', false );
}
add_action( 'phpmailer_init', 'vits_smtp' );

function vits_log_mail_error( $error ) {
	global $vits_current_enquiry;
	$data = $error->get_error_data();
	if ( ! empty( $vits_current_enquiry ) ) {
		vits_enquiry_log( $vits_current_enquiry, 'FAILED: ' . $error->get_error_message() );
	}
	error_log(
		'VITS mail failed: ' . $error->get_error_message()
		. ' | to=' . ( isset( $data['to'] ) ? implode( ',', (array) $data['to'] ) : '?' )
		. ' | subject=' . ( $data['subject'] ?? '?' )
	);
}
add_action( 'wp_mail_failed', 'vits_log_mail_error' );

// Detailed log of every send, written to the PHP error log (GoDaddy > Site Logs > PHP Errors).
// "sent" means the server accepted the email for delivery; only the recipient's inbox shows whether it arrived.
function vits_log_mail_sent( $data ) {
	global $vits_mailer_info, $vits_current_enquiry;
	if ( ! empty( $vits_current_enquiry ) ) {
		vits_enquiry_log( $vits_current_enquiry, 'mail sent: to=' . implode( ',', (array) ( $data['to'] ?? array() ) ) . ' | ' . ( $vits_mailer_info ?? 'mailer=unknown' ) );
	}
	error_log(
		'VITS mail sent: to=' . implode( ',', (array) ( $data['to'] ?? array() ) )
		. ' | subject=' . ( $data['subject'] ?? '' )
		. ' | ' . ( $vits_mailer_info ?? 'mailer=unknown' )
	);
}
add_action( 'wp_mail_succeeded', 'vits_log_mail_sent' );

function vits_note_mailer( $phpmailer ) {
	global $vits_mailer_info;
	$vits_mailer_info = 'mailer=' . $phpmailer->Mailer . ' | from=' . $phpmailer->From . ' | host=' . ( $phpmailer->Host ?: 'local' ) . ' | port=' . $phpmailer->Port;
}
add_action( 'phpmailer_init', 'vits_note_mailer', 99 );

// WhatsApp alert through CallMeBot. The phone number and key live in wp-config.php, never in this repository:
//   define( 'VITS_WA_PHONE', '919XXXXXXXXX' );  // country code + number, digits only
//   define( 'VITS_WA_KEY', 'your-callmebot-key' );
function vits_whatsapp_alert( $text ) {
	if ( ! defined( 'VITS_WA_PHONE' ) || ! defined( 'VITS_WA_KEY' ) ) {
		return;
	}
	$res = wp_remote_get(
		add_query_arg(
			array(
				'phone'  => VITS_WA_PHONE,
				'text'   => mb_substr( $text, 0, 1000 ),
				'apikey' => VITS_WA_KEY,
			),
			'https://api.callmebot.com/whatsapp.php'
		),
		array( 'timeout' => 15 )
	);
	if ( is_wp_error( $res ) ) {
		error_log( 'VITS WhatsApp alert failed: ' . $res->get_error_message() );
	}
}

function vits_save_enquiry() {
	check_ajax_referer( 'vits_enquiry', 'nonce' );

	$name    = sanitize_text_field( wp_unslash( $_POST['name'] ?? '' ) );
	$phone   = preg_replace( '/\s+/', '', sanitize_text_field( wp_unslash( $_POST['phone'] ?? '' ) ) );
	$email   = sanitize_email( wp_unslash( $_POST['email'] ?? '' ) );
	$job     = sanitize_text_field( wp_unslash( $_POST['job'] ?? '' ) );
	$company = sanitize_text_field( wp_unslash( $_POST['company'] ?? '' ) );
	$city    = sanitize_text_field( wp_unslash( $_POST['city'] ?? '' ) );
	$message = sanitize_textarea_field( wp_unslash( $_POST['message'] ?? '' ) );

	$phone_ok = (bool) preg_match( '/^(?:\+91[\-]?)?[6-9]\d{9}$/', $phone );
	if ( $name === '' || ! $phone_ok || ! is_email( $email ) || $message === '' ) {
		wp_send_json_error( array( 'message' => 'Please check the required fields.' ), 400 );
	}

	$post_id = wp_insert_post(
		array(
			'post_type'    => 'vits_enquiry',
			'post_status'  => 'private',
			'post_title'   => $name . ' — ' . $email,
			'post_content' => $message,
		),
		true
	);
	if ( is_wp_error( $post_id ) ) {
		wp_send_json_error( array( 'message' => 'Could not save the enquiry.' ), 500 );
	}

	update_post_meta( $post_id, 'phone', $phone );
	update_post_meta( $post_id, 'email', $email );
	update_post_meta( $post_id, 'job', $job );
	update_post_meta( $post_id, 'company', $company );
	update_post_meta( $post_id, 'city', $city );

	$vits_t0 = microtime( true );
	vits_enquiry_log( $post_id, 'enquiry saved | ip=' . ( $_SERVER['REMOTE_ADDR'] ?? '?' ) . ' | alert_to=' . ( defined( 'VITS_ENQUIRY_TO' ) ? VITS_ENQUIRY_TO : 'vridhigandhi29@gmail.com' ) );
	error_log(
		'VITS enquiry saved: id=' . $post_id . ' | name=' . $name . ' | email=' . $email . ' | phone=' . $phone
		. ' | ip=' . ( $_SERVER['REMOTE_ADDR'] ?? '?' ) . ' | alert_to=' . ( defined( 'VITS_ENQUIRY_TO' ) ? VITS_ENQUIRY_TO : 'vridhigandhi29@gmail.com' )
	);
	$body  = "Name: $name\nPhone: $phone\nEmail: $email\nJob title: $job\nCompany: $company\nCity: $city\n\n$message";
	$headers = array( 'Content-Type: text/plain; charset=UTF-8', 'Reply-To: ' . $email );

	// Testing inbox by default. When the site goes live, add this to wp-config.php:
	// define( 'VITS_ENQUIRY_TO', 'admin@venkatesh-it.co.in' );
	$to         = defined( 'VITS_ENQUIRY_TO' ) ? VITS_ENQUIRY_TO : 'vridhigandhi29@gmail.com';
	// Sending mail is slow, so answer the visitor first and send afterwards.
	// The enquiry is already saved above; failures are logged by vits_log_mail_error().
	register_shutdown_function(
		function () use ( $to, $name, $email, $body, $headers, $post_id, $vits_t0 ) {
			if ( function_exists( 'fastcgi_finish_request' ) ) {
				fastcgi_finish_request();
			} elseif ( function_exists( 'litespeed_finish_request' ) ) {
				litespeed_finish_request();
			}
			global $vits_current_enquiry;
			$vits_current_enquiry = $post_id;
			vits_enquiry_log( $post_id, 'sending emails now (page already answered)' );
			vits_whatsapp_alert( "New enquiry from $name\n\n" . $body );
			// Log each result so it shows in GoDaddy > Site Logs > PHP Errors.
			// "accepted" means the server took the email for sending; only the inbox shows whether it arrived.
			$staff_ok = wp_mail( $to, 'New enquiry from ' . $name, $body, $headers );
			vits_enquiry_log( $post_id, 'alert ' . ( $staff_ok ? 'ACCEPTED' : 'FAILED' ) . ' for ' . $to );
			$visitor_ok = wp_mail(
				$email,
				'We received your message — Venkatesh IT Solutions',
				"Hello $name,\n\nThank you for reaching out. Our team will review your request and get back to you.\n\nVenkatesh IT Solutions",
				array( 'Content-Type: text/plain; charset=UTF-8' )
			);
			vits_enquiry_log( $post_id, 'confirmation ' . ( $visitor_ok ? 'ACCEPTED' : 'FAILED' ) . ' for ' . $email . ' | mail_time=' . round( microtime( true ) - $vits_t0, 2 ) . 's' );
		}
	);

	wp_send_json_success( array( 'saved' => true ) );
}
add_action( 'wp_ajax_vits_enquiry', 'vits_save_enquiry' );
add_action( 'wp_ajax_nopriv_vits_enquiry', 'vits_save_enquiry' );
