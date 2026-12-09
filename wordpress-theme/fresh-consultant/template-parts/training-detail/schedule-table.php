<?php
/**
 * Training detail schedule table section.
 *
 * Expects $args['schedules'] (array of ['date_label' => string, 'venue' => string, 'city' => string]).
 *
 * @package Fresh_Consultant
 */

defined( 'ABSPATH' ) || exit;

$fresh_schedules = is_array( $args['schedules'] ?? null ) ? $args['schedules'] : array();
$fresh_columns   = array(
	'date_label' => __( 'Tanggal', 'fresh-consultant' ),
	'venue'      => __( 'Tempat', 'fresh-consultant' ),
	'city'       => __( 'Kota', 'fresh-consultant' ),
);
?>
<section id="schedule" class="detail-section detail-section--last reveal">
	<h2 class="detail-section__title"><?php esc_html_e( 'Jadwal Pelatihan Tersedia', 'fresh-consultant' ); ?></h2>
	<div class="schedule-table-wrap">
		<div class="schedule-table" role="table" aria-label="<?php echo esc_attr__( 'Jadwal Pelatihan Tersedia', 'fresh-consultant' ); ?>">
			<div class="schedule-table__row schedule-table__row--head" role="row">
				<?php foreach ( $fresh_columns as $fresh_col_label ) : ?>
					<span role="columnheader"><?php echo esc_html( $fresh_col_label ); ?></span>
				<?php endforeach; ?>
			</div>
			<?php foreach ( $fresh_schedules as $fresh_row ) : ?>
				<div class="schedule-table__row" role="row">
					<?php foreach ( $fresh_columns as $fresh_col_key => $fresh_col_label ) : ?>
						<span class="schedule-table__cell" role="cell" data-label="<?php echo esc_attr( $fresh_col_label ); ?>">
							<?php echo esc_html( (string) ( $fresh_row[ $fresh_col_key ] ?? '-' ) ); ?>
						</span>
					<?php endforeach; ?>
				</div>
			<?php endforeach; ?>
		</div>
	</div>
</section>
