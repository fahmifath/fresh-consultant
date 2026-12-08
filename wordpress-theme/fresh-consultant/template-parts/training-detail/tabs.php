<?php
/**
 * Training detail section navigation tabs.
 *
 * @package Fresh_Consultant
 */

defined( 'ABSPATH' ) || exit;

$fresh_tabs = array(
	array(
		'id'     => 'overview',
		'label'  => __( 'Overview', 'fresh-consultant' ),
		'active' => true,
	),
	array(
		'id'     => 'curriculum',
		'label'  => __( 'Kurikulum', 'fresh-consultant' ),
		'active' => false,
	),
	array(
		'id'     => 'requirements',
		'label'  => __( 'Persyaratan', 'fresh-consultant' ),
		'active' => false,
	),
	array(
		'id'     => 'facilities',
		'label'  => __( 'Fasilitas', 'fresh-consultant' ),
		'active' => false,
	),
	array(
		'id'     => 'methods',
		'label'  => __( 'Training Method', 'fresh-consultant' ),
		'active' => false,
	),
	array(
		'id'     => 'schedule',
		'label'  => __( 'Jadwal', 'fresh-consultant' ),
		'active' => false,
	),
);
?>
<nav class="detail-tabs" aria-label="<?php echo esc_attr__( 'Navigasi bagian pelatihan', 'fresh-consultant' ); ?>">
	<div class="container detail-tabs__inner" role="tablist">
		<?php foreach ( $fresh_tabs as $fresh_tab ) : ?>
			<a
				class="detail-tabs__link<?php echo $fresh_tab['active'] ? ' is-active' : ''; ?>"
				href="<?php echo esc_url( '#' . $fresh_tab['id'] ); ?>"
				data-tab-target="<?php echo esc_attr( $fresh_tab['id'] ); ?>"
				role="tab"
				aria-selected="<?php echo $fresh_tab['active'] ? 'true' : 'false'; ?>"
			>
				<?php echo esc_html( $fresh_tab['label'] ); ?>
			</a>
		<?php endforeach; ?>
	</div>
</nav>
