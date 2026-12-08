<?php
/**
 * Reusable form field component.
 *
 * Expects $args: name, label, type, placeholder, required, value, error, id, input_class, field_class.
 *
 * @package Fresh_Consultant
 */

defined( 'ABSPATH' ) || exit;

$fresh_name        = (string) ( $args['name'] ?? '' );
$fresh_label       = (string) ( $args['label'] ?? '' );
$fresh_type        = (string) ( $args['type'] ?? 'text' );
$fresh_placeholder = (string) ( $args['placeholder'] ?? '' );
$fresh_required    = ! empty( $args['required'] );
$fresh_value       = (string) ( $args['value'] ?? '' );
$fresh_error       = (string) ( $args['error'] ?? '' );
$fresh_id          = (string) ( $args['id'] ?? 'fresh-field-' . sanitize_key( $fresh_name ) );
$fresh_error_id    = $fresh_id . '-error';
$fresh_field_class = 'form-field' . ( ! empty( $args['field_class'] ) ? ' ' . trim( (string) $args['field_class'] ) : '' );
$fresh_input_class = 'input' . ( ! empty( $args['input_class'] ) ? ' ' . trim( (string) $args['input_class'] ) : '' );

if ( '' !== $fresh_error ) {
	$fresh_input_class .= ' is-invalid';
}
?>
<div class="<?php echo esc_attr( $fresh_field_class ); ?>" data-field-wrapper="<?php echo esc_attr( $fresh_name ); ?>">
	<label class="form-field__label" for="<?php echo esc_attr( $fresh_id ); ?>">
		<?php echo esc_html( $fresh_label ); ?>
		<?php if ( $fresh_required ) : ?>
			<span class="form-field__required" aria-hidden="true">*</span>
		<?php endif; ?>
	</label>

	<?php if ( 'textarea' === $fresh_type ) : ?>
		<textarea
			id="<?php echo esc_attr( $fresh_id ); ?>"
			class="<?php echo esc_attr( $fresh_input_class . ' input--textarea' ); ?>"
			name="<?php echo esc_attr( $fresh_name ); ?>"
			placeholder="<?php echo esc_attr( $fresh_placeholder ); ?>"
			<?php echo $fresh_required ? 'required aria-required="true"' : ''; ?>
			aria-describedby="<?php echo esc_attr( $fresh_error_id ); ?>"
			<?php echo '' !== $fresh_error ? 'aria-invalid="true"' : ''; ?>
		><?php echo esc_textarea( $fresh_value ); ?></textarea>
	<?php else : ?>
		<input
			id="<?php echo esc_attr( $fresh_id ); ?>"
			class="<?php echo esc_attr( $fresh_input_class ); ?>"
			type="<?php echo esc_attr( $fresh_type ); ?>"
			name="<?php echo esc_attr( $fresh_name ); ?>"
			value="<?php echo esc_attr( $fresh_value ); ?>"
			placeholder="<?php echo esc_attr( $fresh_placeholder ); ?>"
			<?php echo $fresh_required ? 'required aria-required="true"' : ''; ?>
			aria-describedby="<?php echo esc_attr( $fresh_error_id ); ?>"
			<?php echo '' !== $fresh_error ? 'aria-invalid="true"' : ''; ?>
		>
	<?php endif; ?>

	<p id="<?php echo esc_attr( $fresh_error_id ); ?>" class="form-field__error" role="alert"<?php echo '' === $fresh_error ? ' hidden' : ''; ?>>
		<?php echo esc_html( $fresh_error ); ?>
	</p>
</div>
