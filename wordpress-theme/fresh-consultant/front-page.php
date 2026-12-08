<?php
/**
 * Front page template (training catalog overview).
 *
 * @package Fresh_Consultant
 */

defined( 'ABSPATH' ) || exit;

$fresh_repository = fresh_get_training_repository();
$fresh_options    = $fresh_repository->get_filter_options();
$fresh_state      = fresh_get_catalog_query_state( $fresh_repository );
$fresh_per_page   = 12;

$fresh_base_criteria = array(
	'q'               => $fresh_state['q'],
	'category'        => $fresh_state['category'],
	'delivery_method' => $fresh_state['delivery_method'],
	'location'        => $fresh_state['location'],
	'sort'            => '' !== $fresh_state['sort'] ? $fresh_state['sort'] : 'latest',
);

$fresh_show_certified     = ( '' === $fresh_state['certification_type'] || 'certified' === $fresh_state['certification_type'] );
$fresh_show_non_certified = ( '' === $fresh_state['certification_type'] || 'non_certified' === $fresh_state['certification_type'] );

$fresh_certified_result     = array( 'items' => array(), 'total' => 0 );
$fresh_non_certified_result = array( 'items' => array(), 'total' => 0 );

if ( $fresh_show_certified ) {
	$fresh_certified_criteria = array_merge( $fresh_base_criteria, array( 'certification_type' => 'certified' ) );
	$fresh_certified_result   = $fresh_repository->search( $fresh_certified_criteria, $fresh_state['certified_page'], $fresh_per_page );

	if ( empty( $fresh_certified_result['items'] ) && $fresh_certified_result['total'] > 0 ) {
		$fresh_state['certified_page'] = (int) ceil( $fresh_certified_result['total'] / $fresh_per_page );
		$fresh_certified_result        = $fresh_repository->search( $fresh_certified_criteria, $fresh_state['certified_page'], $fresh_per_page );
	}
}

if ( $fresh_show_non_certified ) {
	$fresh_non_certified_criteria = array_merge( $fresh_base_criteria, array( 'certification_type' => 'non_certified' ) );
	$fresh_non_certified_result   = $fresh_repository->search( $fresh_non_certified_criteria, $fresh_state['non_certified_page'], $fresh_per_page );

	if ( empty( $fresh_non_certified_result['items'] ) && $fresh_non_certified_result['total'] > 0 ) {
		$fresh_state['non_certified_page'] = (int) ceil( $fresh_non_certified_result['total'] / $fresh_per_page );
		$fresh_non_certified_result        = $fresh_repository->search( $fresh_non_certified_criteria, $fresh_state['non_certified_page'], $fresh_per_page );
	}
}

get_header();
?>
<main id="main-content">
	<?php
	get_template_part( 'template-parts/home/hero' );
	get_template_part(
		'template-parts/home/search-filters',
		null,
		array(
			'state'   => $fresh_state,
			'options' => $fresh_options,
		)
	);

	if ( $fresh_show_certified ) {
		get_template_part(
			'template-parts/home/training-section',
			null,
			array(
				'id'         => 'certified',
				'title'      => __( 'Sertifikasi', 'fresh-consultant' ),
				'items'      => $fresh_certified_result['items'],
				'tinted'     => false,
				'pagination' => fresh_get_section_pagination_args(
					'certified_page',
					(int) $fresh_certified_result['total'],
					(int) $fresh_state['certified_page'],
					$fresh_per_page,
					'certified',
					$fresh_state
				),
			)
		);
	}

	if ( $fresh_show_non_certified ) {
		get_template_part(
			'template-parts/home/training-section',
			null,
			array(
				'id'         => 'non-certified',
				'title'      => __( 'Non Sertifikasi', 'fresh-consultant' ),
				'items'      => $fresh_non_certified_result['items'],
				'tinted'     => true,
				'pagination' => fresh_get_section_pagination_args(
					'non_certified_page',
					(int) $fresh_non_certified_result['total'],
					(int) $fresh_state['non_certified_page'],
					$fresh_per_page,
					'non-certified',
					$fresh_state
				),
			)
		);
	}
	?>
</main>
<?php
get_footer();
