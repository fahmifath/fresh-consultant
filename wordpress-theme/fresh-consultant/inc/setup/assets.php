<?php
/**
 * Asset enqueuing and font preloading.
 *
 * @package Fresh_Consultant
 */

defined( 'ABSPATH' ) || exit;

/**
 * Resolves the cache-busting version of a theme asset from its modification time.
 *
 * @param string $relative_path Relative path within the theme directory.
 * @return string|int
 */
function fresh_get_asset_version( string $relative_path ) {
	$file_path = get_theme_file_path( $relative_path );

	if ( file_exists( $file_path ) ) {
		return filemtime( $file_path );
	}

	return FRESH_VERSION;
}

/**
 * Enqueues a stylesheet from the theme directory with filemtime versioning.
 *
 * @param string   $handle        Stylesheet handle.
 * @param string   $relative_path Relative path within the theme directory.
 * @param string[] $deps          Optional dependency handles.
 */
function fresh_enqueue_style( string $handle, string $relative_path, array $deps = array() ): void {
	wp_enqueue_style(
		$handle,
		get_theme_file_uri( $relative_path ),
		$deps,
		fresh_get_asset_version( $relative_path )
	);
}

/**
 * Enqueues a deferred script from the theme directory with filemtime versioning.
 *
 * @param string   $handle        Script handle.
 * @param string   $relative_path Relative path within the theme directory.
 * @param string[] $deps          Optional dependency handles.
 */
function fresh_enqueue_script( string $handle, string $relative_path, array $deps = array() ): void {
	wp_enqueue_script(
		$handle,
		get_theme_file_uri( $relative_path ),
		$deps,
		fresh_get_asset_version( $relative_path ),
		array(
			'in_footer' => true,
			'strategy'  => 'defer',
		)
	);
}

/**
 * Builds localized configuration passed to client-side form scripts.
 *
 * @return array<string, mixed>
 */
function fresh_get_client_config(): array {
	$prefill_title = '';
	$prefill_slug  = '';

	// phpcs:ignore WordPress.Security.NonceVerification.Recommended -- Public read-only training prefill.
	if ( isset( $_GET['training'] ) ) {
		$candidate = sanitize_title( wp_unslash( $_GET['training'] ) );
		if ( '' !== $candidate ) {
			$training = fresh_get_training_repository()->find_by_slug( $candidate );
			if ( $training instanceof Fresh_Training ) {
				$prefill_title = $training->title;
				$prefill_slug  = $training->slug;
			}
		}
	}

	return array(
		'ajaxUrl'     => admin_url( 'admin-ajax.php' ),
		'nonce'       => wp_create_nonce( 'fresh_registration' ),
		'steps'       => fresh_get_registration_steps(),
		'quickFields' => fresh_get_quick_form_fields(),
		'messages'    => fresh_get_registration_messages(),
		'prefill'     => array(
			'training_title' => $prefill_title,
			'training_slug'  => $prefill_slug,
		),
	);
}

/**
 * Enqueues global styles and prepares hooks for per-page assets.
 */
function fresh_enqueue_assets(): void {
	fresh_enqueue_style( 'fresh-base', 'assets/css/base.css' );
	fresh_enqueue_style( 'fresh-components', 'assets/css/components.css', array( 'fresh-base' ) );

	fresh_enqueue_script( 'fresh-core', 'assets/js/core.js' );
	fresh_enqueue_script( 'fresh-navigation', 'assets/js/navigation.js', array( 'fresh-core' ) );

	if ( is_front_page() ) {
		fresh_enqueue_style( 'fresh-home', 'assets/css/home.css', array( 'fresh-components' ) );
	} elseif ( ! is_404() && ( is_singular( 'training' ) || '' !== (string) get_query_var( 'fresh_training', '' ) ) ) {
		fresh_enqueue_style( 'fresh-training-detail', 'assets/css/training-detail.css', array( 'fresh-components' ) );
		fresh_enqueue_script( 'fresh-form-validation', 'assets/js/form-validation.js', array( 'fresh-core' ) );
		fresh_enqueue_script( 'fresh-form-submit', 'assets/js/form-submit.js', array( 'fresh-core' ) );
		fresh_enqueue_script( 'fresh-training-detail', 'assets/js/training-detail.js', array( 'fresh-core', 'fresh-form-validation', 'fresh-form-submit' ) );
		wp_localize_script( 'fresh-form-validation', 'freshConfig', fresh_get_client_config() );
	} elseif ( is_page( 'registration' ) || is_page_template( 'page-registration.php' ) ) {
		fresh_enqueue_style( 'fresh-registration', 'assets/css/registration.css', array( 'fresh-components' ) );
		fresh_enqueue_script( 'fresh-form-validation', 'assets/js/form-validation.js', array( 'fresh-core' ) );
		fresh_enqueue_script( 'fresh-form-submit', 'assets/js/form-submit.js', array( 'fresh-core' ) );
		fresh_enqueue_script( 'fresh-registration', 'assets/js/registration.js', array( 'fresh-core', 'fresh-form-validation', 'fresh-form-submit' ) );
		wp_localize_script( 'fresh-form-validation', 'freshConfig', fresh_get_client_config() );
	}
}
add_action( 'wp_enqueue_scripts', 'fresh_enqueue_assets' );

/**
 * Preloads primary self-hosted font files in the document head.
 */
function fresh_preload_fonts(): void {
	$preloaded_fonts = array(
		'assets/fonts/montserrat-latin-600-normal.woff2',
		'assets/fonts/montserrat-latin-500-normal.woff2',
		'assets/fonts/inter-latin-400-normal.woff2',
		'assets/fonts/inter-latin-500-normal.woff2',
	);

	foreach ( $preloaded_fonts as $font_path ) {
		if ( ! file_exists( get_theme_file_path( $font_path ) ) ) {
			continue;
		}
		printf(
			'<link rel="preload" href="%s" as="font" type="font/woff2" crossorigin>' . "\n",
			esc_url( get_theme_file_uri( $font_path ) )
		);
	}
}
add_action( 'wp_head', 'fresh_preload_fonts', 1 );
