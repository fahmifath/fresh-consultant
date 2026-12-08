<?php
/**
 * Training detail related trainings section.
 *
 * Expects $args['training'] to be an instance of Fresh_Training.
 *
 * @package Fresh_Consultant
 */

defined( 'ABSPATH' ) || exit;

$fresh_training = $args['training'] ?? null;
if ( ! ( $fresh_training instanceof Fresh_Training ) ) {
	return;
}

$fresh_related = fresh_get_training_repository()->get_related( $fresh_training, 3 );
if ( empty( $fresh_related ) ) {
	return;
}
?>
<section class="detail-related">
	<div class="container">
		<h2 class="detail-related__title reveal"><?php esc_html_e( 'Pelatihan yang Mungkin Anda Butuhkan', 'fresh-consultant' ); ?></h2>
		<div class="training-grid">
			<?php
			foreach ( $fresh_related as $fresh_related_item ) {
				get_template_part(
					'template-parts/components/training-card',
					null,
					array(
						'training' => $fresh_related_item,
					)
				);
			}
			?>
		</div>
	</div>
</section>
