<?php
/**
 * Theme activation setup.
 *
 * Ensures required pages exist, configures the static front page, and flushes
 * rewrite rules idempotently upon theme switch.
 *
 * @package Fresh_Consultant
 */

defined( 'ABSPATH' ) || exit;

/**
 * Finds an existing page by slug or inserts a new published page.
 *
 * @param string $title Page title.
 * @param string $slug  Page slug.
 * @return int Page ID, or 0 on failure.
 */
function fresh_ensure_page_exists( string $title, string $slug ): int {
	$existing = get_page_by_path( $slug, OBJECT, 'page' );

	if ( $existing instanceof WP_Post && 'trash' !== $existing->post_status ) {
		return (int) $existing->ID;
	}

	$page_id = wp_insert_post(
		array(
			'post_title'   => $title,
			'post_name'    => $slug,
			'post_status'  => 'publish',
			'post_type'    => 'page',
			'post_content' => '',
		),
		true
	);

	if ( is_wp_error( $page_id ) ) {
		return 0;
	}

	return (int) $page_id;
}

/**
 * Creates required pages, sets front page, and flushes rewrite rules once.
 */
function fresh_activate_theme(): void {
	$home_id = fresh_ensure_page_exists( 'Home', 'home' );
	fresh_ensure_page_exists( 'Registration', 'registration' );

	if ( $home_id > 0 ) {
		update_option( 'show_on_front', 'page' );
		update_option( 'page_on_front', $home_id );
	}

	if ( function_exists( 'fresh_register_training_rewrite' ) ) {
		fresh_register_training_rewrite();
	}

	flush_rewrite_rules();
}
add_action( 'after_switch_theme', 'fresh_activate_theme' );
