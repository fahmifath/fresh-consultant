<?php
/**
 * Integration stub for WordPress custom post types and taxonomies.
 *
 * NOT LOADED in default mock configuration. Hook into 'init' only after
 * implementing the WordPress data source.
 *
 * @package Fresh_Consultant
 */

defined( 'ABSPATH' ) || exit;

/**
 * Registers the 'training' and private 'registration' custom post types and taxonomies.
 *
 * @todo Hook to 'init' when FRESH_DATA_SOURCE or FRESH_REGISTRATION_STORAGE is 'wordpress'.
 */
function fresh_register_post_types(): void {
	// TODO: Register 'training' CPT and taxonomies when migrating from mock data.
	register_post_type(
		'training',
		array(
			'labels'       => array(
				'name'          => __( 'Pelatihan', 'fresh-consultant' ),
				'singular_name' => __( 'Pelatihan', 'fresh-consultant' ),
			),
			'public'       => true,
			'has_archive'  => false,
			'rewrite'      => array(
				'slug'       => 'trainings',
				'with_front' => false,
			),
			'supports'     => array( 'title', 'editor', 'thumbnail' ),
			'show_in_rest' => true,
			'menu_icon'    => 'dashicons-welcome-learn-more',
		)
	);

	register_taxonomy(
		'training_category',
		array( 'training' ),
		array(
			'labels'       => array(
				'name'          => __( 'Kategori Pelatihan', 'fresh-consultant' ),
				'singular_name' => __( 'Kategori Pelatihan', 'fresh-consultant' ),
			),
			'public'       => true,
			'hierarchical' => true,
			'show_in_rest' => true,
		)
	);

	register_taxonomy(
		'training_certification',
		array( 'training' ),
		array(
			'labels'       => array(
				'name'          => __( 'Jenis Sertifikasi', 'fresh-consultant' ),
				'singular_name' => __( 'Jenis Sertifikasi', 'fresh-consultant' ),
			),
			'public'       => true,
			'hierarchical' => true,
			'show_in_rest' => true,
		)
	);

	// TODO: Register private 'registration' CPT if CPT storage option is chosen.
	register_post_type(
		'registration',
		array(
			'labels'          => array(
				'name'          => __( 'Pendaftaran', 'fresh-consultant' ),
				'singular_name' => __( 'Pendaftaran', 'fresh-consultant' ),
			),
			'public'          => false,
			'show_ui'         => true,
			'supports'        => array( 'title' ),
			'capability_type' => 'post',
			'menu_icon'       => 'dashicons-clipboard',
		)
	);
}
