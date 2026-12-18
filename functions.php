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
	error_log( 'VITS mail failed: ' . $error->get_error_message() );
}
add_action( 'wp_mail_failed', 'vits_log_mail_error' );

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

	$body  = "Name: $name\nPhone: $phone\nEmail: $email\nJob title: $job\nCompany: $company\nCity: $city\n\n$message";
	$headers = array( 'Content-Type: text/plain; charset=UTF-8', 'Reply-To: ' . $email );

	// Testing inbox by default. When the site goes live, add this to wp-config.php:
	// define( 'VITS_ENQUIRY_TO', 'admin@venkatesh-it.co.in' );
	$to         = defined( 'VITS_ENQUIRY_TO' ) ? VITS_ENQUIRY_TO : 'vridhigandhi29@gmail.com';
	// Sending mail is slow, so answer the visitor first and send afterwards.
	// The enquiry is already saved above; failures are logged by vits_log_mail_error().
	register_shutdown_function(
		function () use ( $to, $name, $email, $body, $headers ) {
			if ( function_exists( 'fastcgi_finish_request' ) ) {
				fastcgi_finish_request();
			} elseif ( function_exists( 'litespeed_finish_request' ) ) {
				litespeed_finish_request();
			}
			wp_mail( $to, 'New enquiry from ' . $name, $body, $headers );
			wp_mail(
				$email,
				'We received your message — Venkatesh IT Solutions',
				"Hello $name,\n\nThank you for reaching out. Our team will review your request and get back to you.\n\nVenkatesh IT Solutions",
				array( 'Content-Type: text/plain; charset=UTF-8' )
			);
		}
	);

	wp_send_json_success( array( 'saved' => true ) );
}
add_action( 'wp_ajax_vits_enquiry', 'vits_save_enquiry' );
add_action( 'wp_ajax_nopriv_vits_enquiry', 'vits_save_enquiry' );
