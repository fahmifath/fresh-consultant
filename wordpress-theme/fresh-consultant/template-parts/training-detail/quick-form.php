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

$fresh_fields = array(
	array(
		'name'        => 'full_name',
		'label'       => __( 'Nama Lengkap', 'fresh-consultant' ),
		'type'        => 'text',
		'placeholder' => __( 'Masukkan nama lengkap Anda', 'fresh-consultant' ),
		'required'    => true,
	),
	array(
		'name'        => 'company_name',
		'label'       => __( 'Nama Perusahaan', 'fresh-consultant' ),
		'type'        => 'text',
		'placeholder' => __( 'Masukkan nama perusahaan', 'fresh-consultant' ),
		'required'    => true,
	),
	array(
		'name'        => 'email',
		'label'       => __( 'Email', 'fresh-consultant' ),
		'type'        => 'email',
		'placeholder' => __( 'Masukkan email Anda', 'fresh-consultant' ),
		'required'    => true,
	),
	array(
		'name'        => 'phone',
		'label'       => __( 'No Hp', 'fresh-consultant' ),
		'type'        => 'tel',
		'placeholder' => __( 'Masukkan nomor HP Anda', 'fresh-consultant' ),
		'required'    => true,
	),
	array(
		'name'        => 'training_title',
		'label'       => __( 'Judul Pelatihan', 'fresh-consultant' ),
		'type'        => 'text',
		'placeholder' => __( 'Masukkan judul pelatihan', 'fresh-consultant' ),
		'required'    => true,
	),
	array(
		'name'        => 'message',
		'label'       => __( 'Pesan', 'fresh-consultant' ),
		'type'        => 'text',
		'placeholder' => __( 'Tulis pesan Anda', 'fresh-consultant' ),
		'required'    => true,
	),
);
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
			get_template_part(
				'template-parts/components/form-field',
				null,
				array_merge(
					$fresh_field,
					array(
						'id'          => 'fresh-quick-' . sanitize_key( $fresh_field['name'] ),
						'field_class' => 'quick-form__field',
						'value'       => '',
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
