<?php
/**
 * Reusable accordion group component using native <details>.
 *
 * Expects $args['title'] (string), $args['items'] (string[]), and optional $args['open'] (bool).
 *
 * @package Fresh_Consultant
 */

defined( 'ABSPATH' ) || exit;

$fresh_title = (string) ( $args['title'] ?? '' );
$fresh_items = is_array( $args['items'] ?? null ) ? $args['items'] : array();
$fresh_open  = isset( $args['open'] ) ? (bool) $args['open'] : true;
?>
<details class="accordion-group"<?php echo $fresh_open ? ' open' : ''; ?>>
	<summary class="accordion-group__summary">
		<span><?php echo esc_html( $fresh_title ); ?></span>
		<?php fresh_icon( 'chevron', array( 'class' => 'accordion-group__chevron' ) ); ?>
	</summary>
	<div class="accordion-group__content">
		<?php
		get_template_part(
			'template-parts/components/icon-list',
			null,
			array(
				'items'   => $fresh_items,
				'variant' => 'accordion',
			)
		);
		?>
	</div>
</details>
