<?php
/**
 * Null registration storage implementation (accepts submissions without persisting).
 *
 * @package Fresh_Consultant
 */

defined( 'ABSPATH' ) || exit;

/**
 * Accepts validated registrations and returns a generated reference code without database writes.
 */
class Fresh_Null_Registration_Storage implements Fresh_Registration_Storage {
	/**
	 * Generates a random reference code without storing the payload.
	 *
	 * @param array<string, mixed> $data Validated registration payload.
	 * @return string
	 */
	public function save( array $data ): string {
		try {
			$token = strtoupper( bin2hex( random_bytes( 4 ) ) );
		} catch ( Exception $exception ) {
			$token = strtoupper( substr( md5( wp_json_encode( $data ) . microtime( true ) ), 0, 8 ) );
		}

		return 'REG-' . $token;
	}
}
