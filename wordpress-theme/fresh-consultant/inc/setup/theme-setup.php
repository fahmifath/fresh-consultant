<?php
/**
 * Theme setup and WordPress feature registration.
 *
 * @package Fresh_Consultant
 */

defined( 'ABSPATH' ) || exit;

/**
 * Registers theme supports, navigation menus, and image sizes.
 */
function fresh_theme_setup(): void {
	add_theme_support( 'title-tag' );
	add_theme_support( 'post-thumbnails' );
	add_theme_support(
		'html5',
		array(
			'search-form',
			'gallery',
			'caption',
			'script',
			'style',
		)
	);
	add_theme_support(
		'custom-logo',
		array(
			'height'      => 65,
			'width'       => 127,
			'flex-height' => true,
			'flex-width'  => true,
		)
	);

	register_nav_menus(
		array(
			'primary' => __( 'Menu Utama', 'fresh-consultant' ),
		)
	);

	add_image_size( 'fresh-card-thumb', 104, 114, true );
	add_image_size( 'fresh-hero-detail', 493, 362, true );
}
add_action( 'after_setup_theme', 'fresh_theme_setup' );
