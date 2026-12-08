<?php
/**
 * Reusable training catalog section for the front page.
 *
 * Expects $args with keys: id, title, items, tinted, pagination.
 *
 * @package Fresh_Consultant
 */

defined( 'ABSPATH' ) || exit;

$fresh_section_id = (string) ( $args['id'] ?? 'trainings' );
$fresh_title      = (string) ( $args['title'] ?? '' );
$fresh_items      = is_array( $args['items'] ?? null ) ? $args['items'] : array();
$fresh_tinted     = ! empty( $args['tinted'] );
$fresh_pagination = is_array( $args['pagination'] ?? null ) ? $args['pagination'] : array();

$fresh_section_class = 'training-section';
if ( $fresh_tinted ) {
	$fresh_section_class .= ' training-section--tinted';
}
?>
<section id="<?php echo esc_attr( $fresh_section_id ); ?>" class="<?php echo esc_attr( $fresh_section_class ); ?>">
	<div class="container">
		<h2 class="training-section__title reveal"><?php echo esc_html( $fresh_title ); ?></h2>

		<?php if ( ! empty( $fresh_items ) ) : ?>
			<div class="training-grid">
				<?php
				foreach ( $fresh_items as $fresh_training ) {
					get_template_part(
						'template-parts/components/training-card',
						null,
						array(
							'training' => $fresh_training,
						)
					);
				}
				?>
			</div>
			<?php
			if ( ! empty( $fresh_pagination ) ) {
				get_template_part( 'template-parts/components/pagination', null, $fresh_pagination );
			}
			?>
		<?php else : ?>
			<p class="training-section__empty">
				<?php esc_html_e( 'Tidak ada pelatihan yang sesuai dengan pencarian Anda.', 'fresh-consultant' ); ?>
			</p>
		<?php endif; ?>
	</div>
</section>
