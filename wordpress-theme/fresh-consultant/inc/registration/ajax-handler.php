<?php
/**
 * AJAX handler for registration and quick-form submissions.
 *
 * @package Fresh_Consultant
 */

defined( 'ABSPATH' ) || exit;

/**
 * Builds the rate-limit transient key for the current client IP address.
 *
 * @return string
 */
function fresh_get_registration_rate_key(): string {
	$ip = isset( $_SERVER['REMOTE_ADDR'] ) ? sanitize_text_field( wp_unslash( $_SERVER['REMOTE_ADDR'] ) ) : 'unknown';

	return 'fresh_reg_rate_' . md5( $ip );
}

/**
 * Handles AJAX POST submissions for action "fresh_submit_registration".
 */
function fresh_handle_registration_ajax(): void {
	$messages = fresh_get_registration_messages();

	if ( ! check_ajax_referer( 'fresh_registration', 'nonce', false ) ) {
		wp_send_json_error(
			array(
				'message' => $messages['submit_error'],
			),
			403
		);
	}

	// phpcs:disable WordPress.Security.NonceVerification.Missing -- Verified immediately above via check_ajax_referer().
	$honeypot = isset( $_POST['website'] ) ? trim( (string) wp_unslash( $_POST['website'] ) ) : '';
	if ( '' !== $honeypot ) {
		wp_send_json_error(
			array(
				'message' => $messages['submit_error'],
			),
			400
		);
	}

	$rate_key = fresh_get_registration_rate_key();
	if ( get_transient( $rate_key ) ) {
		wp_send_json_error(
			array(
				'message' => $messages['rate_limited'],
			),
			429
		);
	}

	$raw_form_type = isset( $_POST['form_type'] ) ? sanitize_key( wp_unslash( $_POST['form_type'] ) ) : 'wizard';
	$form_type     = ( 'quick' === $raw_form_type ) ? 'quick' : 'wizard';

	$allowed_keys = array(
		'training_title',
		'participant_count',
		'company_name',
		'full_name',
		'email',
		'phone',
		'message',
		'training_slug',
	);

	$raw_input = array();
	foreach ( $allowed_keys as $key ) {
		if ( isset( $_POST[ $key ] ) ) {
			$raw_input[ $key ] = (string) wp_unslash( $_POST[ $key ] );
		}
	}
	// phpcs:enable WordPress.Security.NonceVerification.Missing

	$validator = new Fresh_Registration_Validator();
	$result    = $validator->validate_and_sanitize( $raw_input, $form_type );

	if ( ! $result['valid'] ) {
		wp_send_json_error(
			array(
				'errors' => $result['errors'],
			),
			422
		);
	}

	$reference = fresh_get_registration_storage()->save( $result['data'] );
	set_transient( $rate_key, time(), 30 );

	$success_message = ( 'quick' === $form_type )
		? $messages['quick_success']
		: $messages['wizard_success'];

	wp_send_json_success(
		array(
			'message'   => $success_message,
			'reference' => $reference,
		),
		200
	);
}
add_action( 'wp_ajax_fresh_submit_registration', 'fresh_handle_registration_ajax' );
add_action( 'wp_ajax_nopriv_fresh_submit_registration', 'fresh_handle_registration_ajax' );
