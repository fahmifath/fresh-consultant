<?php
/**
 * Front page search bar and interactive GET filter pills.
 *
 * Expects optional $args['state'] and $args['options'].
 *
 * @package Fresh_Consultant
 */

defined( 'ABSPATH' ) || exit;

$fresh_repository = fresh_get_training_repository();
$fresh_state      = is_array( $args['state'] ?? null ) ? $args['state'] : fresh_get_catalog_query_state( $fresh_repository );
$fresh_options    = is_array( $args['options'] ?? null ) ? $args['options'] : $fresh_repository->get_filter_options();
$fresh_base_query = fresh_get_active_filter_params( $fresh_state );

$fresh_category_choices = array();
foreach ( ( $fresh_options['categories'] ?? array() ) as $fresh_cat ) {
	$fresh_category_choices[ $fresh_cat ] = $fresh_cat;
}

$fresh_location_choices = array();
foreach ( ( $fresh_options['locations'] ?? array() ) as $fresh_loc ) {
	$fresh_location_choices[ $fresh_loc ] = $fresh_loc;
}

$fresh_filter_groups = array(
	array(
		'param'   => 'category',
		'label'   => __( 'Kategori', 'fresh-consultant' ),
		'choices' => $fresh_category_choices,
	),
	array(
		'param'   => 'delivery_method',
		'label'   => __( 'Metode', 'fresh-consultant' ),
		'choices' => $fresh_options['delivery_methods'] ?? array(),
	),
	array(
		'param'   => 'certification_type',
		'label'   => __( 'Sertifikasi', 'fresh-consultant' ),
		'choices' => $fresh_options['certification_types'] ?? array(),
	),
	array(
		'param'   => 'location',
		'label'   => __( 'Lokasi', 'fresh-consultant' ),
		'choices' => $fresh_location_choices,
	),
	array(
		'param'   => 'sort',
		'label'   => __( 'Urutkan', 'fresh-consultant' ),
		'choices' => array(
			'latest' => __( 'Terbaru', 'fresh-consultant' ),
			'title'  => __( 'Judul A-Z', 'fresh-consultant' ),
		),
	),
);
?>
<div class="container">
	<form class="home-controls" id="training-search" method="get" action="<?php echo esc_url( home_url( '/' ) ); ?>">
		<?php foreach ( array( 'category', 'delivery_method', 'certification_type', 'location', 'sort' ) as $fresh_hidden_key ) : ?>
			<?php if ( ! empty( $fresh_state[ $fresh_hidden_key ] ) ) : ?>
				<input type="hidden" name="<?php echo esc_attr( $fresh_hidden_key ); ?>" value="<?php echo esc_attr( $fresh_state[ $fresh_hidden_key ] ); ?>">
			<?php endif; ?>
		<?php endforeach; ?>

		<div class="home-search reveal">
			<label class="home-search__field" for="fresh-search-input">
				<?php fresh_icon( 'search' ); ?>
				<span class="sr-only"><?php esc_html_e( 'Cari pelatihan atau kompetensi', 'fresh-consultant' ); ?></span>
				<input
					id="fresh-search-input"
					class="home-search__input"
					type="search"
					name="q"
					value="<?php echo esc_attr( $fresh_state['q'] ?? '' ); ?>"
					placeholder="<?php echo esc_attr__( 'Cari pelatihan atau kompetensi...', 'fresh-consultant' ); ?>"
				>
			</label>
			<button type="submit" class="button button--search">
				<?php esc_html_e( 'Cari Pelatihan', 'fresh-consultant' ); ?>
			</button>
		</div>

		<div class="home-filters reveal" aria-label="<?php echo esc_attr__( 'Filter pelatihan', 'fresh-consultant' ); ?>">
			<?php foreach ( $fresh_filter_groups as $fresh_group ) : ?>
				<?php
				$fresh_param        = $fresh_group['param'];
				$fresh_active_value = (string) ( $fresh_state[ $fresh_param ] ?? '' );
				$fresh_active_label = ( '' !== $fresh_active_value && isset( $fresh_group['choices'][ $fresh_active_value ] ) )
					? $fresh_group['choices'][ $fresh_active_value ]
					: '';
				$fresh_pill_text    = '' !== $fresh_active_label
					? sprintf( '%s: %s', $fresh_group['label'], $fresh_active_label )
					: $fresh_group['label'];
				$fresh_reset_url    = fresh_build_catalog_url(
					array_merge(
						$fresh_base_query,
						array(
							$fresh_param         => '',
							'certified_page'     => '',
							'non_certified_page' => '',
						)
					),
					'training-search'
				);
				?>
				<details class="filter-dropdown">
					<summary class="pill<?php echo '' !== $fresh_active_value ? ' is-active' : ''; ?>">
						<span><?php echo esc_html( $fresh_pill_text ); ?></span>
						<?php fresh_icon( 'chevron' ); ?>
					</summary>
					<ul class="filter-dropdown__menu">
						<li>
							<a
								class="filter-dropdown__option<?php echo '' === $fresh_active_value ? ' is-active' : ''; ?>"
								href="<?php echo esc_url( $fresh_reset_url ); ?>"
							>
								<?php echo esc_html( 'sort' === $fresh_param ? __( 'Bawaan', 'fresh-consultant' ) : __( 'Semua', 'fresh-consultant' ) ); ?>
							</a>
						</li>
						<?php foreach ( $fresh_group['choices'] as $fresh_choice_value => $fresh_choice_label ) : ?>
							<?php
							$fresh_option_url = fresh_build_catalog_url(
								array_merge(
									$fresh_base_query,
									array(
										$fresh_param         => (string) $fresh_choice_value,
										'certified_page'     => '',
										'non_certified_page' => '',
									)
								),
								'training-search'
							);
							$fresh_is_selected = ( (string) $fresh_choice_value === $fresh_active_value );
							?>
							<li>
								<a
									class="filter-dropdown__option<?php echo $fresh_is_selected ? ' is-active' : ''; ?>"
									href="<?php echo esc_url( $fresh_option_url ); ?>"
								>
									<?php echo esc_html( $fresh_choice_label ); ?>
								</a>
							</li>
						<?php endforeach; ?>
					</ul>
				</details>
			<?php endforeach; ?>
		</div>
	</form>
</div>
