<?php
/**
 * Registration page template.
 *
 * @package Fresh_Consultant
 */

defined( 'ABSPATH' ) || exit;

// phpcs:ignore WordPress.Security.NonceVerification.Recommended -- Public read-only training prefill.
$fresh_training_slug = isset( $_GET['training'] ) ? sanitize_title( wp_unslash( $_GET['training'] ) ) : '';
$fresh_prefill_title = '';

if ( '' !== $fresh_training_slug ) {
	$fresh_training = fresh_get_training_repository()->find_by_slug( $fresh_training_slug );
	if ( $fresh_training instanceof Fresh_Training ) {
		$fresh_prefill_title = $fresh_training->title;
	} else {
		$fresh_training_slug = '';
	}
}

get_header();
?>
<main id="main-content" class="site-main">
	<div class="container">
		<div class="registration-card">
			<?php get_template_part( 'template-parts/registration/side-panel' ); ?>

			<div class="registration-content">
				<?php
				get_template_part(
					'template-parts/registration/wizard',
					null,
					array(
						'prefill_title' => $fresh_prefill_title,
						'prefill_slug'  => $fresh_training_slug,
					)
				);
				get_template_part( 'template-parts/registration/success' );
				?>
			</div>
		</div>
	</div>
</main>
<?php
get_footer();
