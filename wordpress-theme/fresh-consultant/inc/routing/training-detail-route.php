<?php
/**
 * Temporary mock-mode routing for the training detail page (/trainings/{slug}/).
 *
 * This file is only loaded while FRESH_DATA_SOURCE === 'mock' and should be
 * removed once the native 'training' custom post type is active.
 *
 * @package Fresh_Consultant
 */

defined( 'ABSPATH' ) || exit;

/**
 * Registers the rewrite rule mapping /trainings/{slug}/ to the fresh_training query var.
 */
function fresh_register_training_rewrite(): void {
	add_rewrite_rule(
		'^trainings/([^/]+)/?$',
		'index.php?fresh_training=$matches[1]',
		'top'
	);
}
add_action( 'init', 'fresh_register_training_rewrite' );

/**
 * Registers the fresh_training public query variable.
 *
 * @param string[] $vars Existing query vars.
 * @return string[]
 */
function fresh_register_training_query_vars( array $vars ): array {
	$vars[] = 'fresh_training';
	return $vars;
}
add_filter( 'query_vars', 'fresh_register_training_query_vars' );

/**
 * Routes valid /trainings/{slug}/ requests to single-training.php and unknown slugs to 404.
 *
 * @param string $template Resolved WordPress template path.
 * @return string
 */
function fresh_training_detail_template( string $template ): string {
	$slug = (string) get_query_var( 'fresh_training', '' );
	if ( '' === $slug ) {
		return $template;
	}

	$training = fresh_get_training_repository()->find_by_slug( sanitize_title( $slug ) );

	if ( $training instanceof Fresh_Training ) {
		global $wp_query;
		$wp_query->is_404 = false;
		status_header( 200 );

		$detail_template = locate_template( 'single-training.php' );
		if ( '' !== $detail_template ) {
			return $detail_template;
		}
		return get_theme_file_path( 'single-training.php' );
	}

	global $wp_query;
	$wp_query->set_404();
	status_header( 404 );
	nocache_headers();

	$not_found_template = get_404_template();
	if ( '' !== $not_found_template ) {
		return $not_found_template;
	}

	return get_theme_file_path( '404.php' );
}
add_filter( 'template_include', 'fresh_training_detail_template' );

/**
 * Sets the document title to the matched training title in mock routing mode.
 *
 * @param array $parts Document title parts.
 * @return array
 */
function fresh_training_detail_document_title( array $parts ): array {
	$slug = (string) get_query_var( 'fresh_training', '' );
	if ( '' === $slug ) {
		return $parts;
	}

	$training = fresh_get_training_repository()->find_by_slug( sanitize_title( $slug ) );
	if ( $training instanceof Fresh_Training ) {
		$parts['title'] = $training->title;
	}

	return $parts;
}
add_filter( 'document_title_parts', 'fresh_training_detail_document_title' );
