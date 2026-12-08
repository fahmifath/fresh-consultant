<?php
/**
 * Data source and registration storage factory functions.
 *
 * @package Fresh_Consultant
 */

defined( 'ABSPATH' ) || exit;

/**
 * Returns the active training repository singleton according to FRESH_DATA_SOURCE.
 *
 * @return Fresh_Training_Repository
 */
function fresh_get_training_repository(): Fresh_Training_Repository {
	static $repository = null;

	if ( null !== $repository ) {
		return $repository;
	}

	$source = defined( 'FRESH_DATA_SOURCE' ) ? FRESH_DATA_SOURCE : 'mock';

	if ( 'wordpress' === $source && class_exists( 'Fresh_WP_Training_Repository' ) ) {
		$repository = new Fresh_WP_Training_Repository();
		return $repository;
	}

	if ( 'mock' !== $source && 'wordpress' !== $source ) {
		_doing_it_wrong(
			__FUNCTION__,
			sprintf(
				/* translators: %s: Invalid FRESH_DATA_SOURCE value. */
				esc_html__( 'Unknown FRESH_DATA_SOURCE value "%s". Falling back to mock repository.', 'fresh-consultant' ),
				esc_html( (string) $source )
			),
			esc_html( FRESH_VERSION )
		);
	}

	$repository = new Fresh_Mock_Training_Repository();

	return $repository;
}

/**
 * Returns the active registration storage singleton according to FRESH_REGISTRATION_STORAGE.
 *
 * @return Fresh_Registration_Storage
 */
function fresh_get_registration_storage(): Fresh_Registration_Storage {
	static $instance = null;

	if ( null !== $instance ) {
		return $instance;
	}

	$storage = defined( 'FRESH_REGISTRATION_STORAGE' ) ? FRESH_REGISTRATION_STORAGE : 'null';

	if ( 'wordpress' === $storage && class_exists( 'Fresh_WP_Registration_Storage' ) ) {
		$instance = new Fresh_WP_Registration_Storage();
		return $instance;
	}

	if ( 'null' !== $storage && 'wordpress' !== $storage ) {
		_doing_it_wrong(
			__FUNCTION__,
			sprintf(
				/* translators: %s: Invalid FRESH_REGISTRATION_STORAGE value. */
				esc_html__( 'Unknown FRESH_REGISTRATION_STORAGE value "%s". Falling back to null storage.', 'fresh-consultant' ),
				esc_html( (string) $storage )
			),
			esc_html( FRESH_VERSION )
		);
	}

	$instance = new Fresh_Null_Registration_Storage();

	return $instance;
}
