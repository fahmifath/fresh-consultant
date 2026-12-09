<?php
/**
 * Integration stub for WordPress-backed Fresh_Registration_Storage.
 *
 * NOT LOADED in default mock configuration.
 *
 * @package Fresh_Consultant
 */

defined( 'ABSPATH' ) || exit;

/**
 * WordPress persistence stub for validated registration submissions.
 *
 * Planned storage options:
 * - Private 'registration' CPT (wp_insert_post + post meta per field), or
 * - Custom table {prefix}fresh_registrations via dbDelta.
 * Trigger admin notification email after persistence succeeds without failing
 * the JSON response if wp_mail() fails.
 */
class Fresh_WP_Registration_Storage implements Fresh_Registration_Storage {
	/**
	 * Persists sanitized registration payload in WordPress and returns a reference code.
	 *
	 * @param array<string, mixed> $data Validated and sanitized registration data.
	 * @return string
	 * @throws LogicException Until WordPress storage is implemented.
	 */
	public function save( array $data ): string {
		throw new LogicException( 'Not implemented' );
	}
}
