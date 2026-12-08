<?php
/**
 * Server-side registration sanitizer and validator driven by inc/registration/steps.php.
 *
 * @package Fresh_Consultant
 */

defined( 'ABSPATH' ) || exit;

/**
 * Sanitizes and validates wizard and quick-form registration payloads.
 */
class Fresh_Registration_Validator {
	/**
	 * Validates and sanitizes raw POST input for a given form type.
	 *
	 * @param array<string, mixed> $raw_input Raw unslashed input map.
	 * @param string               $form_type Either 'wizard' or 'quick'.
	 * @return array{valid: bool, data: array<string, mixed>, errors: array<string, string>}
	 */
	public function validate_and_sanitize( array $raw_input, string $form_type = 'wizard' ): array {
		$fields   = $this->get_fields_for_type( $form_type );
		$messages = fresh_get_registration_messages();
		$data     = array(
			'form_type'     => ( 'quick' === $form_type ) ? 'quick' : 'wizard',
			'training_slug' => isset( $raw_input['training_slug'] ) ? sanitize_title( (string) $raw_input['training_slug'] ) : '',
		);
		$errors   = array();

		foreach ( $fields as $field ) {
			$name      = (string) ( $field['name'] ?? '' );
			$raw_value = isset( $raw_input[ $name ] ) ? (string) $raw_input[ $name ] : '';
			$sanitized = $this->sanitize_for_validation( $raw_value, $field );
			$error     = $this->validate_field( $field, $sanitized, $messages );

			if ( '' !== $error ) {
				$errors[ $name ] = $error;
				continue;
			}

			$rules = is_array( $field['rules'] ?? null ) ? $field['rules'] : array();
			if ( in_array( 'positive_int', $rules, true ) ) {
				$data[ $name ] = '' !== $sanitized ? absint( $sanitized ) : null;
			} else {
				$data[ $name ] = $sanitized;
			}
		}

		return array(
			'valid'  => empty( $errors ),
			'data'   => $data,
			'errors' => $errors,
		);
	}

	/**
	 * Resolves the whitelisted field list for the requested form type.
	 *
	 * @param string $form_type Either 'wizard' or 'quick'.
	 * @return array<int, array<string, mixed>>
	 */
	private function get_fields_for_type( string $form_type ): array {
		if ( 'quick' === $form_type ) {
			return fresh_get_quick_form_fields();
		}

		$fields = array();
		foreach ( fresh_get_registration_steps() as $step ) {
			foreach ( $step['fields'] as $field ) {
				$fields[] = $field;
			}
		}

		return $fields;
	}

	/**
	 * Applies type-appropriate WordPress sanitization prior to rule validation.
	 *
	 * @param string               $raw_value Raw input string.
	 * @param array<string, mixed> $field     Field definition from steps.php.
	 * @return string
	 */
	private function sanitize_for_validation( string $raw_value, array $field ): string {
		$type = (string) ( $field['type'] ?? 'text' );

		if ( 'email' === $type ) {
			return trim( sanitize_email( $raw_value ) );
		}

		if ( 'textarea' === $type ) {
			return trim( sanitize_textarea_field( $raw_value ) );
		}

		return trim( sanitize_text_field( $raw_value ) );
	}

	/**
	 * Validates a single sanitized value against the rules defined in steps.php.
	 *
	 * @param array<string, mixed>  $field    Field definition.
	 * @param string                $value    Sanitized string value.
	 * @param array<string, string> $messages Validation message templates.
	 * @return string Empty string when valid, or localized error message.
	 */
	private function validate_field( array $field, string $value, array $messages ): string {
		$label      = (string) ( $field['label'] ?? $field['name'] ?? '' );
		$rules      = is_array( $field['rules'] ?? null ) ? $field['rules'] : array();
		$required   = ! empty( $field['required'] ) || in_array( 'required', $rules, true );
		$max_length = (int) ( $field['max_length'] ?? 0 );

		if ( $required && '' === $value ) {
			return sprintf( $messages['required'] ?? '%s wajib diisi.', $label );
		}

		if ( '' === $value ) {
			return '';
		}

		$length = function_exists( 'mb_strlen' ) ? mb_strlen( $value ) : strlen( $value );
		if ( $max_length > 0 && $length > $max_length ) {
			return sprintf( $messages['max_length'] ?? '%s terlalu panjang.', $label );
		}

		if ( in_array( 'positive_int', $rules, true ) && 1 !== preg_match( '/^[1-9]\d*$/', $value ) ) {
			return $messages['positive_int'] ?? 'Jumlah peserta harus berupa angka.';
		}

		if ( in_array( 'email', $rules, true ) && ! is_email( $value ) ) {
			return $messages['email'] ?? 'Format email tidak valid.';
		}

		if ( in_array( 'phone', $rules, true ) ) {
			$valid_chars = 1 === preg_match( '/^\+?[\d\s-]+$/', $value );
			$digits      = preg_replace( '/\D+/', '', $value );
			$digit_count = strlen( (string) $digits );

			if ( ! $valid_chars || $digit_count < 8 || $digit_count > 15 ) {
				return $messages['phone'] ?? 'Nomor HP tidak valid.';
			}
		}

		return '';
	}
}
