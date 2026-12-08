<?php
/**
 * Reusable training card component.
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

$fresh_card_url   = fresh_get_training_url( $fresh_training->slug );
$fresh_badge      = fresh_get_delivery_method_badge( $fresh_training->delivery_method );
$fresh_meta_line  = sprintf( '%s | %s', $fresh_training->category, $fresh_training->location );
$fresh_date_label = fresh_format_date( $fresh_training->start_date );
?>
<a class="training-card reveal" href="<?php echo esc_url( $fresh_card_url ); ?>">
	<div class="training-card__thumb">
		<span class="training-card__badge"><?php echo esc_html( $fresh_badge ); ?></span>
		<img
			class="training-card__image"
			src="<?php echo esc_url( $fresh_training->thumbnail_url ); ?>"
			alt=""
			width="104"
			height="114"
			loading="lazy"
		>
	</div>
	<div class="training-card__body">
		<h3 class="training-card__title"><?php echo esc_html( $fresh_training->title ); ?></h3>
		<p class="training-card__meta"><?php echo esc_html( $fresh_meta_line ); ?></p>
		<p class="training-card__date">
			<?php fresh_icon( 'calendar' ); ?>
			<span><?php echo esc_html( $fresh_date_label ); ?></span>
		</p>
	</div>
</a>
