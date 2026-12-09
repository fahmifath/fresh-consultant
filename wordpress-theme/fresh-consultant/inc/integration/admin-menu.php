<?php
/**
 * Integration stub for WordPress admin registration listing columns and menu.
 *
 * NOT LOADED in default mock configuration.
 *
 * @package Fresh_Consultant
 */

defined( 'ABSPATH' ) || exit;

/**
 * Registers the admin submenu page for viewing submitted registrations.
 *
 * @todo Hook to 'admin_menu' when FRESH_REGISTRATION_STORAGE is 'wordpress'.
 */
function fresh_register_registration_admin_menu(): void {
	add_menu_page(
		__( 'Pendaftaran Pelatihan', 'fresh-consultant' ),
		__( 'Pendaftaran', 'fresh-consultant' ),
		'manage_options',
		'fresh-registrations',
		'fresh_render_registration_admin_page',
		'dashicons-clipboard',
		26
	);
}

/**
 * Customizes admin list table columns for the private 'registration' CPT.
 *
 * @todo Hook to 'manage_registration_posts_columns'.
 *
 * @param array<string, string> $columns Default columns.
 * @return array<string, string>
 */
function fresh_registration_admin_columns( array $columns ): array {
	return array(
		'cb'           => $columns['cb'] ?? '<input type="checkbox">',
		'title'        => __( 'Referensi', 'fresh-consultant' ),
		'company_name' => __( 'Perusahaan', 'fresh-consultant' ),
		'email'        => __( 'Email', 'fresh-consultant' ),
		'date'         => __( 'Tanggal', 'fresh-consultant' ),
	);
}

/**
 * Renders the registration admin overview page after verifying capability.
 */
function fresh_render_registration_admin_page(): void {
	if ( ! current_user_can( 'manage_options' ) ) {
		wp_die( esc_html__( 'Anda tidak memiliki izin untuk mengakses halaman ini.', 'fresh-consultant' ) );
	}

	// TODO: Render registration table or redirect to edit.php?post_type=registration.
}
