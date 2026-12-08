<?php
/**
 * Reusable icon-list section for training detail page (Requirements, Facilities, Methods).
 *
 * Expects $args: id, title, items.
 *
 * @package Fresh_Consultant
 */

defined( 'ABSPATH' ) || exit;

$fresh_section_id = (string) ( $args['id'] ?? '' );
$fresh_title      = (string) ( $args['title'] ?? '' );
$fresh_items      = is_array( $args['items'] ?? null ) ? $args['items'] : array();
?>
<section id="<?php echo esc_attr( $fresh_section_id ); ?>" class="detail-section reveal">
	<h2 class="detail-section__title"><?php echo esc_html( $fresh_title ); ?></h2>
	<?php
	get_template_part(
		'template-parts/components/icon-list',
		null,
		array(
			'items'   => $fresh_items,
			'variant' => 'boxed',
		)
	);
	?>
</section>
