<?php
/**
 * Reusable icon-bulleted list component.
 *
 * Expects $args['items'] (string[]) and optional $args['variant'] ('boxed'|'accordion').
 *
 * @package Fresh_Consultant
 */

defined( 'ABSPATH' ) || exit;

$fresh_items   = is_array( $args['items'] ?? null ) ? $args['items'] : array();
$fresh_variant = ( isset( $args['variant'] ) && 'accordion' === $args['variant'] ) ? 'accordion' : 'boxed';

if ( empty( $fresh_items ) ) {
	return;
}

$fresh_list_class = 'icon-list icon-list--' . $fresh_variant;
?>
<ul class="<?php echo esc_attr( $fresh_list_class ); ?>">
	<?php foreach ( $fresh_items as $fresh_item ) : ?>
		<li class="icon-list__item">
			<?php fresh_icon( 'check', array( 'class' => 'icon-list__icon' ) ); ?>
			<span><?php echo esc_html( (string) $fresh_item ); ?></span>
		</li>
	<?php endforeach; ?>
</ul>
