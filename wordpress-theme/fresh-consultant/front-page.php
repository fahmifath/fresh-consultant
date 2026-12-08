<?php
/**
 * Front page template (training catalog overview).
 *
 * @package Fresh_Consultant
 */

defined( 'ABSPATH' ) || exit;

$fresh_repository = fresh_get_training_repository();
$fresh_per_page   = 12;

$fresh_certified_result = $fresh_repository->search(
	array(
		'certification_type' => 'certified',
	),
	1,
	$fresh_per_page
);

$fresh_non_certified_result = $fresh_repository->search(
	array(
		'certification_type' => 'non_certified',
	),
	1,
	$fresh_per_page
);

$fresh_certified_pages     = (int) ceil( $fresh_certified_result['total'] / $fresh_per_page );
$fresh_non_certified_pages = (int) ceil( $fresh_non_certified_result['total'] / $fresh_per_page );

get_header();
?>
<main id="main-content">
	<?php
	get_template_part( 'template-parts/home/hero' );
	get_template_part( 'template-parts/home/search-filters' );

	get_template_part(
		'template-parts/home/training-section',
		null,
		array(
			'id'         => 'certified',
			'title'      => __( 'Sertifikasi', 'fresh-consultant' ),
			'items'      => $fresh_certified_result['items'],
			'tinted'     => false,
			'pagination' => array(
				'param'        => 'certified_page',
				'total_pages'  => $fresh_certified_pages,
				'current_page' => 1,
				'anchor'       => 'certified',
			),
		)
	);

	get_template_part(
		'template-parts/home/training-section',
		null,
		array(
			'id'         => 'non-certified',
			'title'      => __( 'Non Sertifikasi', 'fresh-consultant' ),
			'items'      => $fresh_non_certified_result['items'],
			'tinted'     => true,
			'pagination' => array(
				'param'        => 'non_certified_page',
				'total_pages'  => $fresh_non_certified_pages,
				'current_page' => 1,
				'anchor'       => 'non-certified',
			),
		)
	);
	?>
</main>
<?php
get_footer();
