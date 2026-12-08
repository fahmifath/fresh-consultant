<?php
/**
 * Registration storage contract.
 *
 * @package Fresh_Consultant
 */

defined( 'ABSPATH' ) || exit;

/**
 * Defines persistence operations for validated registration submissions.
 */
interface Fresh_Registration_Storage {
	/**
	 * Saves sanitized registration data and returns a unique reference code.
	 *
	 * @param array<string, mixed> $data Validated and sanitized submission payload.
	 * @return string Reference code (e.g. "REG-XXXXXXXX").
	 */
	public function save( array $data ): string;
}
