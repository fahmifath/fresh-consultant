<?php
/**
 * Integration stub for training post meta keys and admin meta boxes.
 *
 * NOT LOADED in default mock configuration.
 *
 * @package Fresh_Consultant
 */

defined( 'ABSPATH' ) || exit;

define( 'FRESH_META_HERO_IMAGE_ID', 'hero_image_id' );
define( 'FRESH_META_DELIVERY_METHOD', 'delivery_method' );
define( 'FRESH_META_LOCATION', 'location' );
define( 'FRESH_META_START_DATE', 'start_date' );
define( 'FRESH_META_END_DATE', 'end_date' );
define( 'FRESH_META_CERTIFICATION_NOTE', 'certification_note' );
define( 'FRESH_META_MODULES', 'modules' );
define( 'FRESH_META_REQUIREMENTS', 'requirements' );
define( 'FRESH_META_FACILITIES', 'facilities' );
define( 'FRESH_META_TRAINING_METHODS', 'training_methods' );
define( 'FRESH_META_SCHEDULES', 'schedules' );

/**
 * Returns the canonical list of meta keys mapped to Fresh_Training properties.
 *
 * @return string[]
 */
function fresh_get_training_meta_keys(): array {
	return array(
		FRESH_META_HERO_IMAGE_ID,
		FRESH_META_DELIVERY_METHOD,
		FRESH_META_LOCATION,
		FRESH_META_START_DATE,
		FRESH_META_END_DATE,
		FRESH_META_CERTIFICATION_NOTE,
		FRESH_META_MODULES,
		FRESH_META_REQUIREMENTS,
		FRESH_META_FACILITIES,
		FRESH_META_TRAINING_METHODS,
		FRESH_META_SCHEDULES,
	);
}

/**
 * Registers meta boxes for the 'training' custom post type.
 *
 * @todo Hook to 'add_meta_boxes' when WordPress data source is implemented.
 */
function fresh_register_training_meta_boxes(): void {
	add_meta_box(
		'fresh_training_details',
		__( 'Detail Pelatihan', 'fresh-consultant' ),
		'fresh_render_training_meta_box',
		'training',
		'normal',
		'high'
	);
}

/**
 * Renders the training meta box form with a nonce field.
 *
 * @param WP_Post $post Current post object.
 */
function fresh_render_training_meta_box( WP_Post $post ): void {
	wp_nonce_field( 'fresh_save_training_meta', 'fresh_training_meta_nonce' );
	// TODO: Render form inputs for each key in fresh_get_training_meta_keys().
}

/**
 * Validates nonce and user capability before persisting training meta values.
 *
 * @todo Hook to 'save_post_training' when WordPress data source is implemented.
 *
 * @param int $post_id Saved post ID.
 */
function fresh_save_training_meta_box( int $post_id ): void {
	if ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) {
		return;
	}

	if ( ! isset( $_POST['fresh_training_meta_nonce'] ) ) {
		return;
	}

	$nonce = sanitize_text_field( wp_unslash( $_POST['fresh_training_meta_nonce'] ) );
	if ( ! wp_verify_nonce( $nonce, 'fresh_save_training_meta' ) ) {
		return;
	}

	if ( ! current_user_can( 'edit_post', $post_id ) ) {
		return;
	}

	// TODO: Sanitize and update post meta for each key in fresh_get_training_meta_keys().
}
