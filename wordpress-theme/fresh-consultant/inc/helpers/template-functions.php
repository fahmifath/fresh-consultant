<?php
/**
 * Template URL and pagination helper functions.
 *
 * @package Fresh_Consultant
 */

defined( 'ABSPATH' ) || exit;

/**
 * Builds the canonical URL for a single training detail page.
 *
 * @param string $slug Training slug.
 * @return string
 */
function fresh_get_training_url( string $slug ): string {
	return home_url( user_trailingslashit( 'trainings/' . rawurlencode( $slug ) ) );
}

/**
 * Builds a catalog URL preserving active query arguments and appending an optional anchor.
 *
 * @param array  $overrides Query parameters to override or add.
 * @param string $anchor    Optional fragment identifier (with or without leading #).
 * @return string
 */
function fresh_build_catalog_url( array $overrides = array(), string $anchor = '' ): string {
	$allowed_keys = array(
		'q',
		'category',
		'delivery_method',
		'certification_type',
		'location',
		'sort',
		'certified_page',
		'non_certified_page',
	);

	$params = array();
	foreach ( $allowed_keys as $key ) {
		if ( isset( $overrides[ $key ] ) ) {
			$value = (string) $overrides[ $key ];
			if ( '' !== $value && '0' !== $value ) {
				$params[ $key ] = $value;
			}
		}
	}

	$url = home_url( '/' );
	if ( ! empty( $params ) ) {
		$url = add_query_arg( $params, $url );
	}

	if ( '' !== $anchor ) {
		$url .= '#' . ltrim( $anchor, '#' );
	}

	return $url;
}
