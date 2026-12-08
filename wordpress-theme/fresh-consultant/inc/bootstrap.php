<?php
/**
 * Theme bootstrapper.
 *
 * Loads active theme modules in order and conditionally loads integration
 * modules when configured to use WordPress storage/data sources.
 *
 * @package Fresh_Consultant
 */

defined( 'ABSPATH' ) || exit;

$fresh_modules = array(
	'/inc/config.php',
	'/inc/setup/theme-setup.php',
	'/inc/setup/assets.php',
	'/inc/setup/activation.php',
	'/inc/helpers/icons.php',
	'/inc/helpers/formatters.php',
	'/inc/helpers/template-functions.php',
	'/inc/data/class-training.php',
	'/inc/data/interface-training-repository.php',
	'/inc/data/mock/trainings.php',
	'/inc/data/class-mock-training-repository.php',
	'/inc/data/site-info.php',
	'/inc/data/factory.php',
	'/inc/registration/steps.php',
	'/inc/registration/interface-registration-storage.php',
	'/inc/registration/class-null-registration-storage.php',
	'/inc/registration/class-registration-validator.php',
	'/inc/registration/ajax-handler.php',
);

foreach ( $fresh_modules as $fresh_module ) {
	$fresh_module_path = get_template_directory() . $fresh_module;
	if ( file_exists( $fresh_module_path ) ) {
		require_once $fresh_module_path;
	}
}

if ( defined( 'FRESH_DATA_SOURCE' ) && 'mock' === FRESH_DATA_SOURCE ) {
	$fresh_mock_route = get_template_directory() . '/inc/routing/training-detail-route.php';
	if ( file_exists( $fresh_mock_route ) ) {
		require_once $fresh_mock_route;
	}
}

$fresh_integration_modules = array();

if ( defined( 'FRESH_DATA_SOURCE' ) && 'wordpress' === FRESH_DATA_SOURCE ) {
	$fresh_integration_modules = array_merge(
		$fresh_integration_modules,
		array(
			'/inc/integration/post-types.php',
			'/inc/integration/meta-fields.php',
			'/inc/integration/class-wp-training-repository.php',
		)
	);
}

if ( defined( 'FRESH_REGISTRATION_STORAGE' ) && 'wordpress' === FRESH_REGISTRATION_STORAGE ) {
	$fresh_integration_modules = array_merge(
		$fresh_integration_modules,
		array(
			'/inc/integration/post-types.php',
			'/inc/integration/class-wp-registration-storage.php',
			'/inc/integration/admin-menu.php',
		)
	);
}

foreach ( array_unique( $fresh_integration_modules ) as $fresh_integration_module ) {
	$fresh_integration_path = get_template_directory() . $fresh_integration_module;
	if ( file_exists( $fresh_integration_path ) ) {
		require_once $fresh_integration_path;
	}
}
