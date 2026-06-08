<?php
/**
 * Lightweight contact form handler.
 *
 * Provides a no-plugin fallback for the Contact page template. If a form plugin
 * (e.g. Contact Form 7) is preferred, drop its shortcode into the page content
 * instead — this handler only runs for the theme's native form.
 *
 * @package YoungGlobes
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Handle native contact form submissions via admin-post.
 */
function youngglobes_handle_contact_form() {
	$nonce = isset( $_POST['yg_contact_nonce'] ) ? sanitize_text_field( wp_unslash( $_POST['yg_contact_nonce'] ) ) : '';

	$redirect = wp_get_referer() ? wp_get_referer() : home_url( '/' );

	if ( ! wp_verify_nonce( $nonce, 'yg_contact' ) ) {
		wp_safe_redirect( add_query_arg( 'contact', 'error', $redirect ) );
		exit;
	}

	// Honeypot — bots fill this hidden field.
	if ( ! empty( $_POST['yg_website'] ) ) {
		wp_safe_redirect( add_query_arg( 'contact', 'sent', $redirect ) );
		exit;
	}

	$name    = isset( $_POST['yg_name'] ) ? sanitize_text_field( wp_unslash( $_POST['yg_name'] ) ) : '';
	$email   = isset( $_POST['yg_email'] ) ? sanitize_email( wp_unslash( $_POST['yg_email'] ) ) : '';
	$phone   = isset( $_POST['yg_phone'] ) ? sanitize_text_field( wp_unslash( $_POST['yg_phone'] ) ) : '';
	$company = isset( $_POST['yg_company'] ) ? sanitize_text_field( wp_unslash( $_POST['yg_company'] ) ) : '';
	$message = isset( $_POST['yg_message'] ) ? sanitize_textarea_field( wp_unslash( $_POST['yg_message'] ) ) : '';

	if ( empty( $name ) || empty( $email ) || ! is_email( $email ) || empty( $message ) ) {
		wp_safe_redirect( add_query_arg( 'contact', 'error', $redirect ) );
		exit;
	}

	$to      = youngglobes_option( 'yg_email', get_option( 'admin_email' ) );
	$subject = sprintf(
		/* translators: %s: sender name. */
		__( 'New enquiry from %s', 'youngglobes' ),
		$name
	);
	$body  = sprintf( "Name: %s\nEmail: %s\nPhone: %s\nCompany: %s\n\n%s", $name, $email, $phone, $company, $message );
	$headers = array( 'Reply-To: ' . $name . ' <' . $email . '>' );

	wp_mail( $to, $subject, $body, $headers );

	wp_safe_redirect( add_query_arg( 'contact', 'sent', $redirect ) );
	exit;
}
add_action( 'admin_post_nopriv_yg_contact', 'youngglobes_handle_contact_form' );
add_action( 'admin_post_yg_contact', 'youngglobes_handle_contact_form' );

/**
 * Render a success / error notice after a submission.
 */
function youngglobes_contact_notice() {
	if ( ! isset( $_GET['contact'] ) ) { // phpcs:ignore WordPress.Security.NonceVerification.Recommended
		return;
	}
	$state = sanitize_key( wp_unslash( $_GET['contact'] ) ); // phpcs:ignore WordPress.Security.NonceVerification.Recommended

	if ( 'sent' === $state ) {
		echo '<div class="alert alert-success" role="alert">' . esc_html__( 'Thanks — your message is on its way. We’ll be in touch shortly.', 'youngglobes' ) . '</div>';
	} elseif ( 'error' === $state ) {
		echo '<div class="alert alert-danger" role="alert">' . esc_html__( 'Sorry, something went wrong. Please check the required fields and try again.', 'youngglobes' ) . '</div>';
	}
}
