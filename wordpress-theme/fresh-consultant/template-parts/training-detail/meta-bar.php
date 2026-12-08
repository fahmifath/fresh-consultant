<?php
/**
 * Training detail meta band (date, delivery method, location).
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

$fresh_meta_items = array(
	array(
		'icon'  => 'calendar',
		'label' => fresh_format_date_range( $fresh_training->start_date, $fresh_training->end_date ),
	),
	array(
		'icon'  => 'book',
		'label' => fresh_get_delivery_method_label( $fresh_training->delivery_method ),
	),
	array(
		'icon'  => 'pin',
		'label' => $fresh_training->location,
	),
);
?>
<div class="detail-meta">
	<div class="container detail-meta__inner">
		<?php foreach ( $fresh_meta_items as $fresh_item ) : ?>
			<div class="detail-meta__item">
				<?php fresh_icon( $fresh_item['icon'] ); ?>
				<span><?php echo esc_html( $fresh_item['label'] ); ?></span>
			</div>
		<?php endforeach; ?>
	</div>
</div>
