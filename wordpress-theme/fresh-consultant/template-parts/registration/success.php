<?php
/**
 * Registration page submission success state.
 *
 * @package Fresh_Consultant
 */

defined( 'ABSPATH' ) || exit;
?>
<div class="registration-success" id="fresh-registration-success" aria-live="polite">
	<svg class="registration-success__icon" viewBox="0 0 24 24" aria-hidden="true">
		<circle cx="12" cy="12" r="9"/>
		<path d="m8 12 3 3 5-6"/>
	</svg>
	<h3 class="registration-success__title"><?php esc_html_e( 'Pendaftaran berhasil dikirim', 'fresh-consultant' ); ?></h3>
	<p class="registration-success__text"><?php esc_html_e( 'Tim kami akan segera menghubungi Anda.', 'fresh-consultant' ); ?></p>
</div>
