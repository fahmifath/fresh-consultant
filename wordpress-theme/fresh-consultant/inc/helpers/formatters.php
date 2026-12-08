<?php
/**
 * Date and delivery method formatting helpers.
 *
 * @package Fresh_Consultant
 */

defined( 'ABSPATH' ) || exit;

/**
 * Returns the Indonesian month name for a 1-based month number.
 *
 * @param int $month Month number (1-12).
 * @return string
 */
function fresh_get_indonesian_month( int $month ): string {
	$months = array(
		1  => __( 'Januari', 'fresh-consultant' ),
		2  => __( 'Februari', 'fresh-consultant' ),
		3  => __( 'Maret', 'fresh-consultant' ),
		4  => __( 'April', 'fresh-consultant' ),
		5  => __( 'Mei', 'fresh-consultant' ),
		6  => __( 'Juni', 'fresh-consultant' ),
		7  => __( 'Juli', 'fresh-consultant' ),
		8  => __( 'Agustus', 'fresh-consultant' ),
		9  => __( 'September', 'fresh-consultant' ),
		10 => __( 'Oktober', 'fresh-consultant' ),
		11 => __( 'November', 'fresh-consultant' ),
		12 => __( 'Desember', 'fresh-consultant' ),
	);

	return $months[ $month ] ?? '';
}

/**
 * Formats a Y-m-d date string into Indonesian display format (e.g. "12 September 2026").
 *
 * @param string $ymd Date in Y-m-d format.
 * @return string
 */
function fresh_format_date( string $ymd ): string {
	$date = DateTimeImmutable::createFromFormat( '!Y-m-d', trim( $ymd ) );
	if ( ! $date ) {
		return $ymd;
	}

	$day   = (int) $date->format( 'j' );
	$month = fresh_get_indonesian_month( (int) $date->format( 'n' ) );
	$year  = $date->format( 'Y' );

	return sprintf( '%d %s %s', $day, $month, $year );
}

/**
 * Formats a start and end Y-m-d date pair into a compact Indonesian date range.
 *
 * @param string $start_ymd Start date in Y-m-d format.
 * @param string $end_ymd   End date in Y-m-d format.
 * @return string
 */
function fresh_format_date_range( string $start_ymd, string $end_ymd ): string {
	$start = DateTimeImmutable::createFromFormat( '!Y-m-d', trim( $start_ymd ) );
	if ( ! $start ) {
		return $start_ymd;
	}

	if ( '' === trim( $end_ymd ) ) {
		return fresh_format_date( $start_ymd );
	}

	$end = DateTimeImmutable::createFromFormat( '!Y-m-d', trim( $end_ymd ) );
	if ( ! $end || $start->format( 'Y-m-d' ) === $end->format( 'Y-m-d' ) ) {
		return fresh_format_date( $start_ymd );
	}

	$start_day   = (int) $start->format( 'j' );
	$start_month = fresh_get_indonesian_month( (int) $start->format( 'n' ) );
	$start_year  = $start->format( 'Y' );

	$end_day   = (int) $end->format( 'j' );
	$end_month = fresh_get_indonesian_month( (int) $end->format( 'n' ) );
	$end_year  = $end->format( 'Y' );

	if ( $start_year === $end_year && $start->format( 'n' ) === $end->format( 'n' ) ) {
		return sprintf( '%d - %d %s %s', $start_day, $end_day, $end_month, $end_year );
	}

	if ( $start_year === $end_year ) {
		return sprintf( '%d %s - %d %s %s', $start_day, $start_month, $end_day, $end_month, $end_year );
	}

	return sprintf( '%d %s %s - %d %s %s', $start_day, $start_month, $start_year, $end_day, $end_month, $end_year );
}

/**
 * Returns the short card badge label for a delivery method key.
 *
 * @param string $method Delivery method key ('online', 'offline', 'hybrid').
 * @return string
 */
function fresh_get_delivery_method_badge( string $method ): string {
	$labels = array(
		'online'  => __( 'Online', 'fresh-consultant' ),
		'offline' => __( 'Offline', 'fresh-consultant' ),
		'hybrid'  => __( 'Hybrid', 'fresh-consultant' ),
	);

	return $labels[ $method ] ?? __( 'Online', 'fresh-consultant' );
}

/**
 * Returns the descriptive label for a delivery method key (used in detail meta bar).
 *
 * @param string $method Delivery method key ('online', 'offline', 'hybrid').
 * @return string
 */
function fresh_get_delivery_method_label( string $method ): string {
	$labels = array(
		'online'  => __( 'Online', 'fresh-consultant' ),
		'offline' => __( 'Tatap Muka (Offline)', 'fresh-consultant' ),
		'hybrid'  => __( 'Hybrid (Online & Offline)', 'fresh-consultant' ),
	);

	return $labels[ $method ] ?? __( 'Online', 'fresh-consultant' );
}
