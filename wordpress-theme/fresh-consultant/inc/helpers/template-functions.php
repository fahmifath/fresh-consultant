<?php
/**
 * Template URL, query state, and pagination helper functions.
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
 * Builds the registration page URL with an optional preselected training slug.
 *
 * @param string $training_slug Optional training slug for prefilling the registration form.
 * @return string
 */
function fresh_get_registration_url( string $training_slug = '' ): string {
	$url = home_url( user_trailingslashit( 'registration' ) );

	if ( '' !== $training_slug ) {
		$url = add_query_arg( 'training', $training_slug, $url );
	}

	return $url;
}

/**
 * Reads, sanitizes, and whitelists catalog GET parameters against repository filter options.
 *
 * @param Fresh_Training_Repository $repository Training repository instance.
 * @return array{
 *     q: string,
 *     category: string,
 *     delivery_method: string,
 *     certification_type: string,
 *     location: string,
 *     sort: string,
 *     certified_page: int,
 *     non_certified_page: int
 * }
 */
function fresh_get_catalog_query_state( Fresh_Training_Repository $repository ): array {
	$options = $repository->get_filter_options();

	// phpcs:disable WordPress.Security.NonceVerification.Recommended -- Public read-only catalog filters.
	$raw_q        = isset( $_GET['q'] ) ? sanitize_text_field( wp_unslash( $_GET['q'] ) ) : '';
	$raw_category = isset( $_GET['category'] ) ? sanitize_text_field( wp_unslash( $_GET['category'] ) ) : '';
	$raw_method   = isset( $_GET['delivery_method'] ) ? sanitize_text_field( wp_unslash( $_GET['delivery_method'] ) ) : '';
	$raw_cert     = isset( $_GET['certification_type'] ) ? sanitize_text_field( wp_unslash( $_GET['certification_type'] ) ) : '';
	$raw_location = isset( $_GET['location'] ) ? sanitize_text_field( wp_unslash( $_GET['location'] ) ) : '';
	$raw_sort     = isset( $_GET['sort'] ) ? sanitize_text_field( wp_unslash( $_GET['sort'] ) ) : '';
	$cert_page    = isset( $_GET['certified_page'] ) ? absint( $_GET['certified_page'] ) : 1;
	$non_page     = isset( $_GET['non_certified_page'] ) ? absint( $_GET['non_certified_page'] ) : 1;
	// phpcs:enable WordPress.Security.NonceVerification.Recommended

	$q = function_exists( 'mb_substr' ) ? mb_substr( trim( $raw_q ), 0, 150 ) : substr( trim( $raw_q ), 0, 150 );

	$categories       = is_array( $options['categories'] ?? null ) ? $options['categories'] : array();
	$delivery_methods = is_array( $options['delivery_methods'] ?? null ) ? array_keys( $options['delivery_methods'] ) : array();
	$cert_types       = is_array( $options['certification_types'] ?? null ) ? array_keys( $options['certification_types'] ) : array();
	$locations        = is_array( $options['locations'] ?? null ) ? $options['locations'] : array();
	$allowed_sorts    = array( 'latest', 'title' );

	return array(
		'q'                  => $q,
		'category'           => in_array( $raw_category, $categories, true ) ? $raw_category : '',
		'delivery_method'    => in_array( $raw_method, $delivery_methods, true ) ? $raw_method : '',
		'certification_type' => in_array( $raw_cert, $cert_types, true ) ? $raw_cert : '',
		'location'           => in_array( $raw_location, $locations, true ) ? $raw_location : '',
		'sort'               => in_array( $raw_sort, $allowed_sorts, true ) ? $raw_sort : '',
		'certified_page'     => max( 1, $cert_page ),
		'non_certified_page' => max( 1, $non_page ),
	);
}

/**
 * Extracts active filter parameters suitable for preserving across URLs.
 *
 * @param array $state Catalog query state from fresh_get_catalog_query_state().
 * @return array<string, string>
 */
function fresh_get_active_filter_params( array $state ): array {
	$filter_keys = array( 'q', 'category', 'delivery_method', 'certification_type', 'location', 'sort' );
	$params      = array();

	foreach ( $filter_keys as $key ) {
		if ( ! empty( $state[ $key ] ) ) {
			$params[ $key ] = (string) $state[ $key ];
		}
	}

	return $params;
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

/**
 * Builds standardized pagination template arguments for a catalog section while preserving
 * all active filters and the sibling section's active page parameter.
 *
 * @param string $param        Page query parameter name ('certified_page'|'non_certified_page').
 * @param int    $total_items  Total matching items in this section.
 * @param int    $current_page Active 1-based page for this section.
 * @param int    $per_page     Items displayed per page.
 * @param string $anchor       Section anchor ID without leading #.
 * @param array  $state        Full catalog query state.
 * @return array
 */
function fresh_get_section_pagination_args(
	string $param,
	int $total_items,
	int $current_page,
	int $per_page,
	string $anchor,
	array $state
): array {
	$per_page     = max( 1, $per_page );
	$total_pages  = max( 1, (int) ceil( $total_items / $per_page ) );
	$current_page = max( 1, min( $total_pages, $current_page ) );
	$query_args   = fresh_get_active_filter_params( $state );

	$other_param = ( 'certified_page' === $param ) ? 'non_certified_page' : 'certified_page';
	$other_page  = (int) ( $state[ $other_param ] ?? 1 );
	if ( $other_page > 1 ) {
		$query_args[ $other_param ] = (string) $other_page;
	}

	return array(
		'param'        => $param,
		'total_pages'  => $total_pages,
		'current_page' => $current_page,
		'anchor'       => $anchor,
		'query_args'   => $query_args,
	);
}
