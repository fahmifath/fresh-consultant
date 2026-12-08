<?php
/**
 * Registration page three-step wizard form.
 *
 * Expects optional $args['prefill_title'] and $args['prefill_slug'].
 *
 * @package Fresh_Consultant
 */

defined( 'ABSPATH' ) || exit;

$fresh_steps         = fresh_get_registration_steps();
$fresh_total_steps   = count( $fresh_steps );
$fresh_first_step    = $fresh_steps[0] ?? array();
$fresh_prefill_title = (string) ( $args['prefill_title'] ?? '' );
$fresh_prefill_slug  = (string) ( $args['prefill_slug'] ?? '' );
?>
<form class="registration-wizard" id="fresh-registration-wizard" method="post" action="#" novalidate>
	<input type="hidden" name="form_type" value="wizard">
	<input type="hidden" name="training_slug" value="<?php echo esc_attr( $fresh_prefill_slug ); ?>">

	<div class="fresh-honeypot" aria-hidden="true">
		<label for="fresh-wizard-website"><?php esc_html_e( 'Website', 'fresh-consultant' ); ?></label>
		<input id="fresh-wizard-website" type="text" name="website" value="" tabindex="-1" autocomplete="off">
	</div>

	<h2 class="registration-wizard__title"><?php esc_html_e( 'Daftarkan kebutuhan pelatihan Anda', 'fresh-consultant' ); ?></h2>

	<div class="registration-progress" aria-hidden="true">
		<?php foreach ( $fresh_steps as $fresh_index => $fresh_step ) : ?>
			<span
				class="registration-progress__segment<?php echo 0 === $fresh_index ? ' is-active' : ''; ?>"
				data-progress-step="<?php echo esc_attr( (string) $fresh_step['number'] ); ?>"
			></span>
		<?php endforeach; ?>
	</div>

	<div class="registration-meta">
		<span class="registration-meta__counter" id="fresh-step-counter">
			<?php
			echo esc_html(
				sprintf(
					/* translators: 1: Current step number, 2: Total steps. */
					__( 'Langkah %1$d dari %2$d', 'fresh-consultant' ),
					1,
					$fresh_total_steps
				)
			);
			?>
		</span>
		<span class="registration-meta__name" id="fresh-step-name">
			<?php echo esc_html( (string) ( $fresh_first_step['step_name'] ?? '' ) ); ?>
		</span>
	</div>

	<h3 class="registration-wizard__section-title" id="fresh-step-section-title">
		<?php echo esc_html( (string) ( $fresh_first_step['section_title'] ?? '' ) ); ?>
	</h3>

	<?php foreach ( $fresh_steps as $fresh_index => $fresh_step ) : ?>
		<?php $fresh_is_active = ( 0 === $fresh_index ); ?>
		<div
			class="registration-step<?php echo $fresh_is_active ? ' is-active' : ''; ?>"
			data-step="<?php echo esc_attr( (string) $fresh_step['number'] ); ?>"
			data-step-name="<?php echo esc_attr( (string) $fresh_step['step_name'] ); ?>"
			data-section-title="<?php echo esc_attr( (string) $fresh_step['section_title'] ); ?>"
		>
			<?php foreach ( $fresh_step['fields'] as $fresh_field ) : ?>
				<?php
				$fresh_is_full     = ( 'full' === ( $fresh_field['width'] ?? 'half' ) );
				$fresh_field_value = ( 'training_title' === $fresh_field['name'] ) ? $fresh_prefill_title : '';
				get_template_part(
					'template-parts/components/form-field',
					null,
					array(
						'name'        => $fresh_field['name'],
						'label'       => $fresh_field['label'],
						'type'        => $fresh_field['type'],
						'placeholder' => $fresh_field['placeholder'],
						'required'    => ! empty( $fresh_field['required'] ),
						'value'       => $fresh_field_value,
						'error'       => '',
						'id'          => 'fresh-reg-' . sanitize_key( $fresh_field['name'] ),
						'field_class' => 'registration-step__field' . ( $fresh_is_full ? ' registration-step__field--full' : '' ),
						'input_class' => 'input--wizard',
					)
				);
				?>
			<?php endforeach; ?>
		</div>
	<?php endforeach; ?>

	<div class="registration-wizard__feedback" id="fresh-wizard-feedback" role="alert" hidden></div>

	<div class="registration-wizard__actions">
		<button type="button" class="button button--ghost registration-wizard__prev" id="fresh-wizard-prev" hidden>
			<?php esc_html_e( 'Sebelumnya', 'fresh-consultant' ); ?>
		</button>
		<button type="button" class="button registration-wizard__next" id="fresh-wizard-next">
			<span class="registration-wizard__next-label"><?php esc_html_e( 'Selanjutnya', 'fresh-consultant' ); ?></span>
			<?php fresh_icon( 'chevron', array( 'class' => 'button__arrow' ) ); ?>
		</button>
	</div>
</form>
