<?php
/**
 * Theme configuration constants.
 *
 * Constants may be overridden in wp-config.php before the theme loads.
 *
 * @package Fresh_Consultant
 */

defined( 'ABSPATH' ) || exit;

if ( ! defined( 'FRESH_VERSION' ) ) {
	define( 'FRESH_VERSION', '1.0.0' );
}

if ( ! defined( 'FRESH_DATA_SOURCE' ) ) {
	define( 'FRESH_DATA_SOURCE', 'mock' );
}

if ( ! defined( 'FRESH_REGISTRATION_STORAGE' ) ) {
	define( 'FRESH_REGISTRATION_STORAGE', 'null' );
}
