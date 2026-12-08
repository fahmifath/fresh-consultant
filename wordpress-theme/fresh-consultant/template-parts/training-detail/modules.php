<?php
/**
 * Training detail curriculum modules section.
 *
 * Expects $args['modules'] (array of ['title' => string, 'items' => string[]]).
 *
 * @package Fresh_Consultant
 */

defined( 'ABSPATH' ) || exit;

$fresh_modules = is_array( $args['modules'] ?? null ) ? $args['modules'] : array();
?>
<section id="curriculum" class="detail-section reveal">
	<h2 class="detail-section__title"><?php esc_html_e( 'Modul yang Dipelajari', 'fresh-consultant' ); ?></h2>
	<?php
	foreach ( $fresh_modules as $fresh_group ) {
		get_template_part(
			'template-parts/components/accordion-group',
			null,
			array(
				'title' => (string) ( $fresh_group['title'] ?? '' ),
				'items' => is_array( $fresh_group['items'] ?? null ) ? $fresh_group['items'] : array(),
				'open'  => true,
			)
		);
	}
	?>
</section>
