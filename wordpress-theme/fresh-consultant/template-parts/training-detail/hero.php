<?php
/**
 * Training detail hero section.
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

$fresh_register_url = fresh_get_registration_url( $fresh_training->slug );
?>
<div class="container detail-hero">
	<div class="detail-hero__content">
		<h1 class="detail-hero__title"><?php echo esc_html( $fresh_training->title ); ?></h1>
		<?php if ( '' !== $fresh_training->certification_note ) : ?>
			<div class="detail-hero__notice">
				<?php fresh_icon( 'check' ); ?>
				<span><?php echo esc_html( $fresh_training->certification_note ); ?></span>
			</div>
		<?php endif; ?>
		<a class="button button--compact" href="<?php echo esc_url( $fresh_register_url ); ?>">
			<?php esc_html_e( 'Daftar Pelatihan Sekarang', 'fresh-consultant' ); ?>
		</a>
	</div>
	<div class="detail-hero__media">
		<img
			class="detail-hero__image"
			src="<?php echo esc_url( $fresh_training->hero_image_url ); ?>"
			alt="<?php echo esc_attr( $fresh_training->title ); ?>"
			width="493"
			height="362"
		>
	</div>
</div>
