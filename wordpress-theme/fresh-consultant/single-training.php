<?php
/**
 * Single training detail template.
 *
 * @package Fresh_Consultant
 */

defined( 'ABSPATH' ) || exit;

$fresh_slug = (string) get_query_var( 'fresh_training', '' );
if ( '' === $fresh_slug && is_singular( 'training' ) ) {
	$fresh_slug = (string) get_post_field( 'post_name', get_queried_object_id() );
}

$fresh_training = '' !== $fresh_slug ? fresh_get_training_repository()->find_by_slug( $fresh_slug ) : null;

get_header();
?>
<main id="main-content" class="site-main">
	<?php if ( $fresh_training instanceof Fresh_Training ) : ?>
		<?php
		get_template_part(
			'template-parts/training-detail/hero',
			null,
			array(
				'training' => $fresh_training,
			)
		);

		get_template_part(
			'template-parts/training-detail/meta-bar',
			null,
			array(
				'training' => $fresh_training,
			)
		);

		get_template_part( 'template-parts/training-detail/tabs' );

		$fresh_list_sections = array(
			array(
				'id'    => 'requirements',
				'title' => __( 'Persyaratan Peserta', 'fresh-consultant' ),
				'items' => $fresh_training->requirements,
			),
			array(
				'id'    => 'facilities',
				'title' => __( 'Fasilitas', 'fresh-consultant' ),
				'items' => $fresh_training->facilities,
			),
			array(
				'id'    => 'methods',
				'title' => __( 'Training Method', 'fresh-consultant' ),
				'items' => $fresh_training->training_methods,
			),
		);
		?>
		<div class="container detail-layout">
			<div class="detail-main">
				<section id="overview" class="detail-section reveal">
					<h2 class="detail-section__title"><?php esc_html_e( 'Tentang Pelatihan', 'fresh-consultant' ); ?></h2>
					<p class="detail-about"><?php echo esc_html( $fresh_training->about ); ?></p>
				</section>

				<?php
				get_template_part(
					'template-parts/training-detail/modules',
					null,
					array(
						'modules' => $fresh_training->modules,
					)
				);

				foreach ( $fresh_list_sections as $fresh_list_section ) {
					get_template_part(
						'template-parts/training-detail/list-section',
						null,
						$fresh_list_section
					);
				}

				get_template_part(
					'template-parts/training-detail/schedule-table',
					null,
					array(
						'schedules' => $fresh_training->schedules,
					)
				);
				?>
			</div>

			<?php
			get_template_part(
				'template-parts/training-detail/quick-form',
				null,
				array(
					'training' => $fresh_training,
				)
			);
			?>
		</div>

		<?php
		get_template_part(
			'template-parts/training-detail/related',
			null,
			array(
				'training' => $fresh_training,
			)
		);
		?>
	<?php endif; ?>
</main>
<?php
get_footer();
