<?php
/**
 * Registration page left promotional side panel.
 *
 * @package Fresh_Consultant
 */

defined( 'ABSPATH' ) || exit;

$fresh_worker_image = get_theme_file_uri( 'assets/images/placeholders/registration-worker.svg' );
?>
<aside class="registration-panel">
	<h1 class="registration-panel__title">
		<?php esc_html_e( 'Pendaftaran', 'fresh-consultant' ); ?><br><?php esc_html_e( 'Pelatihan', 'fresh-consultant' ); ?>
	</h1>
	<p class="registration-panel__subtitle">
		<?php esc_html_e( 'Lengkapi data secara bertahap', 'fresh-consultant' ); ?>
	</p>
	<div class="registration-panel__worker">
		<img
			class="registration-panel__worker-img"
			src="<?php echo esc_url( $fresh_worker_image ); ?>"
			alt=""
			width="308"
			height="344"
		>
	</div>
</aside>
