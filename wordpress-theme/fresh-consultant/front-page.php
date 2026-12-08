<?php
/**
 * Front page template (training catalog overview).
 *
 * @package Fresh_Consultant
 */

defined( 'ABSPATH' ) || exit;

get_header();
?>
<main id="main-content">
	<section style="height:650px;background:#1b2131;color:#fff;display:grid;place-items:center;">
		<div class="container">
			<p><?php esc_html_e( 'Program Pelatihan', 'fresh-consultant' ); ?></p>
		</div>
	</section>
</main>
<?php
get_footer();
