<?php
/**
 * Training detail sidebar quick registration form.
 *
 * Expects optional $args['training'] (Fresh_Training).
 *
 * @package Fresh_Consultant
 */

defined( 'ABSPATH' ) || exit;

$fresh_training = $args['training'] ?? null;
$fresh_slug     = ( $fresh_training instanceof Fresh_Training ) ? $fresh_training->slug : '';
$fresh_title    = ( $fresh_training instanceof Fresh_Training ) ? $fresh_training->title : '';
$fresh_fields   = fresh_get_quick_form_fields();
?>
<aside class="detail-sidebar" aria-label="<?php echo esc_attr__( 'Formulir pendaftaran cepat', 'fresh-consultant' ); ?>">
	<form class="quick-form reveal" id="fresh-quick-form" method="post" action="#" novalidate>
		<input type="hidden" name="form_type" value="quick">
		<input type="hidden" name="training_slug" value="<?php echo esc_attr( $fresh_slug ); ?>">

		<div class="fresh-honeypot" aria-hidden="true">
			<label for="fresh-quick-website"><?php esc_html_e( 'Website', 'fresh-consultant' ); ?></label>
			<input id="fresh-quick-website" type="text" name="website" value="" tabindex="-1" autocomplete="off">
		</div>

		<?php
		foreach ( $fresh_fields as $fresh_field ) {
			$fresh_value = ( 'training_title' === $fresh_field['name'] ) ? $fresh_title : '';
			get_template_part(
				'template-parts/components/form-field',
				null,
				array_merge(
					$fresh_field,
					array(
						'id'          => 'fresh-quick-' . sanitize_key( $fresh_field['name'] ),
						'field_class' => 'quick-form__field',
						'value'       => $fresh_value,
						'error'       => '',
					)
				)
			);
		}
		?>

		<div class="quick-form__feedback" role="status" aria-live="polite" hidden></div>

		<button type="submit" class="button button--full quick-form__submit">
			<?php esc_html_e( 'Daftar Pelatihan Sekarang', 'fresh-consultant' ); ?>
		</button>
	</form>
</aside>
